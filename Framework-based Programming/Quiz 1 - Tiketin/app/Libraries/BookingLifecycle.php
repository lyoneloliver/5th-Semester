<?php

namespace App\Libraries;

use RuntimeException;

class BookingLifecycle
{
    public function expirePendingBookings(): void
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $expiredBookings = $db->table('bookings')
            ->select('id')
            ->where('status', 'Pending')
            ->where('expired_at <=', $now)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($expiredBookings)) {
            return;
        }

        $db->transBegin();

        foreach ($expiredBookings as $expiredBooking) {
            $booking = $db->query(
                'SELECT * FROM bookings WHERE id = ? FOR UPDATE',
                [$expiredBooking['id']]
            )->getRowArray();

            if (! $booking || $booking['status'] !== 'Pending' || $booking['expired_at'] > $now) {
                continue;
            }

            $items = $db->table('booking_items')
                ->where('booking_id', $booking['id'])
                ->get()
                ->getResultArray();

            foreach ($items as $item) {
                $ticket = $db->query(
                    'SELECT * FROM ticket_categories WHERE id = ? FOR UPDATE',
                    [$item['ticket_category_id']]
                )->getRowArray();

                if (! $ticket || (int) $ticket['reserved_qty'] < (int) $item['quantity']) {
                    $db->transRollback();
                    throw new RuntimeException('Data reservasi stok tidak konsisten; booking kedaluwarsa tidak dapat diproses.');
                }

                $db->table('ticket_categories')
                    ->where('id', $ticket['id'])
                    ->update([
                        'reserved_qty' => (int) $ticket['reserved_qty'] - (int) $item['quantity'],
                    ]);
            }

            $db->table('bookings')
                ->where('id', $booking['id'])
                ->update(['status' => 'Expired']);
            $db->table('payments')
                ->where('booking_id', $booking['id'])
                ->whereIn('payment_status', ['Pending', 'Submitted'])
                ->update(['payment_status' => 'Expired']);
        }

        if (! $db->transStatus()) {
            $db->transRollback();
            throw new RuntimeException('Gagal memproses booking kedaluwarsa.');
        }

        $db->transCommit();
    }
}

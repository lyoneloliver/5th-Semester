<?php

namespace App\Controllers;

use App\Libraries\BookingLifecycle;

class AdminBookingController extends BaseController
{
    public function index()
    {
        (new BookingLifecycle())->expirePendingBookings();
        $bookings = db_connect()->table('bookings b')
            ->select('b.*, u.name AS customer_name, e.event_name, p.payment_status')
            ->join('users u', 'u.id = b.user_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('payments p', 'p.booking_id = b.id', 'left')
            ->orderBy('b.id', 'DESC')->get()->getResultArray();

        return $this->render('admin/bookings/index', ['title' => 'Transaksi Booking', 'bookings' => $bookings]);
    }

    public function verify(int $id)
    {
        (new BookingLifecycle())->expirePendingBookings();

        $db = db_connect();
        $db->transBegin();

        $booking = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$id])->getRowArray();
        if (! $booking || $booking['status'] !== 'Pending') {
            $db->transRollback();
            return redirect()->back()->with('error', 'Booking tidak ditemukan atau sudah diproses.');
        }
        if (strtotime($booking['expired_at']) <= time()) {
            $db->transRollback();
            (new BookingLifecycle())->expirePendingBookings();
            return redirect()->back()->with('error', 'Batas pembayaran telah lewat. Booking kedaluwarsa dan stok dikembalikan.');
        }

        $payment = $db->table('payments')
            ->where('booking_id', $id)
            ->where('payment_status', 'Submitted')
            ->get()
            ->getRowArray();
        if (! $payment || (int) $payment['amount'] !== (int) $booking['total_amount']) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Pembayaran belum dikonfirmasi customer atau jumlahnya tidak sesuai.');
        }

        $customer = $db->table('users')
            ->select('name, email')
            ->where('id', $booking['user_id'])
            ->get()
            ->getRowArray();
        if (! $customer) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Data customer pada booking tidak ditemukan.');
        }

        $items = $db->table('booking_items')->where('booking_id', $id)->get()->getResultArray();
        foreach ($items as $item) {
            $ticket = $db->query('SELECT * FROM ticket_categories WHERE id = ? FOR UPDATE', [$item['ticket_category_id']])->getRowArray();
            if (! $ticket || (int) $ticket['reserved_qty'] < (int) $item['quantity']) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Data reservasi stok tidak konsisten.');
            }
            $db->table('ticket_categories')->where('id', $ticket['id'])->update([
                'reserved_qty' => (int) $ticket['reserved_qty'] - (int) $item['quantity'],
                'sold_qty' => (int) $ticket['sold_qty'] + (int) $item['quantity'],
            ]);

            for ($i = 0; $i < (int) $item['quantity']; $i++) {
                $db->table('e_tickets')->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code' => 'ETK-' . strtoupper(bin2hex(random_bytes(6))),
                    'attendee_name' => $customer['name'],
                    'attendee_email' => $customer['email'],
                    'qr_token' => bin2hex(random_bytes(24)),
                    'status' => 'Valid',
                    'issued_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $db->table('bookings')->where('id', $id)->update(['status' => 'Paid']);
        $db->table('payments')->where('booking_id', $id)->where('payment_status', 'Submitted')->update([
            'payment_status' => 'Paid',
            'paid_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Verifikasi gagal.');
        }
        $db->transCommit();

        return redirect()->back()->with('success', 'Pembayaran diverifikasi dan e-ticket diterbitkan.');
    }
}

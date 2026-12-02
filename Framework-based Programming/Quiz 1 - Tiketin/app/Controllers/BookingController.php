<?php

namespace App\Controllers;

use App\Libraries\BookingLifecycle;
use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\TicketCategoryModel;
use App\Models\PaymentModel;

class BookingController extends BaseController
{
    public function index()
    {
        (new BookingLifecycle())->expirePendingBookings();
        $bookings = (new BookingModel())->where('user_id', session('user.id'))->orderBy('id', 'DESC')->findAll();
        return $this->render('customer/bookings/index', ['title' => 'Pesanan Saya', 'bookings' => $bookings]);
    }

    public function show(int $id)
    {
        (new BookingLifecycle())->expirePendingBookings();
        $booking = (new BookingModel())->where('id', $id)->where('user_id', session('user.id'))->first();
        if (! $booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $items = db_connect()->table('booking_items bi')
            ->select('bi.*, tc.ticket_name')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->where('bi.booking_id', $id)->get()->getResultArray();
        $tickets = db_connect()->table('e_tickets et')
            ->select('et.*, bi.booking_id, e.event_name, e.event_date, e.start_time, e.venue')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->where('bi.booking_id', $id)->get()->getResultArray();
        $payment = db_connect()->table('payments')
            ->where('booking_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        return $this->render('customer/bookings/show', [
            'title' => 'Detail Pesanan', 'booking' => $booking, 'items' => $items,
            'tickets' => $tickets, 'payment' => $payment,
        ]);
    }

    public function store()
    {
        (new BookingLifecycle())->expirePendingBookings();
        $ticketId = (int) $this->request->getPost('ticket_category_id');
        $quantity = (int) $this->request->getPost('quantity');
        if ($quantity < 1) {
            return redirect()->back()->with('error', 'Jumlah tiket minimal 1.');
        }

        $db = db_connect();
        $db->transBegin();

        $ticket = $db->query('SELECT * FROM ticket_categories WHERE id = ? AND status = ? FOR UPDATE', [$ticketId, 'active'])->getRowArray();
        if (! $ticket || $quantity > (int) $ticket['max_per_order']) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Kategori tiket tidak tersedia atau melebihi batas pembelian.');
        }

        $event = $db->query(
            'SELECT * FROM events WHERE id = ? AND status = ? FOR UPDATE',
            [$ticket['event_id'], 'published']
        )->getRowArray();
        $now = time();
        if (! $event || strtotime($event['event_date']) < strtotime(date('Y-m-d'))
            || ($event['event_date'] === date('Y-m-d') && $event['start_time']
                && strtotime(date('Y-m-d') . ' ' . $event['start_time']) < $now)) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Acara ini sudah tidak tersedia untuk dipesan.');
        }

        if (($ticket['sale_start'] && strtotime($ticket['sale_start']) > $now)
            || ($ticket['sale_end'] && strtotime($ticket['sale_end']) < $now)) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Periode penjualan tiket ini belum dibuka atau sudah berakhir.');
        }

        $available = (int) $ticket['quota'] - (int) $ticket['reserved_qty'] - (int) $ticket['sold_qty'];
        if ($available < $quantity) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Stok tiket tidak mencukupi.');
        }

        $price = (int) $ticket['price'];
        $subtotal = $price * $quantity;
        $fee = 0;
        $code = 'TKT-' . strtoupper(bin2hex(random_bytes(5)));

        $bookingId = (new BookingModel())->insert([
            'booking_code' => $code,
            'user_id' => session('user.id'),
            'event_id' => $event['id'],
            'booking_date' => date('Y-m-d H:i:s'),
            'subtotal' => $subtotal,
            'admin_fee' => $fee,
            'discount' => 0,
            'total_amount' => $subtotal + $fee,
            'status' => 'Pending',
            'expired_at' => date('Y-m-d H:i:s', time() + 900),
        ], true);

        (new BookingItemModel())->insert([
            'booking_id' => $bookingId,
            'ticket_category_id' => $ticketId,
            'quantity' => $quantity,
            'unit_price' => $price,
            'subtotal' => $subtotal,
        ]);

        $db->table('ticket_categories')->where('id', $ticketId)->update([
            'reserved_qty' => (int) $ticket['reserved_qty'] + $quantity
        ]);

        (new PaymentModel())->insert([
            'booking_id' => $bookingId,
            'payment_reference' => 'MANUAL-' . strtoupper(bin2hex(random_bytes(4))),
            'payment_method' => 'Manual',
            'amount' => $subtotal + $fee,
            'payment_status' => 'Pending',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Pemesanan gagal disimpan.');
        }
        $db->transCommit();

        return redirect()->to("/customer/bookings/{$bookingId}")->with('success', 'Booking dibuat. Selesaikan pembayaran simulasi sebelum 15 menit.');
    }

    public function markPaid(int $id)
    {
        (new BookingLifecycle())->expirePendingBookings();

        $db = db_connect();
        $db->transBegin();
        $booking = $db->query(
            'SELECT * FROM bookings WHERE id = ? AND user_id = ? FOR UPDATE',
            [$id, session('user.id')]
        )->getRowArray();

        if (! $booking) {
            $db->transRollback();
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ($booking['status'] !== 'Pending') {
            $db->transRollback();
            return redirect()->back()->with('error', 'Booking tidak dapat dibayar.');
        }

        if (strtotime($booking['expired_at']) <= time()) {
            $db->transRollback();
            (new BookingLifecycle())->expirePendingBookings();
            return redirect()->back()->with('error', 'Batas pembayaran telah lewat. Booking dibatalkan dan stok tiket dikembalikan.');
        }

        $payment = $db->table('payments')
            ->where('booking_id', $id)
            ->where('payment_status', 'Pending')
            ->get()
            ->getRowArray();
        if (! $payment) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Pembayaran tidak dapat ditemukan atau sudah diajukan.');
        }

        $db->table('payments')
            ->where('id', $payment['id'])
            ->update(['payment_status' => 'Submitted']);

        if (! $db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Pengajuan pembayaran gagal disimpan.');
        }
        $db->transCommit();

        return redirect()->back()->with('success', 'Konfirmasi pembayaran berhasil dikirim. E-ticket terbit setelah admin memverifikasi pembayaran.');
    }
}

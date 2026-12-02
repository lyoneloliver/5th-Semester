<?php

namespace App\Controllers;

class CheckInController extends BaseController
{
    public function index()
    {
        return $this->render('checkin/index', ['title' => 'Validasi Tiket', 'ticket' => null]);
    }

    public function verify()
    {
        $code = trim((string) $this->request->getPost('ticket_code'));
        $ticket = db_connect()->table('e_tickets et')
            ->select('et.*, b.booking_code, b.status AS booking_status, e.event_name, e.event_date')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->where('et.ticket_code', $code)->get()->getRowArray();

        if (! $ticket) {
            return $this->render('checkin/index', ['title' => 'Validasi Tiket', 'ticket' => null, 'result' => 'Tiket tidak ditemukan.']);
        }
        if ($ticket['booking_status'] !== 'Paid') {
            return $this->render('checkin/index', ['title' => 'Validasi Tiket', 'ticket' => $ticket, 'result' => 'Pembayaran tiket belum terverifikasi.']);
        }
        if ($ticket['status'] !== 'Valid') {
            return $this->render('checkin/index', ['title' => 'Validasi Tiket', 'ticket' => $ticket, 'result' => 'Tiket sudah digunakan atau tidak valid.']);
        }

        $db = db_connect();
        $db->transBegin();
        $locked = $db->query('SELECT * FROM e_tickets WHERE id = ? FOR UPDATE', [$ticket['id']])->getRowArray();
        if (! $locked || $locked['status'] !== 'Valid') {
            $db->transRollback();
            return $this->render('checkin/index', ['title' => 'Validasi Tiket', 'ticket' => $ticket, 'result' => 'Tiket sudah digunakan.']);
        }

        $db->table('e_tickets')->where('id', $ticket['id'])->update(['status' => 'Used']);
        $db->table('check_ins')->insert([
            'e_ticket_id' => $ticket['id'],
            'officer_id' => session('user.id'),
            'checkin_time' => date('Y-m-d H:i:s'),
            'status' => 'Success',
        ]);
        if (! $db->transStatus()) {
            $db->transRollback();
            return $this->render('checkin/index', ['title' => 'Validasi Tiket', 'ticket' => $ticket, 'result' => 'Check-in gagal dicatat. Silakan coba kembali.']);
        }
        $db->transCommit();

        $ticket['status'] = 'Used';
        return $this->render('checkin/index', ['title' => 'Validasi Tiket', 'ticket' => $ticket, 'result' => 'Check-in berhasil.']);
    }
}

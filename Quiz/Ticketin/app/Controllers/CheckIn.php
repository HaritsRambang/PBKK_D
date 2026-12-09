<?php

namespace App\Controllers;

use App\Services\CheckInService;
use DomainException;

class CheckIn extends BaseController
{
    public function index(): string
    {
        $recent = db_connect()->table('check_ins ci')
            ->select('ci.checkin_time, t.ticket_code, t.attendee_name, e.name AS event_name')
            ->join('e_tickets t', 't.id = ci.e_ticket_id')
            ->join('bookings b', 'b.id = t.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->where('ci.officer_id', session()->get('user_id'))
            ->orderBy('ci.checkin_time', 'DESC')
            ->limit(10)->get()->getResultArray();

        return view('officer/checkin', ['title' => 'Validasi tiket — TIKETIN', 'recent' => $recent, 'result' => null]);
    }

    public function validateTicket()
    {
        $token = trim((string) $this->request->getPost('qr_token'));
        if (! preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return redirect()->back()->withInput()->with('error', 'Masukkan token tiket yang valid.');
        }

        try {
            $ticket = (new CheckInService())->validate(
                $token,
                (int) session()->get('user_id'),
                session()->get('role') === 'admin'
            );
        } catch (DomainException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->back()->with('success', 'Check-in berhasil: ' . $ticket['attendee_name'] . ' — ' . $ticket['event_name'] . '.');
    }
}

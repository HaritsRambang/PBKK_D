<?php

namespace App\Controllers;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use CodeIgniter\Exceptions\PageNotFoundException;

class Tickets extends BaseController
{
    public function index(): string
    {
        $tickets = db_connect()->table('e_tickets t')
            ->select('t.*, b.booking_code, e.name AS event_name, e.event_date, e.start_time, e.venue')
            ->join('bookings b', 'b.id = t.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->where('b.user_id', session()->get('user_id'))
            ->where('b.status', 'paid')
            ->orderBy('t.issued_at', 'DESC')
            ->get()->getResultArray();

        return view('customer/tickets', ['title' => 'Tiket digital — TIKETIN', 'tickets' => $tickets]);
    }

    public function qr(string $ticketCode)
    {
        $ticket = db_connect()->table('e_tickets t')
            ->select('t.qr_token')
            ->join('bookings b', 'b.id = t.booking_id')
            ->where('t.ticket_code', $ticketCode)
            ->where('b.user_id', session()->get('user_id'))
            ->where('b.status', 'paid')
            ->get()->getRowArray();
        if ($ticket === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $options = new QROptions(['outputBase64' => false]);
        $svg = (new QRCode($options))->render($ticket['qr_token']);

        return $this->response->setContentType('image/svg+xml')->setBody($svg);
    }
}

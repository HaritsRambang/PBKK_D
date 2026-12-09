<?php

namespace App\Controllers;

use App\Services\BookingService;
use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class Bookings extends BaseController
{
    public function index(): string
    {
        $bookings = db_connect()->table('bookings b')
            ->select('b.*, e.name AS event_name, e.event_date, e.venue')
            ->join('events e', 'e.id = b.event_id')
            ->where('b.user_id', session()->get('user_id'))
            ->orderBy('b.created_at', 'DESC')
            ->get()->getResultArray();

        return view('customer/bookings', ['title' => 'Pesanan saya — TIKETIN', 'bookings' => $bookings]);
    }

    public function store()
    {
        $rules = [
            'ticket_category_id' => 'required|is_natural_no_zero',
            'quantity'           => 'required|is_natural_no_zero',
            'attendee_name'      => 'permit_empty|max_length[100]',
            'attendee_email'     => 'permit_empty|valid_email|max_length[190]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $code = (new BookingService())->create(
                (int) session()->get('user_id'),
                (int) $this->request->getPost('ticket_category_id'),
                (int) $this->request->getPost('quantity'),
                (string) $this->request->getPost('attendee_name'),
                (string) $this->request->getPost('attendee_email')
            );
        } catch (DomainException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->to(site_url('customer/bookings/' . $code))->with('success', 'Booking dibuat. Selesaikan pembayaran dalam 15 menit.');
    }

    public function show(string $code): string
    {
        $db = db_connect();
        $booking = $db->table('bookings b')
            ->select('b.*, e.name AS event_name, e.event_date, e.start_time, e.venue, e.address, p.payment_reference, p.payment_status, p.customer_note')
            ->join('events e', 'e.id = b.event_id')
            ->join('payments p', 'p.booking_id = b.id', 'left')
            ->where('b.booking_code', $code)
            ->where('b.user_id', session()->get('user_id'))
            ->get()->getRowArray();
        if ($booking === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $booking['items'] = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();

        return view('customer/booking_show', ['title' => 'Rincian booking — TIKETIN', 'booking' => $booking]);
    }

    public function submitPayment(string $code)
    {
        $note = trim((string) $this->request->getPost('customer_note'));
        if ($note === '' || strlen($note) > 255) {
            return redirect()->back()->with('error', 'Isi catatan transfer (maksimal 255 karakter).');
        }

        try {
            (new PaymentService())->submitNote((int) session()->get('user_id'), $code, $note);
        } catch (DomainException $exception) {
            return redirect()->back()->with('error', $exception->getMessage());
        }

        return redirect()->back()->with('success', 'Catatan transfer tersimpan dan menunggu verifikasi admin.');
    }
}

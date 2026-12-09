<?php

namespace App\Controllers;

use App\Services\PaymentService;
use DomainException;

class Admin extends BaseController
{
    public function dashboard(): string
    {
        $db = db_connect();
        $stats = [
            'events'   => $db->table('events')->where('status', 'published')->countAllResults(),
            'bookings' => $db->table('bookings')->countAllResults(),
            'paid'     => $db->table('bookings')->where('status', 'paid')->countAllResults(),
            'revenue'  => (int) ($db->table('bookings')->selectSum('total_amount')->where('status', 'paid')->get()->getRow()->total_amount ?? 0),
        ];
        $recent = $db->table('bookings b')
            ->select('b.booking_code, b.total_amount, b.status, b.created_at, u.name AS customer_name, e.name AS event_name')
            ->join('users u', 'u.id = b.user_id')
            ->join('events e', 'e.id = b.event_id')
            ->orderBy('b.created_at', 'DESC')
            ->limit(6)
            ->get()->getResultArray();

        return view('admin/dashboard', ['title' => 'Ringkasan — TIKETIN', 'stats' => $stats, 'recent' => $recent]);
    }

    public function events(): string
    {
        $db = db_connect();
        $query = $db->table('events e')
            ->select('e.*, c.name AS category_name, inventory.quota, inventory.sold_qty')
            ->join('event_categories c', 'c.id = e.category_id')
            ->join('(SELECT event_id, SUM(quota) AS quota, SUM(sold_qty) AS sold_qty FROM ticket_categories GROUP BY event_id) inventory', 'inventory.event_id = e.id', 'left', false)
            ->orderBy('e.event_date', 'ASC');
        if (session()->get('role') === 'organizer') {
            $query->where('e.organizer_id', session()->get('user_id'));
        }

        return view('admin/events', [
            'title'      => 'Kelola acara — TIKETIN',
            'events'     => $query->get()->getResultArray(),
            'categories' => $db->table('event_categories')->orderBy('name')->get()->getResultArray(),
        ]);
    }

    public function createEvent()
    {
        $rules = [
            'name'        => 'required|min_length[4]|max_length[150]',
            'category_id' => 'required|is_natural_no_zero',
            'description' => 'required|min_length[20]',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'venue'       => 'required|max_length[150]',
            'address'     => 'required|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $name = trim((string) $this->request->getPost('name'));
        $baseSlug = url_title($name, '-', true);
        $slug = $baseSlug . '-' . strtolower(bin2hex(random_bytes(2)));
        $db->table('events')->insert([
            'organizer_id' => session()->get('user_id'),
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'event_date'   => $this->request->getPost('event_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'venue'        => trim((string) $this->request->getPost('venue')),
            'address'      => trim((string) $this->request->getPost('address')),
            'status'       => 'published',
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Acara dibuat. Tambahkan kategori tiket agar bisa dipesan.');
    }

    public function createTicket(int $eventId)
    {
        $rules = [
            'name'          => 'required|max_length[80]',
            'price'         => 'required|is_natural',
            'quota'         => 'required|is_natural_no_zero',
            'max_per_order' => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $eventQuery = $db->table('events')->where('id', $eventId);
        if (session()->get('role') === 'organizer') {
            $eventQuery->where('organizer_id', session()->get('user_id'));
        }
        $event = $eventQuery->get()->getRowArray();
        if ($event === null) {
            return redirect()->back()->with('error', 'Acara tidak ditemukan atau bukan milik akun ini.');
        }

        $db->table('ticket_categories')->insert([
            'event_id'      => $eventId,
            'name'          => trim((string) $this->request->getPost('name')),
            'price'         => (int) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function bookings(): string
    {
        $bookings = db_connect()->table('bookings b')
            ->select('b.*, u.name AS customer_name, e.name AS event_name, p.id AS payment_id, p.payment_status, p.payment_reference, p.customer_note')
            ->join('users u', 'u.id = b.user_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('payments p', 'p.booking_id = b.id', 'left')
            ->orderBy('b.created_at', 'DESC')
            ->get()->getResultArray();

        return view('admin/bookings', ['title' => 'Verifikasi pesanan — TIKETIN', 'bookings' => $bookings]);
    }

    public function approvePayment(int $paymentId)
    {
        try {
            (new PaymentService())->approve($paymentId, (int) session()->get('user_id'));
        } catch (DomainException $exception) {
            return redirect()->back()->with('error', $exception->getMessage());
        }

        return redirect()->back()->with('success', 'Pembayaran diverifikasi dan tiket digital diterbitkan.');
    }
}

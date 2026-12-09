<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use DomainException;
use Throwable;

class BookingService
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public static function calculateTotal(int $unitPrice, int $quantity, int $adminFee = 0, int $discount = 0): array
    {
        if ($unitPrice < 0 || $quantity < 1 || $adminFee < 0 || $discount < 0) {
            throw new DomainException('Rincian harga tidak valid.');
        }

        $subtotal = $unitPrice * $quantity;

        return [
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => $discount,
            'total_amount' => max(0, $subtotal + $adminFee - $discount),
        ];
    }

    public function create(int $userId, int $ticketCategoryId, int $quantity, string $attendeeName, string $attendeeEmail): string
    {
        $this->db->transBegin();

        try {
            $ticket = $this->db->query(
                'SELECT t.*, e.id AS event_id, e.status AS event_status
                 FROM ticket_categories t
                 JOIN events e ON e.id = t.event_id
                 WHERE t.id = ? FOR UPDATE',
                [$ticketCategoryId]
            )->getRowArray();

            if ($ticket === null || (int) $ticket['is_active'] !== 1 || $ticket['event_status'] !== 'published') {
                throw new DomainException('Kategori tiket sudah tidak tersedia.');
            }

            if ($quantity < 1 || $quantity > (int) $ticket['max_per_order']) {
                throw new DomainException('Jumlah tiket melewati batas per pesanan.');
            }

            $now = date('Y-m-d H:i:s');
            if (($ticket['sale_start'] !== null && $ticket['sale_start'] > $now)
                || ($ticket['sale_end'] !== null && $ticket['sale_end'] < $now)) {
                throw new DomainException('Periode penjualan tiket sedang tidak aktif.');
            }

            $available = (int) $ticket['quota'] - (int) $ticket['reserved_qty'] - (int) $ticket['sold_qty'];
            if ($quantity > $available) {
                throw new DomainException('Stok tiket tidak mencukupi.');
            }

            $user = $this->db->table('users')->select('name, email')->where('id', $userId)->get()->getRowArray();
            if ($user === null) {
                throw new DomainException('Akun pemesan tidak ditemukan.');
            }

            $prices = self::calculateTotal((int) $ticket['price'], $quantity, 5000);
            $bookingCode = 'TK-' . strtoupper(bin2hex(random_bytes(5)));
            $paymentReference = 'PAY-' . strtoupper(bin2hex(random_bytes(5)));
            $expiresAt = date('Y-m-d H:i:s', time() + 900);

            $this->db->table('bookings')->insert([
                'booking_code'   => $bookingCode,
                'user_id'        => $userId,
                'event_id'       => $ticket['event_id'],
                'attendee_name'  => trim($attendeeName) !== '' ? trim($attendeeName) : $user['name'],
                'attendee_email' => trim($attendeeEmail) !== '' ? trim($attendeeEmail) : $user['email'],
                'subtotal'       => $prices['subtotal'],
                'admin_fee'      => $prices['admin_fee'],
                'discount'       => $prices['discount'],
                'total_amount'   => $prices['total_amount'],
                'status'         => 'pending',
                'expired_at'     => $expiresAt,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
            $bookingId = $this->db->insertID();

            $this->db->table('booking_items')->insert([
                'booking_id'         => $bookingId,
                'ticket_category_id' => $ticketCategoryId,
                'ticket_name'        => $ticket['name'],
                'quantity'           => $quantity,
                'unit_price'         => $ticket['price'],
                'subtotal'           => $prices['subtotal'],
            ]);
            $this->db->table('payments')->insert([
                'booking_id'        => $bookingId,
                'payment_reference' => $paymentReference,
                'payment_method'    => 'manual_transfer',
                'amount'            => $prices['total_amount'],
                'payment_status'    => 'pending',
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);
            $this->db->table('ticket_categories')
                ->where('id', $ticketCategoryId)
                ->set('reserved_qty', 'reserved_qty + ' . $quantity, false)
                ->update();

            if ($this->db->transStatus() === false) {
                throw new DomainException('Booking gagal disimpan. Coba kembali.');
            }
            $this->db->transCommit();

            return $bookingCode;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }
}

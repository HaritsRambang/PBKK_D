<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use DomainException;
use Throwable;

class PaymentService
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function submitNote(int $userId, string $bookingCode, string $note): void
    {
        $booking = $this->db->table('bookings')
            ->where('booking_code', $bookingCode)
            ->where('user_id', $userId)
            ->get()->getRowArray();

        if ($booking === null || $booking['status'] !== 'pending' || $booking['expired_at'] < date('Y-m-d H:i:s')) {
            throw new DomainException('Booking tidak lagi menunggu pembayaran.');
        }

        $this->db->table('payments')
            ->where('booking_id', $booking['id'])
            ->where('payment_status', 'pending')
            ->update([
                'customer_note' => trim($note),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
    }

    public function approve(int $paymentId, int $adminId): void
    {
        $this->db->transBegin();

        try {
            $payment = $this->db->query(
                'SELECT p.*, b.booking_code, b.status AS booking_status, b.expired_at,
                        b.attendee_name, b.attendee_email
                 FROM payments p
                 JOIN bookings b ON b.id = p.booking_id
                 WHERE p.id = ? FOR UPDATE',
                [$paymentId]
            )->getRowArray();

            if ($payment === null || $payment['payment_status'] !== 'pending' || $payment['booking_status'] !== 'pending') {
                throw new DomainException('Pembayaran ini tidak dapat diverifikasi.');
            }
            if (trim((string) $payment['customer_note']) === '') {
                throw new DomainException('Customer belum mengirim konfirmasi transfer.');
            }
            if ($payment['expired_at'] < date('Y-m-d H:i:s')) {
                throw new DomainException('Batas pembayaran telah lewat; pembayaran tidak dapat disetujui.');
            }

            $items = $this->db->table('booking_items')
                ->where('booking_id', $payment['booking_id'])
                ->get()->getResultArray();
            if ($items === []) {
                throw new DomainException('Detail booking tidak ditemukan.');
            }

            $now = date('Y-m-d H:i:s');
            foreach ($items as $item) {
                $ticket = $this->db->query(
                    'SELECT id, reserved_qty FROM ticket_categories WHERE id = ? FOR UPDATE',
                    [$item['ticket_category_id']]
                )->getRowArray();
                if ($ticket === null || (int) $ticket['reserved_qty'] < (int) $item['quantity']) {
                    throw new DomainException('Reservasi stok sudah tidak valid.');
                }

                $this->db->table('ticket_categories')
                    ->where('id', $ticket['id'])
                    ->set('reserved_qty', 'reserved_qty - ' . (int) $item['quantity'], false)
                    ->set('sold_qty', 'sold_qty + ' . (int) $item['quantity'], false)
                    ->update();

                for ($i = 0; $i < (int) $item['quantity']; $i++) {
                    $this->db->table('e_tickets')->insert([
                        'booking_id'     => $payment['booking_id'],
                        'ticket_code'    => 'ET-' . strtoupper(bin2hex(random_bytes(5))),
                        'qr_token'       => bin2hex(random_bytes(32)),
                        'attendee_name'  => $payment['attendee_name'],
                        'attendee_email' => $payment['attendee_email'],
                        'status'         => 'valid',
                        'issued_at'      => $now,
                    ]);
                }
            }

            $this->db->table('payments')->where('id', $paymentId)->update([
                'payment_status' => 'paid',
                'verified_by'    => $adminId,
                'paid_at'        => $now,
                'updated_at'     => $now,
            ]);
            $this->db->table('bookings')->where('id', $payment['booking_id'])->update([
                'status'     => 'paid',
                'updated_at' => $now,
            ]);

            if ($this->db->transStatus() === false) {
                throw new DomainException('Pembayaran gagal diverifikasi.');
            }
            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }
}

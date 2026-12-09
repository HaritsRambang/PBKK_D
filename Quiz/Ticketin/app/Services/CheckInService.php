<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use DomainException;
use Throwable;

class CheckInService
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function validate(string $token, int $officerId, bool $isAdmin): array
    {
        $this->db->transBegin();

        try {
            $ticket = $this->db->query(
                'SELECT t.*, b.booking_code, b.status AS booking_status, b.event_id, e.name AS event_name
                 FROM e_tickets t
                 JOIN bookings b ON b.id = t.booking_id
                 JOIN events e ON e.id = b.event_id
                 WHERE t.qr_token = ? FOR UPDATE',
                [$token]
            )->getRowArray();

            if ($ticket === null) {
                throw new DomainException('Kode tiket tidak dikenal.');
            }
            if ($ticket['booking_status'] !== 'paid' || $ticket['status'] !== 'valid') {
                throw new DomainException('Tiket belum dibayar atau sudah pernah digunakan.');
            }
            if (! $isAdmin) {
                $assigned = $this->db->table('event_officers')
                    ->where('event_id', $ticket['event_id'])
                    ->where('officer_id', $officerId)
                    ->countAllResults();
                if ($assigned === 0) {
                    throw new DomainException('Kamu tidak ditugaskan pada acara ini.');
                }
            }

            $now = date('Y-m-d H:i:s');
            $this->db->table('e_tickets')->where('id', $ticket['id'])->update([
                'status'  => 'used',
                'used_at' => $now,
            ]);
            $this->db->table('check_ins')->insert([
                'e_ticket_id' => $ticket['id'],
                'officer_id'  => $officerId,
                'checkin_time'=> $now,
                'status'      => 'accepted',
            ]);

            if ($this->db->transStatus() === false) {
                throw new DomainException('Check-in tidak berhasil disimpan.');
            }
            $this->db->transCommit();

            return $ticket;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }
}

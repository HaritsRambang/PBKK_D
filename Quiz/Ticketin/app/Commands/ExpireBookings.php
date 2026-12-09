<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use RuntimeException;
use Throwable;

class ExpireBookings extends BaseCommand
{
    protected $group       = 'TIKETIN';
    protected $name        = 'ticketin:expire-bookings';
    protected $description = 'Tutup booking yang melewati batas waktu dan lepaskan stoknya.';

    public function run(array $params)
    {
        $db = db_connect();
        $expiredIds = $db->table('bookings')
            ->select('id')
            ->where('status', 'pending')
            ->where('expired_at <=', date('Y-m-d H:i:s'))
            ->limit(100)
            ->get()->getResultArray();
        $count = 0;

        foreach ($expiredIds as $candidate) {
            $db->transBegin();

            try {
                $booking = $db->query(
                    'SELECT id, status FROM bookings WHERE id = ? FOR UPDATE',
                    [$candidate['id']]
                )->getRowArray();

                if ($booking === null || $booking['status'] !== 'pending') {
                    $db->transRollback();
                    continue;
                }

                $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
                foreach ($items as $item) {
                    $ticket = $db->query(
                        'SELECT id, reserved_qty FROM ticket_categories WHERE id = ? FOR UPDATE',
                        [$item['ticket_category_id']]
                    )->getRowArray();
                    if ($ticket === null || (int) $ticket['reserved_qty'] < (int) $item['quantity']) {
                        throw new RuntimeException('Reservasi stok tidak konsisten untuk booking #' . $booking['id'] . '.');
                    }

                    $db->table('ticket_categories')
                        ->where('id', $ticket['id'])
                        ->set('reserved_qty', 'reserved_qty - ' . (int) $item['quantity'], false)
                        ->update();
                }

                $now = date('Y-m-d H:i:s');
                $db->table('bookings')->where('id', $booking['id'])->update([
                    'status'     => 'expired',
                    'updated_at' => $now,
                ]);
                $db->table('payments')->where('booking_id', $booking['id'])->where('payment_status', 'pending')->update([
                    'payment_status' => 'expired',
                    'updated_at'     => $now,
                ]);

                if ($db->transStatus() === false) {
                    throw new RuntimeException('Gagal memperbarui booking #' . $booking['id'] . '.');
                }
                $db->transCommit();
                $count++;
            } catch (Throwable $exception) {
                $db->transRollback();
                throw $exception;
            }
        }

        CLI::write($count . ' booking kedaluwarsa diproses.', 'green');
    }
}

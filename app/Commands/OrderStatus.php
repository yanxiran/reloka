<?php

namespace App\Commands;

use App\Models\OrderModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class OrderStatus extends BaseCommand
{
    protected $group       = 'Reloka';
    protected $name        = 'order:status';
    protected $description = 'Ubah status pesanan: processing | shipped | done | cancelled';
    protected $usage       = 'order:status <no_pesanan> <status> [resi atau alasan]';

    public function run(array $params)
    {
        $no     = strtoupper($params[0] ?? '');
        $status = $params[1] ?? '';
        $extra  = $params[2] ?? null;

        if (! $no || ! in_array($status, ['processing', 'shipped', 'done', 'cancelled'], true)) {
            CLI::error('Pemakaian: php spark order:status RLK-240624-0198 shipped [resi]');
            return;
        }

        $m = new OrderModel();
        $o = $m->where('order_no', $no)->first();
        if (! $o) {
            CLI::error('Pesanan tidak ditemukan.');
            return;
        }

        $data = ['status' => $status];
        if ($status === 'shipped') {
            $data['tracking_no'] = $extra ?: 'JT' . random_int(1000000000, 9999999999);
        }
        if ($status === 'cancelled') {
            $data['cancel_reason'] = $extra ?: 'Pembayaran tidak diselesaikan tepat waktu';
        }

        $m->update($o['id'], $data);
        CLI::write("Status {$no} menjadi {$status}", 'green');
    }
}
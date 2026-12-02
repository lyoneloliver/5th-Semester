<?php

namespace App\Libraries;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusHistoryModel;

class OrderWorkflow
{
    public function reviewPayment(int $orderId, int $actorId, bool $approve, ?string $note): array
    {
        $orders = new OrderModel();
        $order = $orders->find($orderId);

        if (!$order || $order['order_status'] !== 'awaiting_payment'
            || $order['payment_status'] !== 'pending_review'
            || !$order['payment_proof']) {
            return ['success' => false, 'message' => 'Pesanan belum siap untuk ditinjau.'];
        }

        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $newStatus = $approve ? 'processing' : $order['order_status'];
        $newPaymentStatus = $approve ? 'verified' : 'rejected';
        $db->transBegin();

        $updated = $orders->update($orderId, [
            'order_status' => $newStatus,
            'payment_status' => $newPaymentStatus,
            'payment_verified_by' => $approve ? $actorId : null,
            'payment_verified_at' => $approve ? $now : null,
            'payment_reviewed_by' => $actorId,
            'payment_reviewed_at' => $now,
            'payment_review_note' => $note,
        ]);

        $historySaved = false;
        if ($updated) {
            $historySaved = (new OrderStatusHistoryModel())->insert([
                'order_id' => $orderId,
                'from_status' => $order['order_status'],
                'to_status' => $newStatus,
                'actor_id' => $actorId,
                'note' => $approve
                    ? $this->noteWithPrefix('Pembayaran diverifikasi.', $note)
                    : $this->noteWithPrefix('Pembayaran ditolak.', $note),
                'created_at' => $now,
            ]);
        }

        if (!$updated || !$historySaved) {
            $db->transRollback();
            log_message('error', 'Gagal menyimpan tinjauan pembayaran pesanan {order_id}.', [
                'order_id' => $orderId,
            ]);

            return ['success' => false, 'message' => 'Tinjauan pembayaran gagal disimpan.'];
        }

        $db->transCommit();
        if ($db->transStatus() === false) {
            return ['success' => false, 'message' => 'Tinjauan pembayaran gagal disimpan.'];
        }

        return [
            'success' => true,
            'message' => $approve
                ? 'Pembayaran diverifikasi; pesanan masuk antrean gudang.'
                : 'Pembayaran ditolak; pelanggan dapat mengunggah bukti baru.',
        ];
    }

    public function cancel(int $orderId, int $actorId, string $note, bool $customerRequest = false): array
    {
        $orders = new OrderModel();
        $order = $orders->find($orderId);

        if (!$order) {
            return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }

        $allowedStatuses = $customerRequest
            ? ['awaiting_payment']
            : ['awaiting_payment', 'processing'];
        if (!in_array($order['order_status'], $allowedStatuses, true)) {
            return ['success' => false, 'message' => 'Pesanan ini sudah tidak dapat dibatalkan.'];
        }

        $db = db_connect();
        $db->transBegin();

        if ((int) $order['stock_reserved'] === 1) {
            $items = (new OrderItemModel())->where('order_id', $orderId)->findAll();
            foreach ($items as $item) {
                if ($item['product_id'] === null) {
                    continue;
                }

                $db->table('products')
                    ->set('stock', 'stock + ' . (int) $item['quantity'], false)
                    ->set('updated_at', date('Y-m-d H:i:s'))
                    ->where('id', $item['product_id'])
                    ->update();
            }
        }

        $updated = $orders->update($orderId, [
            'order_status' => 'cancelled',
            'stock_reserved' => 0,
        ]);
        $historySaved = $updated && (new OrderStatusHistoryModel())->insert([
            'order_id' => $orderId,
            'from_status' => $order['order_status'],
            'to_status' => 'cancelled',
            'actor_id' => $actorId,
            'note' => $note,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$updated || !$historySaved) {
            $db->transRollback();
            log_message('error', 'Gagal membatalkan pesanan {order_id}.', ['order_id' => $orderId]);

            return ['success' => false, 'message' => 'Pesanan gagal dibatalkan.'];
        }

        $db->transCommit();
        if ($db->transStatus() === false) {
            return ['success' => false, 'message' => 'Pesanan gagal dibatalkan.'];
        }

        return ['success' => true, 'message' => 'Pesanan berhasil dibatalkan.'];
    }

    public function updateWarehouseStatus(int $orderId, int $actorId, string $trackingNumber, ?string $note): array
    {
        $orders = new OrderModel();
        $order = $orders->find($orderId);

        if (!$order || $order['payment_status'] !== 'verified') {
            return ['success' => false, 'message' => 'Hanya pesanan yang sudah dibayar dapat diproses gudang.'];
        }

        if ($order['order_status'] === 'processing' && trim($trackingNumber) !== '') {
            $newStatus = 'shipped';
        } elseif ($order['order_status'] === 'shipped' && trim($order['tracking_number'] ?? '') !== '') {
            $newStatus = 'completed';
        } else {
            return ['success' => false, 'message' => 'Status pesanan tidak dapat diubah dari halaman gudang.'];
        }

        $db = db_connect();
        $db->transBegin();
        $updated = $orders->update($orderId, [
            'order_status' => $newStatus,
            'tracking_number' => $newStatus === 'shipped' ? trim($trackingNumber) : $order['tracking_number'],
            'stock_reserved' => 0,
        ]);

        $historySaved = $updated && (new OrderStatusHistoryModel())->insert([
            'order_id' => $orderId,
            'from_status' => $order['order_status'],
            'to_status' => $newStatus,
            'actor_id' => $actorId,
            'note' => $this->noteWithPrefix(
                $newStatus === 'shipped' ? 'Pesanan dikirim.' : 'Pesanan ditandai selesai.',
                $note
            ),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$updated || !$historySaved) {
            $db->transRollback();
            log_message('error', 'Gagal memperbarui status gudang pesanan {order_id}.', [
                'order_id' => $orderId,
            ]);

            return ['success' => false, 'message' => 'Perubahan status pesanan gagal disimpan.'];
        }

        $db->transCommit();
        if ($db->transStatus() === false) {
            return ['success' => false, 'message' => 'Perubahan status pesanan gagal disimpan.'];
        }

        return [
            'success' => true,
            'message' => $newStatus === 'shipped'
                ? 'Nomor resi disimpan; pesanan ditandai dikirim.'
                : 'Pesanan ditandai selesai.',
        ];
    }

    private function noteWithPrefix(string $prefix, ?string $note): string
    {
        $note = trim((string) $note);

        return $note === '' ? $prefix : $prefix . ' ' . $note;
    }
}

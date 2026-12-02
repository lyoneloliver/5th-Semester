<?php

namespace App\Controllers;

use App\Libraries\OrderWorkflow;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusHistoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index()
    {
        $user = service('autentikasi')->user();
        $orders = (new OrderModel())
            ->where('user_id', $user['id'])
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('frontend/orders', ['orders' => $orders]);
    }

    public function show(int $id)
    {
        $order = $this->ownedOrder($id);
        $items = (new OrderItemModel())->where('order_id', $id)->findAll();
        $history = (new OrderStatusHistoryModel())
            ->select('order_status_history.*, users.name AS actor_name')
            ->join('users', 'users.id = order_status_history.actor_id', 'left')
            ->where('order_status_history.order_id', $id)
            ->orderBy('order_status_history.id', 'DESC')
            ->findAll();

        return view('frontend/order_detail', [
            'order' => $order,
            'items' => $items,
            'history' => $history,
        ]);
    }

    public function uploadPaymentProof(int $id)
    {
        $order = $this->ownedOrder($id);
        if ($order['order_status'] !== 'awaiting_payment'
            || !in_array($order['payment_status'], ['unpaid', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $rules = [
            'payment_proof' => 'uploaded[payment_proof]|max_size[payment_proof,3072]|is_image[payment_proof]|mime_in[payment_proof,image/jpg,image/jpeg,image/png,image/webp]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Unggah bukti transfer berupa gambar JPG, PNG, atau WebP maksimal 3 MB.');
        }

        $file = $this->request->getFile('payment_proof');
        $directory = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'payment-proofs';
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            log_message('error', 'Direktori bukti pembayaran tidak dapat dibuat.');
            return redirect()->back()->with('error', 'Bukti pembayaran gagal disimpan. Hubungi admin toko.');
        }

        $extensionByMimeType = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $extension = $extensionByMimeType[$file->getMimeType()] ?? null;
        if ($extension === null) {
            return redirect()->back()->with('error', 'Format gambar bukti pembayaran tidak didukung.');
        }

        $fileName = $order['order_number'] . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        if (!$file->move($directory, $fileName)) {
            log_message('error', 'Gagal memindahkan bukti pembayaran untuk pesanan {order_id}.', [
                'order_id' => $id,
            ]);
            return redirect()->back()->with('error', 'Bukti pembayaran gagal diunggah.');
        }

        $db = db_connect();
        $db->transBegin();
        $saved = (new OrderModel())->update($id, [
            'payment_proof' => $fileName,
            'payment_status' => 'pending_review',
            'payment_review_note' => null,
        ]);
        $historySaved = $saved && (new OrderStatusHistoryModel())->insert([
            'order_id' => $id,
            'from_status' => $order['order_status'],
            'to_status' => $order['order_status'],
            'actor_id' => $order['user_id'],
            'note' => 'Bukti pembayaran diunggah; status pembayaran berubah menjadi menunggu verifikasi.',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$saved || !$historySaved) {
            $db->transRollback();
            $path = $directory . DIRECTORY_SEPARATOR . $fileName;
            if (is_file($path)) {
                unlink($path);
            }
            log_message('error', 'Gagal menghubungkan bukti pembayaran dengan pesanan {order_id}.', [
                'order_id' => $id,
            ]);
            return redirect()->back()->with('error', 'Bukti pembayaran gagal disimpan. Silakan coba lagi.');
        }

        $db->transCommit();
        if ($db->transStatus() === false) {
            $path = $directory . DIRECTORY_SEPARATOR . $fileName;
            if (is_file($path)) {
                unlink($path);
            }
            log_message('error', 'Transaksi unggah bukti pembayaran gagal untuk pesanan {order_id}.', [
                'order_id' => $id,
            ]);

            return redirect()->back()->with('error', 'Bukti pembayaran gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('pesanan/' . $id))
            ->with('success', 'Bukti pembayaran dikirim untuk diperiksa admin toko.');
    }

    public function cancel(int $id)
    {
        $order = $this->ownedOrder($id);
        $result = (new OrderWorkflow())->cancel(
            $id,
            (int) $order['user_id'],
            'Pesanan dibatalkan oleh pelanggan.',
            true
        );

        return redirect()->to(site_url('pesanan/' . $id))
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    private function ownedOrder(int $id): array
    {
        $user = service('autentikasi')->user();
        $order = (new OrderModel())
            ->where('user_id', $user['id'])
            ->find($id);

        if (!$order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return $order;
    }
}

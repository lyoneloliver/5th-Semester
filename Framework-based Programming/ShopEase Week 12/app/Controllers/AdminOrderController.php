<?php

namespace App\Controllers;

use App\Libraries\OrderWorkflow;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusHistoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminOrderController extends BaseController
{
    public function index()
    {
        $orders = db_connect()->table('orders')
            ->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/orders', ['orders' => $orders]);
    }

    public function show(int $id)
    {
        $order = $this->findOrder($id);
        $customer = db_connect()->table('users')
            ->select('name, email')
            ->where('id', $order['user_id'])
            ->get()
            ->getRowArray();
        $items = (new OrderItemModel())->where('order_id', $id)->findAll();
        $history = (new OrderStatusHistoryModel())
            ->select('order_status_history.*, users.name AS actor_name')
            ->join('users', 'users.id = order_status_history.actor_id', 'left')
            ->where('order_status_history.order_id', $id)
            ->orderBy('order_status_history.id', 'DESC')
            ->findAll();

        return view('admin/order_detail', [
            'order' => $order,
            'customer' => $customer,
            'items' => $items,
            'history' => $history,
        ]);
    }

    public function paymentProof(int $id)
    {
        $order = $this->findOrder($id);
        if (!$order['payment_proof']) {
            throw PageNotFoundException::forPageNotFound('Bukti pembayaran tidak ditemukan.');
        }

        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'payment-proofs'
            . DIRECTORY_SEPARATOR . basename($order['payment_proof']);
        if (!is_file($path)) {
            throw PageNotFoundException::forPageNotFound('Bukti pembayaran tidak ditemukan.');
        }

        return $this->response->download($path, null);
    }

    public function reviewPayment(int $id)
    {
        if (!$this->validate([
            'decision' => 'required|in_list[approve,reject]',
            'note' => 'permit_empty|max_length[2000]',
        ])) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $user = service('autentikasi')->user();
        $note = trim((string) $this->request->getPost('note'));
        $result = (new OrderWorkflow())->reviewPayment(
            $id,
            (int) $user['id'],
            $this->request->getPost('decision') === 'approve',
            $note === '' ? null : $note
        );

        return redirect()->to(site_url('admin/orders/' . $id))
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function cancel(int $id)
    {
        if (!$this->validate(['note' => 'permit_empty|max_length[2000]'])) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $user = service('autentikasi')->user();
        $note = trim((string) $this->request->getPost('note'));

        $result = (new OrderWorkflow())->cancel(
            $id,
            (int) $user['id'],
            $note === '' ? 'Pesanan dibatalkan oleh admin toko.' : 'Pesanan dibatalkan admin toko. ' . $note
        );

        return redirect()->to(site_url('admin/orders/' . $id))
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function warehouseIndex()
    {
        $orders = db_connect()->table('orders')
            ->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id')
            ->whereIn('orders.order_status', ['processing', 'shipped', 'completed'])
            ->where('orders.payment_status', 'verified')
            ->orderBy('orders.updated_at', 'ASC')
            ->get()
            ->getResultArray();

        return view('warehouse/orders', ['orders' => $orders]);
    }

    public function warehouseUpdate(int $id)
    {
        if (!$this->validate([
            'tracking_number' => 'permit_empty|max_length[100]',
            'note' => 'permit_empty|max_length[2000]',
        ])) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $user = service('autentikasi')->user();
        $trackingNumber = trim((string) $this->request->getPost('tracking_number'));
        $note = trim((string) $this->request->getPost('note'));
        $result = (new OrderWorkflow())->updateWarehouseStatus(
            $id,
            (int) $user['id'],
            $trackingNumber,
            $note === '' ? null : $note
        );

        return redirect()->to(site_url('gudang/orders'))
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    private function findOrder(int $id): array
    {
        $order = (new OrderModel())->find($id);
        if (!$order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return $order;
    }
}

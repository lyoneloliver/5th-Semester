<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusHistoryModel;
use App\Models\StoreSettingModel;

class CheckoutController extends BaseController
{
    public function index()
    {
        $user = service('autentikasi')->user();
        $settings = (new StoreSettingModel())->find(1);

        if (!$settings || trim((string) $settings['bank_accounts']) === '') {
            return redirect()->to(site_url('cart'))
                ->with('error', 'Checkout belum dibuka. Admin toko perlu mengisi informasi rekening di Pengaturan Toko.');
        }

        $addresses = (new AddressModel())
            ->where('user_id', $user['id'])
            ->orderBy('is_primary', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        if ($addresses === []) {
            return redirect()->to(site_url('akun/alamat/baru'))
                ->with('error', 'Tambahkan alamat pengiriman terlebih dahulu.');
        }

        $items = $this->cartRows((int) $user['id']);
        if ($items === []) {
            return redirect()->to(site_url('cart'))->with('error', 'Keranjang masih kosong.');
        }

        $summary = $this->summary($items, $settings);
        $hasPriceChanges = false;
        $hasUnavailableProducts = false;

        foreach ($items as $item) {
            $available = $item['name'] !== null
                && $item['product_status'] === 'active'
                && ($item['category_active'] === null || (int) $item['category_active'] === 1)
                && (int) $item['stock'] >= (int) $item['quantity'];
            $hasUnavailableProducts = $hasUnavailableProducts || !$available;
            $hasPriceChanges = $hasPriceChanges || ($available && (float) $item['price_at_add'] !== (float) $item['current_price']);
        }

        if ($hasPriceChanges || $hasUnavailableProducts) {
            return redirect()->to(site_url('cart'))
                ->with('error', 'Periksa perubahan harga dan stok pada keranjang sebelum checkout.');
        }

        return view('frontend/checkout', [
            'items' => $items,
            'addresses' => $addresses,
            'settings' => $settings,
            'summary' => $summary,
        ]);
    }

    public function placeOrder()
    {
        $user = service('autentikasi')->user();

        if (!$this->validate([
            'address_id' => 'required|is_natural_no_zero',
            'customer_note' => 'permit_empty|max_length[5000]',
        ])) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $settings = (new StoreSettingModel())->find(1);
        if (!$settings || trim((string) $settings['bank_accounts']) === '') {
            return redirect()->to(site_url('cart'))
                ->with('error', 'Checkout belum dibuka karena informasi rekening toko belum tersedia.');
        }

        $address = (new AddressModel())
            ->where('user_id', $user['id'])
            ->find((int) $this->request->getPost('address_id'));
        if (!$address) {
            return redirect()->back()->withInput()
                ->with('error', 'Pilih alamat pengiriman yang terdaftar pada akun Anda.');
        }

        $items = $this->cartRows((int) $user['id']);
        if ($items === []) {
            return redirect()->to(site_url('cart'))->with('error', 'Keranjang masih kosong.');
        }

        foreach ($items as $item) {
            $available = $item['name'] !== null
                && $item['product_status'] === 'active'
                && ($item['category_active'] === null || (int) $item['category_active'] === 1);
            if (!$available || (float) $item['price_at_add'] !== (float) $item['current_price']) {
                return redirect()->to(site_url('cart'))
                    ->with('error', 'Ada perubahan harga atau produk yang tidak tersedia. Periksa keranjang sebelum checkout.');
            }
            if ((int) $item['quantity'] > (int) $item['stock']) {
                return redirect()->to(site_url('cart'))
                    ->with('error', 'Stok salah satu produk tidak mencukupi. Sesuaikan jumlah di keranjang.');
            }
        }

        $db->transBegin();

        $productsTable = $db->prefixTable('products');
        $categoriesTable = $db->prefixTable('categories');
        foreach ($items as $item) {
            $lockedProduct = $db->query(
                "SELECT products.name, products.slug, products.price, products.stock, products.status, categories.is_active AS category_active
                FROM {$productsTable} AS products
                LEFT JOIN {$categoriesTable} AS categories ON categories.id = products.category_id
                WHERE products.id = ?
                FOR UPDATE",
                [$item['product_id']]
            )->getRowArray();

            $available = $lockedProduct !== null
                && $lockedProduct['status'] === 'active'
                && ($lockedProduct['category_active'] === null || (int) $lockedProduct['category_active'] === 1);
            if (!$available || (float) $item['price_at_add'] !== (float) $lockedProduct['price']) {
                $db->transRollback();
                return redirect()->to(site_url('cart'))
                    ->with('error', 'Harga atau ketersediaan produk berubah. Periksa kembali keranjang sebelum checkout.');
            }
            if ((int) $item['quantity'] > (int) $lockedProduct['stock']) {
                $db->transRollback();
                return redirect()->to(site_url('cart'))
                    ->with('error', 'Stok salah satu produk tidak mencukupi. Sesuaikan jumlah di keranjang.');
            }
        }

        $summary = $this->summary($items, $settings);
        $orderNumber = 'SE' . date('ymdHis') . strtoupper(bin2hex(random_bytes(3)));
        $orderModel = new OrderModel();
        $orderId = $orderModel->insert([
            'order_number' => $orderNumber,
            'user_id' => $user['id'],
            'address_label' => $address['label'],
            'recipient_name' => $address['recipient_name'],
            'phone' => $address['phone'],
            'address_line' => $address['address_line'],
            'district' => $address['district'],
            'city' => $address['city'],
            'province' => $address['province'],
            'postal_code' => $address['postal_code'],
            'subtotal' => $summary['subtotal'],
            'shipping_fee' => $summary['shipping_fee'],
            'total' => $summary['total'],
            'order_status' => 'awaiting_payment',
            'payment_status' => 'unpaid',
            'customer_note' => $this->nullablePostValue('customer_note'),
            'bank_accounts_snapshot' => $settings['bank_accounts'],
            'payment_instructions_snapshot' => $settings['payment_instructions'],
            'stock_reserved' => 1,
        ]);

        if (!$orderId) {
            $db->transRollback();
            log_message('error', 'Gagal membuat pesanan untuk user {user_id}.', ['user_id' => $user['id']]);
            return redirect()->back()->withInput()
                ->with('error', 'Pesanan gagal dibuat. Silakan coba lagi.');
        }

        $orderItems = new OrderItemModel();
        foreach ($items as $item) {
            $stockUpdated = $db->table('products')
                ->set('stock', 'stock - ' . (int) $item['quantity'], false)
                ->set('updated_at', date('Y-m-d H:i:s'))
                ->where('id', $item['product_id'])
                ->where('stock >=', (int) $item['quantity'])
                ->where('price', $item['price_at_add'])
                ->where('status', 'active')
                ->update();

            if (!$stockUpdated || $db->affectedRows() !== 1) {
                $db->transRollback();
                return redirect()->to(site_url('cart'))
                    ->with('error', 'Harga, status, atau stok produk berubah. Periksa kembali keranjang sebelum checkout.');
            }

            $lineTotal = ((int) round((float) $item['price_at_add'] * 100)) * (int) $item['quantity'];
            if (!$orderItems->insert([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'product_slug' => $item['slug'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price_at_add'],
                'line_total' => $this->decimal($lineTotal),
            ])) {
                $db->transRollback();
                log_message('error', 'Gagal menyimpan detail pesanan {order_id}.', ['order_id' => $orderId]);
                return redirect()->back()
                    ->with('error', 'Detail pesanan gagal disimpan. Silakan coba lagi.');
            }
        }

        $historySaved = (new OrderStatusHistoryModel())->insert([
            'order_id' => $orderId,
            'from_status' => null,
            'to_status' => 'awaiting_payment',
            'actor_id' => $user['id'],
            'note' => 'Pesanan dibuat oleh pelanggan.',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$historySaved || !(new CartItemModel())->where('user_id', $user['id'])->delete()) {
            $db->transRollback();
            log_message('error', 'Gagal menyelesaikan pembuatan pesanan {order_id}.', ['order_id' => $orderId]);
            return redirect()->back()
                ->with('error', 'Pesanan gagal diselesaikan. Silakan coba lagi.');
        }

        $db->transCommit();

        if ($db->transStatus() === false) {
            log_message('error', 'Transaksi database gagal saat membuat pesanan {order_id}.', ['order_id' => $orderId]);
            return redirect()->to(site_url('cart'))
                ->with('error', 'Pesanan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('pesanan/' . $orderId))
            ->with('success', 'Pesanan berhasil dibuat. Silakan transfer ke rekening toko dan unggah bukti pembayaran.');
    }

    private function cartRows(int $userId): array
    {
        return db_connect()->table('cart_items')
            ->select('cart_items.*, products.name, products.slug, products.price AS current_price, products.stock, products.status AS product_status, categories.is_active AS category_active')
            ->join('products', 'products.id = cart_items.product_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('cart_items.user_id', $userId)
            ->orderBy('cart_items.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function summary(array $items, array $settings): array
    {
        $subtotalCents = 0;
        foreach ($items as $item) {
            $subtotalCents += (int) round((float) $item['price_at_add'] * 100) * (int) $item['quantity'];
        }

        $thresholdCents = (int) round((float) $settings['free_shipping_threshold'] * 100);
        $shippingFeeCents = (int) round((float) $settings['shipping_fee'] * 100);
        if ($thresholdCents > 0 && $subtotalCents >= $thresholdCents) {
            $shippingFeeCents = 0;
        }

        return [
            'subtotal' => $this->decimal($subtotalCents),
            'shipping_fee' => $this->decimal($shippingFeeCents),
            'total' => $this->decimal($subtotalCents + $shippingFeeCents),
        ];
    }

    private function decimal(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    private function nullablePostValue(string $field): ?string
    {
        $value = trim((string) $this->request->getPost($field));

        return $value === '' ? null : $value;
    }
}

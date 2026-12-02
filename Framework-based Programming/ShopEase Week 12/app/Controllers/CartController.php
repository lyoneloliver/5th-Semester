<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
    public function index()
    {
        $user = service('autentikasi')->user();
        $items = db_connect()->table('cart_items')
            ->select('cart_items.*, products.name, products.slug, products.price AS current_price, products.stock, products.status AS product_status, products.image, categories.is_active AS category_active')
            ->join('products', 'products.id = cart_items.product_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('cart_items.user_id', $user['id'])
            ->orderBy('cart_items.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $hasPriceChanges = false;
        $hasUnavailableProducts = false;
        $subtotal = 0;

        foreach ($items as &$item) {
            $item['available'] = $item['name'] !== null
                && $item['product_status'] === 'active'
                && ($item['category_active'] === null || (int) $item['category_active'] === 1)
                && (int) $item['stock'] >= (int) $item['quantity'];
            $item['price_changed'] = $item['available']
                && (float) $item['price_at_add'] !== (float) $item['current_price'];

            $hasPriceChanges = $hasPriceChanges || $item['price_changed'];
            $hasUnavailableProducts = $hasUnavailableProducts || !$item['available'];
            $subtotal += (float) $item['price_at_add'] * (int) $item['quantity'];
        }
        unset($item);

        return view('frontend/cart', [
            'items' => $items,
            'hasPriceChanges' => $hasPriceChanges,
            'hasUnavailableProducts' => $hasUnavailableProducts,
            'subtotal' => $subtotal,
        ]);
    }

    public function add(int $productId)
    {
        $user = service('autentikasi')->user();
        $quantity = filter_var($this->request->getPost('quantity'), FILTER_VALIDATE_INT);
        $product = (new ProductModel())
            ->select('products.*')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->groupStart()
                ->where('categories.is_active', 1)
                ->orWhere('products.category_id', null)
            ->groupEnd()
            ->where('products.status', 'active')
            ->find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        if ($quantity === false || $quantity < 1 || $quantity > 99) {
            return redirect()->back()->withInput()
                ->with('error', 'Jumlah harus antara 1 sampai 99.');
        }

        $model = new CartItemModel();
        $existing = $model->where('user_id', $user['id'])
            ->where('product_id', $productId)
            ->first();
        $newQuantity = $quantity + (int) ($existing['quantity'] ?? 0);

        if ($newQuantity > (int) $product['stock']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        if ($existing) {
            $saved = $model->update($existing['id'], ['quantity' => $newQuantity]);
        } else {
            $saved = $model->insert([
                'user_id' => $user['id'],
                'product_id' => $productId,
                'quantity' => $quantity,
                'price_at_add' => $product['price'],
            ]);
        }

        if (!$saved) {
            log_message('error', 'Gagal menambahkan produk {product_id} ke keranjang user {user_id}.', [
                'product_id' => $productId,
                'user_id' => $user['id'],
            ]);

            return redirect()->back()
                ->with('error', 'Produk gagal ditambahkan ke keranjang.');
        }

        return redirect()->to(site_url('cart'))
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(int $id)
    {
        $user = service('autentikasi')->user();
        $quantity = filter_var($this->request->getPost('quantity'), FILTER_VALIDATE_INT);
        $item = (new CartItemModel())
            ->where('user_id', $user['id'])
            ->find($id);

        if (!$item) {
            return redirect()->to(site_url('cart'))->with('error', 'Item keranjang tidak ditemukan.');
        }

        if ($quantity === false || $quantity < 1 || $quantity > 99) {
            return redirect()->back()->withInput()
                ->with('error', 'Jumlah harus antara 1 sampai 99.');
        }

        $product = (new ProductModel())->find($item['product_id']);
        if (!$product || $quantity > (int) $product['stock']) {
            return redirect()->back()
                ->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $saved = (new CartItemModel())->update($id, ['quantity' => $quantity]);
        if (!$saved) {
            return redirect()->back()->with('error', 'Jumlah keranjang gagal diperbarui.');
        }

        return redirect()->to(site_url('cart'))->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove(int $id)
    {
        $user = service('autentikasi')->user();
        $model = new CartItemModel();
        $item = $model->where('user_id', $user['id'])->find($id);

        if (!$item) {
            return redirect()->to(site_url('cart'))->with('error', 'Item keranjang tidak ditemukan.');
        }

        if (!$model->delete($id)) {
            return redirect()->to(site_url('cart'))->with('error', 'Item gagal dihapus dari keranjang.');
        }

        return redirect()->to(site_url('cart'))->with('success', 'Item dihapus dari keranjang.');
    }

    public function acceptPriceChanges()
    {
        $user = service('autentikasi')->user();
        $db = db_connect();
        $items = $db->table('cart_items')
            ->select('cart_items.id, products.price, products.status, categories.is_active')
            ->join('products', 'products.id = cart_items.product_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('cart_items.user_id', $user['id'])
            ->get()
            ->getResultArray();

        $updated = 0;
        $unavailable = false;
        $model = new CartItemModel();
        $db->transBegin();

        foreach ($items as $item) {
            if ($item['price'] === null || $item['status'] !== 'active'
                || ($item['is_active'] !== null && (int) $item['is_active'] !== 1)) {
                $unavailable = true;
                continue;
            }

            if (!$model->update($item['id'], ['price_at_add' => $item['price']])) {
                log_message('error', 'Gagal memperbarui snapshot harga item keranjang {cart_item_id}.', [
                    'cart_item_id' => $item['id'],
                ]);
                $db->transRollback();

                return redirect()->to(site_url('cart'))
                    ->with('error', 'Persetujuan harga gagal disimpan. Silakan coba lagi.');
            }
            $updated++;
        }

        $db->transCommit();
        if ($db->transStatus() === false) {
            log_message('error', 'Transaksi persetujuan harga keranjang gagal untuk user {user_id}.', [
                'user_id' => $user['id'],
            ]);

            return redirect()->to(site_url('cart'))
                ->with('error', 'Persetujuan harga gagal disimpan. Silakan coba lagi.');
        }

        if ($unavailable) {
            return redirect()->to(site_url('cart'))
                ->with('error', 'Harga diperbarui untuk produk aktif. Hapus produk yang sudah tidak tersedia sebelum checkout.');
        }

        return redirect()->to(site_url('cart'))
            ->with('success', $updated > 0
                ? 'Harga terbaru disetujui. Keranjang siap diperiksa kembali.'
                : 'Tidak ada perubahan harga untuk disetujui.');
    }
}

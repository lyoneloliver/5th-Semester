<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

class AdminCatalogController extends BaseController
{
    private array $extraErrors = [];

    public function products()
    {
        $products = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->orderBy('products.id', 'DESC')
            ->findAll();

        return view('admin/products/index', ['products' => $products]);
    }

    public function newProduct()
    {
        return view('admin/products/form', [
            'product' => null,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function createProduct()
    {
        $data = $this->productInput();
        if ($data === null) {
            return redirect()->back()->withInput()->with('errors', $this->productErrors());
        }

        $image = $this->request->getFile('image');
        $imageError = $this->validateImage($image);
        if ($imageError !== null) {
            return redirect()->back()->withInput()->with('errors', ['image' => $imageError]);
        }

        $imageName = $this->storeImage($image);
        if ($imageName !== null) {
            $data['image'] = $imageName;
        }

        $model = new ProductModel();
        $productId = $model->insert($data);

        if (!$productId) {
            $this->removeStoredImage($imageName);
            log_message('error', 'Gagal membuat produk: {errors}', [
                'errors' => json_encode($model->errors()),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Produk gagal disimpan. Periksa kembali datanya.');
        }

        return redirect()->to(site_url('admin/products'))
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct(int $id)
    {
        $product = (new ProductModel())->find($id);
        if ($product === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'product' => $product,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function updateProduct(int $id)
    {
        $model = new ProductModel();
        $product = $model->find($id);
        if ($product === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $data = $this->productInput($id);
        if ($data === null) {
            return redirect()->back()->withInput()->with('errors', $this->productErrors());
        }

        $image = $this->request->getFile('image');
        $imageError = $this->validateImage($image);
        if ($imageError !== null) {
            return redirect()->back()->withInput()->with('errors', ['image' => $imageError]);
        }

        $imageName = $this->storeImage($image);
        if ($imageName !== null) {
            $data['image'] = $imageName;
        }

        if (!$model->update($id, $data)) {
            $this->removeStoredImage($imageName);
            log_message('error', 'Gagal memperbarui produk {id}: {errors}', [
                'id' => $id,
                'errors' => json_encode($model->errors()),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Perubahan produk gagal disimpan.');
        }

        return redirect()->to(site_url('admin/products'))
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function updateProductStatus(int $id)
    {
        $status = $this->request->getPost('status');
        if (!in_array($status, ['active', 'inactive'], true)) {
            return redirect()->back()->with('error', 'Status produk tidak valid.');
        }

        $model = new ProductModel();
        if ($model->find($id) === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        if (!$model->update($id, ['status' => $status])) {
            log_message('error', 'Gagal mengubah status produk {id}: {errors}', [
                'id' => $id,
                'errors' => json_encode($model->errors()),
            ]);

            return redirect()->back()->with('error', 'Status produk gagal diperbarui.');
        }

        return redirect()->back()->with('success', 'Status produk berhasil diperbarui.');
    }

    public function categories()
    {
        return view('admin/categories/index', [
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function newCategory()
    {
        return view('admin/categories/form', ['category' => null]);
    }

    public function createCategory()
    {
        $data = $this->categoryInput();
        if ($data === null) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new CategoryModel();
        if (!$model->insert($data)) {
            log_message('error', 'Gagal membuat kategori: {errors}', [
                'errors' => json_encode($model->errors()),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Kategori gagal disimpan.');
        }

        return redirect()->to(site_url('admin/categories'))
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function editCategory(int $id)
    {
        $category = (new CategoryModel())->find($id);
        if ($category === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', ['category' => $category]);
    }

    public function updateCategory(int $id)
    {
        $model = new CategoryModel();
        if ($model->find($id) === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $data = $this->categoryInput($id);
        if ($data === null) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (!$model->update($id, $data)) {
            log_message('error', 'Gagal memperbarui kategori {id}: {errors}', [
                'id' => $id,
                'errors' => json_encode($model->errors()),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Perubahan kategori gagal disimpan.');
        }

        return redirect()->to(site_url('admin/categories'))
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function updateCategoryStatus(int $id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);
        if ($category === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $isActive = $this->request->getPost('is_active');
        if (!in_array($isActive, ['0', '1'], true)) {
            return redirect()->back()->with('error', 'Status kategori tidak valid.');
        }

        if (!$model->update($id, ['is_active' => (int) $isActive])) {
            log_message('error', 'Gagal mengubah status kategori {id}: {errors}', [
                'id' => $id,
                'errors' => json_encode($model->errors()),
            ]);

            return redirect()->back()->with('error', 'Status kategori gagal diperbarui.');
        }

        return redirect()->back()->with('success', 'Status kategori berhasil diperbarui.');
    }

    private function productInput(?int $ignoreId = null): ?array
    {
        $rules = [
            'name' => 'required|max_length[150]',
            'description' => 'permit_empty|max_length[16000]',
            'category_id' => 'permit_empty|is_natural_no_zero|is_not_unique[categories.id]',
            'price' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[9999999999.99]',
            'stock' => 'required|is_natural|less_than_equal_to[2147483647]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return null;
        }

        $price = $this->request->getPost('price');
        if (!is_string($price) || preg_match('/\A[0-9]{1,10}(?:\.[0-9]{1,2})?\z/', $price) !== 1) {
            $this->extraErrors['price'] = 'Harga harus berupa angka maksimal 10 digit dan 2 angka desimal.';
            return null;
        }

        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            $this->extraErrors['name'] = 'Nama produk wajib diisi.';
            return null;
        }

        return [
            'category_id' => $this->request->getPost('category_id') ?: null,
            'name' => $name,
            'slug' => $this->uniqueSlug($name, 'products', $ignoreId, 180),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price' => $price,
            'stock' => (int) $this->request->getPost('stock'),
            'status' => $this->request->getPost('status'),
            'is_featured' => $this->request->getPost('is_featured') === '1' ? 1 : 0,
        ];
    }

    private function categoryInput(?int $ignoreId = null): ?array
    {
        if (!$this->validate([
            'name' => 'required|max_length[100]',
            'description' => 'permit_empty|max_length[16000]',
        ])) {
            return null;
        }

        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            $this->validator->setError('name', 'Nama kategori wajib diisi.');
            return null;
        }

        return [
            'name' => $name,
            'slug' => $this->uniqueSlug($name, 'categories', $ignoreId, 120),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ];
    }

    private function uniqueSlug(string $name, string $table, ?int $ignoreId, int $maxLength): string
    {
        helper('url');
        $base = url_title($name, '-', true);
        $base = substr($base === '' ? 'item' : $base, 0, $maxLength - 8);
        $slug = $base;
        $suffix = 2;

        while (true) {
            $builder = db_connect()->table($table)->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }

            if ($builder->countAllResults() === 0) {
                return $slug;
            }

            $slug = $base . '-' . $suffix;
            $suffix++;
        }
    }

    private function productErrors(): array
    {
        return array_merge($this->validator->getErrors(), $this->extraErrors);
    }

    private function validateImage(?UploadedFile $image): ?string
    {
        if ($image === null || $image->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (!$image->isValid()) {
            return 'File gambar gagal diunggah.';
        }

        if ($image->getSize() > 2 * 1024 * 1024) {
            return 'Ukuran gambar maksimal 2 MB.';
        }

        if (!in_array($image->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return 'Format gambar harus JPG, PNG, atau WebP.';
        }

        return null;
    }

    private function storeImage(?UploadedFile $image): ?string
    {
        if ($image === null || $image->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$image->getMimeType()];
        $directory = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products';

        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Folder upload produk tidak dapat dibuat.');
        }

        if (!$image->move($directory, $fileName)) {
            throw new RuntimeException('Gambar produk gagal disimpan.');
        }

        return $fileName;
    }

    private function removeStoredImage(?string $fileName): void
    {
        if ($fileName === null) {
            return;
        }

        $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR . $fileName;
        if (is_file($path) && !unlink($path)) {
            log_message('warning', 'Gagal menghapus file upload produk {file}.', ['file' => $fileName]);
        }
    }
}

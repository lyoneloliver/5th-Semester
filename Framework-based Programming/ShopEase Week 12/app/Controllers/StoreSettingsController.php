<?php

namespace App\Controllers;

use App\Models\StoreSettingModel;
use RuntimeException;

class StoreSettingsController extends BaseController
{
    public function index()
    {
        $settings = (new StoreSettingModel())->find(1);

        if ($settings === null) {
            throw new RuntimeException(
                'Pengaturan toko belum tersedia. Jalankan migration terlebih dahulu.'
            );
        }

        return view('admin/settings', ['settings' => $settings]);
    }

    public function save()
    {
        $model = new StoreSettingModel();

        if ($model->find(1) === null) {
            throw new RuntimeException(
                'Pengaturan toko belum tersedia. Jalankan migration terlebih dahulu.'
            );
        }

        $rules = [
            'shipping_fee' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[9999999999.99]',
            'free_shipping_threshold' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[9999999999.99]',
            'bank_accounts' => 'permit_empty|max_length[16000]',
            'payment_instructions' => 'permit_empty|max_length[16000]',
            'store_contact' => 'permit_empty|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $currencyPattern = '/\A[0-9]{1,10}(?:\.[0-9]{1,2})?\z/';
        $currencyFields = [
            'shipping_fee' => 'Ongkos kirim harus berupa angka maksimal 10 digit dan 2 angka desimal.',
            'free_shipping_threshold' => 'Minimum belanja harus berupa angka maksimal 10 digit dan 2 angka desimal.',
        ];
        $errors = [];

        foreach ($currencyFields as $field => $message) {
            $value = $this->request->getPost($field);
            if (!is_string($value) || preg_match($currencyPattern, $value) !== 1) {
                $errors[$field] = $message;
            }
        }

        if ($errors !== []) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $errors);
        }

        $saved = $model->update(1, [
            'shipping_fee' => $this->request->getPost('shipping_fee'),
            'free_shipping_threshold' => $this->request->getPost('free_shipping_threshold'),
            'bank_accounts' => $this->nullablePostValue('bank_accounts'),
            'payment_instructions' => $this->nullablePostValue('payment_instructions'),
            'store_contact' => $this->nullablePostValue('store_contact'),
        ]);

        if (!$saved) {
            log_message('error', 'Gagal menyimpan pengaturan toko: {errors}', [
                'errors' => json_encode($model->errors()),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Pengaturan toko gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/pengaturan'))
            ->with('success', 'Pengaturan toko berhasil disimpan.');
    }

    private function nullablePostValue(string $field): ?string
    {
        $value = trim((string) $this->request->getPost($field));

        return $value === '' ? null : $value;
    }
}

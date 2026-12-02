<?php

namespace App\Controllers;

use App\Models\AddressModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AddressController extends BaseController
{
    public function index()
    {
        $user = service('autentikasi')->user();
        $addresses = (new AddressModel())
            ->where('user_id', $user['id'])
            ->orderBy('is_primary', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('account/addresses', ['addresses' => $addresses]);
    }

    public function new()
    {
        return view('account/address_form', [
            'address' => [],
            'action' => site_url('akun/alamat'),
            'title' => 'Tambah Alamat',
        ]);
    }

    public function create()
    {
        if (!$this->validate($this->rules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $user = service('autentikasi')->user();
        $model = new AddressModel();
        $makePrimary = $this->request->getPost('is_primary') === '1'
            || $model->where('user_id', $user['id'])->countAllResults() === 0;

        $db = db_connect();
        $db->transStart();

        if ($makePrimary) {
            $model->where('user_id', $user['id'])->set(['is_primary' => 0])->update();
        }

        $saved = $model->insert($this->addressData($user['id'], $makePrimary));
        $db->transComplete();

        if (!$saved || !$db->transStatus()) {
            log_message('error', 'Gagal menyimpan alamat pelanggan {user_id}.', [
                'user_id' => $user['id'],
            ]);

            return redirect()->back()->withInput()
                ->with('error', 'Alamat gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('akun/alamat'))
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $address = $this->ownedAddress($id);

        return view('account/address_form', [
            'address' => $address,
            'action' => site_url('akun/alamat/' . $id),
            'title' => 'Ubah Alamat',
        ]);
    }

    public function update(int $id)
    {
        if (!$this->validate($this->rules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $user = service('autentikasi')->user();
        $model = new AddressModel();
        $address = $this->ownedAddress($id);
        $makePrimary = $this->request->getPost('is_primary') === '1';

        $db = db_connect();
        $db->transStart();

        if ($makePrimary) {
            $model->where('user_id', $user['id'])->set(['is_primary' => 0])->update();
        }

        $saved = $model->update($id, $this->addressData(
            $user['id'],
            $makePrimary || (bool) $address['is_primary']
        ));
        $db->transComplete();

        if (!$saved || !$db->transStatus()) {
            log_message('error', 'Gagal mengubah alamat {address_id} milik pelanggan {user_id}.', [
                'address_id' => $id,
                'user_id' => $user['id'],
            ]);

            return redirect()->back()->withInput()
                ->with('error', 'Alamat gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->to(site_url('akun/alamat'))
            ->with('success', 'Alamat berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $user = service('autentikasi')->user();
        $model = new AddressModel();
        $address = $this->ownedAddress($id);

        $db = db_connect();
        $db->transStart();
        $model->delete($id);

        if ($address['is_primary']) {
            $nextAddress = $model->where('user_id', $user['id'])
                ->orderBy('id', 'ASC')
                ->first();

            if ($nextAddress) {
                $model->update($nextAddress['id'], ['is_primary' => 1]);
            }
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            log_message('error', 'Gagal menghapus alamat {address_id} milik pelanggan {user_id}.', [
                'address_id' => $id,
                'user_id' => $user['id'],
            ]);

            return redirect()->back()
                ->with('error', 'Alamat gagal dihapus. Silakan coba lagi.');
        }

        return redirect()->to(site_url('akun/alamat'))
            ->with('success', 'Alamat berhasil dihapus.');
    }

    public function setPrimary(int $id)
    {
        $user = service('autentikasi')->user();
        $this->ownedAddress($id);
        $model = new AddressModel();

        $db = db_connect();
        $db->transStart();
        $model->where('user_id', $user['id'])->set(['is_primary' => 0])->update();
        $model->update($id, ['is_primary' => 1]);
        $db->transComplete();

        if (!$db->transStatus()) {
            log_message('error', 'Gagal menetapkan alamat utama {address_id} untuk pelanggan {user_id}.', [
                'address_id' => $id,
                'user_id' => $user['id'],
            ]);

            return redirect()->back()
                ->with('error', 'Alamat utama gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->to(site_url('akun/alamat'))
            ->with('success', 'Alamat utama berhasil diperbarui.');
    }

    private function ownedAddress(int $id): array
    {
        $user = service('autentikasi')->user();
        $address = (new AddressModel())
            ->where('user_id', $user['id'])
            ->find($id);

        if (!$address) {
            throw PageNotFoundException::forPageNotFound('Alamat tidak ditemukan.');
        }

        return $address;
    }

    private function rules(): array
    {
        return [
            'label' => 'permit_empty|max_length[50]',
            'recipient_name' => 'required|max_length[100]',
            'phone' => 'required|max_length[30]',
            'address_line' => 'required|max_length[5000]',
            'district' => 'required|max_length[100]',
            'city' => 'required|max_length[100]',
            'province' => 'required|max_length[100]',
            'postal_code' => 'required|max_length[10]',
        ];
    }

    private function addressData(int $userId, bool $isPrimary): array
    {
        return [
            'user_id' => $userId,
            'label' => $this->nullablePostValue('label'),
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone' => trim((string) $this->request->getPost('phone')),
            'address_line' => trim((string) $this->request->getPost('address_line')),
            'district' => trim((string) $this->request->getPost('district')),
            'city' => trim((string) $this->request->getPost('city')),
            'province' => trim((string) $this->request->getPost('province')),
            'postal_code' => trim((string) $this->request->getPost('postal_code')),
            'is_primary' => $isPrimary ? 1 : 0,
        ];
    }

    private function nullablePostValue(string $field): ?string
    {
        $value = trim((string) $this->request->getPost($field));

        return $value === '' ? null : $value;
    }
}

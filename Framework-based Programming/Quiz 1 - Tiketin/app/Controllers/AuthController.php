<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;

class AuthController extends BaseController
{
    public function login()
    {
        return $this->render('auth/login', ['title' => 'Masuk']);
    }

    public function register()
    {
        return $this->render('auth/register', ['title' => 'Buat Akun']);
    }

    public function processLogin()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('email', $email)->where('status', 'active')->first();
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak sesuai.');
        }

        session()->regenerate();
        session()->set('user', [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => (new RoleModel())->find($user['role_id'])['role_name'] ?? 'customer',
        ]);

        $role = session()->get('user')['role'];
        return redirect()->to($role === 'admin' ? '/admin/dashboard' : ($role === 'officer' ? '/officer/check-in' : '/customer/dashboard'));
    }

    public function processRegister()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[120]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $customerRole = (new RoleModel())->where('role_name', 'customer')->first();
        (new UserModel())->insert([
            'role_id' => $customerRole['id'],
            'name' => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => $this->request->getPost('password'),
            'status' => 'active',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda berhasil logout.');
    }
}

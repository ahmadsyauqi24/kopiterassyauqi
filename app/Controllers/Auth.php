<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        // Already logged in? Send them straight to their dashboard.
        if (session()->get('logged_in')) {
            return redirect()->to(session()->get('role') === 'owner' ? '/owner/dashboard' : '/admin');
        }

        return view('login_page');
    }

    public function auth_proses()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            if ($user) {
                $this->userModel->update($user['id'], [
                    'login_attempts'     => ($user['login_attempts'] ?? 0) + 1,
                    'last_login_attempt' => date('Y-m-d H:i:s'),
                ]);
            }

            return redirect()->back()->with('msg', '❌ Username atau Password salah!');
        }

        $this->userModel->update($user['id'], [
            'login_attempts' => 0,
            'last_login'     => date('Y-m-d H:i:s'),
        ]);

        session()->set([
            'id'           => $user['id'],
            'logged_in'    => true,
            'username'     => $user['username'],
            'role'         => $user['role'],
            'nama_lengkap' => $user['nama_lengkap'],
        ]);

        return redirect()
            ->to($user['role'] === 'owner' ? '/owner/dashboard' : '/admin')
            ->with('msg', '✅ Login berhasil!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('msg', 'Anda telah logout');
    }
}

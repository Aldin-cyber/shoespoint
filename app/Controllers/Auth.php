<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserPreferenceModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }

        return view('auth/login');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }

        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        $userModel->insert([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'customer'
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function processLogin()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah!');
        }

        session()->regenerate();

        $preferences = (new UserPreferenceModel())->find($user['id']) ?? [];
        session()->set([
            'user_id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'theme' => $preferences['theme'] ?? 'light',
            'language' => $preferences['language'] ?? 'id',
            'logged_in' => true
        ]);

        return $this->redirectByRole();
    }

    private function redirectByRole()
    {
        if (session()->get('role') === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/customer/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')
            ->with('success', 'Kamu berhasil logout.');
    }
}

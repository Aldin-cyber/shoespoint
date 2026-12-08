<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        $users = (new UserModel())
            ->select('id, name, email, role, created_at')
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/users', ['users' => $users]);
    }

    public function updateRole(int $userId)
    {
        $role = (string) $this->request->getPost('role');
        if (!in_array($role, ['admin', 'customer'], true)) {
            return redirect()->back()->with('error', 'Peran akun tidak valid.');
        }

        $model = new UserModel();
        $user = $model->find($userId);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($userId === (int) session()->get('user_id') && $role !== 'admin') {
            return redirect()->back()->with('error', 'Peran akun admin yang sedang digunakan tidak dapat diubah.');
        }

        if ($user['role'] === 'admin' && $role !== 'admin' && $model->where('role', 'admin')->countAllResults() <= 1) {
            return redirect()->back()->with('error', 'Situs harus memiliki setidaknya satu admin.');
        }

        if ($user['role'] !== $role && !$model->update($userId, ['role' => $role])) {
            throw new \RuntimeException('Peran akun tidak dapat diperbarui.');
        }

        return redirect()->back()->with('success', 'Peran akun berhasil diperbarui.');
    }
}

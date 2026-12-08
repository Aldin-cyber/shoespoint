<?php

namespace App\Controllers;

use App\Models\UserPreferenceModel;

class AccountSettings extends BaseController
{
    public function index()
    {
        $preferences = (new UserPreferenceModel())->find(session()->get('user_id'));
        $isAdmin = session()->get('role') === 'admin';

        return view('account/settings', [
            'preferences' => $preferences ?? ['theme' => 'light', 'language' => 'id'],
            'isAdmin' => $isAdmin,
        ]);
    }

    public function save()
    {
        $rules = [
            'theme' => 'required|in_list[light,dark]',
            'language' => 'required|in_list[id,en]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('settings_errors', $this->validator->getErrors());
        }

        $userId = (int) session()->get('user_id');
        $data = [
            'user_id' => $userId,
            'theme' => (string) $this->request->getPost('theme'),
            'language' => (string) $this->request->getPost('language'),
        ];
        $model = new UserPreferenceModel();
        $saved = $model->find($userId)
            ? $model->update($userId, $data)
            : $model->insert($data, false);

        if (!$saved) {
            throw new \RuntimeException('Pengaturan akun tidak dapat disimpan.');
        }

        session()->set([
            'theme' => $data['theme'],
            'language' => $data['language'],
        ]);

        $path = $this->isAdmin() ? '/admin/settings' : '/customer/settings';

        return redirect()->to($path)->with('success', 'Pengaturan berhasil disimpan.');
    }

    private function isAdmin(): bool
    {
        return session()->get('role') === 'admin';
    }
}

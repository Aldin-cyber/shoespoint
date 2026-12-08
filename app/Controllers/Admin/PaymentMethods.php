<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentMethodModel;

class PaymentMethods extends BaseController
{
    public function index()
    {
        return view('admin/payment_methods', [
            'methods' => (new PaymentMethodModel())->getMethods(),
        ]);
    }

    public function create()
    {
        $label = trim((string) $this->request->getPost('label'));
        $type = (string) $this->request->getPost('type');
        $accountNumber = trim((string) $this->request->getPost('account_number'));
        $accountName = trim((string) $this->request->getPost('account_name'));

        if (
            $label === ''
            || strlen($label) > 100
            || !in_array($type, ['bank', 'ewallet'], true)
            || $accountNumber === ''
            || strlen($accountNumber) > 64
            || $accountName === ''
            || strlen($accountName) > 100
        ) {
            return redirect()->back()->with('error', 'Lengkapi nama, jenis, nomor, dan nama pemilik dengan benar.');
        }

        $slug = strtolower($label);
        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '_', $slug), '_');
        $prefix = $type . '_';
        $code = $prefix . substr($slug !== '' ? $slug : 'metode', 0, 48 - strlen($prefix));
        $model = new PaymentMethodModel();
        if ($model->find($code)) {
            return redirect()->back()->with('error', 'Metode dengan nama tersebut sudah ada. Gunakan nama yang berbeda.');
        }

        $model->insert([
            'code' => $code,
            'label' => $label,
            'type' => $type,
            'account_number' => $accountNumber,
            'account_name' => $accountName,
            'enabled' => 1,
            'sort_order' => 100,
        ]);

        return redirect()->to('/admin/payment-methods')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function update(string $code)
    {
        $model = new PaymentMethodModel();
        $method = $model->find($code);
        if (!$method || !in_array($method['type'], ['bank', 'ewallet'], true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $label = trim((string) $this->request->getPost('label'));
        $accountNumber = trim((string) $this->request->getPost('account_number'));
        $accountName = trim((string) $this->request->getPost('account_name'));
        $enabled = $this->request->getPost('enabled') === '1';

        if (
            $label === ''
            || strlen($label) > 100
            || strlen($accountNumber) > 64
            || strlen($accountName) > 100
            || ($enabled && ($accountNumber === '' || $accountName === ''))
        ) {
            return redirect()->back()->with('error', 'Metode aktif harus memiliki nama, nomor pembayaran, dan nama pemilik yang valid.');
        }

        $model->update($code, [
            'label' => $label,
            'account_number' => $accountNumber,
            'account_name' => $accountName,
            'enabled' => $enabled ? 1 : 0,
        ]);

        return redirect()->to('/admin/payment-methods')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }
}

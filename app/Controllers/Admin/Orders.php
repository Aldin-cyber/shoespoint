<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\PaymentProof;
use App\Models\OrderModel;
use App\Models\PaymentMethodModel;

class Orders extends BaseController
{
    public function index()
    {
        $orders = db_connect()->table('orders o')
            ->select('o.*, u.name AS customer_name, u.email')
            ->join('users u', 'u.id = o.user_id')
            ->orderBy('o.id', 'DESC')
            ->get()->getResultArray();

        return view('admin/orders', [
            'orders' => $orders,
            'paymentMethods' => (new PaymentMethodModel())->getMethods(),
        ]);
    }

    public function updateStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        $allowed = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($id);
        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $paymentMethod = (new PaymentMethodModel())->find($order['payment_method']);
        $requiresConfirmation = $paymentMethod !== null
            && in_array($paymentMethod['type'], ['bank', 'ewallet'], true);
        if (
            $requiresConfirmation
            && $order['payment_status'] !== 'confirmed'
            && in_array($status, ['processing', 'shipped', 'completed'], true)
        ) {
            return redirect()->back()->with('error', 'Konfirmasi bukti pembayaran sebelum memproses pesanan.');
        }

        $orderModel->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Status pesanan diperbarui.');
    }

    public function reviewPayment(int $id)
    {
        $decision = (string) $this->request->getPost('decision');
        if (!in_array($decision, ['confirm', 'reject'], true)) {
            return redirect()->back()->with('error', 'Tindakan konfirmasi pembayaran tidak valid.');
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($id);
        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $paymentMethod = (new PaymentMethodModel())->find($order['payment_method']);
        if (
            $order['payment_status'] !== 'awaiting_confirmation'
            || $order['status'] === 'cancelled'
            || $paymentMethod === null
            || !in_array($paymentMethod['type'], ['bank', 'ewallet'], true)
        ) {
            return redirect()->back()->with('error', 'Pesanan ini tidak menunggu konfirmasi pembayaran.');
        }

        $paymentProof = new PaymentProof();
        $proofPath = $paymentProof->resolve((string) ($order['payment_proof'] ?? ''));
        if ($proofPath === null) {
            return redirect()->back()->with('error', 'File bukti pembayaran tidak ditemukan.');
        }

        if ($decision === 'confirm') {
            $orderModel->update($id, [
                'payment_status' => 'confirmed',
                'status' => $order['status'] === 'pending' ? 'processing' : $order['status'],
            ]);
            return redirect()->back()->with('success', 'Pembayaran dikonfirmasi dan pesanan siap diproses.');
        }

        $orderModel->update($id, ['payment_status' => 'rejected']);
        return redirect()->back()->with('success', 'Bukti pembayaran ditolak. Customer dapat mengunggah ulang.');
    }

    public function paymentProof(int $id)
    {
        $order = (new OrderModel())->find($id);
        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $filename = (string) ($order['payment_proof'] ?? '');
        $paymentProof = new PaymentProof();
        $path = $paymentProof->resolve($filename);
        if ($path === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new \RuntimeException('File bukti pembayaran tidak dapat dibaca.');
        }

        return $this->response
            ->setHeader('Content-Type', $paymentProof->mimeType($filename))
            ->setHeader('Content-Disposition', 'inline; filename="bukti-pembayaran.' . pathinfo($filename, PATHINFO_EXTENSION) . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody($contents);
    }
}
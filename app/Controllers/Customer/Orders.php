<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Libraries\PaymentProof;
use App\Models\OrderModel;
use App\Models\PaymentMethodModel;

class Orders extends BaseController
{
    public function index()
    {
        $orders = (new OrderModel())
            ->where('user_id', session()->get('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('customer/orders', ['orders' => $orders]);
    }

    public function show(int $orderId)
    {
        $order = (new OrderModel())
            ->where(['id' => $orderId, 'user_id' => session()->get('user_id')])
            ->first();

        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $items = db_connect()->table('order_items oi')
            ->select('oi.quantity, oi.price, oi.color, oi.size, p.name, p.image')
            ->join('products p', 'p.id = oi.product_id')
            ->where('oi.order_id', $orderId)
            ->get()->getResultArray();

        return view('customer/order_detail', [
            'order' => $order,
            'items' => $items,
            'paymentMethods' => (new PaymentMethodModel())->getMethods(),
        ]);
    }

    public function uploadPaymentProof(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel
            ->where(['id' => $orderId, 'user_id' => session()->get('user_id')])
            ->first();

        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $paymentMethod = (new PaymentMethodModel())->find($order['payment_method']);
        if (
            !in_array($order['payment_status'], ['awaiting_proof', 'rejected'], true)
            || $order['status'] === 'cancelled'
            || $paymentMethod === null
            || !in_array($paymentMethod['type'], ['bank', 'ewallet'], true)
        ) {
            return redirect()->to('/customer/orders/' . $orderId)
                ->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $paymentProof = new PaymentProof();
        $file = $this->request->getFile('payment_proof');
        $validationError = $paymentProof->validationError($file);
        if ($validationError !== null) {
            return redirect()->to('/customer/orders/' . $orderId)->with('error', $validationError);
        }

        $newProof = $paymentProof->store($file);
        $oldProof = (string) ($order['payment_proof'] ?? '');
        if (!$orderModel->update($orderId, [
            'payment_proof' => $newProof,
            'payment_status' => 'awaiting_confirmation',
        ])) {
            $paymentProof->delete($newProof);
            return redirect()->to('/customer/orders/' . $orderId)
                ->with('error', 'Bukti pembayaran gagal diperbarui. Silakan coba lagi.');
        }

        if ($oldProof !== '') {
            $paymentProof->delete($oldProof);
        }

        $successMessage = $order['payment_status'] === 'rejected'
            ? 'Bukti pembayaran dikirim ulang dan menunggu konfirmasi penjual.'
            : 'Bukti pembayaran berhasil diunggah dan menunggu konfirmasi penjual.';
        return redirect()->to('/customer/orders/' . $orderId)->with('success', $successMessage);
    }
}
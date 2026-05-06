<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\TransactionModel;
use App\Libraries\MpesaLib;

class PaymentController extends BaseController
{
    public function checkout()
    {
        if (!session()->get('user_id')) {
            session()->setFlashdata('error', 'Please login to checkout');
            return redirect()->to('auth/login');
        }

        return view('checkout/index', [
            'title' => 'Checkout | KicksCultureKE',
        ]);
    }

    public function process()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('auth/login');
        }

        $orderModel = new OrderModel();

        $cartData = json_decode($this->request->getPost('cart_data'), true);
        if (empty($cartData)) {
            session()->setFlashdata('error', 'Your cart is empty');
            return redirect()->to('cart');
        }

        $phone = '254' . ltrim($this->request->getPost('mpesa_phone'), '0');
        $deliveryCounty = (int) $this->request->getPost('delivery_county');
        $deliveryAddress = $this->request->getPost('delivery_address');

        foreach ($cartData as $item) {
            $orderRef = $orderModel->generateOrderRef();
            $deliveryFee = $this->getDeliveryFee($deliveryCounty);
            $total = $item['price'] + $deliveryFee;

            $orderId = $orderModel->insert([
                'order_ref'        => $orderRef,
                'buyer_id'         => session()->get('user_id'),
                'seller_id'        => 1,
                'product_id'       => $item['id'],
                'size_selected'    => $item['size'] ?? null,
                'price_kes'        => $item['price'],
                'delivery_fee'     => $deliveryFee,
                'total_kes'        => $total,
                'delivery_county'  => $deliveryCounty,
                'delivery_address' => $deliveryAddress,
                'status'           => 'pending_payment',
            ]);

            $this->initiateMpesaPayment($phone, $total, $orderRef, $orderId);
        }

        session()->setFlashdata('success', 'Order placed! Check your phone for M-Pesa payment prompt.');
        return redirect()->to('dashboard');
    }

    private function initiateMpesaPayment(string $phone, float $amount, string $orderRef, int $orderId): void
    {
        try {
            $mpesa = new MpesaLib();
            $mpesa->stkPush($phone, $amount, $orderRef);
        } catch (\Exception $e) {
            log_message('error', 'M-Pesa STK Push failed: ' . $e->getMessage());
        }
    }

    public function mpesaCallback()
    {
        $payload = json_decode(file_get_contents('php://input'), true);
        $transactionModel = new TransactionModel();
        $orderModel = new OrderModel();

        if (!$payload) {
            return $this->response->setStatusCode(400);
        }

        $body = $payload['Body']['stkCallback'] ?? [];
        $resultCode = $body['ResultCode'] ?? -1;
        $metadata = $body['CallbackMetadata']['Item'] ?? [];

        $receipt = '';
        $amount = 0;
        $phone = '';

        foreach ($metadata as $item) {
            switch ($item['Name'] ?? '') {
                case 'MpesaReceiptNumber':
                    $receipt = $item['Value'];
                    break;
                case 'Amount':
                    $amount = $item['Value'];
                    break;
                case 'PhoneNumber':
                    $phone = $item['Value'];
                    break;
            }
        }

        $accountRef = $body['AccountReference'] ?? '';

        $transactionModel->insert([
            'order_id'      => null,
            'mpesa_receipt' => $receipt,
            'phone'         => (string) $phone,
            'amount'        => $amount,
            'type'          => 'payment',
            'status'        => $resultCode === 0 ? 'completed' : 'failed',
        ]);

        if ($resultCode === 0 && $accountRef) {
            $order = $orderModel->where('order_ref', $accountRef)->first();
            if ($order) {
                $orderModel->update($order['id'], [
                    'status'        => 'paid',
                    'mpesa_receipt' => $receipt,
                ]);
                $transactionModel->where('mpesa_receipt', $receipt)->set('order_id', $order['id'])->update();
            }
        }

        return $this->response->setJSON(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    private function getDeliveryFee(int $countyId): float
    {
        $fees = [1 => 0, 2 => 200, 3 => 300, 4 => 350, 5 => 300, 6 => 350, 7 => 200, 8 => 250, 9 => 400, 10 => 450, 11 => 500, 12 => 600];
        return $fees[$countyId] ?? 400;
    }
}

<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\UserModel;

class Checkout extends BaseController
{
    protected $helpers = ['form'];

    public function index()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty.');
        }

        $userModel = new UserModel();
        $user = $userModel->find(session()->get('user_id'));

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('pages/checkout', [
            'title' => 'Checkout',
            'cart'  => $cart,
            'total' => $total,
            'user'  => $user
        ]);
    }

    public function placeOrder()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty.');
        }

        $rules = [
            'payment_method'  => 'required',
            'delivery_method' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please select payment and delivery methods.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $orderModel = new OrderModel();
        $orderId = $orderModel->insert([
            'user_id'         => session()->get('user_id'),
            'total_amount'   => $total,
            'payment_method'  => $this->request->getPost('payment_method'),
            'delivery_method' => $this->request->getPost('delivery_method'),
            'status'          => 'pending',
        ]);

        $orderItemModel = new OrderItemModel();
        foreach ($cart as $item) {
            $orderItemModel->insert([
                'order_id'   => $orderId,
                'product_id' => $item['id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        session()->remove('cart');
        return redirect()->to('/transactions')->with('status', 'success')->with('message', 'Thank you! Your order has been placed.');
    }
}

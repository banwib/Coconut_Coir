<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Cart extends BaseController
{
    protected $helpers = ['form'];

    public function index()
    {
        $cart = session()->get('cart') ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('pages/cart', [
            'title' => 'Shopping Cart',
            'cart'  => $cart,
            'total' => $total
        ]);
    }

    public function add($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $cart = session()->get('cart') ?? [];
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id'       => $product['id'],
                'name'     => $product['name'],
                'price'    => $product['price'],
                'image'    => $product['image'],
                'quantity' => 1
            ];
        }

        session()->set('cart', $cart);
        return redirect()->back()->with('status', 'success')->with('message', 'Product added to cart.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart') ?? [];
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->set('cart', $cart);
        }
        return redirect()->to('/cart')->with('status', 'success')->with('message', 'Product removed from cart.');
    }

    public function update()
    {
        $cart = session()->get('cart') ?? [];
        $quantities = $this->request->getPost('quantities');

        foreach ($quantities as $id => $qty) {
            if (isset($cart[$id])) {
                if ($qty <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]['quantity'] = $qty;
                }
            }
        }

        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('status', 'success')->with('message', 'Cart updated.');
    }
}

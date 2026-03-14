<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\CategoryModel;


class Store extends BaseController
{
    protected $helpers = ['text', 'form'];

    public function index($categorySlug = null)
    {
        $productModel = new ProductModel(); //Create Product model object
        $categoryModel = new CategoryModel(); //Create Category model object

        // Load Storefront Settings
        $settingsFile = WRITEPATH . 'storefront_settings.json';
        $settings = file_exists($settingsFile) ? json_decode(file_get_contents($settingsFile), true) : [
            'hero_title' => 'Sustainable Coconut Coir Solutions',
            'hero_subtitle' => 'Premium eco-friendly products for gardening, construction, and home living.'
        ];

        $keyword = $this->request->getGet('search');
        $sort = $this->request->getGet('sort');
        $category = $this->request->getGet('category') ?? $categorySlug;

        // Use the new flexible method to combine all parameters
        $products = $productModel->getFilteredProducts($category, $sort, $keyword);
        
        if ($category) {
            $data['activeSlug'] = $category;
        }

        $data['products'] = $products; //Pass products to view
        $data['categories'] = $categoryModel->getActive(); //Get active categories for sidebar
        $data['settings'] = $settings;

        return view('pages/home', $data); //Load home view with data
    }

    public function products()
    {
        return $this->index();
    }

    public function transactions()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $orderModel = new \App\Models\OrderModel();
        $orders = $orderModel->getUserOrders(session()->get('user_id'));

        return view('pages/transactions', [
            'title' => 'Transaction History',
            'orders' => $orders
        ]);
    }

    public function view($slug)
    {
        $model = new ProductModel();
        $product = $model->getBySlugWithCategory($slug);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }


        return view('pages/product', ['product' => $product]);
    }
}

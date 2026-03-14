<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\OrderModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $userModel     = new UserModel();
        $orderModel    = new OrderModel();

        $data = [
            'title'         => 'Dashboard',
            'productCount'  => $productModel->countAll(),
            'categoryCount' => $categoryModel->countAll(),
            'userCount'     => $userModel->countAll(),
            'dailySales'    => $orderModel->getSalesSummary('day'),
            'monthlySales'  => $orderModel->getSalesSummary('month'),
            'inactiveItems' => $productModel->where('is_active', 0)->countAllResults(),
        ];

        return view('admin/dashboard/index', $data);
    }

    public function inventoryReport()
    {
        $productModel = new ProductModel();
        
        $data = [
            'title'    => 'Inventory Report',
            'products' => $productModel->select('products.*, categories.name as category_name')
                                       ->join('categories', 'categories.id = products.category_id')
                                       ->findAll(),
        ];

        return view('admin/reports/inventory', $data);
    }
}

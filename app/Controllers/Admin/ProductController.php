<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $perPage   = (int) ($this->request->getGet('per_page') ?: 10);
        $search    = $this->request->getGet('search');
        $categoryId = $this->request->getGet('category');
        $status    = $this->request->getGet('status');
        $sortBy    = $this->request->getGet('sort_by') ?: 'id';
        $sortDir   = $this->request->getGet('sort_dir') === 'desc' ? 'desc' : 'asc';

        $products = $this->productModel->getAdminList($perPage, $search, $categoryId, $status, $sortBy, $sortDir);
        $categories = $this->categoryModel->orderBy('name')->findAll();

        return view('admin/products/index', [
            'title'      => 'Products',
            'products'   => $products,
            'pager'      => $this->productModel->pager,
            'categories' => $categories,
            'search'     => $search,
            'categoryId' => $categoryId,
            'status'     => $status,
            'sortBy'     => $sortBy,
            'sortDir'    => $sortDir,
        ]);
    }

    public function create()
    {
        $categories = $this->categoryModel->where('is_active', 1)->findAll();
        $status = $this->request->getGet('status');
        $message = $this->request->getGet('message') ? urldecode($this->request->getGet('message')) : null;

        return view('admin/products/create', [
            'title'      => 'Add Product',
            'categories' => $categories,
            'status'     => $status,
            'message'    => $message,
        ]);
    }
    // Handle form submission to store new product
    public function store(){
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[products.name]',
            'price' => 'required|numeric|greater_than[0]',
            'description' => 'required|min_length[10]',
            'category_id' => 'required',
            'image' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]',
        ];

         // Run Validation
        if (! $this->validate($rules)) {
            $categories = $this->categoryModel->where('is_active', 1)->findAll();
            return view('admin/products/create', [
                'title'      => 'Add Product',
                'validation' => $this->validator,
                'categories' => $categories,
            ]);
        }

        $img = $this->request->getFile('image');
        $newName = $img->getRandomName();
        $img->move('images/', $newName);

        $slug = url_title($this->request->getPost('name'), '-', true);

        // Prepare data to pass to model
        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'category_id' => $this->request->getPost('category_id'),
            'image' => $newName,
            'is_active' => 1
        ];

        $this->productModel->createProduct($data);

        return redirect()->to('/admin/products')
            ->with('status', 'success')
            ->with('message', 'Product added successfully!');
    }

    // Show edit form
    public function edit($id){
        // get the product to edit
        $product    = $this->productModel->find($id);
        $categories = $this->categoryModel->where('is_active', 1)->findAll();

        $status = $this->request->getGet('status');
        $message = $this->request->getGet('message') ? urldecode($this->request->getGet('message')) : null;

        return view('admin/products/edit', [
            'title'      => 'Edit Product',
            'product'    => $product,
            'categories' => $categories,
            'status'     => $status,
            'message'    => $message,
        ]);
    }

    // Update product
    public function update($id){
        $product = $this->productModel->find($id);
        
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'price' => 'required|numeric|greater_than[0]',
            'description' => 'required|min_length[10]',
            'category_id' => 'required',
            'image' => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]',
        ];

        if (! $this->validate($rules)) {
            $categories = $this->categoryModel->where('is_active', 1)->findAll();
            return view('admin/products/edit', [
                'title'      => 'Edit Product',
                'validation' => $this->validator,
                'product'    => $product,
                'categories' => $categories,
            ]);
        }

        $newName = $product['image'];
        $img = $this->request->getFile('image');
        
        if ($img->isValid() && ! $img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move('images/', $newName);
            
            // Delete old physical file if it exists and isn't a default one
            if ($product['image'] && file_exists('images/' . $product['image'])) {
                // You might want to skip deleting if it's one of your seeded images 
                // but usually in a real app, you delete the old one.
            }
        }

        $slug = url_title($this->request->getPost('name'), '-', true);

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'category_id' => $this->request->getPost('category_id'),
            'image' => $newName,
        ];

        $this->productModel->updateProduct($id, $data);

        return redirect()->to('/admin/products')
            ->with('status', 'success')
            ->with('message', 'Product updated successfully!');
    }

    public function toggle($id)
    {
        if (! $this->productModel->toggleStatus($id)) {
            return redirect()->back()->with('status', 'danger')->with('message', 'Product not found.');
        }
        return redirect()->back()->with('status', 'success')->with('message', 'Product status updated.');
    }
}
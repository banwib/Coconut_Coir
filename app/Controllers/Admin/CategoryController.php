<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $perPage = (int) ($this->request->getGet('per_page') ?: 10);
        $search  = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $sortBy  = $this->request->getGet('sort_by') ?: 'id';
        $sortDir = $this->request->getGet('sort_dir') === 'desc' ? 'desc' : 'asc';

        $categories = $this->categoryModel->getAdminList($perPage, $search, $status, $sortBy, $sortDir);

        return view('admin/categories/index', [
            'title'      => 'Categories',
            'categories' => $categories,
            'pager'      => $this->categoryModel->pager,
            'search'     => $search,
            'status'     => $status,
            'sortBy'     => $sortBy,
            'sortDir'    => $sortDir,
        ]);
    }

    public function create()
    {
        $status = $this->request->getGet('status');
        $message = $this->request->getGet('message');

        return view('admin/categories/create', [
            'title'   => 'Add Category',
            'status'  => $status,
            'message' => $message,
        ]);
    }

    // Handle form submission to store new category
    public function store()
    {
        $rules = [
            'name' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return view('admin/categories/create', [
                'title'      => 'Add Category',
                'validation' => $this->validator,
            ]);
        }

        $slug = url_title($this->request->getPost('name'), '-', true);

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'is_active' => 1,
        ];

        $this->categoryModel->insert($data);

        return redirect()->to('/admin/categories')
            ->with('status', 'success')
            ->with('message', 'Category added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        $status = $this->request->getGet('status');
        $message = $this->request->getGet('message');

        return view('admin/categories/edit', [
            'title'    => 'Edit Category',
            'category' => $category,
            'status'   => $status,
            'message'  => $message,
        ]);
    }

    // Update category
    public function update($id)
    {
        $rules = [
            'name' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            $category = $this->categoryModel->find($id);
            return view('admin/categories/edit', [
                'title'      => 'Edit Category',
                'validation' => $this->validator,
                'category'   => $category,
            ]);
        }

        $slug = url_title($this->request->getPost('name'), '-', true);

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
        ];

        $this->categoryModel->update($id, $data);

        return redirect()->to('/admin/categories')
            ->with('status', 'success')
            ->with('message', 'Category updated successfully!');
    }

    public function toggle($id)
    {
        if (! $this->categoryModel->toggleStatus($id)) {
            return redirect()->back()->with('status', 'danger')->with('message', 'Category not found.');
        }
        return redirect()->back()->with('status', 'success')->with('message', 'Category status updated.');
    }
}

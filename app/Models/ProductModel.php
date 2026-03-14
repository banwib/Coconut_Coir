<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $allowedFields = ['category_id', 'name', 'slug', 'price', 'image', 'description', 'is_active'];

    public function createProduct($data)
    {
        return $this->save($data); 
    }

    
    public function getActiveProducts(){
        return $this->where('is_active', 1)
        ->findAll(); 
    }

    public function updateProduct($id, $data)
    {
        return $this->update($id, $data); 
    }

    public function getFilteredProducts($categorySlug = null, $sort = null, $search = null)
    {
        $builder = $this->select('products.*, categories.name as category_name, categories.slug as category_slug')
                        ->join('categories', 'categories.id = products.category_id')
                        ->where('products.is_active', 1);

        if ($categorySlug) {
            $builder->where('categories.slug', $categorySlug);
        }

        if ($search) {
            $builder->groupStart()
                    ->like('products.name', $search)
                    ->orLike('products.description', $search)
                    ->groupEnd();
        }

        if ($sort === 'price_asc') {
            $builder->orderBy('products.price', 'ASC');
        } elseif ($sort === 'price_desc') {
            $builder->orderBy('products.price', 'DESC');
        } else {
            $builder->orderBy('products.id', 'DESC');
        }

        return $builder->findAll();
    }

    public function getBySlugWithCategory($slug){
        return $this->select('products.*, categories.name as category_name, categories.slug as category_slug') 
        ->join('categories', 'categories.id = products.category_id')
        ->where('products.slug', $slug)
        ->first();
    }

    public function search($keyword)
    {
        return $this->like('name', $keyword)
        ->where('is_active', 1)
        ->findAll();
    }

    public function sortByPrice($order = 'ASC')
    {
        return $this->where('is_active', 1)
        ->orderBy('price', $order)
        ->findAll();
    }

    public function getByCategorySlug($slug)
    {
        return $this->select('products.*, categories.name as category_name, categories.slug as category_slug')
        ->join('categories', 'categories.id = products.category_id')
        ->where('categories.slug', $slug)
        ->where('products.is_active', 1)
        ->findAll();
    }

    public function getAdminList(int $perPage, ?string $search, $categoryId, ?string $status, string $sortBy, string $sortDir)
    {
        $builder = $this->builder();
        $builder->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left');

        if ($search !== null && $search !== '') {
            $builder->groupStart()
                ->like('products.name', $search)
                ->orLike('products.description', $search)
                ->groupEnd();
        }
        if ($categoryId !== null && $categoryId !== '') {
            $builder->where('products.category_id', (int) $categoryId);
        }
        if ($status !== null && $status !== '') {
            $builder->where('products.is_active', (int) $status);
        }

        $allowedSort = ['name', 'price', 'id', 'is_active'];
        if (! in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'id';
        }
        $builder->orderBy('products.' . $sortBy, $sortDir === 'desc' ? 'DESC' : 'ASC');

        return $this->paginate($perPage);
    }

    public function toggleStatus($id)
    {
        $row = $this->find($id);
        if (! $row) {
            return false;
        }
        $newStatus = (int) $row['is_active'] === 1 ? 0 : 1;
        return $this->update($id, ['is_active' => $newStatus]);
    }
}
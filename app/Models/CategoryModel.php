<?php
namespace App\Models;
use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories'; //Tells CI which table this model represents
    protected $allowedFields = ['name', 'slug', 'is_active']; //Tells CI which fields are allowed to be inserted/updated

    public function getActive()
    {
        return $this->where('is_active', 1)->findAll();
    }

    /**
     * Admin: paginated list with search, filter, sort.
     */
    public function getAdminList(int $perPage, ?string $search, ?string $status, string $sortBy, string $sortDir)
    {
        $builder = $this->builder();
        if ($search !== null && $search !== '') {
            $builder->like('name', $search);
        }
        if ($status !== null && $status !== '') {
            $builder->where('is_active', (int) $status);
        }
        $allowedSort = ['id', 'name', 'is_active'];
        if (! in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'id';
        }
        $builder->orderBy($sortBy, $sortDir === 'desc' ? 'DESC' : 'ASC');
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
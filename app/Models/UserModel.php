<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps   = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $allowedFields    = ['name', 'email', 'password', 'address', 'mobile_number', 'role', 'is_active', 'reset_token', 'reset_expires'];

    protected $validationRules = [
        'name'          => 'required|min_length[2]|max_length[100]',
        'email'         => 'required|valid_email',
        'password'      => 'permit_empty|min_length[6]',
        'address'       => 'required|min_length[5]',
        'mobile_number' => 'required|numeric|min_length[10]|max_length[15]',
        'role'          => 'required|in_list[admin,user]',
        'is_active'     => 'permit_empty|in_list[0,1]',
    ];

    public function getByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function getPaginated(int $perPage = 10, ?string $search = null, ?string $role = null, ?string $status = null, string $orderBy = 'id', string $orderDir = 'asc')
    {
        $builder = $this->builder();
        if ($search) {
            $builder->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }
        if ($role !== null && $role !== '') {
            $builder->where('role', $role);
        }
        if ($status !== null && $status !== '') {
            $builder->where('is_active', (int) $status);
        }
        $builder->orderBy($orderBy, $orderDir);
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

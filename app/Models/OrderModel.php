<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps   = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; // Not using updated_at for orders
    protected $allowedFields    = ['user_id', 'total_amount', 'payment_method', 'delivery_method', 'status'];

    public function getWithDetails(int $id)
    {
        return $this->select('orders.*, users.name as user_name, users.address, users.mobile_number')
            ->join('users', 'users.id = orders.user_id')
            ->where('orders.id', $id)
            ->first();
    }

    public function getUserOrders(int $userId)
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function getSalesSummary(string $period = 'day')
    {
        $builder = $this->builder();
        $builder->selectSum('total_amount', 'total');
        $builder->where('status', 'completed');
        
        if ($period === 'day') {
            $builder->where('DATE(created_at)', date('Y-m-d'));
        } elseif ($period === 'month') {
            $builder->where('MONTH(created_at)', date('m'));
            $builder->where('YEAR(created_at)', date('Y'));
        }

        $result = $builder->get()->getRow();
        return $result ? ($result->total ?? 0) : 0;
    }
}

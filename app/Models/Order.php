<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'customer_name', 'customer_email', 'customer_phone',
        'customer_address', 'total_price', 'status'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning text-dark">Chờ xử lý</span>',
            'processing' => '<span class="badge bg-info">Đang xử lý</span>',
            'completed' => '<span class="badge bg-success">Hoàn thành</span>',
            default => '<span class="badge bg-secondary">Không xác định</span>',
        };
    }
}

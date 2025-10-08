<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'shipping_address',
    ];

    /**
     * Mendefinisikan status pesanan sebagai array untuk referensi
     */
    public const STATUSES = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    /**
     * Get the user that placed the order.
     */
    public function user(): BelongsTo
    {
        // Relasi Many-to-One: Setiap Order dimiliki oleh satu User
        // Menggunakan Model User default Laravel
        return $this->belongsTo(\App\Models\User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

}

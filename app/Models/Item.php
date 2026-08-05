<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'quantity',
        'low_stock_threshold',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Send low-stock notifications to teachers/admins
     * using the custom Notification model directly.
     */
    public function notifyLowStock()
    {
        if ($this->quantity <= $this->low_stock_threshold) {
            // Avoid duplicate unread notifications for the same item
            $existing = \App\Models\Notification::where('type', 'low_stock')
                ->where('link', "/items/{$this->id}")
                ->where('is_read', false)
                ->exists();

            if (!$existing) {
                $users = \App\Models\User::whereIn('role', ['teacher', 'admin', 'super_admin'])->get();

                foreach ($users as $user) {
                    \App\Models\Notification::create([
                        'user_id'   => $user->id,
                        'sender_id' => null,
                        'type'      => 'low_stock',
                        'title'     => 'Low Stock Alert',
                        'message'   => "Item '{$this->name}' has low stock: {$this->quantity} remaining (threshold: {$this->low_stock_threshold}).",
                        'link'      => "/items/{$this->id}",
                        'is_read'   => false,
                    ]);
                }
            }
        }
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'category_id',
        'description',
        'quantity',
        'low_stock_threshold',
        'status',
    ];

    // Define the relationship to Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Also define the relationship to Transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function notifyLowStock()
{
    if ($this->quantity <= $this->low_stock_threshold) {
        // Check if there's already an unread notification for this item
        $existing = \App\Models\Notification::where('data->item_id', $this->id)
            ->where('type', 'low_stock')
            ->whereNull('read_at')
            ->exists();
        if (!$existing) {
            $users = \App\Models\User::whereIn('role', ['teacher', 'admin', 'super_admin'])->get();
            foreach ($users as $user) {
                $user->notify(new \App\Notifications\LowStockNotification($this));
            }
        }
    }
}
}
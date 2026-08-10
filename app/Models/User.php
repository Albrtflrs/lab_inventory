<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    const ROLES = [
        'student' => 'student',
        'teacher' => 'teacher',
        'admin' => 'admin',
        'super_admin' => 'super_admin',
    ];

    const ROLE_LABELS = [
        'student' => 'Student',
        'teacher' => 'Teacher',
        'admin' => 'Admin',
        'super_admin' => 'Super Admin',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'paid',
        'paid_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'paid' => 'boolean',
            'paid_at' => 'datetime',
        ];
    }

    // ─── Role Helpers ──────────────────────────────────────────────────

    public function isAdmin()
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    // ─── Payment Helpers ─────────────────────────────────────────────

    public function isPaid(): bool
    {
        return (bool) $this->paid;
    }

    public function markAsPaid(): void
    {
        $this->update([
            'paid' => true,
            'paid_at' => now(),
        ]);
    }

    public function markAsUnpaid(): void
    {
        $this->update([
            'paid' => false,
            'paid_at' => null,
        ]);
    }

    // ─── Relationships ────────────────────────────────────────────────

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
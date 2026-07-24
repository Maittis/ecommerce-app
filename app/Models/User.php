<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'role',
        'is_active',
        'billing_address',
        'shipping_address',
        'city',
        'state',
        'postal_code',
        'country',
        'date_of_birth',
        'gender',
        'bio',
        'preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'date_of_birth' => 'date',
        'preferences' => 'array',
    ];

    // Relationships
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'created_by');
    }

    public function wishlistProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAdmins($query)
    {
        return $query->whereIn('role', ['admin', 'manager']);
    }

    public function scopeCustomers($query)
    {
        return $query->where('role', 'customer');
    }

    // Accessors & Mutators
    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->name);
        $initials = '';

        foreach ($parts as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials;
    }

    public function getIsAdminAttribute(): bool
    {
        return in_array($this->role, ['admin', 'manager']);
    }

    public function getTotalSpentAttribute(): float
    {
        return $this->orders()
                   ->whereIn('status', ['completed', 'processing', 'shipped'])
                   ->sum('total');
    }

    public function getOrderCountAttribute(): int
    {
        return $this->orders()->count();
    }

    public function getLastOrderAttribute()
    {
        return $this->orders()->latest()->first();
    }

    public function getWishlistCountAttribute(): int
    {
        return $this->wishlists()->count();
    }

    // Helper methods
    public function hasRole($role): bool
    {
        return $this->role === $role;
    }

    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    public function canManageProducts(): bool
    {
        return $this->is_admin || $this->role === 'manager';
    }

    public function canManageOrders(): bool
    {
        return $this->is_admin || $this->role === 'manager';
    }

    public function canManageUsers(): bool
    {
        return $this->role === 'admin';
    }

    public function addToWishlist($productId): void
    {
        if (!$this->wishlistProducts()->where('product_id', $productId)->exists()) {
            $this->wishlists()->create(['product_id' => $productId]);
        }
    }

    public function removeFromWishlist($productId): void
    {
        $this->wishlists()->where('product_id', $productId)->delete();
    }

    public function isInWishlist($productId): bool
    {
        return $this->wishlists()->where('product_id', $productId)->exists();
    }

    public function getRecentOrders($limit = 5)
    {
        return $this->orders()->latest()->limit($limit)->get();
    }

    public function getBillingAddress(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->billing_address,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'country' => $this->country,
        ];
    }

    public function getShippingAddress(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->shipping_address ?: $this->billing_address,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'country' => $this->country,
        ];
    }
}

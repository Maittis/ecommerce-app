<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'sku',
        'price',
        'compare_price',
        'stock_quantity',
        'manage_stock',
        'stock_status',
        'images',
        'featured_image',
        'gallery',
        'attributes',
        'variations',
        'is_featured',
        'is_virtual',
        'is_downloadable',
        'weight',
        'length',
        'width',
        'height',
        'shipping_class',
        'menu_order',
        'status',
        'published_at',
        'category_id',
        'created_by',
    ];

    protected $casts = [
        'images' => 'array',
        'gallery' => 'array',
        'attributes' => 'array',
        'variations' => 'array',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_virtual' => 'boolean',
        'is_downloadable' => 'boolean',
        'manage_stock' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sku)) {
                $product->sku = 'PRD-' . time() . rand(100, 999);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name') && empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function usersWhoWishlisted(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_status', 'instock');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Accessors & Mutators
    public function getIsOnSaleAttribute(): bool
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    public function getDiscountPercentageAttribute(): ?float
    {
        if (!$this->is_on_sale) {
            return null;
        }

        return round((($this->compare_price - $this->price) / $this->compare_price) * 100, 1);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'ZMW ' . number_format($this->price, 2);
    }

    public function getFormattedComparePriceAttribute(): ?string
    {
        return $this->compare_price ? 'ZMW ' . number_format($this->compare_price, 2) : null;
    }

    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->where('is_approved', true)->avg('rating') ?? 0;
    }

    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->where('is_approved', true)->count();
    }

    // Helper methods
    public function isInWishlist($userId): bool
    {
        return $this->wishlists()->where('user_id', $userId)->exists();
    }

    public function addToWishlist($userId): void
    {
        if (!$this->isInWishlist($userId)) {
            $this->wishlists()->create(['user_id' => $userId]);
        }
    }

    public function removeFromWishlist($userId): void
    {
        $this->wishlists()->where('user_id', $userId)->delete();
    }

    public function decreaseStock($quantity): bool
    {
        if (!$this->manage_stock) {
            return true;
        }

        if ($this->stock_quantity < $quantity) {
            return false;
        }

        $this->decrement('stock_quantity', $quantity);

        if ($this->stock_quantity <= 0) {
            $this->update(['stock_status' => 'outofstock']);
        }

        return true;
    }

    public function increaseStock($quantity): void
    {
        $this->increment('stock_quantity', $quantity);

        if ($this->stock_quantity > 0) {
            $this->update(['stock_status' => 'instock']);
        }
    }
}

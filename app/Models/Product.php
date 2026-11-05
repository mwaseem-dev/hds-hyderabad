<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'in_stock',
        'is_active',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'in_stock' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * The category this product belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope a query to only include active products whose category is also active.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('products.is_active', true)
            ->whereHas('category', function (Builder $categoryQuery) {
                $categoryQuery->where('is_active', true);
            });
    }

    /**
     * Scope a query to only include in-stock products.
     */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('in_stock', true);
    }

    /**
     * Human-friendly formatted price in PKR or "Price on request".
     */
    public function formattedPrice(): string
    {
        if ($this->price === null) {
            return 'Price on request';
        }

        return 'Rs. '.number_format((float) $this->price, 2);
    }

    /**
     * Generate the wa.me prefilled WhatsApp URL for this product.
     * Format: "Hello, I want to order: {product name} ({price}). Please confirm availability and delivery charge."
     */
    public function whatsAppUrl(): string
    {
        $rawNumber = (string) config('hds.whatsapp', '923001234567');
        $cleanNumber = preg_replace('/\D+/', '', $rawNumber);

        $priceDisplay = $this->formattedPrice();
        $message = "Hello, I want to order: {$this->name} ({$priceDisplay}). Please confirm availability and delivery charge.";

        return 'https://wa.me/'.$cleanNumber.'?text='.rawurlencode($message);
    }

    /**
     * Get public image URL or null if none uploaded.
     */
    public function imageUrl(): ?string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        return null;
    }

    /**
     * Generate a unique slug from a given name.
     * Falls back to a random identifier if Str::slug returns an empty string.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);

        if (empty($baseSlug)) {
            $baseSlug = 'item-'.Str::lower(Str::random(6));
        }

        $slug = $baseSlug;
        $counter = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

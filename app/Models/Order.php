<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'pickup_shop',
        'items',
        'address',
        'status',
        'delivery_charge',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'delivery_charge' => 'decimal:2',
        ];
    }

    /**
     * Get the formatted readable reference code (e.g. HDS-000123).
     */
    public function getReferenceAttribute(): string
    {
        return sprintf('HDS-%06d', $this->id);
    }

    /**
     * Scope to search orders by customer name, phone, or pickup shop.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! empty($term)) {
            $query->where(function (Builder $q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('pickup_shop', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    /**
     * Scope to filter orders by creation date range.
     */
    public function scopeDateRange(Builder $query, ?string $from, ?string $to): Builder
    {
        if (! empty($from)) {
            $query->whereDate('created_at', '>=', $from);
        }

        if (! empty($to)) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }

    /**
     * Scope to filter orders by status if provided.
     */
    public function scopeFilterByStatus(Builder $query, ?string $status): Builder
    {
        if (! empty($status)) {
            $query->where('status', $status);
        }

        return $query;
    }

    /**
     * Formatted delivery charge for display.
     */
    public function formattedDeliveryCharge(): string
    {
        if ($this->delivery_charge === null) {
            return 'Not set yet';
        }

        return 'Rs. '.number_format((float) $this->delivery_charge, 2);
    }

    /**
     * Generate the wa.me prefilled WhatsApp URL for this order.
     */
    public function whatsAppUrl(): string
    {
        $rawNumber = (string) setting('whatsapp', config('hds.whatsapp', '923001234567'));
        $cleanNumber = preg_replace('/\D+/', '', $rawNumber);

        $message = "Assalam-o-Alaikum HDS Hyderabad,\n\n".
            "I have placed an order on your website:\n".
            "• Order Reference: #{$this->reference}\n".
            "• Name: {$this->name}\n".
            "• Phone: {$this->phone}\n".
            "• Pickup From: {$this->pickup_shop}\n".
            "• Items: {$this->items}\n".
            "• Delivery Address: {$this->address}\n\n".
            'Please confirm and assign a rider. Thank you!';

        return 'https://wa.me/'.$cleanNumber.'?text='.rawurlencode($message);
    }
}

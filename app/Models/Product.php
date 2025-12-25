<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'image',
        'title',
        'description',
        'price',
        'stock',
    ];

    /**
     * Get the transaction items for the product.
     */
    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Get the image URL for the product.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return '';
        }
        
        // Check if file exists
        $filePath = storage_path('app/public/products/' . $this->image);
        if (!file_exists($filePath)) {
            // Return empty string if file doesn't exist (will trigger onerror handler)
            return '';
        }
        
        // Use url() helper for more reliable URL generation
        // This works better with XAMPP and different server configurations
        return url('/images/products/' . $this->image);
    }
    
    /**
     * Check if image file exists.
     */
    public function imageExists(): bool
    {
        if (empty($this->image)) {
            return false;
        }
        
        $filePath = storage_path('app/public/products/' . $this->image);
        return file_exists($filePath);
    }
}
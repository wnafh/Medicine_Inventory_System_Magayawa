<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Medicine extends Model
{
    use HasFactory;

    const CATEGORIES = [
        'Antibiotic',
        'Analgesic',
        'Antihistamine',
        'Vitamin',
        'Antidepressant',
        'Antiviral',
        'Other'
    ];

    const STATUSES = [
        'Available',
        'Low Stock',
        'Out of Stock',
        'Expired',
        'Discontinued'
    ];

    const EXPIRATION_STATUSES = [
        'Valid',
        'Expiring Soon',
        'Expired'
    ];

    protected $fillable = [
        'medicine_name',
        'generic_name',
        'category',
        'quantity',
        'expiration_date',
        'price',
        'status'
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'price' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::saving(function ($medicine) {
            // Check if expired first
            if ($medicine->expiration_date < Carbon::today()) {
                $medicine->status = 'Expired';
            } 
            // Then check quantity status
            elseif ($medicine->quantity <= 0) {
                $medicine->status = 'Out of Stock';
            } 
            elseif ($medicine->quantity <= 10) {
                $medicine->status = 'Low Stock';
            } 
            else {
                $medicine->status = 'Available';
            }
        });
    }

    public function getExpirationStatusAttribute()
    {
        $today = Carbon::today();
        $expirationDate = Carbon::parse($this->expiration_date);
        
        if ($expirationDate < $today) {
            return 'Expired';
        } 
        
        $daysUntilExpiration = $today->diffInDays($expirationDate);
        if ($daysUntilExpiration <= 30) {
            return 'Expiring Soon';
        }
        
        return 'Valid';
    }

    public function scopeOfCategory($query, $category)
    {
        if ($category && $category !== 'all') {
            return $query->where('category', $category);
        }
        return $query;
    }

    public function scopeOfExpirationStatus($query, $status)
    {
        if (!$status || $status === 'all') {
            return $query;
        }

        $today = Carbon::today();
        
        switch ($status) {
            case 'Expired':
                return $query->where('expiration_date', '<', $today);
            case 'Expiring Soon':
                return $query->whereBetween('expiration_date', [$today, $today->copy()->addDays(30)]);
            case 'Valid':
                return $query->where('expiration_date', '>', $today->copy()->addDays(30));
            default:
                return $query;
        }
    }

    public function scopeLowStock($query)
    {
        return $query->where('quantity', '<=', 10)->where('quantity', '>', 0);
    }

    public function scopeExpired($query)
    {
        return $query->where('expiration_date', '<', Carbon::today());
    }

    public function scopeAvailable($query)
    {
        return $query->where('quantity', '>', 0)
                     ->where('expiration_date', '>', Carbon::today());
    }
}
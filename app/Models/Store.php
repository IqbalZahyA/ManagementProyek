<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = ['name', 'country', 'url', 'logo', 'rating', 'description'];

    public function cards()
    {
        return $this->belongsToMany(Card::class)->withPivot('price', 'stock_status')->withTimestamps();
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset(str_starts_with($this->logo, 'images/') ? $this->logo : 'storage/'.$this->logo) : null;
    }

    public function formatPrice(int $price): string
    {
        return $this->country === 'Japan'
            ? number_format($price).' Yen'
            : 'Rp '.number_format($price, 0, ',', '.');
    }
}

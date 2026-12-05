<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = ['game_id', 'code', 'name', 'description', 'rarity', 'image', 'price_yen', 'price_idr', 'views'];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function stores()
    {
        return $this->belongsToMany(Store::class)->withPivot('price', 'stock_status')->withTimestamps();
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset(str_starts_with($this->image, 'images/') ? $this->image : 'storage/'.$this->image) : null;
    }

    public function getLowestPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price_idr, 0, ',', '.');
    }
}

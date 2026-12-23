<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'product_model_id',
    'product_code',
    'name',
    'color',    
    'front_image_path',
    'back_image_path',
    'print_area_mode',
    'print_areas',
    'is_active',
])]
class PainterProduct extends Model
{
    protected function casts(): array
    {
        return [            
            'print_areas' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PainterProduct $painterProduct) {
            $painterProduct->public_id ??= (string) Str::ulid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function productModel(): BelongsTo
    {
        return $this->belongsTo(ProductModel::class);
    }
}
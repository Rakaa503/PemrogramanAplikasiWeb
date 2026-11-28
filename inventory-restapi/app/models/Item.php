<?php

declare(strict_types=1);

final class Item extends Model
{
    protected string $table = 'items';

    protected array $fillable = [
        'category_id',
        'code',
        'name',
        'description',
        'stock',
        'minimum_stock',
        'unit',
        'price',
    ];
}
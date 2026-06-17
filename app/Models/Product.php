<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Waad\Truffle\Enums\DataType;
use Waad\Truffle\Truffle;

#[Fillable(['name', 'price', 'category'])]
class Product extends Model
{
    use Truffle;

    protected $truffleCache = true;
    protected $truffleCacheTtl = 3600;

    protected $truffleFile = __DIR__ . '/../../storage/app/private/data/products.csv';

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'float',
    ];

    protected $schema = [
        'id'       => DataType::Id,
        'name'     => DataType::String,
        'price'    => DataType::Decimal,
        'category' => DataType::String,
    ];
}

<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class Product extends Model {
    protected $fillable = ['sku','name','description','unit','sale_price','purchase_price','tax_rate','stock_quantity','is_active','is_published'];
    protected function casts(): array { return ['sale_price'=>'decimal:2','purchase_price'=>'decimal:2','tax_rate'=>'decimal:2','stock_quantity'=>'decimal:3','is_active'=>'boolean','is_published'=>'boolean']; }
}

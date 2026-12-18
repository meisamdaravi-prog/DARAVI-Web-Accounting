<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class InvoiceItem extends Model {
    protected $fillable = ['invoice_id','product_id','description','quantity','unit_price','discount','tax_rate','line_total'];
    protected function casts(): array { return ['quantity'=>'decimal:3','unit_price'=>'decimal:2','discount'=>'decimal:2','tax_rate'=>'decimal:2','line_total'=>'decimal:2']; }
}

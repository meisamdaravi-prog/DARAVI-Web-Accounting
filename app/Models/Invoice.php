<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class Invoice extends Model {
    protected $fillable = ['number','type','party_id','status','subtotal','discount_total','tax_total','grand_total','paid_total','notes','issued_at','created_by'];
    protected function casts(): array { return ['subtotal'=>'decimal:2','discount_total'=>'decimal:2','tax_total'=>'decimal:2','grand_total'=>'decimal:2','paid_total'=>'decimal:2','issued_at'=>'datetime']; }
    public function items(){ return $this->hasMany(InvoiceItem::class); }
    public function party(){ return $this->belongsTo(Party::class); }
}

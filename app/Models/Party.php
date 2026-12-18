<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class Party extends Model {
    protected $fillable = ['type','name','national_id','phone','email','address','credit_limit','is_active'];
    protected function casts(): array { return ['credit_limit'=>'decimal:2','is_active'=>'boolean']; }
}

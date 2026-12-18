<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class JournalEntry extends Model {
    protected $fillable = ['number','date','description','source_type','source_id','status','created_by'];
    protected function casts(): array { return ['date'=>'date']; }
    public function lines(){ return $this->hasMany(JournalLine::class); }
}

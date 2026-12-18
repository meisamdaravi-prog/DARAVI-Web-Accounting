<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class JournalLine extends Model {
    protected $fillable = ['journal_entry_id','account_id','party_id','description','debit','credit'];
    protected function casts(): array { return ['debit'=>'decimal:2','credit'=>'decimal:2']; }
}

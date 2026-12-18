<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use App\\Models\\JournalEntry;
use App\\Models\\JournalLine;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Validation\\ValidationException;
class JournalController extends Controller {
    public function index() { return JournalEntry::with('lines')->latest()->paginate(20); }
    public function store(Request $r) {
        $d=$r->validate(['date'=>'required|date','description'=>'required|string|max:500','lines'=>'required|array|min:2','lines.*.account_id'=>'required|exists:accounts,id','lines.*.debit'=>'nullable|numeric|min:0','lines.*.credit'=>'nullable|numeric|min:0','lines.*.description'=>'nullable|string']);
        $debit=collect($d['lines'])->sum(fn($x)=>(float)($x['debit']??0)); $credit=collect($d['lines'])->sum(fn($x)=>(float)($x['credit']??0));
        if(abs($debit-$credit)>0.01 || $debit<=0) throw ValidationException::withMessages(['lines'=>'سند تراز نیست؛ جمع بدهکار و بستانکار باید برابر و بزرگ‌تر از صفر باشد.']);
        return DB::transaction(function() use($d,$r,$debit) {
            $entry=JournalEntry::create(['number'=>'JE-'.now()->format('YmdHis').'-'.random_int(10,99),'date'=>$d['date'],'description'=>$d['description'],'status'=>'posted','created_by'=>$r->user()->id]);
            foreach($d['lines'] as $line) JournalLine::create(['journal_entry_id'=>$entry->id,'account_id'=>$line['account_id'],'description'=>$line['description']??null,'debit'=>$line['debit']??0,'credit'=>$line['credit']??0]);
            return response()->json($entry->load('lines'),201);
        });
    }
}

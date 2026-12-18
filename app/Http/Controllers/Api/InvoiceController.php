<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use App\\Models\\Invoice;
use App\\Models\\InvoiceItem;
use App\\Models\\Product;
use App\\Models\\AuditLog;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Validation\\ValidationException;
class InvoiceController extends Controller {
    public function index(Request $r) { return Invoice::with('party:id,name')->latest()->paginate(20); }
    public function store(Request $r) {
        $d=$r->validate([
            'type'=>'required|in:sale,purchase,online_sale',
            'party_id'=>'nullable|exists:parties,id',
            'notes'=>'nullable|string',
            'items'=>'required|array|min:1',
            'items.*.product_id'=>'required|exists:products,id',
            'items.*.quantity'=>'required|numeric|gt:0',
            'items.*.unit_price'=>'required|numeric|min:0',
            'items.*.discount'=>'nullable|numeric|min:0',
        ]);
        return DB::transaction(function() use ($d,$r) {
            $subtotal=0; $discount=0; $tax=0; $rows=[];
            foreach($d['items'] as $line) {
                $p=Product::lockForUpdate()->findOrFail($line['product_id']);
                $gross=(float)$line['quantity']*(float)$line['unit_price'];
                $disc=(float)($line['discount']??0);
                if($disc>$gross) throw ValidationException::withMessages(['items'=>'تخفیف از مبلغ ردیف بیشتر است']);
                $taxAmount=($gross-$disc)*(float)$p->tax_rate/100;
                $total=$gross-$disc+$taxAmount;
                $subtotal+=$gross; $discount+=$disc; $tax+=$taxAmount;
                $rows[]=[$p,$line,$disc,$total];
            }
            $invoice=Invoice::create([
                'number'=>'DRAFT-'.now()->format('YmdHis').'-'.random_int(100,999),
                'type'=>$d['type'],'party_id'=>$d['party_id']??null,'status'=>'posted',
                'subtotal'=>$subtotal,'discount_total'=>$discount,'tax_total'=>$tax,
                'grand_total'=>$subtotal-$discount+$tax,'paid_total'=>0,'notes'=>$d['notes']??null,
                'issued_at'=>now(),'created_by'=>$r->user()->id
            ]);
            foreach($rows as [$p,$line,$disc,$total]) {
                InvoiceItem::create(['invoice_id'=>$invoice->id,'product_id'=>$p->id,'description'=>$p->name,'quantity'=>$line['quantity'],'unit_price'=>$line['unit_price'],'discount'=>$disc,'tax_rate'=>$p->tax_rate,'line_total'=>$total]);
                if($d['type']==='sale' || $d['type']==='online_sale') {
                    if((float)$p->stock_quantity < (float)$line['quantity']) throw ValidationException::withMessages(['items'=>"موجودی کافی نیست: {$p->name}"]);
                    $p->decrement('stock_quantity',$line['quantity']);
                } elseif($d['type']==='purchase') { $p->increment('stock_quantity',$line['quantity']); }
            }
            AuditLog::create(['user_id'=>$r->user()->id,'action'=>'invoice.posted','entity_type'=>'invoice','entity_id'=>$invoice->id,'after_data'=>$invoice->toArray(),'ip_address'=>$r->ip(),'created_at'=>now()]);
            return response()->json($invoice->load('items','party'),201);
        });
    }
    public function show(Invoice $invoice) { return $invoice->load('items','party'); }
}

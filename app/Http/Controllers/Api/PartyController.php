<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use App\\Models\\Party;
use Illuminate\\Http\\Request;
class PartyController extends Controller {
    public function index(Request $r) { return Party::query()->when($r->q,fn($q,$v)=>$q->where('name','ilike',"%$v%"))->latest()->paginate(20); }
    public function store(Request $r) { $d=$r->validate(['type'=>'required|in:customer,supplier,both','name'=>'required|string|max:180','national_id'=>'nullable|string|max:32','phone'=>'nullable|string|max:40','email'=>'nullable|email','address'=>'nullable|string','credit_limit'=>'nullable|numeric|min:0']); $d['is_active']=true; return response()->json(Party::create($d),201); }
    public function show(Party $party) { return $party; }
    public function update(Request $r, Party $party) { $d=$r->validate(['type'=>'sometimes|in:customer,supplier,both','name'=>'sometimes|string|max:180','phone'=>'nullable|string|max:40','email'=>'nullable|email','address'=>'nullable|string','credit_limit'=>'nullable|numeric|min:0','is_active'=>'sometimes|boolean']); $party->update($d); return $party; }
}

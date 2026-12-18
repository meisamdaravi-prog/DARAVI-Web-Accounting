<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use App\\Models\\Product;
use Illuminate\\Http\\Request;
class ProductController extends Controller {
    public function index(Request $r) { return Product::query()->when($r->q,fn($q,$v)=>$q->where('name','ilike',"%$v%")->orWhere('sku','ilike',"%$v%"))->latest()->paginate(20); }
    public function store(Request $r) { $d=$r->validate(['sku'=>'required|string|max:80|unique:products,sku','name'=>'required|string|max:180','description'=>'nullable|string','unit'=>'required|string|max:30','sale_price'=>'required|numeric|min:0','purchase_price'=>'nullable|numeric|min:0','tax_rate'=>'nullable|numeric|min:0|max:100','stock_quantity'=>'nullable|numeric']); $d['is_active']=true; return response()->json(Product::create($d),201); }
    public function update(Request $r, Product $product) { $d=$r->validate(['name'=>'sometimes|string|max:180','description'=>'nullable|string','sale_price'=>'sometimes|numeric|min:0','purchase_price'=>'nullable|numeric|min:0','tax_rate'=>'nullable|numeric|min:0|max:100','is_published'=>'sometimes|boolean','is_active'=>'sometimes|boolean']); $product->update($d); return $product; }
}

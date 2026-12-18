<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use App\\Models\\Invoice;
use App\\Models\\Product;
use App\\Models\\Party;
use App\\Models\\JournalEntry;
class DashboardController extends Controller {
    public function __invoke() {
        return response()->json([
            'sales_total' => (float) Invoice::where('type','sale')->where('status','posted')->sum('grand_total'),
            'invoice_count' => Invoice::count(),
            'product_count' => Product::count(),
            'party_count' => Party::count(),
            'journal_count' => JournalEntry::count(),
            'recent_invoices' => Invoice::with('party:id,name')->latest()->limit(8)->get(),
        ]);
    }
}

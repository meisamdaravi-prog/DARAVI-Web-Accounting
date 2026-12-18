<?php
namespace Database\\Seeders;
use Illuminate\\Database\\Seeder;
use App\\Models\\User;
use App\\Models\\Account;
use App\\Models\\Party;
use App\\Models\\Product;
use Illuminate\\Support\\Facades\\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  User::firstOrCreate(['email'=>'admin@example.test'],['name'=>'مدیر ارشد آزمایشی','password'=>Hash::make('ChangeMe-Immediately-123!'),'is_active'=>true]);
  $accounts=[
   ['1000','دارایی‌ها','asset'],['1100','صندوق','asset'],['1200','بانک','asset'],
   ['2000','بدهی‌ها','liability'],['3000','حقوق مالکانه','equity'],
   ['4000','درآمدها','revenue'],['5000','هزینه‌ها','expense'],['4100','فروش کالا','revenue'],['5100','بهای تمام‌شده','expense']
  ];
  foreach($accounts as [$code,$name,$type]) Account::firstOrCreate(['code'=>$code],['name'=>$name,'type'=>$type,'level'=>1,'is_active'=>true]);
  Party::firstOrCreate(['name'=>'مشتری نمونه'],['type'=>'customer','phone'=>'09120000000','credit_limit'=>50000000,'is_active'=>true]);
  Party::firstOrCreate(['name'=>'تأمین‌کننده نمونه'],['type'=>'supplier','phone'=>'02100000000','credit_limit'=>0,'is_active'=>true]);
  Product::firstOrCreate(['sku'=>'DEMO-001'],['name'=>'کالای نمونه شماره ۱','unit'=>'عدد','sale_price'=>1250000,'purchase_price'=>900000,'tax_rate'=>0,'stock_quantity'=>100,'is_active'=>true,'is_published'=>true]);
  Product::firstOrCreate(['sku'=>'DEMO-002'],['name'=>'کالای نمونه شماره ۲','unit'=>'عدد','sale_price'=>2500000,'purchase_price'=>1800000,'tax_rate'=>0,'stock_quantity'=>35,'is_active'=>true,'is_published'=>true]);
 }
}

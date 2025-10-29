<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Purchase;
use Illuminate\Support\Str;


class CustomerSeeder extends Seeder
{
public function run()
{
for($i=1;$i<=30;$i++){
$c = Customer::create([
'name' => 'Khách hàng '.$i,
'email' => 'customer'.$i.'@example.com',
'phone' => '09'.str_pad($i,8,'0',STR_PAD_LEFT),
'password' => bcrypt('password'),
'is_locked' => rand(0,1) === 1,
]);


// random purchases
$count = rand(0,5);
for($j=0;$j<$count;$j++){
Purchase::create([
'customer_id' => $c->id,
'order_number' => strtoupper(Str::random(8)),
'items' => json_encode([
['name' => 'Sản phẩm A','qty' => rand(1,3)],
['name' => 'Sản phẩm B','qty' => rand(1,2)],
]),
'total' => rand(100000,2000000),
]);
}
}
}
}
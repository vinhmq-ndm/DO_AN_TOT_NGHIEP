<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('purchases', function (Blueprint $table) {
$table->id();
$table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
$table->string('order_number');
$table->json('items')->nullable();
$table->decimal('total', 12, 2)->default(0);
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('purchases');
}
};
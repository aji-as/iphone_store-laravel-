<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 20)->unique();
            $table->foreignId('product_id')->constrained('products', 'id_product')->onDelete('cascade');
            $table->string('buyer_name', 100)->default('Unknown');
            $table->string('buyer_phone', 20)->default('-');
            $table->enum('buyer_gender', ['Male', 'Female', 'Other'])->default('Other');
            $table->date('buyer_birth');
            $table->text('address'); // Menghapus default value untuk kolom text
            $table->integer('quantity')->default(1);
            $table->decimal('total_price', 15, 2)->nullable();
            $table->enum('status', ['Pending', 'Paid', 'Shipped', 'Done', 'Canceled'])->default('Pending');
            $table->string('proof_image')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cafe_tables', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->default('table'); // table | general (QR umum, hanya 1)
            $table->string('label', 20)->default('Meja'); // teks kecil di kartu QR: Meja / Spot / Ambil di
            $table->string('name', 30); // teks besar di kartu QR: 05 / Bar 1 / Bar
            $table->string('area', 30)->nullable();
            $table->unsignedTinyInteger('capacity')->nullable();
            $table->string('qr_token', 40)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('cafe_table_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source', 10)->default('qr'); // qr | cashier
            $table->string('serving_method', 10)->default('delivered'); // delivered | pickup
            $table->string('queue_number', 10)->nullable(); // A-012, untuk pickup
            $table->string('customer_name', 40)->nullable();
            $table->string('status', 15)->default('pending')->index();
            $table->string('payment_method', 10)->default('cashier'); // online | cashier
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('tax')->default(0);
            $table->unsignedInteger('service_charge')->default(0);
            $table->unsignedInteger('total');
            $table->string('notes', 200)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable(); // batal otomatis bila belum dibayar
            $table->boolean('is_simulated')->default(false);
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            // Snapshot: harga & nama saat dipesan, tidak ikut berubah kalau menu diedit.
            $table->string('product_name');
            $table->unsignedInteger('unit_price');
            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('subtotal');
            $table->string('notes', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('order_item_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->string('option_name');
            $table->unsignedInteger('extra_price')->default(0);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('order_item_options');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cafe_tables');
    }
};

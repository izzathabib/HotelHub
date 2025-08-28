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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id('tenant_id');
            $table->string('hotel_name');
            $table->text('address');
            $table->string('contact_number', 20);
            $table->timestamp('created_at')->useCurrent();
            // $table->timestamps(); 
            /* 
                This is the shortcut that will create 'created_at' and 'updated_at'. 
                That is why it being used as timestamps instead of timestamp 
            */
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};

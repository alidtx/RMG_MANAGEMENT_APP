<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricBarcodesTable extends Migration
{
    public function up()
    {
        Schema::create('fabric_barcodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fabric_id')->constrained()->onDelete('cascade');
            $table->string('barcode')->unique();
            $table->string('barcode_image_path')->nullable();
            $table->boolean('is_printed')->default(false);
            $table->timestamp('printed_at')->nullable();
            $table->foreignId('added_by')->constrained('users');
            $table->timestamps();
            
            // Indexes
            $table->index('barcode');
            $table->index('fabric_id');
            $table->index('is_printed');
        });
    }

    public function down()
    {
        Schema::dropIfExists('fabric_barcodes');
    }
}
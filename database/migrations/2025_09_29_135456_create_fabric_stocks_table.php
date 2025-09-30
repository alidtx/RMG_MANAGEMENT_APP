<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricStocksTable extends Migration
{
    public function up()
    {
        Schema::create('fabric_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fabric_id')->constrained()->onDelete('cascade');
            $table->enum('transaction_type', ['in', 'out']);
            $table->decimal('quantity', 10, 2);
            $table->string('roll_number')->nullable();
            $table->string('lot_number')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('added_by')->constrained('users');
            $table->timestamps();
            
            // Indexes
            $table->index('fabric_id');
            $table->index('transaction_type');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('fabric_stocks');
    }
}
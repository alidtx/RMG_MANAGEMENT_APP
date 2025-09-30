<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricsTable extends Migration
{
    public function up()
    {
        Schema::create('fabrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            $table->string('fabric_no');
            $table->text('composition');
            $table->integer('gsm');
            $table->decimal('qty', 10, 2);
            $table->decimal('cuttable_width', 8, 2);
            $table->enum('production_type', ['Sample Yardage', 'SMS', 'Bulk']);
            $table->text('construction')->nullable();
            $table->string('color_pantone_code')->nullable();
            $table->string('weave_type')->nullable();
            $table->string('finish_type')->nullable();
            $table->string('dyeing_method')->nullable();
            $table->string('printing_method')->nullable();
            $table->integer('lead_time')->nullable()->comment('in days');
            $table->decimal('moq', 10, 2)->nullable()->comment('Minimum Order Quantity');
            $table->decimal('shrinkage', 5, 2)->nullable()->comment('in percentage');
            $table->text('remarks')->nullable();
            $table->string('fabric_selected_by')->nullable();
            $table->string('image_path')->nullable();
            $table->string('barcode')->unique();
            $table->foreignId('added_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('fabric_no');
            $table->index('production_type');
            $table->index('barcode');
            $table->index(['supplier_id', 'fabric_no']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('fabrics');
    }
}
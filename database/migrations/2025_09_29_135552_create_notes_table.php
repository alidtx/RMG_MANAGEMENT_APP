<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotesTable extends Migration
{
    public function up()
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->morphs('noteable'); // Creates noteable_id and noteable_type
            $table->foreignId('added_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['noteable_id', 'noteable_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('notes');
    }
}
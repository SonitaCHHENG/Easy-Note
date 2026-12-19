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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            //connect task to owner
            $table->foreignID('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

                  //task or reminder
                  $table->enum('type', ['task', 'reminder']);

                  $table->string('title');
                  $table->text('description') -> nullable();

                  $table->string('category')->nullable();

                  //deadline
                  $table->date('due_date');
                  $table->time('due_time')->nullable();

                  //priority
                  $table->enum('priority', ['low', 'medium', 'high']);

                  //task status
                  $table->enum('status', ['pending',     'completed'])
                        ->default('pending');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

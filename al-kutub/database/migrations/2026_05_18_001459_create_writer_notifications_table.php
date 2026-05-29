<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWriterNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('writer_notifications', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id'); // Target penulis (matches users.id int type)
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info'); // 'approved', 'rejected', 'info'
            $table->string('action_url')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('writer_notifications');
    }
}

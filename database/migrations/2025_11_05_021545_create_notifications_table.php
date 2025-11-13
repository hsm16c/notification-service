<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('sender_id')->nullable();
            $table->enum('type', ['message', 'call', 'media', 'system'])->index();
            $table->enum('channel', ['in_app', 'email', 'push', 'sms'])->default('in_app');
            $table->string('title');
            $table->text('content');
            $table->json('meta')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();

            // Index pour optimiser les requêtes
            $table->index(['user_id', 'is_read', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

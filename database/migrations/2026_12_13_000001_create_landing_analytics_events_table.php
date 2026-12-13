<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_analytics_events', function (Blueprint $table) {
            $table->id();

            // Stable visitor id (cookie) plus the id of this single visit.
            $table->uuid('visitor_id')->index();
            $table->uuid('session_id')->index();

            // page_view | whatsapp_click | call_click
            $table->string('event_type', 30)->index();

            // Where the visitor came from, taken from the UTM link.
            $table->string('source', 100)->default('direct')->index();
            $table->string('medium', 100)->nullable();
            $table->string('campaign', 150)->nullable();
            $table->string('content', 150)->nullable();
            $table->string('term', 150)->nullable();

            $table->string('page_path', 500)->nullable();
            $table->string('button_position', 100)->nullable();
            $table->text('referrer')->nullable();
            $table->string('device_type', 20)->nullable(); // mobile | tablet | desktop
            $table->text('user_agent')->nullable();

            // Store a hash of the IP, never the IP itself.
            $table->char('ip_hash', 64)->nullable();

            $table->timestamps();

            $table->index(['event_type', 'created_at']);
            $table->index(['source', 'created_at']);
            $table->index(['session_id', 'event_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_analytics_events');
    }
};

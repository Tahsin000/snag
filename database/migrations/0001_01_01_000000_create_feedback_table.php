<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create($this->table(), function (Blueprint $table): void {
            $table->id();

            $table->string('type', 50);
            $table->string('status', 50)->default('new');

            $table->text('message');

            // Denormalised snapshot of whoever submitted the feedback.
            // Deliberately no foreign key: the package must never know or
            // depend on the host application's user table.
            $table->string('actor_type')->nullable();
            $table->string('actor_id')->nullable();
            $table->string('actor_name')->nullable();
            $table->string('actor_email')->nullable();

            $table->text('page_url')->nullable();
            $table->string('page_title')->nullable();
            $table->string('route_name')->nullable();

            $table->text('user_agent')->nullable();

            $table->string('attachment_disk')->nullable();
            $table->string('attachment_path')->nullable();

            $table->json('context')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['type', 'status']);
            $table->index(['actor_type', 'actor_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists($this->table());
    }

    private function table(): string
    {
        return (string) config('snag.table', 'feedback');
    }
};

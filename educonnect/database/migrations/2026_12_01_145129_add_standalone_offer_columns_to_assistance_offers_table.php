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
        Schema::table('assistance_offers', function (Blueprint $table): void {
            $table->foreignUuid('recipient_id')
                ->nullable()
                ->after('volunteer_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->string('title')->nullable()->after('recipient_id');
            $table->string('location')->nullable()->after('help_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assistance_offers', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('recipient_id');
            $table->dropColumn(['title', 'location']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assistance_offers', function (Blueprint $table) {
            $table->foreignUuid('need_id')->nullable()->change();
            $table->foreignId('report_id')
                ->nullable()
                ->after('need_id')
                ->constrained('reports')
                ->cascadeOnDelete();
            $table->string('help_type')->nullable()->after('volunteer_id');
            $table->text('supporting_info')->nullable()->after('offer_description');
            $table->index(['report_id', 'volunteer_id', 'offer_status'], 'assistance_offers_report_volunteer_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('assistance_offers', function (Blueprint $table) {
            $table->dropIndex('assistance_offers_report_volunteer_status_index');
            $table->dropConstrainedForeignId('report_id');
            $table->dropColumn(['help_type', 'supporting_info']);
        });
    }
};

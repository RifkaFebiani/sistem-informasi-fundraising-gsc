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
        Schema::table('articles', function (Blueprint $table) {
            $table->timestamp('wa_notified_at')->nullable()->after('views_count');
            $table->unsignedInteger('wa_notified_count')->default(0)->after('wa_notified_at');
            $table->unsignedInteger('wa_sent_count')->default(0)->after('wa_notified_count');
            $table->string('wa_notified_period', 100)->nullable()->after('wa_sent_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn([
                'wa_notified_at',
                'wa_notified_count',
                'wa_sent_count',
                'wa_notified_period',
            ]);
        });
    }
};

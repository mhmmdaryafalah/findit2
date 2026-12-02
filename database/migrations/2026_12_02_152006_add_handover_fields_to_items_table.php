<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('recipient_name')->nullable();
            $table->string('recipient_nim', 50)->nullable();
            $table->string('handover_officer')->nullable();
            $table->dateTime('handover_date')->nullable();
            $table->string('handover_photo')->nullable();
            $table->text('handover_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn([
                'recipient_name',
                'recipient_nim',
                'handover_officer',
                'handover_date',
                'handover_photo',
                'handover_notes',
            ]);
        });
    }
};

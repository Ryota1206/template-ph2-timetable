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
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->enum('status',['pending','approved','rejected'])
            ->default('pending');
            $table->timestamp('decided_at')->nullable();
        });
        DB::table('timetable_entries')->update([
            'status'=>'approved',
            'decided_at'=>now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->dropColumn(['status','decided_at']);
        });
    }
};

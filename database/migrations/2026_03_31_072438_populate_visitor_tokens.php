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
        $visitors = \Illuminate\Support\Facades\DB::table('visitors')->whereNull('token')->get();
        foreach ($visitors as $visitor) {
            \Illuminate\Support\Facades\DB::table('visitors')
                ->where('id', $visitor->id)
                ->update(['token' => \Illuminate\Support\Str::random(32)]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse needed as we want to keep the tokens
    }
};

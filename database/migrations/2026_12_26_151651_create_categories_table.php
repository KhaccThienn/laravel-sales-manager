<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('name_key', 50)->unique();
            $table->string('description', 240)->nullable();
            $table->timestamps();
        });

        foreach (DB::table('products')->distinct()->orderBy('category')->pluck('category') as $name) {
            $key = mb_strtolower(trim($name));
            DB::table('categories')->insertOrIgnore([
                'name' => trim($name),
                'name_key' => $key,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $registeredName = DB::table('categories')->where('name_key', $key)->value('name');
            if ($registeredName !== $name) {
                DB::table('products')->where('category', $name)->update(['category' => $registeredName]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

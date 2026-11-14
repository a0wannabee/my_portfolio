<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    // Slug dipakai di URL filter: ?category=web-app&technology=laravel
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        Schema::table('technologies', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Isi slug untuk data lama agar filter langsung bisa dipakai
        foreach (['categories', 'technologies'] as $tabel) {
            foreach (DB::table($tabel)->get(['id', 'name']) as $row) {
                DB::table($tabel)->where('id', $row->id)->update(['slug' => Str::slug($row->name)]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('technologies', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};

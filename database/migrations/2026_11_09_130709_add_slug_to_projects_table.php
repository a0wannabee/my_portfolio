<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    // Slug untuk URL publik /projects/{slug}
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        // Isi slug untuk project yang sudah ada (termasuk yang di trash)
        $used = [];
        foreach (DB::table('projects')->orderBy('id')->get(['id', 'title']) as $project) {
            $slug = Str::slug($project->title) ?: 'project';
            if (in_array($slug, $used, true)) {
                $slug .= '-' . $project->id; // judul kembar: tambah id agar tetap unik
            }
            $used[] = $slug;
            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};

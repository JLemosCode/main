<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Página de apresentação de cada projeto (estilo "ficha de app"):
 * slug, resumo, texto longo, destaques, tecnologias, capturas e cor de destaque.
 * Todos os campos são opcionais: projetos antigos continuam funcionando.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
            $table->string('tagline')->nullable()->after('title');
            $table->string('category')->nullable()->after('tagline');
            $table->string('year', 4)->nullable()->after('category');
            $table->string('client')->nullable()->after('year');
            $table->string('role')->nullable()->after('client');
            $table->text('body')->nullable()->after('description');
            $table->json('features')->nullable()->after('body');
            $table->json('stack')->nullable()->after('features');
            $table->json('gallery')->nullable()->after('image_path');
            $table->string('accent', 7)->nullable()->after('gallery');
        });

        // gera o slug dos projetos que já existem
        $used = [];
        foreach (DB::table('projects')->orderBy('id')->get() as $row) {
            $base = Str::slug($row->title) ?: 'projeto';
            $slug = $base;
            for ($i = 2; in_array($slug, $used, true); $i++) {
                $slug = "{$base}-{$i}";
            }
            $used[] = $slug;
            DB::table('projects')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'tagline', 'category', 'year', 'client', 'role', 'body', 'features', 'stack', 'gallery', 'accent']);
        });
    }
};

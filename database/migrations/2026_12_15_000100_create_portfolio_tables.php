<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('handle')->default('jlemos');
            $table->string('name');
            $table->string('category')->nullable();
            $table->text('bio')->nullable();
            $table->string('link_label')->nullable();
            $table->string('link_url')->nullable();
            $table->string('avatar_path')->nullable();
            $table->unsignedInteger('followers')->default(0);
            $table->unsignedInteger('following')->default(0);
            $table->string('dm_keyword')->default('BUILD');
            $table->string('contact_email')->nullable();
            $table->boolean('verified')->default(true);
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('post'); // post | reel
            $table->string('title');
            $table->text('caption')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('likes')->default(0);
            $table->boolean('published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('author', 40);
            $table->string('body', 500);
            $table->boolean('approved')->default(true);
            $table->timestamps();
        });

        Schema::create('highlights', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon_path')->nullable();
            $table->string('color')->default('#ff8a2a');
            $table->boolean('visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('highlight_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('highlight_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('dev'); // dev | design
            $table->string('icon')->default('code');
            $table->string('title');
            $table->string('description');
            $table->json('tags')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->json('tags')->nullable();
            $table->string('image_path')->nullable();
            $table->string('url')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email');
            $table->json('project_types')->nullable();
            $table->text('message')->nullable();
            $table->string('source')->default('form'); // form | dm
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('profile_visits', function (Blueprint $table) {
            $table->id();
            $table->date('day')->unique();
            $table->unsignedInteger('count')->default(0);
        });
    }

    public function down(): void
    {
        foreach (['profile_visits', 'leads', 'projects', 'services', 'highlight_slides', 'highlights', 'comments', 'posts', 'profiles'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};

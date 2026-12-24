<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_authors', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $t->string('slug')->unique();
            $t->text('bio')->nullable();
            $t->timestamps();
        });
        foreach (['blog_categories', 'blog_tags'] as $table) {
            Schema::create($table, function (Blueprint $t) {
                $t->id();
                $t->string('name');
                $t->string('slug')->unique();
                $t->text('description')->nullable();
                $t->string('meta_title')->nullable();
                $t->text('meta_description')->nullable();
                $t->boolean('is_active')->default(true);
                $t->unsignedInteger('sort_order')->default(0);
                $t->timestamps();
            });
        }
        Schema::create('blog_media', function (Blueprint $t) {
            $t->id();
            $t->string('path')->unique();
            $t->string('alt');
            $t->unsignedInteger('width');
            $t->unsignedInteger('height');
            $t->timestamps();
        });
        Schema::create('blog_posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('content');
            $t->foreignId('featured_image_id')->nullable()->constrained('blog_media')->nullOnDelete();
            $t->foreignId('author_id')->constrained('blog_authors')->restrictOnDelete();
            $t->string('status', 20)->default('draft');
            $t->boolean('is_featured')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['status', 'published_at']);
        });
        foreach (['category' => 'blog_categories', 'tag' => 'blog_tags'] as $type => $table) {
            Schema::create('blog_post_'.$type, function (Blueprint $t) use ($type, $table) {
                $t->foreignId('blog_post_id')->constrained()->cascadeOnDelete();
                $t->foreignId('blog_'.$type.'_id')->constrained($table)->cascadeOnDelete();
                $t->primary(['blog_post_id', 'blog_'.$type.'_id']);
            });
        }
        Schema::create('blog_post_seo', function (Blueprint $t) {
            $t->id();
            $t->foreignId('blog_post_id')->unique()->constrained()->cascadeOnDelete();
            foreach (['meta_title', 'og_title', 'twitter_title'] as $field) {
                $t->string($field)->nullable();
            }
            foreach (['meta_description', 'og_description', 'twitter_description'] as $field) {
                $t->text($field)->nullable();
            }
            foreach (['canonical_url', 'og_image', 'twitter_image'] as $field) {
                $t->string($field, 2048)->nullable();
            }
            $t->boolean('robots_index')->default(true);
            $t->boolean('robots_follow')->default(true);
            $t->timestamps();
        });
        Schema::create('blog_redirects', function (Blueprint $t) {
            $t->id();
            $t->string('old_slug')->unique();
            $t->foreignId('blog_post_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
        });
        Schema::create('blog_settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['blog_settings', 'blog_redirects', 'blog_post_seo', 'blog_post_tag', 'blog_post_category', 'blog_posts', 'blog_media', 'blog_tags', 'blog_categories', 'blog_authors'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

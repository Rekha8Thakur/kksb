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
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('client_role')->nullable()->after('client_company');
            $table->string('video_path')->nullable()->after('feedback');
            $table->string('video_url')->nullable()->after('video_path');
            $table->string('video_platform')->nullable()->after('video_url');
            $table->string('thumbnail_path')->nullable()->after('video_platform');
            $table->boolean('is_active')->default(true)->after('order');
            $table->boolean('is_featured')->default(false)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn([
                'client_role',
                'video_path',
                'video_url',
                'video_platform',
                'thumbnail_path',
                'is_active',
                'is_featured',
            ]);
        });
    }
};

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
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('menuses', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('sliders', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('photo_galleries', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('contact_form', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('birthday', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('testimonials', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('popups', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('floating_menus', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('social_icons', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('activities', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('menuses', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('sliders', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('pages', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('photo_galleries', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('contact_form', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('birthday', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('popups', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('floating_menus', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('social_icons', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('activities', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('projects', function (Blueprint $table) {
            // إضافة عمود order إذا لم يكن موجوداً
            if (!Schema::hasColumn('projects', 'order')) {
                $table->integer('order')->default(0);
            }
            
            // إضافة عمود image_url إذا لم يكن موجوداً
            if (!Schema::hasColumn('projects', 'image_url')) {
                $table->string('image_url')->nullable();
            }
            
            // إضافة عمود github_link إذا لم يكن موجوداً
            if (!Schema::hasColumn('projects', 'github_link')) {
                $table->string('github_link')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['order', 'image_url', 'github_link']);
        });
    }
};
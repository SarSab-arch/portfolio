<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
     Schema::create('projects', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('technologies');
    $table->text('description');
    $table->string('image_url')->nullable();
    $table->string('github_link')->nullable();
    $table->boolean('is_active')->default(true);
    $table->integer('order')->default(0);
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('projects');
    }
};

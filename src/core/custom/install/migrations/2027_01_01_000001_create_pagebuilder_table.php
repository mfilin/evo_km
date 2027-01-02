<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('pagebuilder')) {
            return;
        }

        Schema::create('pagebuilder', function (Blueprint $table): void {
            $table->increments('id');
            $table->unsignedInteger('document_id');
            $table->string('container', 255)->nullable();
            $table->string('title', 255)->nullable();
            $table->string('config', 255);
            $table->mediumText('values');
            $table->unsignedTinyInteger('visible')->nullable()->default(1);
            $table->unsignedSmallInteger('index');
            $table->index(['document_id', 'container']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagebuilder');
    }
};

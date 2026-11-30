<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Allow lesson_id to be nullable (phrase may not be from a lesson)
            $table->foreignId('lesson_id')->nullable()->change();

            // Core flashcard fields
            $table->text('phrase')->nullable()->after('lesson_id');
            $table->text('translation')->nullable()->after('phrase');
            $table->string('source_locale', 10)->default('en')->after('translation');
            $table->string('target_locale', 10)->default('ar')->after('source_locale');
            $table->string('context', 600)->nullable()->after('target_locale');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['phrase', 'translation', 'source_locale', 'target_locale', 'context']);
            $table->foreignId('lesson_id')->nullable(false)->change();
        });
    }
};

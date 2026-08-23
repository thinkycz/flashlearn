<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('email_verified_at');
        });

        Schema::table('decks', function (Blueprint $table) {
            $table->dropColumn('favorites_count');
        });

        Schema::table('study_sessions', function (Blueprint $table) {
            $table->string('mode')->default('all')->after('deck_id');
            $table->json('selected_card_ids')->nullable()->after('mode');
        });

        Schema::table('study_session_answers', function (Blueprint $table) {
            $table->dropForeign(['card_id']);
            $table->foreignId('card_id')->nullable()->change();
            $table->text('front_text')->nullable()->after('card_id');
            $table->text('back_text')->nullable()->after('front_text');
            $table->foreign('card_id')->references('id')->on('cards')->nullOnDelete();
            $table->unique(['study_session_id', 'card_id']);
        });
    }

    public function down(): void
    {
        Schema::table('study_session_answers', function (Blueprint $table) {
            $table->dropUnique(['study_session_id', 'card_id']);
            $table->dropForeign(['card_id']);
            $table->dropColumn(['front_text', 'back_text']);
            $table->foreignId('card_id')->nullable(false)->change();
            $table->foreign('card_id')->references('id')->on('cards')->cascadeOnDelete();
        });

        Schema::table('study_sessions', function (Blueprint $table) {
            $table->dropColumn(['mode', 'selected_card_ids']);
        });

        Schema::table('decks', function (Blueprint $table) {
            $table->integer('favorites_count')->default(0);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable();
        });
    }
};

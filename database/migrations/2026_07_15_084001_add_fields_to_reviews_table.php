<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // user_id
        if (!Schema::hasColumn('reviews', 'user_id')) {

            Schema::table('reviews', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained()
                    ->nullOnDelete();
            });
        }

        // rating
        if (!Schema::hasColumn('reviews', 'rating')) {

            Schema::table('reviews', function (Blueprint $table) {
                $table->unsignedTinyInteger('rating');
            });
        }

        // comment
        if (!Schema::hasColumn('reviews', 'comment')) {

            Schema::table('reviews', function (Blueprint $table) {
                $table->text('comment');
            });
        }
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {

            if (Schema::hasColumn('reviews', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            if (Schema::hasColumn('reviews', 'rating')) {
                $table->dropColumn('rating');
            }

            if (Schema::hasColumn('reviews', 'comment')) {
                $table->dropColumn('comment');
            }
        });
    }
};

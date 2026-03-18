<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        schema::table('posts', function(Blueprint $table) {
            $table->string('slug')->after('isi')->unique();
            $table->string('thumbnail')->after('slug')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->after('thumbnail')->default('draft');

            $table->foreignId('user_id')->after('status')->constrained()->cascadeOnDelete();

            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamp('published at')->nullable();
            $table->unsignedBigInteger('views')->after('category_id')->default(0);

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
        {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropForeign(['category_id']);
                $table->dropColumn(['slug', 'thumbnail', 'status', 'user_id', 'category_id','views', 'published_at', 'deleted_at']);
            });
        }
    };

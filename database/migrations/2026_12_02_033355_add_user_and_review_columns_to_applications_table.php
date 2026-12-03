
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {

            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->after('id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('general_average', 5, 2)
                ->nullable()
                ->after('last_school_attended');

            $table->timestamp('reviewed_at')
                ->nullable()
                ->after('submitted_at');

            $table->foreignId('reviewed_by')
                ->nullable()
                ->after('reviewed_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {

            $table->dropForeign(['reviewed_by']);
            $table->dropForeign(['user_id']);

            $table->dropUnique(['user_id']);

            $table->dropColumn([
                'user_id',
                'general_average',
                'reviewed_at',
                'reviewed_by',
            ]);
        });
    }
};

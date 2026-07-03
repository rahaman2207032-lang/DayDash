<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('tasks', 'user_name')) {
            Schema::table('tasks', function (Blueprint $table): void {
                $table->string('user_name')->nullable()->after('user_id');
                $table->foreign('user_name')->references('name')->on('users')->nullOnDelete();
            });
        }

        $tasks = DB::table('tasks')
            ->select('id', 'user_id')
            ->whereNotNull('user_id')
            ->get();

        foreach ($tasks as $task) {
            $userName = DB::table('users')
                ->where('id', $task->user_id)
                ->value('name');

            if ($userName !== null) {
                DB::table('tasks')
                    ->where('id', $task->id)
                    ->update(['user_name' => $userName]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('tasks', 'user_name')) {
            Schema::table('tasks', function (Blueprint $table): void {
                $table->dropForeign(['user_name']);
                $table->dropColumn('user_name');
            });
        }
    }
};
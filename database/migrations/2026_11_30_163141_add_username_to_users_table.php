<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable();
        });

        DB::table('users')->orderBy('id')->chunkById(100, function (Collection $users): void {
            foreach ($users as $user) {
                $baseUsername = Str::slug(Str::before(mb_strtolower($user->email), '@'));

                if (mb_strlen($baseUsername) < 3) {
                    $baseUsername = 'staff-'.$user->id;
                }

                $baseUsername = mb_substr($baseUsername, 0, 30);
                $username = $baseUsername;
                $suffix = 2;

                while (DB::table('users')->where('username', $username)->exists()) {
                    $suffixText = '-'.$suffix;
                    $username = mb_substr($baseUsername, 0, 30 - mb_strlen($suffixText)).$suffixText;
                    $suffix++;
                }

                DB::table('users')->where('id', $user->id)->update([
                    'username' => $username,
                ]);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};

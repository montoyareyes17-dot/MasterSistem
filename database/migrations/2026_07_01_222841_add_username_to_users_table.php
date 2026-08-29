<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $table->string('username')->nullable()->after('name');
        });

        $usedByCompany = [];

        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $base = Str::slug(explode('@', $user->email)[0], '_') ?: 'usuario';
            $companyKey = $user->company_id ?? 'null';
            $username = $base;
            $suffix = 1;

            while (in_array($username, $usedByCompany[$companyKey] ?? [], true)) {
                $username = $base.$suffix;
                $suffix++;
            }

            $usedByCompany[$companyKey][] = $username;

            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }

        DB::statement('ALTER TABLE users MODIFY username VARCHAR(255) NOT NULL');

        Schema::table('users', function (Blueprint $table) {
            $table->unique(['company_id', 'username']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'username']);
            $table->dropColumn('username');
        });
    }
};

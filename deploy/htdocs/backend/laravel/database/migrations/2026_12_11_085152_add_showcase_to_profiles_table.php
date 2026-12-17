<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('showcase_label')->nullable()->after('portfolio_url');
            $table->string('showcase_url', 2048)->nullable()->after('showcase_label');
            $table->boolean('showcase_enabled')->default(false)->after('showcase_url');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['showcase_label', 'showcase_url', 'showcase_enabled']);
        });
    }
};

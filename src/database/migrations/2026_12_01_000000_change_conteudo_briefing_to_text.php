<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbl_briefing') && Schema::hasColumn('tbl_briefing', 'conteudo_briefing')) {
            Schema::table('tbl_briefing', function (Blueprint $table): void {
                $table->text('conteudo_briefing')->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tbl_briefing') && Schema::hasColumn('tbl_briefing', 'conteudo_briefing')) {
            Schema::table('tbl_briefing', function (Blueprint $table): void {
                $table->text('conteudo_briefing')->change();
            });
        }
    }
};

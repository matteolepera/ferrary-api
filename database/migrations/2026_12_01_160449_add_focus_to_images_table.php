<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Il punto focale di una foto: la parte che resta visibile quando una card la ritaglia.
 * Le coordinate sono percentuali, da 0,0 (in alto a sinistra) a 100,100; vuote vuol dire il centro.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->unsignedTinyInteger('focus_x')->nullable()->after('is_cover');
            $table->unsignedTinyInteger('focus_y')->nullable()->after('focus_x');
        });

        // Dentro la foto, e le due coordinate sempre insieme: un punto a metà non ha senso
        DB::statement('ALTER TABLE images ADD CONSTRAINT chk_images_focus CHECK ((focus_x IS NULL AND focus_y IS NULL) OR (focus_x IS NOT NULL AND focus_y IS NOT NULL AND focus_x <= 100 AND focus_y <= 100))');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE images DROP CHECK chk_images_focus');

        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn(['focus_x', 'focus_y']);
        });
    }
};

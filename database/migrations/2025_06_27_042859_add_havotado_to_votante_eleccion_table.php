<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHavotadoToVotanteEleccionTable extends Migration
{
    public function up()
    {
        Schema::table('votante_eleccion', function (Blueprint $table) {
            $table->boolean('havotado')->default(false)->after('ideleccion');
        });
    }

    public function down()
    {
        Schema::table('votante_eleccion', function (Blueprint $table) {
            $table->dropColumn('havotado');
        });
    }
}


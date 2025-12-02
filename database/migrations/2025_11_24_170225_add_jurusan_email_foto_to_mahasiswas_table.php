<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJurusanEmailFotoToMahasiswasTable extends Migration
{
    public function up()
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            if (!Schema::hasColumn('mahasiswas', 'jurusan')) {
                $table->string('jurusan')->after('nama');
            }
            if (!Schema::hasColumn('mahasiswas', 'email')) {
                $table->string('email')->unique()->after('jurusan');
            }
            if (!Schema::hasColumn('mahasiswas', 'foto')) {
                $table->string('foto')->nullable()->after('email');
            }
        });
    }

    public function down()
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            if (Schema::hasColumn('mahasiswas', 'jurusan')) {
                $table->dropColumn('jurusan');
            }
            if (Schema::hasColumn('mahasiswas', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('mahasiswas', 'foto')) {
                $table->dropColumn('foto');
            }
        });
    }
}

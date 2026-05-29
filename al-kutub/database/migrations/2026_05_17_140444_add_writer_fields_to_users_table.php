<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWriterFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pendidikan_terakhir')->nullable()->after('email');
            $table->text('biografi_singkat')->nullable()->after('pendidikan_terakhir');
            $table->boolean('is_penulis')->default(false)->after('biografi_singkat');
            $table->enum('status_pengajuan', ['none', 'pending', 'approved', 'rejected'])->default('none')->after('is_penulis');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pendidikan_terakhir', 'biografi_singkat', 'is_penulis', 'status_pengajuan']);
        });
    }
}

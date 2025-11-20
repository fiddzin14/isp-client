<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutletsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outlets', function (Blueprint $table) {
            $table->id();
            $table->string('outlet_code', 50)->unique();
            $table->string('outlet_name', 100);
            $table->string('email',250)->unique();
            $table->string('address', 256);
            $table->string('province',255)->nullable();
            $table->string('city',255)->nullable();
            $table->string('kecamatan',255)->nullable();
            $table->string('kelurahan',255)->nullable();
            $table->string('kode_pos',255)->nullable();
            $table->string('longitude',255)->nullable();
            $table->string('latitude',255)->nullable();
            $table->string('pic', 100);
            $table->string('pic_contact', 15);
            $table->string('manager', 100)->nullable();
            $table->string('no_telp', 15)->nullable();
            $table->bigInteger('outlet_type')->unsigned();
            $table->string('description', 256)->nullable();
            $table->smallInteger('is_active');
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('outlet_type')->references('id')->on('outlet_type')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('outlets');
    }
}

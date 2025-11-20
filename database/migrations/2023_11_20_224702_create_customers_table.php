<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('cust_code',50)->unique();
            $table->string('cust_name',100);
            $table->string('contact',15)->unique();
            $table->string('email',250)->unique();
            $table->string('address',255);
            $table->string('province',255)->nullable();
            $table->string('city',255)->nullable();
            $table->string('kecamatan',255)->nullable();
            $table->string('kelurahan',255)->nullable();
            $table->string('kode_pos',255)->nullable();
            $table->string('longitude',255)->nullable();
            $table->string('latitude',255)->nullable();
            $table->string('description',255)->nullable();
            $table->string('reff_code',50)->nullable();
            $table->string('foto',256)->nullable();
            $table->smallInteger('is_active')->default(0);
            $table->decimal('cust_debt', 18, 2)->default(0);
            $table->decimal('max_kredit', 18, 2)->nullable()->default(0);
            $table->integer('cust_status');
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
}

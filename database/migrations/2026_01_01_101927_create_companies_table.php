<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('group_name');
            $table->string('company_name');
            $table->integer('corporate_id_number');
            $table->enum('is_listed',['listed','unlisted']) ;
            $table->enum('consutitution_type',['public','private']);
            $table->enum('financial_year_end',['31st March','31st December']);
            $table->integer('status')->default(0);
            $table->enum('consolidation_applicability',['yes','no']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExternalProtocolRefsTable extends Migration
{
    /**
     * Αντιστοιχία πρωτοκόλλου με εξωτερικό σύστημα (π.χ. praktiki).
     * Το (source, external_id) είναι μοναδικό και κάνει το POST idempotent.
     */
    public function up()
    {
        Schema::create('external_protocol_refs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('protocol_id');
            $table->string('source', 50);
            $table->string('external_id', 191);
            $table->timestamps();

            $table->unique(['source', 'external_id']);
            $table->index('protocol_id');
            $table->foreign('protocol_id')
                ->references('id')
                ->on('protocols')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('external_protocol_refs');
    }
}

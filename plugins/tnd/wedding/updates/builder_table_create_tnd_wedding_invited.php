<?php namespace Tnd\Wedding\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateTndWeddingInvited extends Migration
{
    public function up()
    {
        Schema::create('tnd_wedding_invited', function($table)
        {
            $table->increments('id')->unsigned();
            $table->text('name');
            $table->string('slug');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('tnd_wedding_invited');
    }
}

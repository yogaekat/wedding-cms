<?php namespace Tnd\Wedding\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateTndWeddingPresence extends Migration
{
    public function up()
    {
        Schema::create('tnd_wedding_presence', function($table)
        {
            $table->increments('id')->unsigned();
            $table->text('name');
            $table->text('present')->nullable();
            $table->text('wishes')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('tnd_wedding_presence');
    }
}

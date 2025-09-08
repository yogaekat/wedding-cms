<?php namespace Tnd\Wedding\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateTndWeddingGallery extends Migration
{
    public function up()
    {
        Schema::create('tnd_wedding_gallery', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->string('slug');
            $table->boolean('published');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('tnd_wedding_gallery');
    }
}

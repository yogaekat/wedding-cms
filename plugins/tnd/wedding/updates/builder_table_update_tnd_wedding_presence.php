<?php namespace Tnd\Wedding\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateTndWeddingPresence extends Migration
{
    public function up()
    {
        Schema::table('tnd_wedding_presence', function($table)
        {
            $table->boolean('published');
        });
    }
    
    public function down()
    {
        Schema::table('tnd_wedding_presence', function($table)
        {
            $table->dropColumn('published');
        });
    }
}

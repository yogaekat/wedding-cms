<?php namespace Tnd\Wedding\Models;

use Model;

/**
 * Model
 */
class Invited extends Model
{
    use \October\Rain\Database\Traits\Validation;


    /**
     * @var string table in the database used by the model.
     */
    public $table = 'tnd_wedding_invited';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

}

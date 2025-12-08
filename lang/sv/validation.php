<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'alpha_num' => 'Fältet :attribute får bara innehålla siffror och bokstäver.',
    'boolean' => 'Fältet :attribute måste anges som sant eller falskt.',
    'gt' => [
        'numeric' => 'Siffran i fältet :attribute måste vara högre än :value.'
    ],
    'max' => [
        'numeric' => 'Fältet :attribute får inte vara högre än :max.',
        'string' => 'Fältet :attribute får vara max :max tecken långt.',
    ],
    'max_digits' => 'Fältet :attribute får inte ha mer än :max siffror.',
    'required' => 'Fältet :attribute är obligiatoriskt.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        "name" => "filmtitel",
        "year" => "utgivningsår",
        "watched" => "sett"    
    ],

];

<?php

namespace App\CustomButtonField;

use Laravel\Nova\Fields\Field;

class CustomButtonField extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'CustomButtonField';
    
    public function redirectTo($url)
    {
        return $this->withMeta(['url' => $url]);
    }
}

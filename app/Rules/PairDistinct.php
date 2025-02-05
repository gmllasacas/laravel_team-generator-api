<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Arr;

class PairDistinct implements Rule
{
    public $params;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($params)
    {
        $this->params = $params;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $filtered = [];
        foreach ($this->params as $key => $value) {
            $item = [];
            foreach ($value as $keyInner => $valueInner) {
                if (in_array($keyInner, ['position', 'mainSkill'])) {
                    $item[$keyInner] = $valueInner;
                }
            }
            $filtered[$key] = $item;
        }

        $collection = collect($filtered);
        $duplicate_data = $collection->duplicates();
        if (count($duplicate_data) > 0) {
            return false;
        }
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Invalid value for mainSkill field: :input, the same position and skill combination can be only used once';
    }
}

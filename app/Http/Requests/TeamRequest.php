<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\PlayerPosition;
use App\Enums\PlayerSkill;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rule;
use App\Rules\PairDistinct;

class TeamRequest extends FormRequest
{

    protected $stopOnFirstFailure = true;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            '*.position' => ['required', new Enum(PlayerPosition::class)],
            '*.mainSkill' => ['required', new  PairDistinct($this->all()), new Enum(PlayerSkill::class)],
            '*.numberOfPlayers' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
    * Get the error messages for the defined validation rules.
    *
    * @return array
    */
    public function messages()
    {
        return [
            '*.position.required' => 'Invalid value for :attribute field: :input',
            '*.position.Illuminate\Validation\Rules\Enum' => 'Invalid value for :attribute field' . ': :input',
            '*.mainSkill.required' => 'Invalid value for mainSkill field: :input',
            '*.mainSkill.Illuminate\Validation\Rules\Enum' => 'Invalid value for :attribute field' . ': :input',
            '*.numberOfPlayers' => 'Invalid value for numberOfPlayers field: :input',
        ];
    }
}

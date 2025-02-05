<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\PlayerPosition;
use App\Enums\PlayerSkill;
use Illuminate\Validation\Rules\Enum;

class PlayerUpdateRequest extends FormRequest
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
            'name' => ['required', 'max:255', ],
            'position' => ['required', new Enum(PlayerPosition::class)],
            'playerSkills' => ['required', 'array', 'min:1'],
            'playerSkills.*.skill' => ['required', 'distinct', new Enum(PlayerSkill::class)],
            'playerSkills.*.value' => ['required', 'integer'],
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
            'name.required' => 'Invalid value for :attribute field' . ': :input',
            'position.required' => 'Invalid value for :attribute field' . ': :input',
            'position.Illuminate\Validation\Rules\Enum' => 'Invalid value for :attribute field' . ': :input',
            'playerSkills.required' => 'Invalid value for playerSkills field' . ': :input',
            'playerSkills.min' => 'Invalid value for playerSkills field' . ': :input',
            'playerSkills.array' => 'Invalid value for playerSkills field' . ': :input',
            'playerSkills.*.skill.Illuminate\Validation\Rules\Enum' => 'Invalid value for playerSkill skill field: :input',
            'playerSkills.*.value.integer' => "Invalid value for playerSkill value field: :input",
        ];
    }
}

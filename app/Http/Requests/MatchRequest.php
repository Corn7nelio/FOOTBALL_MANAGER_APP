<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MatchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date' => 'required',
            'lieu' => 'required',
            'equipe_a_id' => 'required',
            'equipe_b_id' => 'required',
            'score_a' => 'required',
            'score_b' => 'required',
            'statut' => 'required'
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'room_number' => 'required|unique:rooms',
        'type' => 'required',
        'price_per_night' => 'required|numeric',
        'capacity' => 'required|integer',
        'status' => 'required',
        'description' => 'nullable'
        ];
    }
}

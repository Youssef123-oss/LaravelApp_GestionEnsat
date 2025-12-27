<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'n_appoge'  => ['required','string','max:50','unique:students,n_appoge'],
            'nom'       => ['required','string','max:100'],
            'prenom'    => ['required','string','max:100'],
            'email'     => ['required','email','max:150','unique:students,email'],
            'telephone' => ['nullable','string','max:30'],
            'photo'     => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $studentId = $this->route('student'); // if route-model binding => Student object or id
        $id = is_object($studentId) ? $studentId->id : $studentId;

        return [
            'n_appoge'  => ['required','string','max:50',"unique:students,n_appoge,$id"],
            'nom'       => ['required','string','max:100'],
            'prenom'    => ['required','string','max:100'],
            'email'     => ['required','email','max:150',"unique:students,email,$id"],
            'telephone' => ['nullable','string','max:30'],
            'photo'     => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ];
    }
}


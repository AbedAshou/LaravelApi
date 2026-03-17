<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateStudentRequest extends FormRequest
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
            'name' => 'required',
            'phones' => 'required',
            'address' => 'required',
            'image' => 'required',
            'nationalID' => 'required',
            'active' => 'required'
        ];
    }
        public function messages(){
        return [
            'name.required' => 'الاسم مطلوب',
            'phones.required' => 'رقم الجوال مطلوب',
            'address.required' => ' عنوان مطلوب',
            'image.required' => 'صور مطلوب',
            'nationalID.required' => 'رقم الهوية مطلوب',
            'active.required' => 'حقل تفعيل مطلوب',
        ];
        }
}

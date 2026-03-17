<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Createtraingcourse extends FormRequest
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
            'CourseID' => 'required',
            'price' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            
        ];
    }
        public function messages(){
        return [
            'CourseID.required' => 'الاسم الكورس مطلوب',
            'price.required' => 'سعر  مطلوب',
            'start_date.required' => ' تاريخ بداية مطلوب',
            'end_date.required' => 'تاريخ نهاية مطلوب',

        ];
        }
   
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CourseSubCategoryUpdateRequest extends FormRequest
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
        //course_sub_category >> ع حسب اسم البراميتر في الفنكشن او الي راح استخدمها عشان اتعامل مع القيم حقتها
        return [
            'image' => ['nullable', 'image', 'max:3000'],
            'name' => ['required', 'string', 'max:255', 'unique:course_categories,name,'. $this->course_sub_category->id],
            'show_at_trending' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
        ];
    } // التحقق من البيانات المدخلة | check integrity of data
}

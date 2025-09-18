<?php

namespace App\Http\Requests\FrontEnd;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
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
            'name' => ['required', 'max:255', 'string'],
            'heading' => ['nullable', 'max:255', 'string'],
            'email' => ['required', 'max:255', 'email', Rule::unique(User::class)->ignore($this->user()->id)],
            'gender' => ['nullable','in:female,male', ],
            'about' => ['nullable', 'max:6000', 'string'],
            'avatar' => ['nullable', 'max:2000', 'image'],
        ]; 
    } // التحقق من صحة البيانات المدخلة في صفحة الملف الشخصي
}
 //'email' => ['required', 'max:255', 'email', 'unique:users,email,' .auth()->user()->id],



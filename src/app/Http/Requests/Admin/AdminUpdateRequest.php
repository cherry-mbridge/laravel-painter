<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUpdateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'max:191',
            ],
            'login_id' => [
                'required',
                'string',
                Rule::unique('admins')->ignore($this->admin),
                'max:191',
            ],
            'password' => [
                'nullable',
                'min:8',
                'max:60',
                function ($attribute, $value, $fail) {
                    if ($this->request->get('login_id') == $value) {
                        return $fail('ログインIDと一致しないようにしてください。');
                    }
                },
                'confirmed',
            ],
            'password_confirmation' => [
                'nullable',
                'same:password',
            ],
        ];
    }

    /**
     * バリデーションエラーのカスタム属性の取得
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'login_id' => 'ログインID',
            'name' => '氏名',
            'password' => 'パスワード',
            'password_confirmation' => 'パスワード（確認用）',
        ];
    }
}

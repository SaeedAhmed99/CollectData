<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function isUpdate(): bool
    {
        return $this->route('user') !== null;
    }

    protected function prepareForValidation(): void
    {
        // الصلاحيات تصل كمصفوفة من مربّعات الاختيار؛ نضمن أنها مصفوفة دائماً.
        $this->merge([
            'permissions' => array_values(array_filter(
                (array) $this->input('permissions', []),
                fn ($value) => is_string($value) && $value !== ''
            )),
        ]);
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],

            'password' => [
                $this->isUpdate() ? 'nullable' : 'required',
                'confirmed',
                Password::min(8),
            ],

            'permissions' => ['array'],

            'permissions.*' => [
                'string',
                Rule::in(Permissions::all()),

                // لا يمنح أحدٌ صلاحية لا يملكها هو — منعاً لتصعيد الصلاحيات.
                function (string $attribute, mixed $value, Closure $fail) {
                    $actor = $this->user();

                    if ($actor && ! $actor->hasPermission((string) $value)) {
                        $fail('لا يمكنك منح صلاحية «'.Permissions::label((string) $value).'» لأنك لا تملكها.');
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
            'permissions' => 'الصلاحيات',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'الاسم مطلوب.',
            'name.max' => 'الاسم لا يجوز أن يزيد عن :max حرفاً.',

            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم في حساب آخر.',

            'password.required' => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',

            'permissions.*.in' => 'إحدى الصلاحيات المُرسلة غير معروفة.',
        ];
    }
}

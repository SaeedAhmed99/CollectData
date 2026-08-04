<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * تنظيف المدخلات قبل التحقق: حذف الصفوف الفارغة من جدولي الأولاد والدورات،
     * وتصفير عدد الأولاد عند اختيار "أعزب".
     */
    protected function prepareForValidation(): void
    {
        $children = collect($this->input('children', []))
            ->filter(fn ($row) => is_array($row) && filled($row['name'] ?? null))
            ->values()
            ->all();

        $courses = collect($this->input('courses', []))
            ->filter(fn ($row) => is_array($row) && (filled($row['name'] ?? null) || filled($row['place'] ?? null)))
            ->values()
            ->all();

        $isSingle = $this->input('marital_status') === 'single';

        $this->merge([
            'children' => $isSingle ? [] : $children,
            'courses' => $courses,
            'children_count' => $isSingle ? 0 : (int) $this->input('children_count', 0),
        ]);
    }

    public function rules(): array
    {
        $submissionId = $this->route('submission')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'id_number' => [
                'required',
                'digits:9',
                Rule::unique('submissions', 'id_number')->ignore($submissionId),
            ],
            'rank' => ['required', 'string', 'max:255'],
            'rank_date' => ['required', 'date'],
            'taking_date' => ['required', 'date'],
            'marital_status' => ['required', 'in:single,married'],
            'children_count' => ['required', 'integer', 'min:0', 'max:30'],
            'birth_date' => ['required', 'date', 'before:today'],
            'birth_place' => ['required', 'string', 'max:255'],
            'qualification' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],

            'children' => ['array', 'max:30'],
            'children.*.name' => ['required', 'string', 'max:255'],
            'children.*.gender' => ['required', 'in:male,female'],
            'children.*.birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'children.*.id_number' => ['nullable', 'digits:9'],

            'courses' => ['array', 'max:50'],
            'courses.*.name' => ['required', 'string', 'max:255'],
            'courses.*.place' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'الاسم',
            'id_number' => 'رقم الهوية',
            'rank' => 'الرتبة',
            'rank_date' => 'تاريخ الرتبة',
            'taking_date' => 'تاريخ الأخذ',
            'marital_status' => 'الحالة الاجتماعية',
            'children_count' => 'عدد الأولاد',
            'birth_date' => 'تاريخ الميلاد',
            'birth_place' => 'مكان الميلاد',
            'qualification' => 'المؤهل العلمي',
            'address' => 'العنوان',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'حقل :attribute يجب أن يكون نصاً.',
            'max.string' => 'حقل :attribute لا يجوز أن يزيد عن :max حرفاً.',
            'date' => 'حقل :attribute يجب أن يكون تاريخاً صحيحاً.',
            'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',

            'id_number.digits' => 'رقم الهوية يجب أن يكون 9 أرقام.',
            'id_number.unique' => 'هذا الشخص مُسجَّل مسبقاً — رقم الهوية موجود في سجل آخر.',

            'marital_status.in' => 'الحالة الاجتماعية غير صحيحة.',

            'children_count.min' => 'عدد الأولاد لا يمكن أن يكون أقل من صفر.',
            'children_count.max' => 'عدد الأولاد لا يمكن أن يزيد عن :max.',

            'birth_date.before' => 'تاريخ الميلاد يجب أن يكون قبل تاريخ اليوم.',

            'children.*.name.required' => 'اسم الابن مطلوب.',
            'children.*.gender.required' => 'جنس الابن مطلوب.',
            'children.*.gender.in' => 'جنس الابن غير صحيح.',
            'children.*.birth_date.date' => 'تاريخ ميلاد الابن غير صحيح.',
            'children.*.birth_date.before_or_equal' => 'تاريخ ميلاد الابن لا يمكن أن يكون في المستقبل.',
            'children.*.id_number.digits' => 'هوية الابن يجب أن تكون 9 أرقام.',

            'courses.*.name.required' => 'اسم الدورة مطلوب.',
            'courses.*.place.required' => 'مكان الدورة مطلوب.',
        ];
    }
}

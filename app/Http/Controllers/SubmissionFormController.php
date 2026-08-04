<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmissionRequest;
use App\Models\Submission;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * الفورم العام — متاح للجميع بدون تسجيل دخول.
 */
class SubmissionFormController extends Controller
{
    public function create(): View
    {
        return view('form.create');
    }

    public function store(SubmissionRequest $request)
    {
        $data = $request->validated();

        try {
            $submission = DB::transaction(function () use ($data) {
                $submission = Submission::create($data);

                $submission->syncChildrenAndCourses(
                    $data['children'] ?? [],
                    $data['courses'] ?? [],
                );

                return $submission;
            });
        } catch (UniqueConstraintViolationException) {
            // إرسالان متزامنان لنفس رقم الهوية: قيد القاعدة يمسك الثاني
            // بعد أن تجاوز التحقق. نُعيده برسالة مفهومة بدل خطأ 500.
            return back()
                ->withInput()
                ->withErrors([
                    'id_number' => 'هذا الشخص مُسجَّل مسبقاً — رقم الهوية موجود في سجل آخر.',
                ]);
        }

        return redirect()
            ->route('form.success')
            ->with('submitted_name', $submission->name);
    }

    /**
     * تحقّق فوري من رقم الهوية أثناء الكتابة.
     * محدود المعدّل في المسار لمنع استخدامه في تخمين أرقام الهويات.
     */
    public function checkIdNumber(Request $request): JsonResponse
    {
        $idNumber = (string) $request->query('id_number', '');

        if (! preg_match('/^\d{9}$/', $idNumber)) {
            return response()->json(['status' => 'invalid']);
        }

        return response()->json([
            'status' => Submission::where('id_number', $idNumber)->exists()
                ? 'taken'
                : 'available',
        ]);
    }

    public function success(): View
    {
        abort_unless(session()->has('submitted_name'), 404);

        return view('form.success');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmissionRequest;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * لوحة تحكم المسؤول — تتطلب تسجيل الدخول.
 */
class SubmissionController extends Controller
{
    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'rank' => (string) $request->query('rank', ''),
            'marital_status' => (string) $request->query('marital_status', ''),
            'qualification' => (string) $request->query('qualification', ''),
            'from' => (string) $request->query('from', ''),
            'to' => (string) $request->query('to', ''),
        ];

        $submissions = Submission::query()
            ->withCount(['children', 'courses'])
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('name', 'like', '%'.$filters['q'].'%')
                        ->orWhere('id_number', 'like', '%'.$filters['q'].'%')
                        ->orWhere('birth_place', 'like', '%'.$filters['q'].'%')
                        ->orWhere('address', 'like', '%'.$filters['q'].'%');
                });
            })
            ->when($filters['rank'] !== '', fn ($q) => $q->where('rank', $filters['rank']))
            ->when(
                in_array($filters['marital_status'], ['single', 'married'], true),
                fn ($q) => $q->where('marital_status', $filters['marital_status'])
            )
            ->when($filters['qualification'] !== '', fn ($q) => $q->where('qualification', $filters['qualification']))
            ->when($filters['from'] !== '', fn ($q) => $q->whereDate('created_at', '>=', $filters['from']))
            ->when($filters['to'] !== '', fn ($q) => $q->whereDate('created_at', '<=', $filters['to']))
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('admin.submissions.index', [
            'submissions' => $submissions,
            'filters' => $filters,
            'ranks' => $this->distinctValues('rank'),
            'qualifications' => $this->distinctValues('qualification'),
            'perPage' => $this->perPage($request),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'stats' => $this->stats(),
        ]);
    }

    public function show(Submission $submission): View
    {
        $submission->load(['children', 'courses']);

        return view('admin.submissions.show', compact('submission'));
    }

    public function edit(Submission $submission): View
    {
        $submission->load(['children', 'courses']);

        return view('admin.submissions.edit', compact('submission'));
    }

    public function update(SubmissionRequest $request, Submission $submission)
    {
        $data = $request->validated();

        DB::transaction(function () use ($submission, $data) {
            $submission->update($data);

            $submission->syncChildrenAndCourses(
                $data['children'] ?? [],
                $data['courses'] ?? [],
            );
        });

        return redirect()
            ->route('admin.submissions.show', $submission)
            ->with('success', 'تم تحديث البيانات بنجاح.');
    }

    public function destroy(Submission $submission)
    {
        $name = $submission->name;

        $submission->delete();

        return redirect()
            ->route('admin.submissions.index')
            ->with('success', "تم حذف سجل «{$name}» بنجاح.");
    }

    public function print(Submission $submission): View
    {
        $submission->load(['children', 'courses']);

        return view('admin.submissions.print', compact('submission'));
    }

    private function perPage(Request $request): int
    {
        $perPage = (int) $request->query('per_page', 25);

        return in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : 25;
    }

    /**
     * @return array<int, string>
     */
    private function distinctValues(string $column): array
    {
        return Submission::query()
            ->select($column)
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column)
            ->all();
    }

    /**
     * @return array<string, int>
     */
    private function stats(): array
    {
        return [
            'total' => Submission::count(),
            'married' => Submission::where('marital_status', 'married')->count(),
            'single' => Submission::where('marital_status', 'single')->count(),
            'today' => Submission::whereDate('created_at', now()->toDateString())->count(),
        ];
    }
}

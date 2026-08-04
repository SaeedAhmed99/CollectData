<?php

namespace App\Http\Controllers;

use App\Models\AcademicQualification;
use App\Models\Department;
use App\Models\JobGrade;
use App\Models\ManageData;
use App\Models\Specialization;
use Illuminate\Http\Request;

class ManageDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = ManageData::query();

    if ($request->name) {
        $query->where('name', 'like', '%' . $request->name . '%');
    }

    // if ($request->job_number) {
    //     $query->where('job_number', 'like', '%' . $request->job_number . '%');
    // }

    // if ($request->financial_number) {
    //     $query->where('financial_number', 'like', '%' . $request->financial_number . '%');
    // }

    if ($request->id_number) {
        $query->where('id_number', 'like', '%' . $request->id_number . '%');
    }

    if ($request->phone_number) {
        $query->where('phone_number', 'like', '%' . $request->phone_number . '%');
    }

    if ($request->dob) {
        $query->where('dob', $request->dob);
    }

    if ($request->number_of_children) {
        $query->where('number_of_children', $request->number_of_children);
    }

    if ($request->the_administration_he_works_in) {
        $query->where('the_administration_he_works_in', $request->the_administration_he_works_in);
    }

    if ($request->academic_qualification) {
        $query->where('academic_qualification', 'like', '%' . $request->academic_qualification . '%');
    }

    if ($request->job_grade) {
        $query->where('job_grade', $request->job_grade);
    }

    if ($request->rank_date) {
        $query->where('rank_date', $request->rank_date);
    }

    if ($request->appointment_date) {
        $query->where('appointment_date', $request->appointment_date);
    }

    if ($request->marital_status) {
        $query->where('marital_status', $request->marital_status);
    }

    if ($request->gender) {
        $query->where('gender', $request->gender);
    }

    $records = $query->orderBy('created_at', 'desc')->paginate(20);

    $departments = Department::orderBy('created_at', 'desc')->get();
    $jobGrades = JobGrade::orderBy('created_at', 'desc')->get();
    $academicQualification = AcademicQualification::orderBy('created_at', 'desc')->get();
    $specializations = Specialization::orderBy('created_at', 'desc')->get();

    return view('dashboard', compact('records', 'departments', 'jobGrades', 'academicQualification', 'specializations'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',

                // 'job_number' => 'required|string|max:50|unique:manage_data,job_number',
                // 'financial_number' => 'required|string|max:50|unique:manage_data,financial_number',

                'id_number' => 'required|digits:9|unique:manage_data,id_number',

                'the_administration_he_works_in' => 'required|string|max:255',
                'academic_qualification' => 'required|string|max:255',
                'specialization' => 'required',
                'job_grade' => 'required|string|max:100',

                'marital_status' => 'required|in:married,single',
                'gender' => 'required|in:male,female',

                'number_of_children' => 'required|integer|min:0',
                'dob' => 'required|date',
                'appointment_date' => 'required|date',
                'rank_date' => 'required|date',
                'phone_number' => 'required|regex:/^[0-9]{10}$/',
            ],
            [
                'name.required' => 'الاسم مطلوب',

                // 'job_number.required' => 'الرقم الوظيفي مطلوب',
                // 'job_number.unique' => 'الرقم الوظيفي مستخدم مسبقاً',

                // 'financial_number.required' => 'الرقم المالي مطلوب',
                // 'financial_number.unique' => 'الرقم المالي مستخدم مسبقاً',

                'id_number.required' => 'رقم الهوية مطلوب',
                'id_number.digits' => 'رقم الهوية يجب أن يكون 9 أرقام',
                'id_number.unique' => 'رقم الهوية مستخدم مسبقاً',

                'the_administration_he_works_in.required' => 'الإدارة مطلوبة',

                'academic_qualification.required' => 'المؤهل مطلوب',
                'specialization.required' => 'التخصص مطلوب',

                'job_grade.required' => 'الدرجة مطلوبة',

                'marital_status.required' => 'الحالة الاجتماعية مطلوبة',
                'marital_status.in' => 'الحالة الاجتماعية غير صحيحة',

                'gender.required' => 'الجنس مطلوب',
                'gender.in' => 'الجنس غير صحيح',

                'number_of_children.required' => 'عدد الأبناء مطلوب',
                'number_of_children.integer' => 'عدد الأبناء يجب أن يكون رقم',
                'number_of_children.min' => 'عدد الأبناء لا يمكن أن يكون أقل من 0',

                'dob.required' => 'تاريخ الميلاد مطلوب',
                'dob.date' => 'تاريخ الميلاد غير صحيح',
                'rank_date.required' => 'تاريخ الرتبة مطلوب',
                'rank_date.date' => 'تاريخ الرتبة غير صحيح',
                'appointment_date.required' => 'تاريخ التعيين مطلوب',
                'appointment_date.date' => 'تاريخ التعيين غير صحيح',

                'phone_number.required' => 'رقم الهاتف مطلوب',
                'phone_number.regex' => 'رقم الهاتف يجب أن يكون 10 أرقام',
            ]
        );

        try {
            ManageData::create($validated);

            return redirect()->back()->with('success', 'تمت الإضافة بنجاح 🎉');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحفظ ❌');
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(ManageData $manageData)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManageData $manageData)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // 🔹 Validation
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                // 'job_number' => 'required|string|max:50|unique:manage_data,job_number,' . $id,
                // 'financial_number' => 'required|string|max:50|unique:manage_data,financial_number,' . $id,
                'id_number' => 'required|string|max:50|unique:manage_data,id_number,' . $id,
                'the_administration_he_works_in' => 'required|string|max:255',
                'academic_qualification' => 'required|string|max:255',
                'specialization' => 'required',
                'job_grade' => 'required|string|max:100',
                'marital_status' => 'required|in:married,single',
                'gender' => 'required|in:male,female',
                'number_of_children' => 'required|integer|min:0',
                'dob' => 'required|date',
                'appointment_date' => 'required|date',
                'rank_date' => 'required|date',
                'phone_number' => 'required|regex:/^[0-9]{10}$/',
            ],
            [
                'name.required' => 'الاسم مطلوب',
                // 'job_number.required' => 'الرقم الوظيفي مطلوب',
                // 'job_number.unique' => 'الرقم الوظيفي مستخدم مسبقاً',
                // 'financial_number.required' => 'الرقم المالي مطلوب',
                // 'financial_number.unique' => 'الرقم المالي مستخدم مسبقاً',
                'id_number.required' => 'رقم الهوية مطلوب',
                'id_number.unique' => 'رقم الهوية مستخدم مسبقاً',
                'the_administration_he_works_in.required' => 'الإدارة مطلوبة',
                'academic_qualification.required' => 'المؤهل مطلوب',
                'specialization.required' => 'التخصص مطلوب',
                'job_grade.required' => 'الدرجة مطلوبة',
                'marital_status.required' => 'الحالة الاجتماعية مطلوبة',
                'marital_status.in' => 'الحالة الاجتماعية غير صحيحة',
                'gender.required' => 'الجنس مطلوب',
                'gender.in' => 'الجنس غير صحيح',
                'number_of_children.required' => 'عدد الأبناء مطلوب',
                'number_of_children.integer' => 'عدد الأبناء يجب أن يكون رقم',
                'number_of_children.min' => 'عدد الأبناء لا يمكن أن يكون أقل من 0',
                'dob.required' => 'تاريخ الميلاد مطلوب',
                'dob.date' => 'تاريخ الميلاد غير صحيح',
                'phone_number.required' => 'رقم الهاتف مطلوب',
                'phone_number.regex' => 'رقم الهاتف يجب أن يكون 10 أرقام',
                'rank_date.required' => 'تاريخ الرتبة مطلوب',
                'rank_date.date' => 'تاريخ الرتبة غير صحيح',
                'appointment_date.required' => 'تاريخ التعيين مطلوب',
                'appointment_date.date' => 'تاريخ التعيين غير صحيح',
            ]
        );

        try {
            $record = ManageData::findOrFail($id);

            $record->update($validated);

            return redirect()->back()->with('success', 'تم التعديل بنجاح ✏️');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء التعديل ❌');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $record = ManageData::findOrFail($id);

            $record->delete();

            return redirect()->back()->with('success', 'تم حذف البيانات بنجاح 🗑️');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحذف ❌');
        }
    }


    public function storeDepartment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Department::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'تم إضافة الإدارة');
    }

    public function storeAcademicQualification(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        AcademicQualification::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'تم إضافة المؤهل العلمي');
    }

    public function storeSpecialization(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Specialization::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'تم إضافة التخصص');
    }

    public function storeJobGrade(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        JobGrade::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'تم إضافة الدرجة');
    }

    public function deleteDepartment($id)
    {
        Department::findOrFail($id)->delete();

        return back()->with('success', 'تم حذف الإدارة');
    }

    public function deleteAcademicQualification($id)
    {
        AcademicQualification::findOrFail($id)->delete();

        return back()->with('success', 'تم حذف المؤهل العلمي');
    }

    public function deleteSpecialization($id)
    {
        Specialization::findOrFail($id)->delete();

        return back()->with('success', 'تم حذف التخصص');
    }

    public function deleteJobGrade($id)
    {
        JobGrade::findOrFail($id)->delete();

        return back()->with('success', 'تم حذف الدرجة');
    }
}

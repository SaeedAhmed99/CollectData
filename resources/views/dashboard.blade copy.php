<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            text-align: right;
        }

        .table-responsive {
            max-height: 500px;
            overflow-y: auto;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            
         <div class="d-flex align-items-center gap-3">
            <h3 class="fw-bold mb-0">إدارة البيانات</h3>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                </button>
            </form>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="bi bi-search"></i>
            </button>

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#academicQualificationModal">
                + إضافة مؤهل علمي
            </button>

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#deptModal">
                + إضافة إدارة
            </button>

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#gradeModal">
                + إضافة رتبة
            </button>

            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                + إضافة
            </button>
        </div>

    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <div class="card shadow-sm"> 
    <div class="card-body table-responsive">
        <table id="table" class="table table-bordered table-hover align-middle text-center">
            
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>رقم الهوية</th>
                    <th>رقم الجوال</th>
                    <th>تاريخ الميلاد</th>
                    <th>عدد الابناء</th>
                    <th>الرقم الوظيفي</th>
                    <th>الرقم المالي</th>
                    <th>الإدارة</th>
                    <th>المؤهل العلمي</th>
                    <th>الرتبة</th>
                    <th>الحالة</th>
                    <th>الجنس</th>
                    <th>الإجراء</th>
                </tr>
            </thead>

            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>
                            {{ ($records->currentPage() - 1) * $records->perPage() + $loop->iteration }}
                        </td>
                        <td>{{ $record->name }}</td>
                        <td>{{ $record->id_number }}</td>
                        <td>{{ $record->phone_number }}</td>
                        <td>{{ $record->dob }}</td>
                        <td>{{ $record->number_of_children }}</td>
                        <td>{{ $record->job_number }}</td>
                        <td>{{ $record->financial_number }}</td>
                        <td>{{ $record->the_administration_he_works_in }}</td>
                        <td>{{ $record->academic_qualification }}</td>
                        <td>{{ $record->job_grade }}</td>
                        <td>
                            @if ($record->marital_status == 'single')
                                أعزب
                            @else
                                متزوج
                            @endif
                        </td>
                        <td>
                            @if ($record->gender == 'male')
                                ذكر
                            @else
                                أنتثى
                            @endif
                        </td>
                        <td>

                            <button class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $record->id }}">
                                تعديل
                            </button>

                            <form action="{{ route('manage-data.destroy', $record->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-danger btn-sm btn-delete">
                                    حذف
                                </button>
                            </form>

                        </td>
                    </tr>

                    <!-- Modal -->
                    <div class="modal fade" id="editModal{{ $record->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="{{ route('manage-data.update', $record->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">تعديل</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <label class="form-label">الاسم</label><span class="text-danger">*</span>
                                        <input type="text" name="name" class="form-control mb-2" value="{{ $record->name }}">

                                        <label class="form-label">رقم الهوية</label><span class="text-danger">*</span>
                                        <input type="text" name="id_number" class="form-control mb-2" value="{{ $record->id_number }}">

                                        <label class="form-label">رقم الجوال</label><span class="text-danger">*</span>
                                        <input type="text" name="phone_number" value="{{ $record->phone_number }}" class="form-control mb-2" required>

                                        <label class="form-label">تاريخ الميلاد</label><span class="text-danger">*</span>
                                        <input type="date" name="dob" value="{{ $record->dob }}" class="form-control mb-2" required>

                                        <label class="form-label">عدد الابناء</label><span class="text-danger">*</span>
                                        <input type="number" name="number_of_children" value="{{ $record->number_of_children }}" class="form-control mb-2" required>


                                        <label class="form-label">الرقم الوظيفي</label><span class="text-danger">*</span>
                                        <input type="text" name="job_number" class="form-control mb-2" value="{{ $record->job_number }}">

                                        <label class="form-label">الرقم المالي</label><span class="text-danger">*</span>
                                        <input type="text" name="financial_number" class="form-control mb-2" value="{{ $record->financial_number }}">

                                        
                                        <label class="form-label">الإدارة العاملة بها</label><span class="text-danger">*</span>
                                        <select name="the_administration_he_works_in" class="form-control mb-2" required>
                                            <option value="">اختر الإدارة</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->name }}"
                                                    {{ $record->the_administration_he_works_in == $dept->name ? 'selected' : '' }}>
                                                    {{ $dept->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <label class="form-label">المؤهل العلمي</label><span class="text-danger">*</span>
                                        <select name="academic_qualification" class="form-control mb-2" required>
                                            <option value="">اختر المؤهل العلمي</option>

                                            @php
                                                $exists = collect($academicQualification)->contains('name', $record->academic_qualification);
                                            @endphp

                                            {{-- إذا القيمة مش موجودة نضيفها --}}
                                            @if(!$exists && !empty($record->academic_qualification))
                                                <option value="{{ $record->academic_qualification }}" selected>
                                                    {{ $record->academic_qualification }}
                                                </option>
                                            @endif

                                            {{-- الخيارات الأساسية --}}
                                            @foreach($academicQualification as $item)
                                                <option value="{{ $item->name }}"
                                                    {{ $record->academic_qualification == $item->name ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach

                                        </select>

                                        <label class="form-label">الدرجة الوظيفية</label><span class="text-danger">*</span>
                                        <select name="job_grade" class="form-control mb-2" required>
                                            <option value="">اختر الدرجة</option>
                                            @foreach($jobGrades as $grade)
                                                <option value="{{ $grade->name }}"
                                                    {{ $record->job_grade == $grade->name ? 'selected' : '' }}>
                                                    {{ $grade->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <label class="form-label">الحالة الاجتماعية</label><span class="text-danger">*</span>
                                        <select name="marital_status" class="form-control mb-2" required>
                                            <option value="">اختار الحالة الاجتماعية</option>
                                            <option value="married" {{ $record->marital_status == 'married' ? 'selected' : '' }}>متزوج</option>
                                            <option value="single" {{ $record->marital_status == 'single' ? 'selected' : '' }}>أعزب</option>
                                        </select>

                                        <label class="form-label">الجنس</label><span class="text-danger">*</span>
                                        <select name="gender" class="form-control mb-2" required>
                                            <option value="">اختار الجنس</option>
                                            <option value="male" {{ $record->gender == 'male' ? 'selected' : '' }}>ذكر</option>
                                            <option value="female" {{ $record->gender == 'female' ? 'selected' : '' }}>أنثى</option>
                                        </select>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">حفظ</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @endforeach
            </tbody>

        </table>

        <div class="mt-3">
            {{ $records->links() }}
        </div>

    </div>
</div>
</div>

<!-- 🔹 Modal إضافة -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('manage-data.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">إضافة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label class="form-label">الاسم</label><span class="text-danger">*</span>
                    <input type="text" name="name" class="form-control mb-2" required>

                    <label class="form-label">رقم الهوية</label><span class="text-danger">*</span>
                    <input type="text"
                        name="id_number"
                        class="form-control mb-2"
                        required
                        maxlength="9"
                        pattern="\d{9}"
                        title="يجب إدخال 9 أرقام فقط">

                    <label class="form-label">رقم الجوال</label><span class="text-danger">*</span>
                    <input type="text" name="phone_number" class="form-control mb-2" required>

                    <label class="form-label">تاريخ الميلاد</label><span class="text-danger">*</span>
                    <input type="date" name="dob" class="form-control mb-2" required>

                    <label class="form-label">عدد الابناء</label><span class="text-danger">*</span>
                    <input type="number" name="number_of_children" class="form-control mb-2" required>

                    <label class="form-label">الرقم الوظيفي</label><span class="text-danger">*</span>
                    <input type="text" name="job_number" class="form-control mb-2" required>

                    <label class="form-label">الرقم المالي</label><span class="text-danger">*</span>
                    <input type="text" name="financial_number" class="form-control mb-2" required>

                    

                    <label>الإدارة العاملة بها</label><span class="text-danger">*</span>
                    <select name="the_administration_he_works_in" class="form-control mb-2" required>
                        <option value="">اختر الإدارة</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->name }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>


                    <label class="form-label">المؤهل العلمي</label><span class="text-danger">*</span>
                    <select name="academic_qualification" class="form-control mb-2" required>
                        <option value="">اختر المؤهل العلمي</option>
                        @foreach($academicQualification as $item)
                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                        @endforeach
                    </select>

                    <label>الدرجة الوظيفية</label> <span class="text-danger">*</span>
                    <select name="job_grade" class="form-control mb-2" required>
                        <option value="">اختر الدرجة</option>
                        @foreach($jobGrades as $grade)
                            <option value="{{ $grade->name }}">{{ $grade->name }}</option>
                        @endforeach
                    </select>

                    <label class="form-label">الحالة الاجتماعية</label><span class="text-danger">*</span>
                    <select name="marital_status" class="form-control mb-2" required>
                        <option value="">اختار الحالة الاجتماعية</option>
                        <option value="married">متزوج</option>
                        <option value="single">أعزب</option>
                    </select>

                    <label class="form-label">الجنس</label><span class="text-danger">*</span>
                    <select name="gender" class="form-control mb-2" required>
                        <option value="">اختار الجنس</option>
                        <option value="male">ذكر</option>
                        <option value="female">أنثى</option>
                    </select>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="deptModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('departments.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">إضافة إدارة</h5>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="اسم الإدارة">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">حفظ</button>
                </div>

            </form>

            <div class="p-3">
                <h6>الإدارات الموجودة:</h6>
                <ul>
                    @foreach($departments as $dept)
                        <div class="d-flex justify-content-between align-items-center mb-2 border p-2 rounded">

                            <span>{{ $dept->name }}</span>

                            <form action="{{ route('departments.delete', $dept->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-sm btn-danger btn-delete">
                                    حذف
                                </button>
                            </form>

                        </div>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="academicQualificationModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('academic.qualification.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">إضافة مؤهل علمي</h5>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="اسم المؤهل">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">حفظ</button>
                </div>

            </form>

            <div class="p-3">
                <h6>المؤهلات الموجودة:</h6>
                <ul>
                    @foreach($academicQualification as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2 border p-2 rounded">

                            <span>{{ $item->name }}</span>

                            <form action="{{ route('academic.qualification.delete', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-sm btn-danger btn-delete">
                                    حذف
                                </button>
                            </form>

                        </div>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="gradeModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('job-grades.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">إضافة رتبة</h5>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="اسم الدرجة">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">حفظ</button>
                </div>

            </form>

            <div class="p-3">
                <h6>الدرجات الموجودة:</h6>
                <ul>
                    @foreach($jobGrades as $grade)
                        <div class="d-flex justify-content-between align-items-center mb-2 border p-2 rounded">

                            <span>{{ $grade->name }}</span>

                            <form action="{{ route('job-grades.delete', $grade->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-sm btn-danger btn-delete">
                                    حذف
                                </button>
                            </form>

                        </div>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="filterModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form method="GET" action="{{ route('dashboard') }}">

                <div class="modal-header">
                    <h5 class="modal-title">فلترة البيانات</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-2">

                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="الاسم"
                               value="{{ request('name') }}">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="job_number" class="form-control" placeholder="الرقم الوظيفي"
                               value="{{ request('job_number') }}">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="financial_number" class="form-control" placeholder="الرقم المالي"
                               value="{{ request('financial_number') }}">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="id_number" class="form-control" placeholder="رقم الهوية"
                               value="{{ request('id_number') }}">
                    </div>

                    <div class="col-md-6">
                        <select name="the_administration_he_works_in" class="form-control">
                            <option value="">الإدارة</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->name }}"
                                    {{ request('the_administration_he_works_in') == $dept->name ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="academic_qualification" class="form-control" placeholder="المؤهل"
                               value="{{ request('academic_qualification') }}">
                    </div>

                    <div class="col-md-6">
                        <select name="job_grade" class="form-control">
                            <option value="">الدرجة الوظيفية</option>
                            @foreach($jobGrades as $grade)
                                <option value="{{ $grade->name }}"
                                    {{ request('job_grade') == $grade->name ? 'selected' : '' }}>
                                    {{ $grade->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <select name="marital_status" class="form-control">
                            <option value="">الحالة الاجتماعية</option>
                            <option value="married" {{ request('marital_status') == 'married' ? 'selected' : '' }}>متزوج</option>
                            <option value="single" {{ request('marital_status') == 'single' ? 'selected' : '' }}>أعزب</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <select name="gender" class="form-control">
                            <option value="">الجنس</option>
                            <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                            <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">تطبيق الفلتر</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">إعادة تعيين</a>
                </div>

            </form>

        </div>
    </div>
</div>


<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<!-- 🔹 DataTable -->
<script>
    $(document).ready(function () {
        $('#table').DataTable({
            dom: '<"d-flex justify-content-between align-items-center mb-3"Bf>rtip',
            buttons: [
                {
                    extend: 'print',
                    text: '<i class="bi bi-printer"></i> طباعة',
                    className: 'btn btn-dark btn-sm'
                }
            ],
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json"
            },
            searching: false,   
            lengthChange: false, 
            paging: false,
            info: false      
        });
    });
</script>

<!-- 🔹 حذف SweetAlert -->
<script>
    $(document).on('click', '.btn-delete', function () {
        let form = $(this).closest('form');

        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لن تتمكن من التراجع!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>




<!-- 🔹 رسائل -->
@if(session('success'))
<script>
    Swal.fire('نجاح', "{{ session('success') }}", 'success');
</script>
@endif

@if(session('error'))
<script>
    Swal.fire('خطأ', "{{ session('error') }}", 'error');
</script>
@endif

</body>
</html>
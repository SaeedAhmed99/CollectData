<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- jQuery + Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        .table {
            white-space: nowrap;
        }

        .table thead {
            background: #1f2937;
            color: #fff;
        }

        .table tbody tr:hover {
            background: #f1f5f9;
        }

        .table-responsive {
            max-height: 600px;
            overflow: auto;
        }

        .action-btn {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: none;
            color: #fff;
        }

        .btn-edit { background: #f59e0b; }
        .btn-delete-icon { background: #ef4444; }

        .btn-edit:hover { background: #d97706; }
        .btn-delete-icon:hover { background: #dc2626; }

        .page-title {
            font-weight: bold;
            color: #1f2937;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="mb-4">

    <!-- العنوان والخروج -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="page-title mb-0">📊 إدارة البيانات</h3>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
            </button>
        </form>
    </div>

    <!-- أزرار الإضافة والفلترة -->
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-primary" data-bs-toggle="modal" title="فلتر" data-bs-target="#filterModal">
            <i class="bi bi-funnel"></i>
        </button>

        <button class="btn btn-outline-primary" data-bs-toggle="modal" title="إضافة تخصص" data-bs-target="#specializationModal">
            <i class="bi bi-collection"></i>
        </button>
        
        <button class="btn btn-outline-primary" data-bs-toggle="modal" title="أضافة مؤهل علمي" data-bs-target="#academicQualificationModal">
            <i class="bi bi-mortarboard"></i>
        </button>

        <button class="btn btn-outline-primary" data-bs-toggle="modal" title="إضافة إدارة" data-bs-target="#deptModal">
            <i class="bi bi-diagram-3"></i>
        </button>

        <button class="btn btn-outline-primary" data-bs-toggle="modal" title="إضافة رتبة" data-bs-target="#gradeModal">
            <i class="bi bi-award"></i>
        </button>

        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> إضافة
        </button>
    </div>

</div>
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="{{ route('manage-data.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">إضافة موظف جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">الرتبة<span class="text-danger">*</span></label>
                            <select name="job_grade" class="form-control" required>
                                <option value="">اختر الرنبة</option>
                                @foreach($jobGrades as $grade)
                                    <option value="{{ $grade->name }}">{{ $grade->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- الاسم ورقم الهوية -->
                        <div class="col-md-6">
                            <label class="form-label">الاسم <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الهوية <span class="text-danger">*</span></label>
                            <input type="text" name="id_number" class="form-control" required maxlength="9" pattern="\d{9}" title="يجب إدخال 9 أرقام فقط">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">تاريخ الميلاد <span class="text-danger">*</span></label>
                            <input type="date" name="dob" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">الإدارة العاملة بها <span class="text-danger">*</span></label>
                            <select name="the_administration_he_works_in" class="form-control" required>
                                <option value="">اختر الإدارة</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->name }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">تاريخ التعيين <span class="text-danger">*</span></label>
                            <input type="date" name="appointment_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">المؤهل العلمي <span class="text-danger">*</span></label>
                            <select name="academic_qualification" class="form-control" required>
                                <option value="">اختر المؤهل العلمي</option>
                                @foreach($academicQualification as $item)
                                    <option value="{{ $item->name }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">التخصص <span class="text-danger">*</span></label>
                            <select name="specialization" class="form-control" required>
                                <option value="">اختر التخصص</option>
                                @foreach($specializations as $item)
                                    <option value="{{ $item->name }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">تاريخ الرتبة <span class="text-danger">*</span></label>
                            <input type="date" name="rank_date" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الحالة الاجتماعية <span class="text-danger">*</span></label>
                            <select name="marital_status" class="form-control" required>
                                <option value="">اختار الحالة الاجتماعية</option>
                                <option value="married">متزوج</option>
                                <option value="single">أعزب</option>
                            </select>
                        </div>

   
                        <div class="col-md-6">
                            <label class="form-label">عدد الأبناء <span class="text-danger">*</span></label>
                            <input type="number" name="number_of_children" class="form-control" required>
                        </div>
                        {{-- <div class="col-md-6">
                            <label class="form-label">الرقم الوظيفي <span class="text-danger">*</span></label>
                            <input type="text" name="job_number" class="form-control" required>
                        </div> --}}

                        <!-- الرقم المالي والإدارة -->
                        {{-- <div class="col-md-6">
                            <label class="form-label">الرقم المالي <span class="text-danger">*</span></label>
                            <input type="text" name="financial_number" class="form-control" required>
                        </div> --}}
                        
                        <div class="col-md-6">
                            <label class="form-label">الجنس <span class="text-danger">*</span></label>
                            <select name="gender" class="form-control" required>
                                <option value="">اختار الجنس</option>
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الجوال <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" class="form-control" required>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>

            </form>

        </div>
    </div>
</div>
<div class="modal fade" id="gradeModal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <!-- إضافة رتبة -->
            <form action="{{ route('job-grades.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة رتبة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم الدرجة <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="مثال: مدير أول" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">حفظ</button>
                </div>
            </form>

            <!-- عرض الدرجات الموجودة -->
            <div class="p-3 border-top">
                <h6 class="mb-3">الرتب الموجودة:</h6>
                <div class="list-group">
                    @foreach($jobGrades as $grade)
                        <div class="d-flex justify-content-between align-items-center list-group-item mb-2 rounded">
                            <span>{{ $grade->name }}</span>
                            <form action="{{ route('job-grades.delete', $grade->id) }}" method="POST" class="mb-0">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete" title="حذف">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="deptModal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <!-- إضافة إدارة -->
            <form action="{{ route('departments.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة إدارة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم الإدارة <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="مثال: الموارد البشرية" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">حفظ</button>
                </div>
            </form>

            <!-- عرض الإدارات الموجودة -->
            <div class="p-3 border-top">
                <h6 class="mb-3">الإدارات الموجودة:</h6>
                <div class="list-group">
                    @foreach($departments as $dept)
                        <div class="d-flex justify-content-between align-items-center list-group-item mb-2 rounded">
                            <span>{{ $dept->name }}</span>
                            <form action="{{ route('departments.delete', $dept->id) }}" method="POST" class="mb-0">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete" title="حذف">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="specializationModal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <!-- إضافة مؤهل علمي -->
            <form action="{{ route('specialization.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة تخصص جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم التخصص <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="مثال: حقوق ... طب..... هندسة ...  إلخ" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">حفظ</button>
                </div>
            </form>

            <!-- عرض المؤهلات الموجودة -->
            <div class="p-3 border-top">
                <h6 class="mb-3">التخصصات الموجودة:</h6>
                <div class="list-group">
                    @foreach($specializations as $item)
                        <div class="d-flex justify-content-between align-items-center list-group-item mb-2 rounded">
                            <span>{{ $item->name }}</span>
                            <form action="{{ route('specialization.delete', $item->id) }}" method="POST" class="mb-0">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete" title="حذف">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="academicQualificationModal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <!-- إضافة مؤهل علمي -->
            <form action="{{ route('academic.qualification.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة مؤهل علمي جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم المؤهل <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="مثال: بكالوريوس" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">حفظ</button>
                </div>
            </form>

            <!-- عرض المؤهلات الموجودة -->
            <div class="p-3 border-top">
                <h6 class="mb-3">المؤهلات الموجودة:</h6>
                <div class="list-group">
                    @foreach($academicQualification as $item)
                        <div class="d-flex justify-content-between align-items-center list-group-item mb-2 rounded">
                            <span>{{ $item->name }}</span>
                            <form action="{{ route('academic.qualification.delete', $item->id) }}" method="POST" class="mb-0">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete" title="حذف">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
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

                <div class="modal-body">
                    <div class="row g-3">

                        <!-- الدرجة الوظيفية -->
                        <div class="col-md-6">
                            <label class="form-label">الرتبة</label>
                            <select name="job_grade" class="form-control">
                                <option value="">اختر الرتبة</option>
                                @foreach($jobGrades as $grade)
                                    <option value="{{ $grade->name }}"
                                        {{ request('job_grade') == $grade->name ? 'selected' : '' }}>
                                        {{ $grade->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label class="form-label">الاسم</label>
                            <input type="text" name="name" class="form-control" placeholder="الاسم"
                                   value="{{ request('name') }}">
                        </div>

                        <!-- الرقم الوظيفي -->
                        {{-- <div class="col-md-6">
                            <label class="form-label">الرقم الوظيفي</label>
                            <input type="text" name="job_number" class="form-control" placeholder="الرقم الوظيفي"
                                   value="{{ request('job_number') }}">
                        </div> --}}

                        <!-- الرقم المالي -->
                        {{-- <div class="col-md-6">
                            <label class="form-label">الرقم المالي</label>
                            <input type="text" name="financial_number" class="form-control" placeholder="الرقم المالي"
                                   value="{{ request('financial_number') }}">
                        </div> --}}

                        <!-- رقم الهوية -->
                        <div class="col-md-6">
                            <label class="form-label">رقم الهوية</label>
                            <input type="text" name="id_number" class="form-control" placeholder="رقم الهوية"
                                   value="{{ request('id_number') }}">
                        </div>
                        <!-- تاريخ الميلاد -->
                        <div class="col-md-6">
                            <label class="form-label">تاريخ الميلاد</label>
                            <input type="date" name="dob" class="form-control" value="{{ request('dob') }}">
                        </div>
                        <!-- الإدارة -->
                        <div class="col-md-6">
                            <label class="form-label">الإدارة</label>
                            <select name="the_administration_he_works_in" class="form-control">
                                <option value="">اختر الإدارة</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->name }}"
                                        {{ request('the_administration_he_works_in') == $dept->name ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">تاريخ التعيين</label>
                            <input type="date" name="appointment_date" value="{{ request('appointment_date') }}" class="form-control">
                        </div>
                        <!-- المؤهل العلمي -->
                        <div class="col-md-6">
                            <label class="form-label">المؤهل العلمي</label>
                            {{-- <input type="text" name="academic_qualification" class="form-control" placeholder="المؤهل"
                                   value="{{ request('academic_qualification') }}"> --}}
                             <select name="academic_qualification" class="form-control">
                                <option value="">اختر المؤهل العلمي</option>
                                @foreach($academicQualification as $item)
                                    <option value="{{ $item->name }}"
                                        {{ request('academic_qualification') == $item->name ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">التخصص</label>
                            <select name="specialization" class="form-control">
                                <option value="">اختر التخصص</option>
                                @foreach($specializations as $item)
                                    <option value="{{ $item->name }}"
                                        {{ request('specialization') == $item->name ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">تاريخ الرتبة</label>
                            <input type="date" name="rank_date" value="{{ request('rank_date') }}" class="form-control">
                        </div>
                        <!-- الحالة الاجتماعية -->
                        <div class="col-md-6">
                            <label class="form-label">الحالة الاجتماعية</label>
                            <select name="marital_status" class="form-control">
                                <option value="">اختر الحالة</option>
                                <option value="married" {{ request('marital_status') == 'married' ? 'selected' : '' }}>متزوج</option>
                                <option value="single" {{ request('marital_status') == 'single' ? 'selected' : '' }}>أعزب</option>
                            </select>
                        </div>
                        <!-- عدد الأبناء -->
                        <div class="col-md-6">
                            <label class="form-label">عدد الأبناء</label>
                            <input type="number" name="number_of_children" class="form-control" 
                                   value="{{ request('number_of_children') }}">
                        </div>
                        <!-- الجنس -->
                        <div class="col-md-6">
                            <label class="form-label">الجنس</label>
                            <select name="gender" class="form-control">
                                <option value="">اختر الجنس</option>
                                <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                            </select>
                        </div>
                        <!-- رقم الجوال -->
                        <div class="col-md-6">
                            <label class="form-label">رقم الجوال</label>
                            <input type="text" name="phone_number" class="form-control" placeholder="رقم الجوال"
                                   value="{{ request('phone_number') }}">
                        </div>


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
    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table id="table" class="table align-middle text-center">
                <thead>
                <tr>
                    <th>#</th>
                    <th>الرتبة</th>
                    <th>الاسم</th>
                    <th>رقم الهوية</th>
                    <th>الميلاد</th>
                    <th>الإدارة</th>
                    <th>تاريخ التعيين</th>
                    <th>المؤهل</th>
                    <th>التخصص</th>
                    <th>تاريخ الرتبة</th>
                    <th>الحالة</th>
                    <th>الأبناء</th>
                    <th>الجنس</th>
                    <th>الجوال</th>
                    
                    
                    {{-- <th>الوظيفي</th>
                    <th>المالي</th> --}}
                    
                    <th>الإجراء</th>
                </tr>
                </thead>

                <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ ($records->currentPage()-1)*$records->perPage()+$loop->iteration }}</td>
                        <td>{{ $record->job_grade }}</td>
                        <td>{{ $record->name }}</td>
                        <td>{{ $record->id_number }}</td>
                        <td>{{ $record->dob }}</td>
                        <td>{{ $record->the_administration_he_works_in }}</td>
                        <td>{{ $record->appointment_date }}</td>
                        <td>{{ $record->academic_qualification }}</td>
                        <td>{{ $record->specialization }}</td>
                        <td>{{ $record->rank_date }}</td>
                        <td>{{ $record->marital_status == 'single' ? 'أعزب' : 'متزوج' }}</td>
                        <td>{{ $record->number_of_children }}</td>
                        <td>{{ $record->gender == 'male' ? 'ذكر' : 'أنثى' }}</td>
                        <td>{{ $record->phone_number }}</td>
                        
                        
                        {{-- <td>{{ $record->job_number }}</td>
                        <td>{{ $record->financial_number }}</td> --}}
                        <!-- Actions -->
                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <button class="action-btn btn-edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $record->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <form action="{{ route('manage-data.destroy',$record->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button" class="action-btn btn-delete-icon btn-delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    <!-- Modal -->
                    <div class="modal fade" id="editModal{{ $record->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <form action="{{ route('manage-data.update', $record->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">✏️ تعديل البيانات</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">الرتبة <span class="text-danger">*</span></label>
                                                <select name="job_grade" class="form-select" required>
                                                    <option value="">اختر الرتبة</option>
                                                    @foreach($jobGrades as $grade)
                                                        <option value="{{ $grade->name }}"
                                                            {{ $record->job_grade == $grade->name ? 'selected' : '' }}>
                                                            {{ $grade->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- الاسم + الهوية -->
                                            <div class="col-md-6">
                                                <label class="form-label">الاسم <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ $record->name }}" required>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">رقم الهوية <span class="text-danger">*</span></label>
                                                <input type="text" name="id_number" class="form-control"
                                                    value="{{ $record->id_number }}"
                                                    required maxlength="9" pattern="\d{9}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">تاريخ الميلاد <span class="text-danger">*</span></label>
                                                <input type="date" name="dob" class="form-control"
                                                    value="{{ $record->dob }}" required>
                                            </div>
                                            <!-- الإدارة -->
                                            <div class="col-md-6">
                                                <label class="form-label">الإدارة <span class="text-danger">*</span></label>
                                                <select name="the_administration_he_works_in" class="form-select" required>
                                                    <option value="">اختر الإدارة</option>
                                                    @foreach($departments as $dept)
                                                        <option value="{{ $dept->name }}"
                                                            {{ $record->the_administration_he_works_in == $dept->name ? 'selected' : '' }}>
                                                            {{ $dept->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">تاريخ التعيين <span class="text-danger">*</span></label>
                                                <input type="date" name="appointment_date" class="form-control"
                                                    value="{{ $record->appointment_date }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">المؤهل العلمي <span class="text-danger">*</span></label>
                                                <select name="academic_qualification" class="form-select" required>
                                                    <option value="">اختر المؤهل</option>

                                                    @php
                                                        $exists = collect($academicQualification)->contains('name', $record->academic_qualification);
                                                    @endphp

                                                    @if(!$exists && !empty($record->academic_qualification))
                                                        <option selected value="{{ $record->academic_qualification }}">
                                                            {{ $record->academic_qualification }}
                                                        </option>
                                                    @endif

                                                    @foreach($academicQualification as $item)
                                                        <option value="{{ $item->name }}"
                                                            {{ $record->academic_qualification == $item->name ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">التخصص <span class="text-danger">*</span></label>
                                                <select name="specialization" class="form-control" required>
                                                    <option value="">اختر التخصص</option>
                                                    @foreach($specializations as $item)
                                                        <option value="{{ $item->name }}"
                                                            {{ $record->specialization == $item->name ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">تاريخ الرتبة <span class="text-danger">*</span></label>
                                                <input type="date" name="rank_date" class="form-control"
                                                    value="{{ $record->rank_date }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">الحالة الاجتماعية <span class="text-danger">*</span></label>
                                                <select name="marital_status" class="form-select" required>
                                                    <option value="">اختر الحالة</option>
                                                    <option value="married" {{ $record->marital_status == 'married' ? 'selected' : '' }}>متزوج</option>
                                                    <option value="single" {{ $record->marital_status == 'single' ? 'selected' : '' }}>أعزب</option>
                                                </select>
                                            </div>
                                            <!-- عدد الأبناء -->
                                            <div class="col-md-6">
                                                <label class="form-label">عدد الأبناء <span class="text-danger">*</span></label>
                                                <input type="number" name="number_of_children" class="form-control"
                                                    value="{{ $record->number_of_children }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">الجنس <span class="text-danger">*</span></label>
                                                <select name="gender" class="form-select" required>
                                                    <option value="">اختر الجنس</option>
                                                    <option value="male" {{ $record->gender == 'male' ? 'selected' : '' }}>ذكر</option>
                                                    <option value="female" {{ $record->gender == 'female' ? 'selected' : '' }}>أنثى</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">رقم الجوال <span class="text-danger">*</span></label>
                                                <input type="text" name="phone_number" class="form-control"
                                                    value="{{ $record->phone_number }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer d-flex justify-content-between">
                                        <button type="submit" class="btn btn-success px-4">
                                            <i class="bi bi-check-circle"></i> حفظ
                                        </button>

                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                            إلغاء
                                        </button>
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


<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<!-- DataTable -->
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

<!-- Delete Alert -->
<script>
$(document).on('click','.btn-delete',function(){
    let form=$(this).closest('form');

    Swal.fire({
        title:'هل أنت متأكد؟',
        icon:'warning',
        showCancelButton:true,
        confirmButtonText:'نعم',
        cancelButtonText:'إلغاء'
    }).then((result)=>{
        if(result.isConfirmed){
            form.submit();
        }
    });
});
</script>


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
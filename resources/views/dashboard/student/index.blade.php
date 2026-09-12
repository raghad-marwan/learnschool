@extends('dashboard.master')
@section('title')
    مدرسة ليرن | الصفحة الرئيسية
@stop

@section('content')

    <main class="page-content">



         <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="stagesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ModalLabel">إضافة معلم جديد :</h5>
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                    </div>

                    <form  enctype="multipart/form-data" class="import-form" method="POST" id="import-form" action="{{ route('dash.student.import') }}">
                        <div class="modal-body">
                            <div class="container">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="mb-4 form-group">
                                    <label>   أضف ملف الإكسل</label>
                                    <input name="excel" type="file" class="form-control" placeholder="اسم الطالب الأول ">
                                    <div class="invalid-feedback"></div>
                                </div>


                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-success col-12 mb-2">إضافة</button>
                            <button type="button" class="btn btn-outline-secondary col-12 "
                                data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- add-modal --}}
        <!-- Modal 1: الشعب -->
        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="stagesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">إضافة معلم جديد :</h5>
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                    </div>

                    <form class="add-form" method="POST" id="add-form" action="{{ route('dash.student.add') }}">
                        <div class="modal-body">
                            <div class="container">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">





                                <div class="mb-4 form-group">
                                    <label> اسم الطالب الأول</label>
                                    <input name="first_name" type="text" class="form-control" placeholder="اسم الطالب الأول ">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-4 form-group">
                                    <label> اسم الطالب الثاني</label>
                                    <input name="last_name" type="text" class="form-control mb-2"
                                        placeholder=" اسم الطالب الثاني">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-4 form-group">
                                    <label> اسم ولي الأمر</label>
                                    <input name="perent_name" type="text" class="form-control mb-2"
                                        placeholder=" اسم  ولي الأمر">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="mb-4">
                                    <label>البريد الإلكتروني</label>
                                    <input id="email" name="email" type="email" class="form-control mb-2"
                                        placeholder="البريد الإلكتروني" required>
                                </div>

                                <div class="mb-4 form-group">
                                    <label>رقم هاتف ولي الأمر</label>
                                    <input name="perent_phone" class="form-control" placeholder="رقم الهاتف">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-4 form-group">
                                    <label>المرحلة الدراسية</label>
                                    <select name="grade" class="form-control">
                                        <option selected disabled> اختر المرحلة الدراسية</option>
                                        @foreach ($grades as $g)
                                            <option value="{{ $g->tag }}">{{ $g->name }}</option>
                                        @endforeach
                                    </select>

                                </div>


                                <div class="mb-4 form-group">
                                    <label>الشعب </label>
                                    <select name="section" class="form-control">
                                        <option selected disabled> اختر الشعبة</option>
                                        @foreach ($section as $t)
                                            <option value="{{ $t->id }}">{{ $t->name }} 'الشعبة'</option>
                                        @endforeach
                                    </select>

                                </div>


                                <div class="mb-4 form-group">
                                    <label>الجنس</label>
                                    <select name="gender" class="form-control">
                                        <option selected disabled>اختر الجنس</option>
                                        <option value="m">ذكر</option>
                                        <option value="fm">أنثى</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>


                                <!-- تم تصحيح birth_date إلى date_of_birth -->
                                <div class="mb-4 form-group">
                                    <label>تاريخ الميلاد</label>
                                    <input type="date" name="date_of_birth" class="form-control" name="count_section">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-success col-12 mb-2">إضافة</button>
                            <button type="button" class="btn btn-outline-secondary col-12 "
                                data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ///////////////////////////////////////////////// --}}
        {{-- update-modal --}}
        <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="stagesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">إضافة معلم</h5>
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                    </div>

                    <form class="update-form" method="POST" id="update-form" action="{{ route('dash.teacher.update') }}">
                        <div class="modal-body">
                            <div class="container">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="id" id="id">
                                <div class="mb-4">
                                    <label>الاسم الكامل</label>
                                    <input id="name" name="name" class="form-control" placeholder="الاسم الكامل"
                                        required>
                                </div>

                                <div class="mb-4">
                                    <label>البريد الإلكتروني</label>
                                    <input id="email" name="email" type="email" class="form-control mb-2"
                                        placeholder="البريد الإلكتروني" required>
                                </div>

                                <div class="mb-4">
                                    <label>رقم الهاتف</label>
                                    <input id="phone" name="phone" class="form-control" placeholder="رقم الهاتف"
                                        required>
                                </div>

                                <!-- تم تصحيح spec إلى spel -->
                                <div class="mb-4">
                                    <label>التخصص الجامعي</label>
                                    <input id="spel" name="spel" class="form-control"
                                        placeholder="التخصص الجامعي" required>
                                </div>

                                <!-- المؤهل العلمي (مطابق لـ qual وقيم الـ enum) -->
                                <div class="mb-4">
                                    <label>المؤهل العلمي</label>
                                    <select id="qual" name="qual" class="form-control" required>
                                        <option selected disabled>اختر المؤهل العلمي</option>
                                        <option value="d">دبلوم</option>
                                        <option value="b">بكلوريوس</option>
                                        <option value="m">ماجستير</option>
                                        <option value="dr">دكتوراه</option>
                                    </select>
                                </div>

                                <!-- الجنس (مطابق لـ gender وقيم الـ enum: m, fm) -->
                                <div class="mb-4">
                                    <label>الجنس</label>
                                    <select id="gender" name="gender" class="form-control" required>
                                        <option selected disabled>اختر الجنس</option>
                                        <option value="m">ذكر</option>
                                        <option value="fm">أنثى</option>
                                    </select>
                                </div>


                                <div class="mb-4">
                                    <label>الحالة</label>
                                    <select id="status" name="status" class="form-control" required>
                                        <option selected disabled>اختر الحالة</option>
                                        <option value="active">مغعل</option>
                                        <option value="inactive">غير مفعل</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label>تاريخ التعيين</label>
                                    <input id="hier_date" type="date" class="form-control" name="hier_date" required>
                                </div>

                                <!-- تم تصحيح birth_date إلى date_of_birth -->
                                <div class="mb-4">
                                    <label>تاريخ الميلاد</label>
                                    <input id="date_of_birth" type="date" name="date_of_birth" class="form-control"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-info col-12 mb-2">تعديل</button>
                            <button type="button" class="btn btn-outline-secondary col-12"
                                data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>














        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="row g-3 align-items-center">
                            <div class="col">
                                <h5 class="mb-0"> جميع الطلاب </h5>
                            </div>
                            <div class="col">
                                <div class="d-flex align-items-center justify-content-end gap-3 cursor-pointer">
                                    <div class="dropdown">
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                                            <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <input type="text" id="search-name" class="form-control search-input"
                                    placeholder="اسم المعلم ">
                            </div>
                            <div class="col-md-4 mb-3">
                                <input type="email" id="search-email" class="form-control search-input"
                                    placeholder="البريد الإلكتروني">
                            </div>
                            <div class="col-md-4 mb-3">
                                <input type="text" id="search-phone" class="form-control  search-input"
                                    placeholder="رقم الجوال">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mb-3">
                            <button type="submit" id="search-btn" class="btn btn-outline-success col-6">بحث</button>
                            <button type="reset" id="clear-btn" class="btn btn-outline-secondary col-6 ">تنظيف</button>
                        </div>

                        <button class="btn btn-primary col-12 mb-3 btn-add" data-bs-toggle="modal"
                            data-bs-target="#addModal">
                            إضافة طالب جديد
                        </button>

                          <button class="btn btn-primary col-12 mb-3 btn-add" data-bs-toggle="modal"
                            data-bs-target="#importModal">
                            إضافة  عبر الإكسل
                        </button>

                         <a  class="btn btn-primary col-12 mb-3 "  href="{{ route('dash.student.export') }}">

                              تصدير ملف إكسل
                         </a>

                        <div class="table-responsive">
                            <table id="datatable" class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>اسم الطالب الأول</th>
                                        <th>اسم الطالب الأخير </th>
                                        <th>  البريد الإلكتروني </th>
                                        <th>المرحلة الدراسية </th>
                                        <th>الشعب الدراسية </th>
                                        <th>اسم ولي أمر الطالب </th>
                                        <th>رقم هاتف ولي أمر الطالب </th>
                                        <th>تاريخ الميلاد </th>
                                        <th> الجنس</th>

                                        <th>العمليات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->

    </main>

@stop

@section('js')

    <script>
        $(document).ready(function() {
            window.table = $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('dash.student.getdata') }}",
                    data: function(n) {
                        n.name = $('#search-name').val();
                        n.email = $('#search-email').val();
                        n.phone = $('#search-phone').val();

                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/ar.json'
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'first_name',
                        name: 'first_name',
                        orderable: true,
                        searchable: true,
                    },

                    {
                        data: 'last_name',
                        name: 'last_name',
                        orderable: true,
                        searchable: true,
                    },
                     {
                        data: 'email',
                        name: 'email',
                        orderable: true,
                        searchable: true,
                    },
                     {
                        data: 'grade',
                        name: 'grade',
                        orderable: true,
                        searchable: true,
                    },
                     {
                        data: 'section',
                        name: 'section',
                        orderable: true,
                        searchable: true,
                    },
                     {
                        data: 'perent_name',
                        name: 'perent_name',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'perent_phone',
                        name: 'perent_phone',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'date_of_birth',
                        name: 'date_of_birth',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'gender',
                        name: 'gender',
                        orderable: true,
                        searchable: true,
                    },


                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                    },
                ],
            });
        });



        $('#search-btn').on('click', function(e) {
            e.preventDefault();
            table.draw();

        });


        $('#clear-btn').on('click', function(e) {
            e.preventDefault();
            $('.search-input').val(" ").trigger('change');
            table.draw();

        });


        $(document).ready(function() {

            $(document).on('click', '.update_btn', function(e) {

                e.preventDefault();
                var button = $(this);
                var id = button.data('id');
                var name = button.data('name');
                var email = button.data('email');
                var phone = button.data('phone');
                var hier_date = button.data('hier_date');
                var date_of_birth = button.data('date_of_birth');
                var qual = button.data('qual');
                var spel = button.data('spel');
                var gender = button.data('gender');
                var status = button.data('status');

                $('#id').val(id);
                $('#name').val(name);
                $('#email').val(email);
                $('#phone').val(phone);
                $('#hier_date').val(hier_date);
                $('#date_of_birth').val(date_of_birth);
                $('#qual').val(qual);
                $('#spel').val(spel);
                $('#gender').val(gender);
                $('#status').val(status);






            });


        });
    </script>

@stop

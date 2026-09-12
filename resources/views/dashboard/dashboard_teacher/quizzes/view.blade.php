@extends('dashboard.master')
@section('title')
    مدرسة ليرن | الصفحة الرئيسية
@stop

@section('content')

    <main class="page-content">


        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="row g-3 align-items-center">
                            <div class="col">
                                <h5 class="mb-0"> جميع المعلمين </h5>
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

                     

                        <div class="table-responsive">
                            <table id="datatable" class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>عنوان الاختبار</th>
                                        <th> المدة</th>
                                        <th> بداية الاختبار </th>
                                        <th> نهاية الاختبار</th>
                                        <th>العلامة النهائية </th>
                                        <th>عدد الأسئلة</th>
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
                    url: "{{ route('dash.teacher.quiz.getdata') }}",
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
                        data: 'title',
                        name: 'title',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'time',
                        name: 'time',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'start',
                        name: 'start',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'end',
                        name: 'end',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'score',
                        name: 'score',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'count_q',
                        name: 'count_q',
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
    </script>

@stop

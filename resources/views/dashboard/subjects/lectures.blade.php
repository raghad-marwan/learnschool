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
                                <h5 class="mb-0"> جميع المحاضرات   </h5>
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
                                <input type="text" id="search-title-lectuer" class="form-control  search-input"
                                    placeholder=" عنوان المحاضرة">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mb-3">
                            <button type="submit" id="search-btn" class="btn btn-outline-success col-6">بحث</button>
                            <button type="reset" id="clear-btn" class="btn btn-outline-secondary col-6 ">تنظيف</button>
                        </div>



                        <div class="table-responsive">
                             <div class="col">
                                <h5 class="mb-0">  جميع محاضرات مادة "{{ $subject->title }}"  للمدرس "{{  $subject->teacher->name }}"</h5>
                            </div>
                            <table id="datatable" class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>العنوان</th>
                                        <th>الوصف </th>
                                        <th>رابط المحاضرة  </th>
                                        <th>اسم المدرس </th>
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
                    url: "{{ route('dash.subject.getdata.lectures') }}",
                    data: function(n) {
                        n.id = {{ $subject->id }} ;
                        n.teacher=$('#search-name-teacher').val() ;
                         n.title=$('#search-title-lectuer').val() ;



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
                        data: 'decs',
                        name: 'decs',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'link',
                        name: 'link',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'teacher',
                        name: 'teacher',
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
            table.draw() ;

        });


         $('#clear-btn').on('click', function(e) {
            e.preventDefault();
            $('.search-input').val(" ").trigger('change') ;
            table.draw() ;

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

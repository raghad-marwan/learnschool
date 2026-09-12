@extends('dashboard.master')
@section('title')

    مدرسة ليرن | الصفحة الرئيسية
@stop
@section('content')

    <main class="page-content">

        <div class="modal fade" id="sectionModal" tabindex="-1" aria-labelledby="stagesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="stagesModalLabel"> الشعب</h5>
                        <button type="button"data-bs-dismiss="modal" aria-label="إغلاق"></button>
                    </div>

                    <div class="modal-body">
                        <form>





                            <div class="container">

                                <!-- المرحلة الابتدائية -->
                                <div class="mb-4">
                                    <div class="d-flex align-items-center mb-2">

                                        <label class="form-label fw-bold mb-0" for="primary-master">فعل الشعب الازمة:
                                    </div>
                                    <input value="" type="hidden" id="gradetag" name="gradetag">
                                    <div class="d-flex flex-wrap gap-3 primary-group">
                                        <div class="form-check">
                                            <input data-section="1" class="form-check-input section-checkbox "
                                                type="checkbox" id="primary1">
                                            <label class="form-check-label" for="primary1">الشعبة 1</label>
                                        </div>
                                        <div class="form-check">
                                            <input data-section="2" class="form-check-input section-checkbox "
                                                type="checkbox" id="primary2">
                                            <label class="form-check-label" for="primary2">الشعبة 2</label>
                                        </div>
                                        <div class="form-check">
                                            <input data-section="3" class="form-check-input section-checkbox  "
                                                type="checkbox" id="primary3">
                                            <label class="form-check-label" for="primary3">الشعبة 3</label>
                                        </div>
                                        <div class="form-check">
                                            <input data-section="4" class="form-check-input section-checkbox "
                                                type="checkbox" id="primary4">
                                            <label class="form-check-label" for="primary4">الشعبة 4</label>
                                        </div>
                                        <div class="form-check">
                                            <input data-section="5" class="form-check-input section-checkbox "
                                                type="checkbox" id="primary5">
                                            <label class="form-check-label" for="primary5">الشعبة 5</label>
                                        </div>
                                        <div class="form-check">
                                            <input data-section="6" class="form-check-input section-checkbox "
                                                type="checkbox" id="primary6">
                                            <label class="form-check-label" for="primary6">الشعبة 6</label>
                                        </div>
                                        <div class="form-check">
                                            <input data-section="7" class="form-check-input section-checkbox "
                                                type="checkbox" id="primary7">
                                            <label class="form-check-label" for="primary6">الشعبة 7</label>
                                        </div>
                                    </div>
                                </div>





                            </div>
                        </form>


                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary col-12" data-bs-dismiss="modal">إغلاق</button>

                    </div>
                </div>
            </div>
        </div>



















        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="stagesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel"> الشعب</h5>
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                    </div>
                    <div class="modal-body">






                        <div class="container">
                            <form class= "add-form" method="POST" id="add-form" action="{{ route('dash.section.add') }}">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="mb-4">
                                    <label>عدد الشعب المرغوب بها :</label>
                                    <input class="form-control" name="count_section">
                                </div>
                                <button type="submit" class="btn btn-outline-success col-12">إضافة</button>


                            </form>


                        </div>



                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary col-12" data-bs-dismiss="modal">إغلاق</button>

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="row g-3 align-items-center">
                            <div class="col">
                                <h5 class="mb-0"> جميع الشعب </h5>
                            </div>
                            <div class="col">
                                <div class="d-flex align-items-center justify-content-end gap-3 cursor-pointer">
                                    <div class="dropdown">

                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="javascript:;">Action</a>
                                            </li>
                                            <li><a class="dropdown-item" href="javascript:;">Another action</a>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item" href="javascript:;">Something else here</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-primary col-12" data-bs-toggle="modal" data-bs-target="#addModal">
                           الشعب
                        </button>




                        <div class="table-responsive">
                            <table id="datatable" class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>الاسم</th>
                                        <th>الحالة </th>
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
        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('dash.section.getdata') }}",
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
                    data: 'name',
                    name: 'name',
                    'titel': 'الاسم',
                    orderable: true,
                    searchable: true,
                },

                {
                    data: 'status',
                    name: 'status',
                    'titel': 'الحالة',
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


      


        $(document).ready(function() {

            $(document).on('change', '.active-section-sw', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var status=$(this).data('status');
                // alert('fghj') ;
                $.ajax({
                    url: "{{ route('dash.section.changestatus') }}",
                    type: "post",

                    data: {

                        'id': id,
                        'status' : status ,
                        '_token': "{{ csrf_token() }}",
                    },
                    success: function(res) {

                        toastr.success(res.success);
                        table.draw();
                    },

                });


            });



        });





        /*
                   $(document).on('change', '.grade-checkbox', function() {
                       var checkbox = $(this);
                       var status = checkbox.is(':checked') ? 1 : 0;
                       var stage = checkbox.data('stage');
                       var tag = checkbox.data('grade');
                       var name = checkbox.data('name');

                       $.ajax({
                           url: "{{ route('dash.grade.add') }}",
                           type: "post",
                           data: {
                               'stage': stage,
                               'tag': tag,
                               'name': name,
                               'status': status,
                               '_token': "{{ csrf_token() }}",
                           },
                           success: function(res) {
                               //console.log(res);
                               toastr.success(res.success);
                               table.draw();
                           },
                           error: function(res) {
                               alert('حدث مشكلة في الكود');
                           }
                       });
                   });


                   $.ajax({
                       url: "{{ route('dash.grade.getactive') }}",
                       type: 'GET',
                       success: function(res) {
                           var activeTags = res.tags.map(Number);
                           $('.grade-checkbox').not('.master-checkbox').each(function() {
                               var checkbox = $(this);
                               var datagrade = checkbox.data('grade');
                               if (activeTags.includes(datagrade)) {
                                   checkbox.prop('checked', true);
                               }
                               checkbox.prop('disabled', false);
                           });
                       }
                   });


                   $(document).ready(function() {

                       $(document).on('click', '.btn-add-section', function(e) {
                           e.preventDefault();
                           var button = $(this);
                           var gradetag = button.data('grade');

                           // alert(gradetag);
                           $('#gradetag').val(gradetag);
                       });



                   });








                   $(document).on('change', '.section-checkbox', function() {
                       var checkbox = $(this);
                       var status = checkbox.is(':checked') ? 1 : 0;
                       var section = checkbox.data('section');
                       var gradetag = $('#gradetag').val();


                       $.ajax({
                           url: "{{ route('dash.grade.addsection') }}",
                           type: "post",
                           data: {

                               'section': section,
                               'gradetag': gradetag,
                               'status': status,
                               '_token': "{{ csrf_token() }}",
                           },
                           success: function(res) {
                               //    console.log(res);
                               toastr.success(res.success);

                               table.draw();
                           },
                           error: function(res) {
                               alert('حدث مشكلة في الكود');
                           }
                       });
                   });











                   $(document).ready(function() {

                       $(document).on('click', '.btn-add-section', function(e) {
                           e.preventDefault();
                           var button = $(this);
                           var gradeid = button.data('grade-id');
                           // alert(gradeid) ;
                           $.ajax({
                               url: "{{ route('dash.grade.getactive.section') }}",
                               type: 'GET',
                               data: {
                                   'gradeid': gradeid,

                               },
                               success: function(res) {
                                   var activeSection = res.names.map(Number);
                                   $('.section-checkbox').not('.master-checkbox').each(function() {
                                       var checkbox = $(this);
                                       var datasection = checkbox.data('section');
                                       if (activeSection.includes(datasection)) {
                                           checkbox.prop('checked', true);
                                           checkbox.prop('disabled', false);
                                       } else {
                                           checkbox.prop('checked', false);


                                       }

                                   });
                               }
                           });
                       });



                   });




                   $('.master-checkbox').on('change', function() {
                       var target = $(this).data('target');
                       var checked = $(this).prop('checked');

                       if (!checked) {
                           $(target).find('input[type=checkbox]').prop('disabled', true); // تعطيل التشيك بوكسات
                       } else {
                           $(target).find('input[type=checkbox]').prop('disabled', false); // تمكين التشيك بوكسات
                       }
                   });







                   $.ajax({
                       url: "{{ route('dash.grade.getactive.stage') }}",
                       type: 'GET',
                       success: function(res) {
                           var activeTags = res.tags;
                           //  alert(activeTags);
                           $('.master-checkbox').each(function() {
                               var checkbox = $(this);
                               var datatag = checkbox.data('tag');
                               if (activeTags.includes(datatag)) {
                                   checkbox.prop('checked', true);
                                   checkbox.prop('disabled', false);
                               } else {
                                   checkbox.prop('checked', false);
                                   var target = checkbox.data('target');
                                   $(target).find('input[type=checkbox]').prop('disabled',true); // تعطيل التشيك بوكسات
                               }

                           });
                       },
                   });







                   $(document).on('change', '.master-checkbox', function() {
                       var checkbox = $(this);
                       var status = checkbox.is(':checked') ? 1 : 0;
                       var tag = checkbox.data('tag');

                       $.ajax({
                           url: "{{ route('dash.grade.changemaster') }}",
                           type: "post",
                           data: {

                               'tag': tag,
                               'status': status,
                               '_token': "{{ csrf_token() }}",
                           },
                           success: function(res) {
                               //console.log(res);
                               toastr.success(res.success);
                               table.draw();
                           },

                       });
                   });*/
    </script>

@stop


















{{--    $(document).on('change', '.section-checkbox', function() {
                var checkbox = $(this);

                var section = checkbox.data('section');
                var gradetag = $('#gradetag').val();

                $.ajax({
                    url: "{{ route('dash.grade.addsection') }}",
                    type: "post",
                    data: {
                        'section': section ,
                        'gradetag': gradetag  ,
                        '_token': "{{ csrf_token() }}",
                    },
                    success: function(res) {
                        console.log(res);
                        table.draw();
                    },
                    error: function(res) {
                        alert('حدث مشكلة في الكود');
                    }
                });
            }); --}}

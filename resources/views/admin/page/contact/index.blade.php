@extends('admin.layout.main')
@section('content')
<div class="page-content-wrapper">
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        <!-- BEGIN PAGE HEADER-->
        <!-- BEGIN PAGE BAR -->
        <div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <a href="{{route('admin.dashboard')}}">Home</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Danh sách Liên hệ</span>
                </li>
            </ul>
            <div class="page-toolbar">
                <div id="dashboard-report-range" class="pull-right tooltips btn btn-sm" data-container="body" data-placement="bottom" data-original-title="Change dashboard date range">
                    <i class="icon-calendar"></i>&nbsp;
                    <span class="thin uppercase hidden-xs"></span>&nbsp;
                    <i class="fa fa-angle-down"></i>
                </div>
            </div>
        </div>
        <!-- END PAGE BAR -->
        <!-- BEGIN PAGE TITLE-->
        <h3 class="page-title"> Danh sách liên hệ
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        @include('admin.page.general.alert-status')
        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
           Tạo khoá học
        </button>
        <div class="collapse" id="collapseExample">
            <div class="card card-body">
                <div class="row">
                    <div class="col-md-8">
                        <table class="dataTable table table-striped table-no-bordered " id="coursesTable" style="width:100%">
                            <thead>
                            <th class="hidden">ID</th>
                            <th>Thời gian</th>
                            <th>Tên khoá học</th>
                            <th style="width: 150px;text-align: center;" class="disabled-sorting text-right">Hành động</th>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-4">
                        <form id="create_courses">
                            @csrf
                            <div class="form-group">
                                <label for="coursesInput">Khoá học</label>
                                <input type="text" class="form-control" id="coursesInput" name="course" required>
                            </div>
                            <button type="submit" id="createCourse" class="btn btn-primary">Tạo</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 20px;">
            <div class="col-md-12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="portlet light bordered">
                    <div class="portlet-body">
                        <div class="table-toolbar">
                            <div class="row">
                                <form action="{{route($route_index)}}" method="GET">
                                    <div class="col-md-3">
                                        @php
                                            $get_status = isset($_GET['status']) ? $_GET['status'] : '';
                                        @endphp
                                        <select class="form-control" name="status">
                                            <option value="">--Trạng thái--</option>
                                            <option value="1" @if($get_status == '1') selected="selected" @endif>Đã xử lý</option>
                                            <option value="0" @if($get_status == '0') selected="selected" @endif>Chưa xử lý</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-success">Lọc nội dung</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <table class="dataTable table table-striped table-no-bordered " id="example" style="width:100%">
                            <thead>
                            <th class="hidden">ID</th>
                            <th>Thời gian</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Điện thoại</th>
                            <th>Tên khoá học</th>
                            <th class="text-center">Trạng thái</th>
                            <th style="width: 150px;text-align: center;" class="disabled-sorting text-right">Hành động</th>
                            </thead>
                            <tbody>
                            @if(!empty($data))
                                @foreach($data as $item)
                                    <tr class="row-{{$item->id}}">
                                        <td class="hidden">{{$item->id}}</td>
                                        <td>{{$item->created_at}}</td>
                                        <td>{{$item->fullname}}</td>
                                        <td>{{$item->email}}</td>
                                        <td>{{$item->phone}}</td>
                                        <td>{{$item->course}}</td>
                                        <td style="text-align: center;">
                                            @if($item->status == 1)
                                                <button class="btn btn-success btn-sm">
                                                    Đã xử lý
                                                </button>
                                            @else
                                                <button class="btn btn-danger btn-sm">
                                                    Chưa xử lý
                                                </button>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{route($route_edit,['id'=>$item->id])}}" class="btn btn-simple btn-info btn-icon" title="Sửa"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                            <a href="#" onclick="action_delete('{{route($route_delete,['id'=>$item->id])}}');return false;" class="btn btn-simple btn-danger btn-icon" title="Xóa"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- END EXAMPLE TABLE PORTLET-->
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <!-- END CONTENT BODY -->
</div>
@include('admin.page.general.modal')
@endsection
@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#example').DataTable( {
                "order": [[ 0, "desc" ]]
            });
            coursesTable();
            function coursesTable() {
                $('#coursesTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{route('admin.course.get')}}",
                    columns: [
                        { data: 'created_at' },
                        { data: 'name' },
                        {
                            "data": "id",
                            "render": function ( data, type, row, meta ) {
                                return `<a href="#" class="btn btn-simple btn-danger btn-icon btn-delete-course" data-id="${data}" title="Xóa"><i class="fa fa-trash" aria-hidden="true"></i></a>`
                            }
                        }
                    ],
                    pagingType: "full_numbers",
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, "All"]
                    ],
                    responsive: true,
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Tìm kiếm",
                    }
                });
            }
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#datatables').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Tìm kiếm",
                }

            });
            var table = $('#datatables').DataTable();
            $('.card .material-datatables label').addClass('form-group');



        //     course datatable

            $('#create_courses').on('submit',function(event) {
                $.ajax({
                    method  : "POST",
                    url: "{{ route('admin.course.create') }}",
                    data :  {
                        "_token": "{{ csrf_token() }}",
                        'course' : $('#coursesInput').val()
                    },
                    success: function(response) {
                        swal.fire('Tạo khoá học thành công !').then((result) => {
                            $('#coursesTable').DataTable().ajax.reload();
                        })

                    }
                })

                event.preventDefault();

            })
            test();
            function test() {
                $('#coursesTable').on('click','.btn-delete-course',function() {
                    let url = "{{route('admin.course.delete', ":id") }}";
                    url = url.replace(':id',$(this).data('id'));
                    $.ajax({
                        method  : "get",
                        url: url,
                        data :  {
                            'course' : $('#coursesInput').val()
                        },
                        success: function(response) {
                            const swalWithBootstrapButtons = Swal.mixin({
                                customClass: {
                                    confirmButton: 'btn btn-success',
                                    cancelButton: 'btn btn-danger'
                                },
                                buttonsStyling: false
                            })

                            swalWithBootstrapButtons.fire({
                                title: 'Are you sure?',
                                text: "You won't be able to revert this!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, delete it!',
                                cancelButtonText: 'No, cancel!',
                                reverseButtons: true
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    swalWithBootstrapButtons.fire(
                                        'Deleted!',
                                        'Your file has been deleted.',
                                        'success'
                                    )
                                    $('#coursesTable').DataTable().ajax.reload();

                                } else if (
                                    /* Read more about handling dismissals below */
                                    result.dismiss === Swal.DismissReason.cancel
                                ) {
                                    swalWithBootstrapButtons.fire(
                                        'Cancelled',
                                        'Your imaginary file is safe :)',
                                        'error'
                                    )
                                }
                            })

                        }
                    })
                })
            }

        });
    </script>
    <script>
        function action_delete(url){
            $('#modal-delete').modal('show');
            $('.url-delete').attr('href',url);
        }
    </script>
    {{-- Avtive --}}
    <script>
        $('.active--contact').addClass('active open');
    </script>
@endsection

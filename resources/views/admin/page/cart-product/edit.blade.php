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
                    <a href="{{route('admin.cart-product.index')}}">Đơn hàng</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Chi tiết đơn hàng</span>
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
        <h3 class="page-title">Chi tiết đơn hàng
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        <div class="row">
            <div class="col-md-12">
                @include('admin.page.general.alert-status')
                <form method="POST" action="{{route($route_update, ['id'=>$row->id])}}" class="form-horizontal" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{$row->id}}">
                    <div class="portlet">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i>Chỉnh sửa </div>
                            <div class="actions btn-set">
                                <button class="btn btn-success">
                                    <i class="fa fa-check"></i> Lưu
                                </button>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="tabbable-bordered">
                                <ul class="nav nav-tabs">
                                    <li class="active">
                                        <a href="#tab_general" data-toggle="tab"> General </a>
                                    </li>
                                    <li>
                                        <a href="#tab_list_products" data-toggle="tab"> List Products </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab_general">
                                        <div class="form-body">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Mã đơn hàng
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="title" value="{{$row->code}}" disabled="disabled">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Họ tên
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="title" value="{{$row->fullname}}" disabled="disabled">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Email
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="title" value="{{$row->email}}" disabled="disabled">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Số điện thoại
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="title" value="{{$row->phone}}" disabled="disabled">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Địa chỉ
                                                </label>
                                                <div class="col-md-10">
                                                    <div>{{$row->address}}</div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Ghi chú
                                                </label>
                                                <div class="col-md-10">
                                                    <div>{{$row->note}}</div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Thời gian đặt hàng
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="title" value="{{$row->updated_at}}" disabled="disabled">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Tổng cộng
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="title" value="{{number_format($row->total)}} đ" disabled="disabled">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Cập nhật tình trạng
                                                </label>
                                                <div class="col-md-10">
                                                    <select class="form-control" name="status">
                                                        <option value="1" @if($row->status == 1) selected="selected" @endif>Chưa xử lý</option>
                                                        <option value="2" @if($row->status == 2) selected="selected" @endif>Đang xử lý</option>
                                                        <option value="3" @if($row->status == 3) selected="selected" @endif>Đã xử lý</option>
                                                        <option value="4" @if($row->status == 4) selected="selected" @endif>Hủy</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab_list_products">
                                         <table class="table table-striped table-bordered table-hover table-checkable order-column">
                                            <thead class="text-primary">
                                                <th>STT</th>
                                                <th>Hình</th>
                                                <th>Tên sản phẩm</th>
                                                <th>Thuộc tính</th>
                                                <th>Số lượng</th>
                                                <th>Đơn giá</th>
                                                <th>Thành tiền</th>
                                            </thead>
                                            <tbody>
                                                @php $total = 0; $i = 0; @endphp
                                                @if(!empty($bill_details))
                                                @foreach($bill_details as $item)
                                                @php
                                                    // $row_pro = \App\Models\Product::where('parent',$id)->where('variant_size',$variant_size)->where('variant_color',$variant_color)->first();
                                                    // $row_pro = \App\Models\Product::where('id', $item['id_product'])->first();
                                                    $i++;
                                                    $photo = $item['photo'];
                                                    $title = $item['title'];
                                                    $quantity = $item['quantity'];
                                                    $variant_name =  json_decode($item['variant_name'], 1);
                                                    $price = $item['price'];
                                                    $price_before = $item['price_before'];
                                                    $total += $price * $quantity;
                                                @endphp
                                                <tr>
                                                    <td>{{$i}}</td>
                                                    <td><img src="{{asset($photo)}}" style="max-width:150px;"></td>
                                                    <td>{{$title}}</td>
                                                    <td>
                                                        @if(!empty($variant_name))
                                                        @foreach($variant_name as $key => $item)
                                                            <div><b>{{$key}}</b>: {{$item}}</div>
                                                        @endforeach
                                                        @endif
                                                    </td>
                                                    <td>{{$quantity}}</td>
                                                    <td>{{number_format($price)}} vnđ</td>
                                                    <td>{{ number_format($quantity * $price)}} vnđ</td>
                                                </tr>
                                                @endforeach
                                                <tr>
                                                    <td colspan="5"></td>
                                                    <td class="text-right"><strong>Tổng cộng</strong></td>
                                                    <td><strong style="color: red">{{number_format($total)}} vnđ</strong></td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <!-- END CONTENT BODY -->
</div>
@include('admin.page.general.modal')
@endsection
@section('script')
    <script src="{{asset('style/admin/ckeditor/ckeditor.js')}}"></script>
    <script type="text/javascript">
        // CKEDITOR.replace('ck-description', {
        //     height: 280,
        //     toolbar: 'Full',
        //     filebrowserBrowseUrl: "{{route('upload_editor')}}",
        //     filebrowserImageBrowseUrl: '{{route("upload_editor") . "?type=Images"}}',
        //     filebrowserFlashBrowseUrl: '{{route("upload_editor") . "?type=Flash"}}',
        //     filebrowserUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}",
        //     filebrowserImageUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}",
        //     filebrowserFlashUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&amp;type=Flash') }}"
        // });
        // CKEDITOR.replace('ck-content', {
        //     height: 280,
        //     toolbar: 'Full',
        //     filebrowserBrowseUrl: "{{route('upload_editor')}}",
        //     filebrowserImageBrowseUrl: '{{route("upload_editor") . "?type=Images"}}',
        //     filebrowserFlashBrowseUrl: '{{route("upload_editor") . "?type=Flash"}}',
        //     filebrowserUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}",
        //     filebrowserImageUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}",
        //     filebrowserFlashUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&amp;type=Flash') }}"
        // });
    </script>
    <script type="text/javascript">
        $("input[type='text'].input-title").on('keyup', function() {
            $("input[name='slug']").val(to_slug($(this).val()));
         });
    </script>
    {{-- Avtive --}}
    <script>
        $('.active--donhang').addClass('active open');
    </script>
@endsection
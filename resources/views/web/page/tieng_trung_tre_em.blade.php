@extends('web.layout.main')
@section('title',trans("Tiếng Trung Trẻ Em"))
@section('keywords',$data['meta']->meta_keywords ?? '')
@section('description', $data['meta']->meta_description ?? '')
@section('image', '')
@section('style')

@endsection
@section('content')
<article>
	<section>
		<div class="box-breadcrumb breadcrumb-study-program">
			<div class="breadcrumb-header" style="background-image: url(/style/web/images/img-breadcrumb-contact.png);">
				<div class="container">
					<h2>{!! trans("Tiếng Trung Trẻ Em") !!}</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">{!! trans("Trang chủ") !!}</a></li>
					<li class="active">{!! trans("Tiếng Trung Trẻ Em") !!}</li>
				</ol>
			</div>
		</div>
	</section>
	<section>
		<div class="box-study-program-header">
			<div class="container">
				<div class="block-header-title">
					<h2>{!! trans("Tiếng Trung Trẻ Em") !!}</h2>
				</div>
				<div class="block-content">
					<p>{!! trans("Chương trình Chinese Genius được thiết kế đặc biệt dành cho học sinh CFL (Chinese as Foreign Language - sử sụng tiếng Trung như ngôn ngữ thứ 2) kết hợp với các bộ giáo trình tiếng Trung chuẩn dành cho cấp Mầm non và cấp Tiểu học được biên soạn bởi các Nhà xuất bản nổi tiếng như Marshall Canvendish Education (Singapore), Kang Hsuan Educational Publishing Corp. (Taiwan), Jiangxi Education Publisher (China), Beijing Language and Culture University Press (China), Beijing Mandarin (HongKong), China Sprout (Mỹ) v.v.") !!}</p>
					<p>{!! trans("Chinese Genius Education đã dựa vào các tiêu chuẩn quốc tế để xây dựng lộ trình học tiếng Trung phù hợp với từng giai đoạn phát triển của trẻ. Học viên của Genius sẽ được từng bước làm quen, tích lũy và sử dụng tiếng Trung một cách thành thạo, tự tin.") !!}</p>
					<div class="block-charts-statistic--1" style="margin-top: 40px">
	                    <img src="/style/web/images/charts_column.png" alt="" class="">
					</div>
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="study-program-type-item" id="chuong-trinh-1">
			<div class="container">
				<div class="row">
					<div class="col-xl-9 col-lg-7 col-md-9 col-sm-9">
						<div class="block-content">
							<div class="warpper-content">
								<h2 data-ids="01">{!! trans("Tiếng Trung Mầm Non<br>(") !!}Kindy Genius{!! trans(", dành cho trẻ 3-5 tuổi)") !!}</h2>
								<p>{!! trans("Độ tuổi từ 3-5 tuổi chính là “giai đoạn vàng” cho trẻ tiếp cận với ngôn ngữ nói chung và tiếng Hoa nói riêng. Việc học ngoại ngữ thứ hai từ sớm sẽ là khởi đầu giúp các bé nâng cao trí tuệ và kích thích sự sáng tạo. Chương trình học tiếng Hoa cho trẻ với tên gọi Kindy Genius tại Chinese Genius Education chú trọng xây dựng cho bé một nền tảng ngữ âm vững chắc ngay từ những năm đầu đời trong một môi trường giáo dục lý tưởng và toàn diện. ") !!}</p>
								<p>{!! trans("<strong>Chương trình</strong> tiếng Hoa độc quyền cho trẻ cấp <strong>Mầm non</strong> mang tên <strong>Genius (1-2-3)</strong> giúp trẻ:") !!}</p>
								<p class="list-p">
									<span class="dot-head">•</span>{!! trans("Xây dựng nền tảng ngữ âm cơ bản vững chắc<br>") !!}
									<span class="dot-head">•</span>{!! trans("Làm quen với các từ vựng và cấu trúc câu thông qua các chủ đề gần gũi hàng ngày<br>") !!}
									<span class="dot-head">•</span>{!! trans("Làm quen với việc nghe – nói tiếng Trung, bước đầu nhận diện mặt chữ thông qua các bài hát đáng yêu, câu chuyện thú vị, trò chơi vui nhộn được thiết kế phù hợp, tương ứng với sự phát triển của bé ở từng độ tuổi.") !!}
								</p>
								<p><span style="color: red">- </span>{!! trans("Mỗi bài học đều được giáo viên trình bày sinh động kết hợp sử dụng thiết bị tương tác thông minh giúp bài học trực quan và thú vị hơn, trẻ hiểu bài tốt hơn, đặc biệt tạo niềm vui cho trẻ mỗi ngày trong việc học tiếng Trung qua phương pháp chơi mà học. ") !!}</p>
							</div>
							<div class="block-images">
								<div>
								<img src="/style/web/images/study-program-pages-2.png" alt="" class="img-fluid d-block w-100">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="study-program-type-item" id="chuong-trinh-2">
			<div class="container">
				<div class="row">
					<div class="col-xl-9 col-lg-7 col-md-9 col-sm-9">
						<div class="block-content" style="z-index: 99">
							<div class="warpper-content">
								<h2 data-ids="02">{!! trans("tiếng Trung tiểu học<br>(") !!}Junior Genius{!! trans(", dành cho trẻ 6-14 tuổi)") !!}</h2>
								<p>{!! trans("Với vai trò là một chuyên gia về đào tạo ngôn ngữ, <strong>Chinese Genius Education</strong> đã phát triển chương trình học tiếng Hoa Tiểu học Junior Genius (6 - 14 tuổi), tạo cơ hội cho các bé thông qua các bài học với chủ đề đa dạng để được thỏa sức khám phá thế giới bên ngoài và tiếp thu kiến thức một cách tích cực và sáng tạo.") !!}</p>
								<p>{!! trans("<strong>Chương trình</strong> tiếng Trung độc quyền cho trẻ cấp Tiểu học <strong>Junior Genius (4-5-6-7)</strong>, tập trung phát triển cho trẻ:") !!}</p>
								<p class="list-p">
									<span class="dot-head">•</span>{!! trans("Ngữ âm chuyên sâu<br>") !!}
									<span class="dot-head">•</span>{!! trans("Ngữ pháp nâng cao thông qua các chủ đề đa dạng<br>") !!}
									<span class="dot-head">•</span>{!! trans("Kỹ năng viết chữ<br>") !!}
									<span class="dot-head">•</span>{!! trans("Các kỹ năng của thế kỷ 21 như giao tiếp, thuyết trình, hùng biện, làm việc nhóm v.v. nhằm mang lại cho trẻ sự tự tin, khả năng tự học và niềm đam mê học tập.") !!}
								</p>
								<p><span style="color: red">- </span>{!! trans("Ở cấp độ này, mỗi bài học sẽ được thiết kế tỉ mĩ tích hợp các nội dung đa dạng nhằm đảm bảo trẻ phát triển kiện toàn các kỹ năng nghe - nói - đọc - viết. ") !!}</p>
							</div>
							<div class="block-images">
								<img src="/style/web/images/study-program-pages-1.png" alt="" class="img-fluid d-block w-100">
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="box-method-education">
			<div class="container">
				<div class="block-header-title">
					<h2>{!! trans("Phương Pháp Giảng Dạy") !!}</h2>
				</div>
			</div>
			<div class="method-education-tpr">
				<div class="container">
					<div class="block-heading-title text-center">
						<h2>{!! trans("Phương pháp giảng dạy TPR (Phương pháp đa giác quan)") !!}</h2>
						<p>{!! trans("Phương pháp đa giác quan giúp tiếp thu kiến thức thông qua vận dụng mọi giác quan và hoạt động thể chất.") !!}</p>
					</div>
					<div class="d-flex justify-content-center">
						<div class="block-tpr-center">
							<div class="tpr-center-item">
								<div class="block-images">
									<div class="img-block-1"></div>
									<img src="/style/web/images/tpr-1.png" alt="" class="img-fluid">
								</div>
								<div class="block-content">
									<h3>VISUAL</h3>
									<p>{!! trans("Phương pháp tiếp nhận<br>thông tin qua thị giác") !!}</p>
								</div>
							</div>
							<div class="tpr-center-item">
								<div class="block-images">
									<div class="img-block-2"></div>
									<img src="/style/web/images/tpr-2.png" alt="" class="img-fluid">
								</div>
								<div class="block-content">
									<h3>KINESTHETIC</h3>
									<p>{!! trans("Phương pháp tiếp nhận<br>thông tin qua vận động") !!}</p>
								</div>
							</div>
							<div class="tpr-center-item">
								<div class="block-images">
									<div class="img-block-3"></div>
									<img src="/style/web/images/tpr-3.png" alt="" class="img-fluid">
								</div>
								<div class="block-content">
									<h3>AUDITORY</h3>
									<p>{!! trans("Phương pháp tiếp nhận<br>thông tin qua thính giác") !!}</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="box-step-by-step-tpr">
			<div class="container">
				<h2 class="header-title">{!! trans("Các bước thực hiện phương pháp TPR") !!}</h2>
				<div class="row-step-by-step-tpr d-flex flex-wrap justify-content-between justify-content-lg-center">
					<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-step-by-step hover-zoom">
						<div class="step-by-step-tpr-item">
							<div class="block-label">
								<div class="icons-cover"><img src="/style/web/images/method_ptr_1.png" alt="" class="img-fluid"></div>
								<h2>STEP</h2>
								<h3>01</h3>
							</div>
							<div class="block-content">
								<h3>{!! trans("Lắng nghe") !!}</h3>
								<p>{!! trans("Học viên nghe từ và cụm từ.") !!}</p>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-step-by-step hover-zoom">
						<div class="step-by-step-tpr-item">
							<div class="block-label">
								<div class="icons-cover"><img src="/style/web/images/method_ptr_2.png" alt="" class="img-fluid"></div>
								<h2>STEP</h2>
								<h3>02</h3>
							</div>
							<div class="block-content">
								<h3>{!! trans("Tưởng tượng") !!}</h3>
								<p>{!! trans("Hình dung khung cảnh mà từ đó diễn tả ra một cách sống động và chân thật. ") !!}</p>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-step-by-step hover-zoom">
						<div class="step-by-step-tpr-item">
							<div class="block-label">
								<div class="icons-cover"><img src="/style/web/images/method_ptr_3.png" alt="" class="img-fluid"></div>
								<h2>STEP</h2>
								<h3>03</h3>
							</div>
							<div class="block-content">
								<h3>{!! trans("Hành động") !!}</h3>
								<p>{!! trans("Đứng lên và dùng cả cơ thể diễn tả lại từ hoặc cụm từ vừa tưởng tượng.") !!}</p>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-step-by-step hover-zoom">
						<div class="step-by-step-tpr-item">
							<div class="block-label">
								<div class="icons-cover"><img src="/style/web/images/method_ptr_4.png" alt="" class="img-fluid"></div>
								<h2>STEP</h2>
								<h3>04</h3>
							</div>
							<div class="block-content">
								<h3>{!! trans("Cảm xúc") !!}</h3>
								<p>{!! trans("Gắn từ và cụm từ đang học với một cảm xúc cụ thể.") !!}</p>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-step-by-step hover-zoom">
						<div class="step-by-step-tpr-item">
							<div class="block-label">
								<div class="icons-cover"><img src="/style/web/images/method_ptr_5.png" alt="" class="img-fluid"></div>
								<h2>STEP</h2>
								<h3>05</h3>
							</div>
							<div class="block-content">
								<h3>{!! trans("Môi trường") !!}</h3>
								<p>{!! trans("Môi trường học thoải mái và không có áp lực.") !!}</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="box-method-education heuristic">
			<div class="box-method-education-heuristic">
				<div class="container">
					<div class="block-heading-title">
						<h2>{!! trans("Phương pháp giảng dạy Heuristic (Phương pháp giảng dạy theo tình huống)") !!}</h2>
					</div>
					<div class="block-step-by-step-heuristic">
						<div class="row-step-by-step-heuristic">
							<div class="step-by-step-heuristic-item" data-ids="01">
								<div class="block-cover-pencil">
									<img src="{{asset('style/web/images/bg-pp-1.png')}}" style="width: 100%;">
									<div class="d-flex flex-wrap warpper-content">
										<div class="block-images">
											<img src="/style/web/images/idea.png" alt="" class="img-fluid">
										</div>
										<div class="block-content">
											<h3>{!! trans("Phát triển tư duy sáng tạo") !!}</h3>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row-step-by-step-heuristic">
							<div class="step-by-step-heuristic-item" data-ids="02">
								<div class="block-cover-pencil">
									<img src="{{asset('style/web/images/bg-pp-2.png')}}" style="width: 100%;">
									<div class="d-flex flex-wrap warpper-content">
										<div class="block-images">
											<img src="/style/web/images/talk.png" alt="" class="img-fluid">
										</div>
										<div class="block-content">
											<h3>{!! trans("Giáo viên là người cố vấn, khơi gợi và đặt vấn đề phù hợp với khả năng của học sinh") !!}</h3>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row-step-by-step-heuristic">
							<div class="step-by-step-heuristic-item" data-ids="03">
								<div class="block-cover-pencil">
									<img src="{{asset('style/web/images/bg-pp-3.png')}}" style="width: 100%;">
									<div class="d-flex flex-wrap warpper-content">
										<div class="block-images">
											<img src="/style/web/images/brain.png" alt="" class="img-fluid">
										</div>
										<div class="block-content">
											<h3>{!! trans("Phát triển tư duy logic, tiếp cận ngôn ngữ theo nhiều hình thức khác nhau.") !!}</h3>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row-step-by-step-heuristic">
							<div class="step-by-step-heuristic-item" data-ids="04">
								<div class="block-cover-pencil">
									<img src="{{asset('style/web/images/bg-pp-2.png')}}" style="width: 100%;">
									<div class="d-flex flex-wrap warpper-content">
										<div class="block-images">
											<img src="/style/web/images/book.png" alt="" class="img-fluid">
										</div>
										<div class="block-content">
											<h3>{!! trans("Bài học đa năng, nhiều thông tin, giải trí hơn.") !!}</h3>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="box-class-experience">
			<div class="container">
				<h2>{!! trans("Lớp Học Trải Nghiệm") !!}</h2>
				<p>{!! trans("Quý phụ huynh/học viên quan tâm đến chương trình vui lòng điền vào bảng thông tin dưới đây để được tư vấn miễn phí.") !!}</p>
				<form id="form_submit_contact">
					<div class="row">
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-4">
							<input type="text" class="form-control mb-4" placeholder="{!! trans("Họ và tên học viên") !!}" value="" name="fullname">
							<input type="text" class="form-control" placeholder="{!! trans("Điện thoại liên hệ") !!}" value="" name="phone">

						</div>
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-4">
							<input type="email" class="form-control mb-4" placeholder="{!! trans("Email liên hệ") !!}" value=""  name="email">
							<select class="form-control" name="course">
								<option value="">{!! trans("Vui lòng chọn") !!}</option>
								@foreach($data['courses'] as $course)
									<option value=">{{$course->name}}">{{$course->name}}</option>
								@endforeach
							</select>
						</div>
						<div class="col-md-12">
							<textarea name="content" id="content" class="form-control"  rows="8" placeholder="{!! trans("Ghi chú thêm nhu cầu khoá học") !!}"></textarea>
						</div>
					</div>
					<div class="block-submit">
						<button type="submit" class="btn btn-readmore">{!! trans("Đăng Kí Ngay") !!}</button>
					</div>
				</form>
			</div>
		</div>
	</section>
	<section>
		<div class="box-info-address-footer">
			<div class="container">
				<ul class="row justify-content-center justify-content-sm-between">
					<li><img src="/style/web/images/icon_location.png" alt="" class="img-fluid">{!!isset($config_key['dia-chi']['value']) ? trans($config_key['dia-chi']['value']) : null!!}</li>
					<li><img src="/style/web/images/icon_phone.png" alt="" class="img-fluid">{!!isset($config_key['dien-thoai']['value']) ? $config_key['dien-thoai']['value'] : null!!}</li>
					<li><img src="/style/web/images/icon_mail.png" alt="" class="img-fluid">{!!isset($config_key['email']['value']) ? $config_key['email']['value'] : null!!}</li>
				</ul>
			</div>
		</div>
	</section>
</article>
@endsection
@section('script')
    <script>
        $(document).ready(function(){
            $(".chuong_trinh_hoc").addClass("active");
			$("#form_submit_contact").submit(function(event){
				if($('[name=fullname]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Họ tên") !!}");
					return false;
				}
				if($('[name=email]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Email") !!}");
					return false;
				}
				if($('[name=phone]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Điện Thoại") !!}");
					return false;
				}
				if($('[name=course]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Khoá học") !!}");
					return false;
				}
				if($('[name=content]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Khoá học") !!}");
					return false;
				}
				$.ajax({
					url:'{{route("contact.create")}}',
					type:'GET',
					data:$(this).serialize(),
					success:function(result){
						alert("{!! trans("Gửi liên hệ thành công!") !!}");
					}
				});
				return false;
			})
        })
    </script>
@endsection

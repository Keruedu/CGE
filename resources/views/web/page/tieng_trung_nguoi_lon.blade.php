
@extends('web.layout.main')
@section('title',trans("Tiếng Trung Người Lớn"))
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
					<h2>{!! trans("Tiếng Trung Người Lớn") !!}</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">{!! trans("Trang chủ") !!}</a></li>
					<li class="active">{!! trans("Tiếng Trung Người Lớn") !!}</li>
				</ol>
			</div>
		</div>
	</section>
	<section>
		<div class="box-study-program-header">
			<div class="container">
				<div class="block-header-title">
					<h2>{!! trans("Tiếng Trung Người Lớn") !!}</h2>
				</div>
				<div class="block-content">
					<p>{!! trans("Chương trình TIẾNG TRUNG NGƯỜI LỚN của CGE đa dạng và phù hợp với mọi nhu cầu của học viên, bao gồm việc đạt chứng chỉ quốc tế, du học, du lịch, phát triển công việc-sự nghiệp, hoặc chỉ đơn giản là phục vụ sở thích cá nhân, xem phim, nghe nhạc, ca hát mà không cần sub hay để thỏa niềm đam mê ngôn ngữ, nâng tầm tri thức, và nhiều hơn nữa.") !!}</p>
				</div>
			</div>
		</div>
	</section>
	{{--    section course --}}
	<section>
		<div class="courses-box">
			<div class="container">
				<div class="row">
					<div class="col-md-3 col-xs-12">
						<a href="#chuong-trinh-hsk">
							<img class="img-responsive" src="{{asset('style/web/images/adult/courses/hsk.svg')}}">
						</a>
					</div>
					<div class="col-md-3 col-xs-12">
						<a href="#chuong-trinh-tocfl">
							<img class="img-responsive" src="{{asset('style/web/images/adult/courses/tocfl.svg')}}">
						</a>
					</div>
					<div class="col-md-3 col-xs-12">
						<a href="#chuong-trinh-daily">
							<img class="img-responsive" src="{{asset('style/web/images/adult/courses/daily.svg')}}">
						</a>
					</div>
					<div class="col-md-3 col-xs-12">
						<a href="#chuong-trinh-business">
							<img class="img-responsive" src="{{asset('style/web/images/adult/courses/business.svg')}}">
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="study-program-type-item" id="chuong-trinh-hsk">
			<div class="container">
				<div class="row">
					<div class="col-xl-9 col-lg-7 col-md-9 col-sm-9">
						<div class="block-content">
							<div class="warpper-content">
								<h2 style="color: #F5A1C4">{!! trans("CHƯƠNG TRÌNH HSK") !!}</h2>
								<p><b>{!! trans("Giới thiệu") !!}</b><br>{!! trans("HSK là viết tắt của cụm phiên âm /Hànyǔ Shuǐpíng Kǎoshì/ 汉语水平考试, là “kỳ thi kiểm tra trình độ Hán ngữ” (tiếng Phổ thông) chuẩn quốc tế dành cho người học tiếng Trung có tiếng mẹ đẻ không phải là tiếng Trung. HSK được thiết kế và phát triển bởi Trung tâm khảo thí Đại học ngôn ngữ Bắc Kinh. Đây là chứng chỉ bắt buộc để bạn có thể du học và làm việc tại Trung Quốc. HSK chú trọng cả 4 kỹ năng nghe - nói - đọc - viết.") !!}</p>
								<p class="list-p">
									<span><b>{!! trans("Các cấp độ của HSK:") !!}</b><br></span>
									<span>• </span>{!! trans("Sơ cấp (HSK1 & HSK2)") !!}<br>
									<span>• </span>{!! trans("Trung cấp (HSK3 & HSK4)") !!}<br>
									<span>• </span>{!! trans("Cao cấp (HSK5 & HSK6)") !!}
								</p>
							</div>
							<a href="{{route("web.lien_he")}}#dang-ky-tu-van" class="btn btn-tab-readmore adult-chinese">{!! trans("NHẬN TƯ VẤN MIỄN PHÍ") !!}</a>
							<div class="block-images">
								<div>
								<img src=" {{asset("style/web/images/adult/hsk.jpg")}}" alt="" class="img-fluid d-block" width="520">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container-extend">
				<div class="container ">
					<div class="row extend-list">
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-1">01</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('HSK 1') !!}</div>
									<div class="description">{!! trans('Nền tảng đọc - viết cho tiếng Trung vững chắc: đọc được toàn bộ bảng phiên âm tiếng Trung - nắm được các nét cơ bản và bộ thủ cơ bản tiếng Trung. Có thể hiểu và sử dụng được những từ ngữ hoặc câu tiếng Hán đơn giản, đáp ứng được nhu cầu giao tiếp cơ bản.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-2">02</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('HSK 2') !!}</div>
									<div class="description">{!! trans('Có thể dùng tiếng Trung để tiến hành hội thoại giao lưu trực tiếp đơn giản với các chủ đề thường gặp trong cuộc sống hàng ngày.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-3">03</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('HSK 3') !!}</div>
									<div class="description">{!! trans('Có thể dùng tiếng Trung để tiến hành các hoạt động giao tiếp cơ bản trong cuộc sống, học tập và công việc. Khi du lịch Trung Quốc, có thể ứng phó với các tình huống gặp phải.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-4">04</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('HSK 4') !!}</div>
									<div class="description">{!! trans('Có thể dùng tiếng Trung để trao đổi về các chủ để thuộc các lĩnh vực rộng hơn hơn, đồng thời có thể giao lưu một cách trôi chảy, lưu loát với người bản địa.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-5">05</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('HSK 5') !!}</div>
									<div class="description">{!! trans('Có thể đọc hiểu báo chí tiếng Trung, thưởng thức các tiết mục phim ảnh tiếng Trung và dùng tiếng Hán để tiến hành thuyết trình một cách tương đối hoàn chỉnh.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-6">06</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('HSK 6') !!}</div>
									<div class="description">{!! trans('Có thể dễ dàng nghe và đọc hiểu các tin tức tiếng Trung, đồng thời biểu đạt trôi chảy được quan điểm của mình qua ngôn ngữ nói hoặc viết.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
		<div class="study-program-type-item" id="chuong-trinh-tocfl">
			<div class="container">
				<div class="row">
					<div class="col-xl-9 col-lg-7 col-md-9 col-sm-9">
						<div class="block-content" style="z-index: 99">
							<div class="warpper-content">
								<h2 style="color: #88D9F1">{!! trans("CHƯƠNG TRÌNH TOCFL") !!}</h2>
								<p><b>{!! trans("Giới thiệu") !!}</b><br>
									{!! trans("TOCFL (Test Of Chinese as a Foreign Language), trước đây được biết đến với tên gọi TOP (Test Of Proficiency-Huayu - 華語文能力測驗), là một bài thi đánh giá năng lực tiếng Trung (Phổ thông) dành cho người học tiếng Trung có ngôn ngữ mẹ để không phải tiếng Trung tại Đài Loan.") !!}
									{!! trans("Kỳ thi này được Ủy ban Công tác Thúc đẩy Kỳ thi Năng lực Hoa ngữ Quốc gia (Steering Committee for the Test Of Proficiency-Huayu SC-TOP 國家華語測驗推動工作委員會) - Đài Loan quản lý. Chứng chỉ TOCFL chỉ được công nhận và áp dụng tại Đài Loan. TOCFL chú trọng cả 4 kỹ năng nghe - nói - đọc - viết.") !!}</p>
								<p class="list-p">
									<span><b>{!! trans("Các cấp độ của TOCFL:") !!}</b><br></span>
									<span>• </span>{!! trans("Phiên bản mới của kỳ thi gồm 3 band (A, B và C), mỗi band chia thành 2 cấp độ, tổng cộng 6 cấp độ.") !!}<br>
									<span>• </span>{!! trans("Band A gồm: Cấp 1 (Cấp Nhập môn 入門級) Cấp 2 (Cấp Căn bản 基礎級)") !!}<br>
									<span>• </span>{!! trans("Band B gồm: Cấp 3 (Cấp Tiến cấp 進階級) Cấp 4 (Cấp Cao cấp 高階級)") !!}<br>
									<span>• </span>{!! trans("Band C gồm: Cấp 5 (Cấp Lưu Loát 流利級) Cấp 6 (Cấp Tinh thông 精通級)") !!}
								</p>
							</div>
							<a href="{{route("web.lien_he")}}#dang-ky-tu-van" class="btn btn-tab-readmore adult-chinese">{!! trans("NHẬN TƯ VẤN MIỄN PHÍ") !!}</a>
							<div class="block-images">
								<img src="{{asset("style/web/images/adult/tocfl.jpg")}}" alt="" class="img-fluid d-block" width="520">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container-extend">
				<div class="container ">
					<div class="row extend-list">
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-1">01</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('TOCFL 1') !!}</div>
									<div class="description">{!! trans('Làm quen 500 từ vựng, có thể hiểu và sử dụng các cách diễn đạt quen thuộc hàng ngày và các cụm từ rất cơ bản nhằm đáp ứng các nhu cầu cụ thể. Có thể giới thiệu về bản thân và những người khác, những người mà mình biết và những thứ mà mình có. Có thể tương tác một cách đơn giản với điều kiện người kia nói chậm, rõ ràng và sẵn sàng giúp đỡ.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-2">02</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('TOCFL 2') !!}</div>
									<div class="description">{!! trans('Sở hữu 1000 từ vựng, có thể hiểu các câu và cách diễn đạt thường dùng liên qua đến các lĩnh vực liên quan trực tiếp nhất (vd: thông tin rất cơ bản về cá nhân và gia đình, mua sắm, địa lý địa phương, việc làm). Có thể giao tiếp trong các công việc đơn giản và thường xuyên, các vấn đề quen thuộc và thường ngày.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-3">03</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('TOCFL 3') !!}</div>
									<div class="description">{!! trans('Sở hữu 5000 từ vựng, có thể hiểu được rõ ràng các vấn đề quen thuộc thường gặp trong công việc, trường học, giải trí, v.v. Có thể xử lý hầu hết các tình huống có thể xảy ra khi đi du lịch. Có thể tạo ra văn bản đơn giản về các chủ đề quen thuộc hoặc sở thích cá nhân. Có thể mô tả về kinh nghiệm, sự kiện, ước mơ, hy vọng và hoài bão, đồng thời đưa ra lý do và giải thích ngắn gọn cho ý kiến và kế hoạch.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-4">04</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('TOCFL 4') !!}</div>
									<div class="description">{!! trans('Sở hữu 5000 từ, có thể hiểu ý chính của văn bản phức tạp về cả chủ đề cụ thể và trừu tượng, bao gồm các thảo luận kỹ thuật trong lĩnh vực chuyên môn của mình. Có thể tương tác ở mức độ trôi chảy và tự nhiên khiến cho việc tương tác thường xuyên với người bản ngữ trở nên khả thi mà không gây căng thẳng cho cho cả hai bên. Có thể tạo ra văn bản rõ ràng, chi tiết về nhiều chủ đề và giải thích quan điểm về một vấn đề thời sự, đưa ra nhưng ưu điểm và nhược điểm của các lựa chọn khác nhau.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-5">05</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('TOCFL 5') !!}</div>
									<div class="description">{!! trans('Sở hữu 8000 từ, có thể nhiều loại văn bản dài hơn, đòi hỏi khắt khe và nhận ra ý nghĩa tiềm ẩn. Có thể diễn đạt trôi chảy và tự nhiên mà không cần suy nghĩ cách diễn đạt. Có thể sử dụng ngôn ngữ linh hoạt và hiệu quả cho các mục đích xã hội, học thuật và nghề nghiệp. Có thể tạo ra văn bản rõ ràng, cấu trúc tốt, chi tiết về các chủ đề phức tạp.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
						<div class=" col-6 col-sm-4 col-md-4 col-lg-2 col-xl-2">
							<div class="flex flex-column extend-column">
								<div class="header">
									<div class="number number-6">06</div>
								</div>
								<div class="content">
									<div class="title">{!! trans('TOCFL 6') !!}</div>
									<div class="description">{!! trans('Sở hữu trên 8000 từ vựng, có thể hiểu một cách dễ dàng hầu như mọi thứ đã nghe hoặc đọc. Có thể tóm tắt thông tin từ các nguồn nói và viết khác nhau, xây dựng lại các lập luận và tường thuật trong một bài thuyết trình mạch lạc. Có thể diễn đạt một cách tự nhiên, rất trôi chảy và chính xác, phân biệt được các sắc thái ý nghĩa tinh tế hơn ngay cả trong những tình huống phức tạp hơn.') !!}</div>
								</div>
								<div class="footer">
									<span class="icon"><i class="fa fa-address-book"></i></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="study-program-type-item" id="chuong-trinh-business">
			<div class="container">
				<div class="row">
					<div class="col-xl-9 col-lg-7 col-md-9 col-sm-9">
						<div class="block-content">
							<div class="warpper-content">
								<h2 style="color: #F5A1C4">{!! trans("BUSINESS CHINESE") !!}</h2>
								<p><b>{!! trans("Bạn đã có chứng chỉ HSK 3 hay đạt trình độ tương đương HSK 3 và muốn tìm một công việc tiếng Trung phù hợp với bản thân. Bạn đang làm việc với người Trung Quốc, Đài Loan, Singapore và các Hoa kiều đến từ các quốc gia khác nhưng chỉ biết giao tiếp cơ bản, không biết bàn hợp đồng với đối tác thế nào cho chi tiết và thấu hiểu đối tác, bạn bận rộn nhưng lại muốn nắm kiến thức nhanh đúng lĩnh vực mình cần v.v. Vậy thì khóa học Business Chinese tại CGE là khóa học lý tưởng dành cho bạn.") !!}</b></p>
							</div>
							<a href="{{route("web.lien_he")}}#dang-ky-tu-van" class="btn btn-tab-readmore adult-chinese">{!! trans("NHẬN TƯ VẤN MIỄN PHÍ") !!}</a>
							<div class="block-images">
								<div>
									<img src=" {{asset("style/web/images/adult/business.jpg")}}" alt="" class="img-fluid d-block" width="520">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="container-skill">
					<div class="row">
						<div class="col-md-6 col-xs-12 align-self-normal">
							<div class="title">
								<div class="title-cover">
									{!! trans('BUSINESS CHINESE') !!}
								</div>
							</div>
						</div>
						<div class="col-md-6 col-xs-12">
							<div class="menu-list menu-list-1">
								<div class="job-item">
									<div class="circle">
										1
									</div>
									<div class="content">
										<div class="description">
											{!! trans('Bộ kỹ năng văn phòng (microsoft, word, excel, powerpoint, email, ...)') !!}
										</div>
										<div class="icon">
											<img src="{{ asset('style/web/images/adult/part/page.svg')}} " >
										</div>
									</div>
								</div>
							</div>
							<div class="menu-list menu-list-2">
								<div class="job-item">
									<div class="circle">
										2
									</div>
									<div class="content">
										<div class="description">
											{!! trans('Khóa săn việc 4.0 (Chuẩn bị CV, email ứng tuyển, tham gia phỏng vấn, v.v.)') !!}
										</div>
										<div class="icon">
											<img src="{{ asset('style/web/images/adult/part/learn.svg')}} " >
										</div>
									</div>
								</div>
							</div>
							<div class="menu-list menu-list-3">
								<div class="job-item">
									<div class="circle">
										3
									</div>
									<div class="content">
										<div class="description">
											{!! trans('Hướng dẫn viên du lịch') !!}
										</div>
										<div class="icon">
											<img src="{{ asset('style/web/images/adult/part/teach.svg')}} " >
										</div>
									</div>
								</div>
							</div>
							<div class="menu-list menu-list-4">
								<div class="job-item">
									<div class="circle">
										4
									</div>
									<div class="content">
										<div class="description">
											{!! trans('Tham dự và tổ chức buổi họp, sự kiện, v.v.') !!}
										</div>
										<div class="icon">
											<img src="{{ asset('style/web/images/adult/part/connect.svg')}} " >
										</div>
									</div>
								</div>
							</div>
							<div class="menu-list menu-list-5">
								<div class="job-item">
									<div class="circle">
										5
									</div>
									<div class="content">
										<div class="description">
											{!! trans('Marketing') !!}
										</div>
										<div class="icon">
											<img src="{{ asset('style/web/images/adult/part/discuss.svg')}} " >
										</div>
									</div>
								</div>
							</div>
							<div class="menu-list menu-list-6">
								<div class="job-item">
									<div class="circle">
										6
									</div>
									<div class="content">
										<div class="description">
											{!! trans('MC') !!}
										</div>
										<div class="icon">
											<img src="{{ asset('style/web/images/adult/part/speak.svg')}} " >
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="study-program-type-item" id="chuong-trinh-daily">
			<div class="container">
				<div class="row">
					<div class="col-xl-9 col-lg-7 col-md-9 col-sm-9">
						<div class="block-content" style="z-index: 99">
							<div class="warpper-content">
								<h2 style="color: #88D9F1">{!! trans("DAILY CHINESE") !!}</h2>
								<p>
									<b>{!! trans("Bạn có dự định đi di cư và sinh sống tại Trung Quốc, Đài Loan, Singapore và các nước nói tiếng Trung nói chung. Nhưng các chứng chỉ, bằng cấp chưa phải là tất cả. Có đôi khi những giao tiếp thường ngày nhất lại khiến người học tiếng Trung bối rối với cách sử dụng từ vựng và cách hành văn trong khẩu ngữ của người bản xứ không hề giống trong sách vở. Đương nhiên, khi bạn nói theo sách vở, người bản xứ vẫn hiểu, nhưng bạn đâu có biết là cách nói của mình nghe sượng trân, đến khi nhận ra được điều đó bạn ngại ngùng biết bao nhiêu. Nếu bạn đã và đang trong hoàn cảnh như vậy thì khóa học này là dành cho bạn.") !!}</b><br>
									<b>{!! trans("Học theo các chủ đề thực tế hàng ngày. Các chủ đề này sẽ được liên tục cập nhật thêm cho khóa học.") !!}</b><br>
								</p>
							</div>
							<a href="{{route("web.lien_he")}}#dang-ky-tu-van" class="btn btn-tab-readmore adult-chinese">{!! trans("NHẬN TƯ VẤN MIỄN PHÍ") !!}</a>
							<div class="block-images">
								<img src="{{asset("style/web/images/adult/daily.jpg")}}" alt="" class="img-fluid d-block" width="520">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="container-daily">
					<div class="title">
						{!! trans('DAILY CHINESE') !!}
					</div>
					<div class="row">
						<div class="col-md-6">
							<div class="content content-1">
								<div class="title title-1">
									<img src="{{asset('style/web/images/adult/part/daily/daily_1.svg')}}">
									<div class="description">
										{!! trans('Cách xưng hô trong gia đình') !!}
									</div>
								</div>
								<div class="title title-2">
									<img src="{{asset('style/web/images/adult/part/daily/daily_2.svg')}}">
									<div class="description">
										{!! trans('Các chi phí sinh hoạt trong gia đình (điện, nước, internet, giúp việc, học phí, v.v.)') !!}
									</div>
								</div>
								<div class="title title-3">
									<img src="{{asset('style/web/images/adult/part/daily/daily_3.svg')}}">
									<div class="description">
										{!! trans('Ẩm thực (đồ ăn vặt, thức uống, bánh ngọt, v.v.)') !!}
									</div>
								</div>
							</div>

						</div>
						<div class="col-md-6">
							<div class="content content-2">
								<div class="title title-4">
									<img src="{{asset('style/web/images/adult/part/daily/daily_4.svg')}}">
									<div class="description">
										{!! trans('Phương pháp nghe - nhìn (Audio - visual) trực quan sinh động') !!}
									</div>
								</div>
								<div class="title title-5">
									<img src="{{asset('style/web/images/adult/part/daily/daily_5.svg')}}">
									<div class="description">
										{!! trans('Các hoạt động ngân hàng (Mở thẻ, thanh toán thẻ, đổi tiền, v.v.)') !!}
									</div>
								</div>
								<div class="title title-6">
									<img src="{{asset('style/web/images/adult/part/daily/daily_6.svg')}}">
									<div class="description">
										{!! trans('Tham gia các phương tiện giao thông (đi xe bus, taxi, tàu cao tốc, v.v. )') !!}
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
		<div class="box-method-education">
			<div class="container">
				<div class="block-header-title">
					<h2 style="display: none">{!! trans("Phương Pháp Giảng Dạy") !!}</h2>
				</div>
			</div>
			<div class="container">
				<div class='circle-container'>
					<div class="row">
						<div class="col-md-12">
							<div class='deg deg0'>
								<div class="title-cover">
									{!! trans('PHƯƠNG PHÁP GIẢNG DẠY') !!}
								</div>
							</div>
							<div class='deg deg-center deg1'>
								<img src="{{asset('style/web/images/adult/part/ppgd/ppgd_1.svg')}}">
								<div class="description">
									{!! trans('Phương pháp nghe - nhìn (Audio - visual) trực quan sinh động') !!}
								</div>
							</div>
							<div class='deg deg-center deg2'>
								<img src="{{asset('style/web/images/adult/part/ppgd/ppgd_2.svg')}}">
								<div class="description">
									{!! trans('Phương pháp lặp đi lại lai (Repetition) liên tục củng cố kiến thức') !!}
								</div>
							</div>
							<div class='deg deg-center deg3'>
								<img src="{{asset('style/web/images/adult/part/ppgd/ppgd_3.svg')}}">
								<div class="description">
									{!! trans('Phương pháp thẩm thấu (Immersion) tăm trong ngôn ngữ') !!}
								</div>
							</div>
							<div class='deg deg-center deg4'>
								<img src="{{asset('style/web/images/adult/part/ppgd/ppgd_4.svg')}}">
								<div class="description">
									{!! trans('Phương pháp so sánh đôi chiếu (Comparision & Contrast) nhận diện điểm tương đồng và khác biệt') !!}
								</div>
							</div>
							<div class='deg deg-center deg5'>
								<img src="{{asset('style/web/images/adult/part/ppgd/ppgd_5.svg')}}">
								<div class="description">
									{!! trans('Phương pháp tư duy phản biện (Critical Thinking) đặt câu phù hợp hỏi chủ động tiếp thu kiến thức') !!}
								</div>
							</div>
							<div class='deg deg-center deg6'>
								<img src="{{asset('style/web/images/adult/part/ppgd/ppgd_6.svg')}}">
								<div class="description">
									{!! trans('Phương pháp cộng tác (Collaboration) phát triển khả năng giao tiếp thông qua làm việc nhóm') !!}
								</div>
							</div>
							<div class='deg deg-center deg7'>
								<img src="{{asset('style/web/images/adult/part/ppgd/ppgd_7.svg')}}">
								<div class="description">
									{!! trans('Phương pháp giao tiếp (Communicat́ion) phát triển ngôn ngữ tự nhiên thông qua giao tiêp') !!}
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
            $(".tieng_trung_nguoi_lon").addClass("active");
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

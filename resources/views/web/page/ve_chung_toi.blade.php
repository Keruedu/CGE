@extends('web.layout.main')
@section('title',trans("Về chúng tôi"))
@section('keywords',$data['meta']->meta_keywords ?? '')
@section('description', $data['meta']->meta_description ?? '')
@section('image', '')
@section('style')

@endsection
@section('content')
<article>
	<section>
		<div class="box-breadcrumb">
			<div class="breadcrumb-header" style="background-image: url(/style/web/images/img-breadcrumb-contact.png);">
				<div class="container">
					<h2>{!! trans("Về Chúng Tôi") !!}</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">{!! trans("Trang chủ") !!}</a></li>
					<li class="active">{!! trans("Về Chúng Tôi") !!}</li>
				</ol>
			</div>
		</div>
	</section>
	<section style="overflow-x: hidden;">
		<div class="box-introdues">
			<div class="container">
				<div class="block-header-title">
					<h2>{!! trans("Về Chúng Tôi") !!}</h2>
				</div>
			</div>
			<div class="block-section-introdues">
				<div class="container">
					<div class="row">
						<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
							<div class="block-images">
								<img src="/style/web/images/introdues-img.png" alt="" class="img-fluid">
							</div>
						</div>
						<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
							<div class="block-content">
								<p><strong>{!! trans("Chương trình đào tạo chuẩn quốc tế") !!}</strong></p>
								<p>{!! trans("<strong>Trung Tâm Hoa Ngữ Chinese Genius Education</strong> là đơn vị tiên phong giảng dạy chương trình tiếng Trung (Phổ Thông - Mandarin) tích hợp (Chinese CLIL; CLIL: Content & Language Intergrated Learning) cho trẻ em từ 4 đến 10 tuổi với phương pháp giảng dạy hiện đại, trực quan sinh động kết hợp với các giáo trình chuẩn Quốc Tế hiện đang được áp dụng tại các nước dụng tiếng Trung như ngôn ngữ mẹ đẻ như China – Taiwan – Singapore và các nước sử dụng tiếng Trung như ngôn ngữ thứ hai như Nhật Bản - Úc - Mỹ - Canada.") !!}</p>
								<p>{!! trans("<strong>Chinese Genius</strong> cùng với đội ngũ giáo viên có chuyên môn nghiệp vụ sư phạm cao, trẻ trung, nhiệt huyết, được đào tạo bài bản sẽ xây dựng cho trẻ niềm vui và niềm đam mê học tập trong môi trường ngôn ngữ <strong>100% tiếng Trung</strong> với các kỹ năng nghe – nói – đọc – viết theo các cấp độ và phù hợp với từng độ tuổi.") !!}</p>
								<p>{!! trans("Đặc biệt <strong>Chinese Genius</strong> rất chú trọng trong việc xây dựng nền tảng ngữ âm vững chắc cho trẻ ngay từ những năm đầu đời, cũng như giúp trẻ nhận diện và làm quen dần với chữ viết một cách tự nhiên và dễ dàng. Đến với Chinese Genius, trẻ không chỉ đươc rèn luyện về ngôn ngữ, mà còn được trau dồi và nâng cao kiến thức về thế giới xung quanh, đồng thời trang bị các kỹ năng mềm như kỹ năng sáng tạo, tư duy phản biện, thuyết trình, làm việc nhóm, v.v. giúp trẻ thỏa sức sử dụng ngôn ngữ để giao tiếp, tự trang bị kiến thức và xây dựng sự tự tin cho bản thân.") !!}</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="block-section-special">
				<div class="container">
					<div class="block-header-title">
						<h2>{!! trans("Đặc Điểm Của Chương Trình Chinese Genius") !!}</h2>
					</div>
					<div class="row">
						<div class="col-xl-5 col-lg-4 col-md-12 col-sm-12">
							<div class="block-label-logo">
								<div class="label-logo--cover">
									<img src="/style/web/images/label-logo.png" alt="" class="img-fluid">
								</div>
							</div>
						</div>
						<div class="col-xl-7 col-lg-8 col-md-12 col-sm-12">
							<div class="genius-special-item">
								<div class="block-label">G</div>
								<div class="block-content"><strong>GLOBALIZATION</strong> {!! trans("(Giáo dục toàn cầu)") !!}</div>
							</div>
							<div class="genius-special-item">
								<div class="block-label">E</div>
								<div class="block-content"><strong>EMOTIONAL EDUCATION</strong> {!! trans("(Giáo dục cảm xúc )") !!}</div>
							</div>
							<div class="genius-special-item">
								<div class="block-label">N</div>
								<div class="block-content"><strong>3NO ( No Pushing - No Judging - No Comparing )</strong><br>{!! trans("( 3 Không : Không thúc ép - Không phán xét - Không so sánh )") !!}</div>
							</div>
							<div class="genius-special-item">
								<div class="block-label">I</div>
								<div class="block-content"><strong>INTERACTION</strong> {!! trans("( Tương tác đa chiều )") !!}</div>
							</div>
							<div class="genius-special-item">
								<div class="block-label">U</div>
								<div class="block-content"><strong>UTILIZATION</strong> {!! trans("( Tối ưu hóa các nguồn lực và phương pháp giảng dạy )") !!}</div>
							</div>
							<div class="genius-special-item">
								<div class="block-label">S</div>
								<div class="block-content">
									<strong>4C - SKILL DEVELOPMENT</strong><br>
									<strong>Communication - Collaboration - Critical thinking - Creativity</strong><br>
									{!! trans("( Phát triển 4 kỹ năng : Giao tiếp - Hợp tác - Tư duy phản biện - Sáng tạo )") !!}
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section style="overflow-x: hidden;">
		<div class="container">
			<div class="row">
				<div class="col-xl-9 col-lg-9 col-md-11 col-sm-12 offset-xl-3 offset-lg-3 offset-md-1 offset-sm-0">
					<div class="box-target-genius">
						<div class="block-header-title">
							<h2>{!! trans("Mục Tiêu Của Chương Trình") !!}</h2>
						</div>
						<div class="block-content">
							<p>{!! trans("1. Xây dựng niềm đam mê học tập cho trẻ, đặc biệt là với tiếng Trung<br>2. Phát triển năng lực ngôn ngữ cho trẻ<br>3. Trang bị cho trẻ những kỹ năng của thế kỷ 21- 4Cs bao gồm: Communication - Giao tiếp, Creative - Sáng tạo, Critical Thinking - Tư duy phản biện, Collaboration - Hợp tác, làm việc nhóm") !!}</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</article>
@endsection
@section('script')
    <script>
        $(document).ready(function(){
            $(".ve_chung_toi").addClass("active");
        })
    </script>
@endsection

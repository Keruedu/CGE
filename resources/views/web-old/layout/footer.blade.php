<footer>
    <div class="box-footer">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    <div class="footer-logo">
                        <a href="/"><img src="{{isset($config_key['logo']['photo']) ? asset($config_key['logo']['photo']) : null}}" alt="" class="img-fluid"></a>
                    </div>
                    <div class="footer-title">
                        <h3>Showroom Nhà Yến</h3>
                    </div>
                    <div class="footer-content">
                        {!!isset($config_key['footer-diachi']['value']) ? $config_key['footer-diachi']['value'] : null!!}
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    <div class="footer-title">
                        <h3>Tin Tức</h3>
                    </div>
                    <div class="footer-post">
                        @if(!empty($footer_data_post))
                        @foreach($footer_data_post as $item)
                            <div class="footer-post-item">
                                @if(!empty($item["photo"]))
                                <div class="block-images"><a href="#"><img src="{{$item["photo"]}}" alt="{{$item["title"]}}" class="img-fluid"></a></div>
                                @endif
                                <div class="block-content"><h3><a href="{{$item["url"]}}">{{$item["title"]}}</a></h3></div>
                            </div>
                        @endforeach
                        @endif
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-12 col-sm-12">
                    <div class="footer-title">
                        <h3>Từ Khoá Hot</h3>
                    </div>
                    <div class="footer-keywordhot">
                        <ul>
                            <li><a href="/san-pham">Sản phẩm được ưa thích</a></li>
                            <li><a href="/san-pham">Tổ Yến sào</a></li>
                        </ul>
                    </div>
                    {{-- <div class="footer-title">
                        <h3>Từ Khoá Tìm Kiếm</h3>
                    </div>
                    <div class="footer-keywordsearch">
                        <ul>
                            <li><a href="#">ALL</a></li>
                            <li><a href="#">BÁNH NGỌT TỔ YẾN</a></li>
                            <li><a href="#">SẢN PHẨM CHẾ BIẾN TỪ TỔ YẾN</a></li>
                            <li><a href="#">SẢN PHẨM ĐƯỢC ƯA THÍCH</a></li>
                            <li><a href="#">TEA</a></li>
                            <li><a href="#">TẤT CẢ</a></li>
                            <li><a href="#">TỔ YẾN SÀO</a></li>
                            <li><a href="#">YẾN CHO TRẺ EM</a></li>
                            <li><a href="#">YẾN DẠNG BỘT</a></li>
                            <li><a href="#">YẾN DẠNG NƯỚC</a></li>
                            <li><a href="#">YẾN DẠNG TRÀ</a></li>
                            <li><a href="#">YẾN DẠNG VIÊN NÉN</a></li>
                        </ul>
                    </div> --}}
                </div>
                <div class="col-xl-3 col-lg-12 col-md-12 col-sm-12">
                    <div class="footer-content">
                        {!!isset($config_key['footer-fanpage']['value']) ? $config_key['footer-fanpage']['value'] : null!!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="box-copyright">
        <div class="container">
            <p>{{isset($config_key['copyright']['value']) ? $config_key['copyright']['value'] : null}}</p>
        </div>
    </div>
</footer>
<!doctype html>
<html lang="vi">
<head>
	@include('web.layout.meta')
	@include('web.layout.style')
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '644942127485606');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=644942127485606&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    {{-- tiktok    --}}
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-Z3BGL6P0NZ"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'G-Z3BGL6P0NZ'); </script>
    <script>
    !function (w, d, t) {
      w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};

      ttq.load('CIVN2CJC77U37RVF7BJ0');
      ttq.page();
    }(window, document, 'ttq');
    </script>

</head>
<body >
	@include('web.layout.header')
	@yield('content')
    <div class="float-contact">
        <div class="writing">
            <a href="{{route('web.lien_he')}}"><img title="writing" src="{{asset('style/web/images/popup/writing.png')}}" alt="writing-icon" width="40" height="40" /></a>
        </div>
        <div class="chat-zalo">
            <a href="https://zalo.me/788015708640806829" target="_blank"><img title="Chat Zalo" src="{{asset('style/web/images/popup/zalo.png')}}" alt="zalo-icon" width="40" height="40" /></a>
        </div>
        <div class="chat-facebook">
            <a href="https://m.me/CGEHOANGUQUOCTE" target="_blank"><img title="Chat Facebook" src="{{asset('style/web/images/popup/messenger.png')}}" alt="fb-chat-icon" width="40" height="40" /></a>
        </div>
    </div>
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content popup">
                <a href="{{route('web.lien_he')}}">
                    <img  src="{{asset('style/web/images/popup/popup.png')}}">
                </a>
            </div>
        </div>
    </div>
	@include('web.layout.footer')
	@include('web.layout.script')
        <script>
            $(document).ready(function() {
                let ms = localStorage.getItem('popup') ? localStorage.getItem('popup').valueOf() : 5000;
                setTimeout(function(){
                    $('#exampleModalCenter').modal('show');
                    localStorage.setItem('popup', '180000');
                },ms);
            })
        </script>
</body>
</html>

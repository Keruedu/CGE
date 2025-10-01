<footer class="m-grid__item m-footer ">
    <div class="m-container m-container--fluid m-container--full-height m-page__container">
        <div class="m-stack m-stack--flex-tablet-and-mobile m-stack--ver m-stack--desktop">
            <div class="m-stack__item m-stack__item--left m-stack__item--middle m-stack__item--last">
                <span class="m-footer__copyright text-uppercase">
                    Copyright &copy;
                    <a href="{{ route('admin.dashboard') }}" class="m-link text-uppercase">
                        LD789
                    </a>
                    2019
                </span>
            </div>
            <div class="m-stack__item m-stack__item--right m-stack__item--middle m-stack__item--first">
                <ul class="m-footer__nav m-nav m-nav--inline m--pull-right">
                    <li class="m-nav__item m-nav__item text-primary text-uppercase" style="margin-top: 12px;">
                        <span class="fa fa-calendar"></span> Hôm nay: {{ date('H:i:s d/m/Y') }}
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<div id='loading'>
    <img src="/images/ajax-loader.gif" style="width: 50px;"/>
</div>
<div id="m_scroll_top" class="m-scroll-top">
    <i class="la la-arrow-up"></i>
</div>
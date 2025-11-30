@php
$languages = App\Models\Language::all();
$pages = App\Models\Page::where('tempname', $activeTemplate)->get();
$currentLang = $languages->firstWhere('code', session('lang', 'en'));
$socialIcons = getContent('social_icon.element', false);
$contactSection = getContent('contact_us.content', true);
@endphp

<div class="offcanvas__overlay"></div>
{{--==========================  Offcanvas Section Start  ==========================--}}
<div class="offcanvas__area">
    <div class="offcanvas__topbar">
        <a href="{{ route('home') }}">
            <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                alt="{{ config('app.name') }}">
        </a>
        <span class="menu__close">
            <i class="las la-times"></i>
        </span>
    </div>
    <div class="offcanvas__main">
        <div class="offcanvas__widgets">
            <div class="header__language">
                <div class="dropdown custom--dropdown">
                    <button type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Str::upper($currentLang->code) }}
                        <span class="dropdown__icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                    <ul class="dropdown-menu">
                        @foreach ($languages as $language)
                        <li>
                            <a class="dropdown-item lang-change @if (Session::get('lang') === $language->code) selected @endif"
                                data-lang="{{ $language->code }}" href="javascript:void(0)">
                                {{ __($language->code ?? '') }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="header__login">
                @auth
                <div class="dropdown custom--dropdown">
                    <button type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @lang('ACCOUNT')
                        <span class="dropdown__icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                    <div class="dropdown-menu">
                        <a href="{{ route('user.home') }}" class="dropdown-item">@lang('Dashboard')</a>
                        <a href="{{ route('user.logout') }}" class="dropdown-item">@lang('Logout')</a>
                    </div>
                </div>
                @else
                <a href="{{ route('user.login') }}" class="btn btn--sm btn--base-two">@lang('Sign In')</a>
                @endauth
            </div>
        </div>
        <div class="offcanvas__menu">
            <ul>
                @foreach ($pages as $page)
                <li>
                    <a class='{{ Request::url() == url($page->slug) ? 'active' : '' }}'
                        href="{{ route('pages', [$page->slug]) }}">
                        {{ __($page->name ?? '') }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
{{--==========================  Offcanvas Section End  ==========================--}}

{{-- ==================== Header Start Here ==================== --}}
<header class="header__area">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 d-none d-lg-flex align-items-lg-end">
                <div class="header__contact">
                    <ul class="social__list">
                        @foreach ($socialIcons as $item)
                        <li>
                            <a href="{{ $item->data_values->url }}"> @php echo $item->data_values->social_icon; @endphp</a>
                        </li>
                        @endforeach

                    </ul>
                    <p>@lang('CALL US'): <a href="tel:{{ $contactSection->data_values->contact_number }}">{{ $contactSection->data_values->contact_number }}</a></p>
                </div>
            </div>
            <div class="col-lg-4 col-6">
                <div class="header__logo">
                    <a href="{{ route('home') }}">
                        <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                            alt="{{ config('app.name') }}">
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-6 d-flex align-items-lg-end">
                <div class="header__widgets">
                    <div class="header__language">
                        <div class="dropdown custom--dropdown">
                            <button type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ Str::upper($currentLang->code) }}
                                <span class="dropdown__icon"><i class="fa-solid fa-chevron-down"></i></span>
                            </button>
                            <ul class="dropdown-menu">
                                @foreach ($languages as $language)
                                <li>
                                    <a class="dropdown-item lang-change @if (Session::get('lang') === $language->code) selected @endif"
                                        data-lang="{{ $language->code }}" href="javascript:void(0)">
                                        {{ Str::upper(__($language->code ?? '')) }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="header__login">
                        @auth
                        <div class="dropdown custom--dropdown">
                            <button type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                @lang('ACCOUNT')
                                <span class="dropdown__icon"><i class="fa-solid fa-chevron-down"></i></span>
                            </button>
                            <div class="dropdown-menu">
                                <a href="{{ route('user.home') }}" class="dropdown-item">@lang('Dashboard')</a>
                                <a href="{{ route('user.logout') }}" class="dropdown-item">@lang('Logout')</a>

                            </div>
                        </div>
                        @else
                        <a href="{{ route('user.login') }}" class="btn btn--sm btn--base-two">@lang('Sign In')</a>

                        @endauth
                    </div>
                    <span class="menu__open"><i class="fa-solid fa-bars"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="header__bottombar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header__menu">
                        <ul>
                            @foreach ($pages as $page)
                            <li>
                                <a class='{{ Request::url() == url($page->slug) ? 'active' : '' }}'
                                    href="{{ route('pages', [$page->slug]) }}">
                                    {{ __($page->name ?? '') }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
{{-- ==================== Header End Here ==================== --}}
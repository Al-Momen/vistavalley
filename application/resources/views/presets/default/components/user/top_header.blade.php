@php
    $user = auth()->user();
@endphp

<div class="dashboard__header">
    <h2>{{ __($pageTitle) }}</h2>
    <div class="dashboard__header__widgets">
        <div class="dh__logo">
            <a href="{{ route('home') }}">
                <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                    alt="{{ config('app.name') }}">
            </a>
        </div>
        <div class="dropdown custom--dropdown">
            <button class="dash__dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="profile__dropdown">
                    <img src="{{ getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userProfile')) }}"
                        alt="@lang('image')">
                </div>
                <span class="drop__arrow"><i class="fa-solid fa-angle-down"></i></span>
            </button>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ route('user.profile.setting') }}">@lang('Profile Setting')</a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('user.change.password') }}">
                        @lang('Change Password')
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('user.twofactor') }}">
                        @lang('2FA Security')
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('user.logout') }}">@lang('Logout')</a>
                </li>
            </ul>
        </div>
        <span class="sidebar__open"><i class="fa-solid fa-bars"></i></span>
    </div>
</div>

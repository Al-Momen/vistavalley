@php
    $user = auth()->user();
@endphp

<div class="dashboard__sidebar">
    <div class="sidebar__close"><i class="las la-times"></i></div>
    <div class="dashboard__logo">
        <a href="{{ route('home') }}"><img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                alt="{{ config('app.name') }}"></a>
    </div>
    <div class="dashboard__menu">
        <ul>
            <li>
                <a href="{{ route('user.home') }}" class="{{ Route::is('user.home') ? 'active' : '' }}">
                    <i class="las la-home"></i>
                    @lang('Dashboard')
                </a>
            </li>
            <li>
                <a href="{{route('user.booking')}}" class="{{ Route::is('user.booking') ? 'active' : '' }}">
                    <i class="las la-calendar-day"></i>
                    @lang('Bookings')
                </a>
            </li>

            <li>
                <a href="{{ route('user.deposit.history') }}"
                    class="{{ Route::is('user.deposit.history') || Route::is('user.deposit') ? 'active' : '' }}">
                    <i class="las la-hand-holding-usd"></i>
                    @lang('Payment Log')
                </a>
            </li>
            <li>
                <a href="{{ route('user.transactions') }}" class="{{ Route::is('user.transactions') ? 'active' : '' }}">
                    <i class="las la-exchange-alt"></i>
                    @lang('Transactions')
                </a>
            </li>
            <li>
                <a href="{{ route('user.get.wishlist') }}"
                    class="{{ Route::is('user.get.wishlist') ? 'active' : '' }}">
                    <i class="las la-bookmark"></i>
                    @lang('Bookmarks')
                </a>
            </li>
            <li>
                <a href="{{ route('ticket') }}" class="{{ Route::is('ticket') ? 'active' : '' }}">
                    <i class="las la-ticket-alt"></i>
                    @lang('Support Tickets')
                </a>
            </li>

            <li>
                <a href="{{ route('user.twofactor') }}" class="{{ Route::is('user.twofactor') ? 'active' : '' }}">
                    <i class="las la-user-ninja"></i>
                    @lang('2FA Security')
                </a>
            </li>
            <li>
                <a
                    href="{{ route('user.profile.setting') }}"class="{{ Route::is('user.profile.setting') ? 'active' : '' }}">
                    <i class="las la-key"></i>
                    @lang('Profile')
                </a>
            </li>
            <li>
                <a href="{{ route('user.logout') }}">
                    <i class="las la-sign-out-alt"></i>
                    @lang('Logout')
                </a>
            </li>
        </ul>
    </div>
</div>

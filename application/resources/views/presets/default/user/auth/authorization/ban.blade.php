@extends($activeTemplate . 'layouts.frontend')
@section('content')

    {{--==========================  Auth Section Start  ==========================--}}
    <section class="auth__area py-100">
        <img class="auth__bg" src="{{ asset('assets/images/frontend/shape/auth-bg.jpg') }}" alt="image" />
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="auth__form">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <h3 class="text-center text--white">@lang('You are banned')</h3>
                                <p class="fw-bold mb-1 text--white">@lang('Reason'):</p>
                                <p class="text--white">{{ $user->ban_reason }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                  <div class="col-lg-6 order-first order-lg-last">
                    <div class="auth__content">
                        <a href="{{ route('home') }}">
                            <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                                alt="@lang('logo')">
                        </a>
                        <h3 class="text--white">@lang('Beyond the Usual, Into the Unique')</h3>
                        <p class="text--white">
                            @lang('Not Just a Stay — A Sanctuary.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Auth Section End  ==========================--}}
@endsection

@extends($activeTemplate . 'layouts.frontend')
@section('content')
    {{--==========================  Auth Section Start  ==========================--}}
    <section class="auth__area py-100">
        <img class="auth__bg" src="{{ asset('assets/images/frontend/shape/auth-bg.jpg') }}" alt="image">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <form method="POST" action="{{ route('user.password.email') }}">
                        @csrf
                        <div class="auth__form">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="auth__title">
                                        <h2 class="text--white mb-0">{{ __($pageTitle) }}</h2>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <p class="text--white">
                                        @lang('To recover your account please provide your email or username to find your account.')
                                    </p>
                                </div>
                                <div class="col-lg-12">
                                    <div class="auth__form__single">
                                        <label for="inputEmail" class="form-label">@lang('Email or Username')</label>
                                        <input type="text" id="inputEmail" name="value" id="username"
                                            class="form-control" placeholder="@lang('Username or Email')" 
                                            value="{{ old('value') }}" required autofocus="off" />
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="auth__btn">
                                        <button type="submit" class="btn btn--base w-100">
                                            @lang('SUBMIT')
                                        </button>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 order-first order-lg-last">
                    <div class="auth__content">
                        <a href="{{ route('home') }}">
                            <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                                alt="@lang('logo')">
                        </a>
                        <h3 class="text--white">@lang('Beyond the Usual, Into the Unique')</h3>
                        <p class="text--white">
                            @lang('Where luxury meets tranquility. Welcome to Vista Valley.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Auth Section End  ==========================--}}
@endsection

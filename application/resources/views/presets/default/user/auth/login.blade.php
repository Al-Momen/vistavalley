@extends($activeTemplate . 'layouts.frontend')
@section('content')
    {{--==========================  Auth Section Start  ==========================--}}
    <section class="auth__area py-100">
        <img class="auth__bg" src="{{ asset('assets/images/frontend/shape/auth-bg.jpg') }}" alt="image" />
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <form method="POST" action="{{ route('user.login') }}" class="verify-gcaptcha">
                        @csrf
                        <div class="auth__form">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="auth__title">
                                        <h2 class="text--white mb-0">@lang('Login')</h2>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="auth__form__single">
                                        <label for="inputEmail" class="form-label">@lang('Username or Email')</label>
                                        <input type="text" id="inputEmail" name="username" id="username"
                                            class="form-control" placeholder="@lang('Username or Email')" />
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="auth__form__single">
                                        <label for="inputPassword" class="form-label">@lang('Password')</label>
                                        <input type="password" id="inputPassword" class="form-control" name="password"
                                            placeholder="@lang('Enter password')" />
                                    </div>
                                </div>
                                <x-captcha></x-captcha>
                 
                                <div class="col-lg-12">
                                    <div class="auth__widgets">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="checkDefault"
                                                name="remember" value="" {{ old('remember') ? 'checked' : '' }} />
                                            <label class="form-check-label" for="checkDefault">
                                                @lang('Remember me')
                                            </label>
                                        </div>
                                        <a href="{{ route('user.password.request') }}">@lang('Forgot Password?')</a>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="auth__btn">
                                        <button type="submit" class="btn btn--base w-100" id="recaptcha">
                                            @lang('LOGIN')
                                        </button>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="auth__other">
                                        <p>
                                            @lang("Don’t have an account?")
                                            <a href="{{ route('user.register') }}">@lang('Register')!</a>
                                        </p>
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
                        <h3 class="text--white">@lang('Retreat Beyond the Ordinary')</h3>
                        <p class="text--white">
                            @lang('Elegantly hidden in nature. Explore handpicked villas, suites & timeless stays at Vista Valley.')
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Auth Section End  ==========================--}}
@endsection

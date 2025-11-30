<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> {{ $general->siteName(__('419')) }}</title>
    <link href="{{ asset('assets/common/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/main.css') }}">
</head>

<body>
    <main>
        {{--==========================  404 Section Start  ==========================--}}
        <div class="error">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="error__main py-60">
                            <img src="{{ asset('assets/images/errors/419.png') }}" alt="@lang('image')">
                            <h2>419</h2>
                            <h4>@lang('Session Expired')</h4>
                            <p>
                                @lang("It looks like you've been away for a while, or your session may have timed out. For your security, we’ve ended the session.
                                                                Please refresh the page or go back and try again.")
                            </p>
                            <a href="{{ route('home') }}" class="btn btn--base"><i
                                    class="las la-arrow-left"></i>@lang('Back to Home')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       {{--==========================  404 Section End  ==========================--}}
    </main>
</body>

</html>

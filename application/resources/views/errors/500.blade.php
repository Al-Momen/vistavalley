<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> {{ $general->siteName(__('500')) }}</title>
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
                            <img src="{{asset("assets/images/errors/500.png")}}" alt="@lang('image')">
                            <h2>500</h2>
                            <h4>@lang("Internal Server Error")</h4>
                            <p>
                                @lang("We’re experiencing technical difficulties at the moment. Please try refreshing the page or check back in a little while. Oops! Something went wrong on our end.")
                            </p>
                            <a href="{{route('home')}}" class="btn btn--base"><i class="las la-arrow-left"></i>@lang("Back to Home")</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--==========================  404 Section End  ==========================--}}
    </main>
</body>

</html>

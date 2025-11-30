@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <div class="parallax bg-img"
        data-background-image="{{ getImage(getFilePath('blog') . '/' . $blog->data_values->blog_image) }}"></div>

    {{--==========================  Blog Details Section Start  ==========================--}}
    <section class="blog__details pt-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog__details__wrap">
                        <div class="blog__details__date">
                            <span>
                                <i class="fa-solid fa-calendar-days"></i>
                                {{ showDateTime($blog->created_at, 'M d, Y') }}
                            </span>
                        </div>
                        <div class="blog__details__desc wyg">
                            @php echo $blog->data_values->description; @endphp
                        </div>
                        <div class="blog__desc__social">
                            <h4>@lang('Share now') -</h4>
                            <ul class="social__list">
                                <li>
                                    <a
                                        href="https://www.linkedin.com/shareArticle?mini=true&url={{ Request::url() }}&title={{ slug($blog->data_values->title ?? '') }}&source=behands"><i
                                            class="fa-brands fa-linkedin-in"></i></a>
                                </li>
                                <li>
                                    <a
                                        href="https://www.facebook.com/share.php?u={{ Request::url() }}&title={{ slug($blog->data_values->title ?? '') }}"><i
                                            class="fa-brands fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a
                                        href="https://twitter.com/intent/tweet?status={{ slug($blog->data_values->title ?? '') }}+{{ Request::url() }}">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Blog Details Section End  ==========================--}}

    {{--==========================  Blog Details Section Start  ==========================--}}
    <section class="blog__related pt-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog__related__title">
                        <h3>@lang('Trending posts')</h3>
                    </div>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                @include($activeTemplate . 'components.blog')
            </div>
        </div>
    </section>
    {{--==========================  Blog Details Section End  ==========================--}}
    @include($activeTemplate . 'sections.reservation')
    @include($activeTemplate . 'sections.newsletter')

@endsection

@push('style')
<style>
    .wyg p {
        margin-bottom: 20px;
        font-size: 20px;
    }

    @media screen and (max-width: 1199px) {
        .wyg p {
            font-size: 18px;
        }
    }

    @media screen and (max-width: 991px) {
        .wyg p {
            font-size: 16px;
            margin-bottom: 14px;
        }
    }

    @media screen and (max-width: 767px) {
        .wyg p {
            font-size: 14px;
            margin-bottom: 14px;
        }
    }

    .wyg h2 {
        margin-bottom: 32px;
    }

    @media screen and (max-width: 991px) {
        .wyg h2 {
            margin-bottom: 24px;
        }
    }

    @media screen and (max-width: 767px) {
        .wyg h2 {
            margin-bottom: 14px;
        }
    }

    .wyg ul {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 40px;
        list-style: disc;
        padding-left: 32px;
    }

    @media screen and (max-width: 991px) {
        .wyg ul {
            gap: 14px;
            margin-bottom: 30px;
        }
    }

    @media screen and (max-width: 767px) {
        .wyg ul {
            gap: 10px;
            margin-bottom: 20px;
            padding-left: 20px;
        }
    }

    .wyg ul li {
        font-size: 20px;
        color: hsl(var(--body-color));
    }

    @media screen and (max-width: 1199px) {
        .wyg ul li {
            font-size: 18px;
        }
    }

    @media screen and (max-width: 991px) {
        .wyg ul li {
            font-size: 16px;
        }
    }

    @media screen and (max-width: 767px) {
        .wyg ul li {
            font-size: 14px;
        }
    }

    .wyg ol {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 48px;
        list-style: decimal;
        padding-left: 32px;
    }

    @media screen and (max-width: 991px) {
        .wyg ol {
            gap: 14px;
            margin-bottom: 30px;
        }
    }

    @media screen and (max-width: 767px) {
        .wyg ol {
            gap: 10px;
            margin-bottom: 20px;
            padding-left: 20px;
        }
    }

    .wyg ol li {
        font-size: 20px;
        color: hsl(var(--body-color));
    }

    @media screen and (max-width: 1199px) {
        .wyg ol li {
            font-size: 18px;
        }
    }

    @media screen and (max-width: 991px) {
        .wyg ol li {
            font-size: 16px;
        }
    }

    @media screen and (max-width: 767px) {
        .wyg ol li {
            font-size: 14px;
        }
    }

</style>
@endpush
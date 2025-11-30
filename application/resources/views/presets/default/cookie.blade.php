@extends($activeTemplate . 'layouts.frontend')
@section('content')

    {{--==========================  Cookie Section Start  ==========================--}}
    <section class="policy__area pt-100">

        <img class="policy__sp" src="{{ asset('assets/images/frontend/shape/gs-3.png') }}" alt="image">
        <img class="policy__sp sp-2" src="{{ asset('assets/images/frontend/shape/gs-1.png') }}" alt="image">
        <img class="policy__sp sp-3" src="{{ asset('assets/images/frontend/shape/gs-2.png') }}" alt="image">

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="wyg">
                        @php
                            echo $cookie->data_values->description;
                        @endphp
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--==========================  Cookie Section End  ==========================--}}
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

@php
    $aboutSection = getContent('about.content', true);
@endphp


<div class="parallax bg-img" data-background-image="{{getImage(getFilePath('about').'/'.$aboutSection->data_values->background_image)}}"></div>

{{--==========================  Vision Section Start  ==========================--}}
<section class="about__vision pt-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="about__vision__content">
                    <h2>{{__($aboutSection->data_values->title)}}</h2>
                    <div class="wyg">
                        @php
                            echo $aboutSection->data_values->description
                        @endphp
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Vision Section End  ==========================--}}


@push('style')
    <style>
        .wyg h1,
        h2,
        h3,
        h4 {
            color: #383838;
        }

        .wyg strong {
            color: #383838
        }

        .wyg p {
            color: #666666;
            margin-bottom: 16px;
            font-size: 18px;
        }

        .wyg ul {
            margin-left: 18px
        }

        .wyg ul li {
            list-style-type: disc;
            color: #666666;
            text-align: start;
            margin-bottom: 12px;
            font-size: 18px;

        }

        .section-title {
            font-size: 30px;
            margin-bottom: 0;
        }
    </style>
@endpush


@php
    $aboutFeatureSection = getContent('about_feature.content', true);
@endphp

{{--==========================  About Section Start  ==========================--}}
<section class="about__compit pt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="about__compit__content">
                    <span>{{__($aboutFeatureSection->data_values->title) ?? " "}}</span>
                    <h2>{{__($aboutFeatureSection->data_values->heading) ?? " "}}</h2>
                    <div>
                       @php
                           echo $aboutFeatureSection->data_values->description
                       @endphp
                    </div>
                    <img src="{{getImage(getFilePath('about_feature').'/'.$aboutFeatureSection->data_values->image_two)}}" alt="image">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="about__compit__quote">
                    <img src="{{getImage(getFilePath('about_feature').'/'.$aboutFeatureSection->data_values->image_one)}}" alt="image">
                    <p>
                        {{__($aboutFeatureSection->data_values->about__quote) ?? " "}}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  About Section End  ==========================--}}

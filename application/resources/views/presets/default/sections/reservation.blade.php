@php
    $reservationSection = getContent('reservation.content', true);
@endphp

{{--==========================  Reservation Section Start  ==========================--}}
<section class="reservation__area bg-img mt-100" data-background-image="{{getImage(getFilePath('reservation').'/'.$reservationSection->data_values->background_image)}}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__heading text-center">
                    <span>{{__($reservationSection->data_values->title) ?? ''}}</span>
                    <h2 class="text--white">{{__($reservationSection->data_values->heading) ?? ''}}</h2>
                    <p class="text--white">
                        {{__($reservationSection->data_values->short_details) ?? ''}}
                    </p>
                    <a href="{{url($reservationSection->data_values->button_link)}}" class="btn btn--base">{{__($reservationSection->data_values->button_title) ?? ''}}
                        @php
                            echo $reservationSection->data_values->button_icon
                        @endphp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Reservation Section End  ==========================--}}

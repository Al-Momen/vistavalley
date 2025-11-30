@php
    $villas = App\Models\Villa::where('status', 1)->take(6)->get();
    $villaSectionContent = getContent('villas.content', true);
@endphp

{{--==========================  Stays Section Start  ==========================--}}
<section class="stays__area pt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__heading width__sm text-center mb-60">
                    <h2>{{ __($villaSectionContent->data_values?->heading ?? '') }}</h2>
                    <p>
                        {{ __($villaSectionContent->data_values?->short_description ?? '') }}
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="stays__wrap">
                    <div class="stays__wrapper">
                        <div class="stays__tag">
                            @foreach ($villas ?? [] as $item)
                                <p class="{{ $loop->iteration == 1 ? 'show' : '' }}">
                                    {{ __($item->title) ?? '' }}
                                </p>
                            @endforeach

                        </div>
                        <div class="stays__title">
                            @foreach ($villas ?? [] as $item)
                                <h4 class="{{ $loop->iteration == 1 ? 'show' : '' }}">
                                    <a href="{{ route('villa.details', [slug(strtolower($item->name)), $item->id]) }}">
                                        {{ __($item->name) ?? '' }} <span class="hr__line"></span>
                                    </a>
                                </h4>
                            @endforeach

                        </div>
                        <div class="stays__btn">
                            <a href="{{ url('villa') }}" class="btn btn--base">
                                {{ __($villaSectionContent->data_values->button_title) }}
                                @php
                                    echo $villaSectionContent->data_values->button_icon;
                                @endphp
                            </a>
                        </div>
                    </div>
                    <div class="stays__img">
                        @foreach ($villas ?? [] as $item)
                            <img class="{{ $loop->iteration == 1 ? 'show' : '' }}"
                                src="{{ getImage(getFilePath('villa') . '/thumb_' . $item->main_image) }}"
                                alt="@lang('Villa Image')">
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{--==========================  Stays Section End  ==========================--}}

@forelse($villas as $villa)
    <div class="sav__wrap">
        <div class="sav__img__pr">
            <img class="sav__img {{ $loop->iteration % 2 == 0 ? 'left__sav' : '' }}"
                src="{{ getImage(getFilePath('villa') . '/' . $villa->main_image) }}" alt="@lang('image')">
        </div>
        <div class="container">
            <div class="row {{ $loop->iteration % 2 == 0 ? 'justify-content-end' : '' }}">
                <div class="col-lg-8">
                    <div class="sav__main {{ $loop->iteration % 2 == 0 ? 'left__pt' : '' }}">
                        <div class="sav__content">
                            <h4>{{ __($villa->name) ?? '' }}</h4>
                            <p>
                                @php
                                    echo strLimit($villa->description, 250);
                                @endphp
                            </p>
                            <ul>
                                <li><i class="fa-solid fa-users"></i> {{ $villa->person_capability }}</li>
                                <li><i class="fa-solid fa-bed"></i> {{ $villa->bedroom }} @lang('Bedroom')</li>
                                @php
                                    $amenities = array_slice($villa->amenities, 0, 2);
                                @endphp
                                @foreach ($amenities ?? [] as $item)
                                    <li>
                                        @php echo $item->icon;@endphp
                                        {{ __($item->text) }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="sav__price">
                            <p>@lang('From')
                                <span>{{ $general->cur_sym . discountPrice($villa->price, $villa->discount) }}</span>/@lang('night')
                            </p>
                        </div>
                        <div class="sav__btn">
                            <form action="{{ route('user.checkout') }}" method="GET">
                                <input type="hidden" name="villa_id" value="{{$villa->id}}">
                                <button type="submit" class="btn btn--base">@lang('BOOK NOW')
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </form>
                            <a href="{{ route('villa.details', [slug(strtolower($villa->name)), $villa->id]) }}" 
                                class="btn text--base-two">@lang('DETAILS')
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <p class="text-center">{{ __($emptyMessage) }}</p>
@endforelse



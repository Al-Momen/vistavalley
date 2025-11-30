@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <div class="parallax bg-img"
        data-background-image="{{ getImage(getFilePath('villa_page') . '/' . $villaPageSectionContent->data_values->background_image) }}">
    </div>

    {{--==========================  Suites And Villas Section Start  ==========================--}}
    <section class="suites-and-villas pt-100">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <div class="section__heading text-center">
                        <h2>
                            {{ __($villaPageSectionContent->data_values->sub_heading) }}
                        </h2>
                        <p>
                            {{ __($villaPageSectionContent->data_values->short_description) }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="sav__filter">
                        <a href="javascript:void(0)" data-category_id ="0"
                            class="active filter-category-id">@lang('All Suites & Villas')</a>
                        @foreach ($categories ?? [] as $item)
                            <a href="javascript:void(0)" data-category_id="{{ $item->id }}"
                                class="filter-category-id">{{ __($item->name) }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div id="flash_sale">
                <div class="note--wrap">
                    {{-- Loader --}}
                    <div id="product-loader" class="text-center my-4">
                        <div class="spinner-border text-primary" role="status">

                        </div>
                    </div>
                    <div class="row gy-4 product-cart justify-content-center">
                          @include($activeTemplate . 'components.villa')
                    </div>
                </div>
            </div>
        </div>
      
    </section>
    {{--==========================  Suites And Villas Section End  ==========================--}}


    <div class="col-lg-12 explore-item--wrap">
        <div class="row justify-content-center gy-4">
            @if ($villas->hasPages())
                {{ $villas->links() }}
            @endif
        </div>
    </div>

  
    @if ($sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include($activeTemplate . 'sections.' . $sec)
        @endforeach
    @endif
@endsection


@push('script')
    <script>
        $(document).ready(function() {
              "use strict";
              
            $('.filter-category-id').on('click', function() {
                var object = $(this);
                var category_id = $(this).data('category_id');

                $.ajax({
                    type: "post",
                    url: "{{ route('category.search') }}",
                    data: {
                        category_id: category_id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $('#product-loader').show();
                        $('.sav__filter').find('.filter-category-id').removeClass('active');
                        $(object).addClass('active');

                        let $container = $('.product-cart');

                        $container.fadeOut(500, function() {
                            if (data.html) {
                                $container.html(data.html);
                            } else {
                                $container.html(
                                    `<h4 class="text-center">@lang('No villa found')</h4>`
                                );
                            }
                            $container.find('.col-xxl-3').addClass('fade-in');
                            $container.fadeIn(500);

                            // Loader Hide
                            $('#product-loader').hide();
                        });
                    }
                });
            });
        });
    </script>
@endpush

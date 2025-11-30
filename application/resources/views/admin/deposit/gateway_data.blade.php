<div class="row">
    @if(isset($details) && (is_array($details) || is_iterable($details)))
        @foreach($details as $k => $val)
            <div class="col-md-12 mb-4">
                @if(is_object($val) || is_array($val))
                    <h6>{{ keyToTitle($k ?? '') }}</h6>
                    <hr>
                    <div class="ms-3">
                        @if(View::exists('admin.deposit.gateway_data'))
                            @include('admin.deposit.gateway_data', ['details' => $val])
                        @else
                            <p class="text-muted">{{ __('Partial view for gateway data is missing.') }}</p>
                        @endif
                    </div>
                @else
                    <h6>{{ keyToTitle($k ?? '') }}</h6>
                    <p>{{ $val ?? '' }}</p>
                @endif
            </div>
        @endforeach
    @else
        <div class="col-md-12 mb-4">
            <p class="text-muted">{{ __('No details available.') }}</p>
        </div>
    @endif
</div>

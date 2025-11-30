@extends($activeTemplate.'layouts.master')
@section('content')
<div class="container">
<div class="row justify-content-center py-4">
        <div class="col-lg-8">
            <div class="base--card">
                    <h5>@lang('Withdraw Via') {{ $withdraw->method->name }}</h5>
                <div class="card-body">
                    <form action="{{route('user.withdraw.submit')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            @php
                            echo $withdraw->method->description;
                            @endphp
                        </div>
                        <x-custom-form identifier="id" identifierValue="{{ $withdraw->method->form_id }}"></x-custom-form>
                        @if(auth()->user()->ts)
                        <div class="form-group">
                            <label>@lang('Google Authenticator Code')</label>
                            <input type="text" name="authenticator_code" class="form-control form--control" required>
                        </div>
                        @endif
                        <div class="form-group">
                            <button type="submit" class="btn btn--base btn--lg w-100 mt-3">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
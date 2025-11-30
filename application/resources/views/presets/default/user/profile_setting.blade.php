@extends($activeTemplate . 'layouts.master')
@section('content')
    <form action="" method="post" enctype="multipart/form-data">
        @csrf
        <div class="dashboard__wrapper">
            <div class="row g-4">
                <div class="col-xl-5">
                    <div class="profile__left card p-4">
                        <div class="profile__wr">
                            <div class="profile__upload">
                                <label for="profile__change">
                                    <img src="{{ getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userProfile')) }}"
                                        id="profileImage" alt="@lang('Profile Image')">
                                    <i class="fa-solid fa-image"></i>
                                </label>
                                <input type="file" name="image" id="profile__change">
                            </div>
                            <h4>{{ '@' . $user->username ?? $user->fullname }}</h4>
                        </div>
                        <ul>
                            <li>
                                <div class="profile__contact">
                                    <p><i class="fa-solid fa-envelope"></i>@lang('Email Address')</p>
                                    <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                </div>
                            </li>
                            <li>
                                <div class="profile__contact">
                                    <p><i class="fa-solid fa-phone"></i>@lang('Mobile Number')</p>
                                    <a href="tel:{{ $user->mobile }}">{{ $user->mobile }}</a>
                                
                            </li>
                            <li>
                                <div class="profile__contact">
                                    <p><i class="fa-solid fa-location-dot"></i>@lang('Address')</p>
                                    <span>
                                        @foreach ($user->address ?? [] as $item)
                                            {{ $item }},
                                        @endforeach
                                    </span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="profile__wrap card p-4">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('First Name')</label>
                                    <input type="text" class="form-control" name="firstname"
                                        value="{{ $user->firstname }}" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Last Name')</label>
                                    <input type="text" class="form-control" name="lastname" value="{{ $user->lastname }}"
                                        required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('E-mail Address')</label>
                                    <input class="form-control" value="{{ $user->email }}" readonly>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Mobile Number')</label>
                                    <input class="form-control" value="{{ $user->mobile }}" readonly>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Country')</label>
                                    <input class="form-control" value="{{ $user->address->country ?? '' }}" disabled>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Address')</label>
                                    <input type="text" class="form-control" name="address"
                                        value="{{ $user->address->address ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('State')</label>
                                    <input type="text" class="form-control" name="state"
                                        value="{{ $user->address->state ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Zip Code')</label>
                                    <input type="text" class="form-control" name="zip"
                                        value="{{ $user->address->zip ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile__form">
                                    <label class="form-label">@lang('City')</label>
                                    <input type="text" class="form-control" name="city"
                                        value="{{ $user->address->city ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="profile__form">
                                    <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('script')
    <script>
        'use strict';
        const fileInput = document.getElementById('profile__change');
        const profileImage = document.getElementById('profileImage');
        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profileImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush

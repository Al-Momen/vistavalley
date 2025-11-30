@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="dashboard__wrapper">
        <div class="row justify-content-center g-4">
            <div class="col-xl-5">
                <div class="profile__left card p-4">
                    <div class="profile__wr">
                        <div class="profile__upload">
                            <label for="profile__change">
                                <img src="{{ getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userProfile')) }}"
                                    id="profileImage" alt="@lang('Profile Image')">
                            </label>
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
                            </div>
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
                  
                    <form action="" method="post">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-lg-12">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Current Password')</label>
                                    <input type="password" class="form-control" name="current_password" placeholder="@lang('Enter Current Password')" 
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Password')</label>
                                    <input type="password" class="form-control" name="password" placeholder="@lang('Enter Password')" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="profile__form">
                                    <label class="form-label">@lang('Confirm Password')</label>
                                    <input type="password" class="form-control" name="password_confirmation" placeholder="@lang('Enter Confirm Password')"
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="profile__form">
                                    <button type="submit" class="btn btn--base btn--lg w-100">@lang('Submit')</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

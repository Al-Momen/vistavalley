@php
    $contactSection = getContent('contact_us.content', true);
    $socialIcons = getContent('social_icon.element', false);
    $pages = App\Models\Page::where('tempname', $activeTemplate)->get();
    $companyLinks = getContent('footer_company_links.element', false, null, true);
    $policyLinks = getContent('footer_policy_term_links.element', false, null, true);
@endphp

{{--==========================  Footer Section Start  ==========================--}}
<footer class="footer__area mt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="footer__topbar">
                    <a href="{{ route('home') }}"><img
                            src="{{ getImage(getFilePath('logoIcon') . '/logo.png', '?' . time()) }}"
                            alt="{{ config('app.name') }}"></a>
                    <p>{{ __($contactSection->data_values->short_details) }}</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="footer__wrap">
                    <div class="footer__single">
                        <h4>@lang('Important Links')</h4>
                        <ul>
                            @foreach ($pages as $page)
                                @if ($page->slug != 'blog' && $page->slug != '/' && $page->slug != 'contact')
                                    <li>
                                        <a
                                            href="{{ route('pages', [$page->slug]) }}">{{ __(ucfirst(strtolower($page->name))) }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    <div class="footer__single">
                        <h4>@lang('Company Links')</h4>
                        <ul>
                            @foreach ($companyLinks as $key => $item)
                                <li>
                                    <a href="{{ url('/') . $item->data_values->url }}">
                                        {{ __(ucfirst(strtolower($item->data_values->title))) }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="footer__single">
                        <h4>@lang('Policy & Terms')</h4>
                        <ul>
                            @foreach ($policyLinks as $key => $item)
                                <li><a
                                        href="{{ url('/') . $item->data_values->url }}">{{ __($item->data_values->title) }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="footer__single">
                        <h4>@lang('Contact')</h4>
                        <ul>
                            <li>{{ $contactSection->data_values->address }}</li>
                            <li>
                                <a
                                    href="mailto:{{ $contactSection->data_values->email_address }}">{{ $contactSection->data_values->email_address }}</a>
                            </li>
                        </ul>
                    </div>
                    <div class="footer__single">
                        <h4>@lang('Follow')</h4>
                        <ul>
                            @foreach ($socialIcons as $item)
                                <li>
                                    <a href="{{ $item->data_values->url }}">{{ $item->data_values->title }}</a>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="footer__copyright">
                    @php echo (__($contactSection->data_values->website_footer)); @endphp
                </div>
            </div>
        </div>
    </div>
</footer>

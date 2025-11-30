@foreach ($blogs as $item)
    <div class="col-lg-4 col-md-6">
        <div class="blog__card">
            <div class="blog__img">
                <a href="{{ route('blog.details', ['slug' => slug($item->data_values->title), 'id' => $item->id]) }}">
                    <img src="{{ getImage(getFilePath('frontend') . '/' . 'blog/' . 'thumb_' . $item->data_values->blog_image ?? '') }}"
                        alt="image">
                </a>
            </div>
            <div class="blog__content">
                <span>{{__($item?->data_values?->blog_category_name) ?? ""}}</span>
                <h4>
                    <a href="{{ route('blog.details', ['slug' => slug($item->data_values->title), 'id' => $item->id]) }}">
                        @if (strlen(__($item->data_values->title)) > 50)
                            {{ substr(__($item->data_values->title), 0, 50) . '...' }}
                        @else
                            {{ __($item->data_values->title) }}
                        @endif
                    </a>
                </h4>
                <p>
                    @if (strlen(__(strip_tags($item->data_values->description))) > 80)
                        {{ substr(__(strip_tags($item->data_values->description)), 0, 80) . '...' }}
                    @else
                        {{ __(strip_tags($item->data_values->description)) }}
                    @endif
                </p>
            </div>
            <div class="blog__date">
                <span>{{ showDateTime($item->created_at, 'M') }} </span>
                <h6>{{ showDateTime($item->created_at, 'd') }} </h6>
            </div>
        </div>
    </div>
@endforeach

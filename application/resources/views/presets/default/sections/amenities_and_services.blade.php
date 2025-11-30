@php
    $amenitiesAndServicesSectionElement = getContent('amenities_and_services.element', false, 12,'asc');
@endphp

{{--==========================  Cuisines Section Start  ==========================--}}
@foreach ($amenitiesAndServicesSectionElement as $index => $item)
    @if ($index % 2 == 0)
        <section class="cuisines__area pt-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="amenities__img">
                            <img src="{{ getImage(getFilePath('amenities_and_services') . '/' . $item->data_values->image) }}"
                                    alt="image">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="amenities__content">
                            <span>{{ __($item->data_values->title) ?? '' }}</span>
                            <h2>{{ __($item->data_values->heading) ?? '' }}</h2>
                            <p>
                                @php
                                    echo strLimit($item->data_values->description, 400);
                                @endphp
                            </p>
                            <a href="javascript:void(0)" class="btn btn--sm btn--base-two details"
                                data-item ="{{ json_encode($item->data_values) }}">{{ $item->data_values->button_name }}
                                @php
                                    echo $item->data_values->button_icon;
                                @endphp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="spa__area pt-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="amenities__content">
                            <span>{{ __($item->data_values->title) ?? '' }}</span>
                            <h2>
                                {{ __($item->data_values->heading) ?? '' }}
                            </h2>
                            <p>
                                @php
                                    echo strLimit($item->data_values->description, 400);
                                @endphp
                            </p>
                            <a href="javascript:void(0)" class="btn btn--sm btn--base-two details"
                                data-item ="{{ json_encode($item->data_values) }}">
                                {{ $item->data_values->button_name }}
                                @php
                                    echo $item->data_values->button_icon;
                                @endphp
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-first order-lg-last">
                        <div class="spa__img">
                            <img src="{{ getImage(getFilePath('amenities_and_services') . '/' . $item->data_values->image) }}"
                                    alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endforeach
{{--==========================  Cuisines Section End  ==========================--}}

{{-- Modal --}}
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title" id="exampleModalLabel">-</h1>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body wyg-table">
                <h5 class="heading">-</h5>
                <div class="desc sav__details__desc sav__details__info mb-0"></div>
            </div>
        </div>
    </div>
</div>
@push('style')
<style>

table {
    border: 1px solid hsl(var(--border-color));
    width: 100%;
}
td {
    font-size: 20px;
    padding: 10px;
    border-right: 1px solid hsl(var(--border-color));
    border-bottom: 1px solid hsl(var(--border-color));
}
@media screen and (max-width: 1199px) {
  td {
    font-size: 18px;
}
}
@media screen and (max-width: 991px) {
.table--responsive--md tbody tr:first-child{
    display: none;
}
}

</style>
    
@endpush

@push('script')
    <script>
        $(".details").on('click',function(){
            const item = $(this).data('item');
            const modal = $('#exampleModal');
            modal.find('.modal-title').text(item.title);
            modal.find('.heading').text(item.heading);
            modal.find('.desc').html(item.description);
            modal.modal('show');
        })
    </script>
    <script>
        const container = document.querySelector('.sav__details__info');

function processTable(table) {
  // Add classes
  table.classList.add('table', 'table--responsive--md');

  const tbody = table.querySelector('tbody');
  if (!tbody) return;

  const rows = Array.from(tbody.querySelectorAll('tr'));
  if (rows.length === 0) return;

  // Use first row's td cells as headings
  const headingCells = Array.from(rows[0].querySelectorAll('td'));
  if (headingCells.length === 0) return;

  // For all other rows except first (which is header), set data-labels
  rows.slice(1).forEach(row => {
    const cols = Array.from(row.querySelectorAll('td'));
    if (cols.length <= 1) return;
    cols.forEach((col, i) => {
      col.setAttribute('data-label', headingCells[i]?.innerText || '');
    });
  });
}

if (container) {
  // Process any existing tables on page load
  container.querySelectorAll('table').forEach(processTable);

  // Watch for newly added tables dynamically
  const observer = new MutationObserver((mutations) => {
    mutations.forEach(mutation => {
      mutation.addedNodes.forEach(node => {
        if (node.tagName === 'TABLE') {
          processTable(node);
        } else if (node.querySelectorAll) {
          node.querySelectorAll('table').forEach(processTable);
        }
      });
    });
  });

  observer.observe(container, { childList: true, subtree: true });
}

    </script>
@endpush

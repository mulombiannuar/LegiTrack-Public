 <div class="category-search-filter" id="search-filter">
     <div class="row">
         <div class="col-md-6 text-center text-md-left">
             <label for="home-sort" class="mb-0"><strong>{{ __('Sort') }}</strong></label>
             {{-- Opens the Bills page sorted this way (the list below shows the most recent). --}}
             <select id="home-sort" onchange="if (this.value) { window.location = this.value; }">
                 <option value="" selected>{{ __('Recently updated') }}</option>
                 <option value="{{ route('search', ['sort' => 'oldest']) }}">{{ __('Oldest first') }}</option>
                 <option value="{{ route('search', ['sort' => 'title']) }}">{{ __('Title A-Z') }}</option>
             </select>
         </div>
         <div class="col-md-6 text-center text-md-right mt-2 mt-md-0">
             <div class="view">
                 <strong>Views</strong>
                 <ul class="list-inline view-switcher" role="group" aria-label="{{ __('How to show the Bills') }}">
                     <li class="list-inline-item">
                         <a href="#" role="button" data-bill-view="grid" aria-pressed="false" title="{{ __('Show as a grid') }}">
                             <i class="fa fa-th-large" aria-hidden="true"></i><span class="sr-only">{{ __('Show as a grid') }}</span></a>
                     </li>
                     <li class="list-inline-item">
                         <a href="#" role="button" data-bill-view="list" aria-pressed="true" class="text-info" title="{{ __('Show as a list') }}">
                             <i class="fa fa-reorder" aria-hidden="true"></i><span class="sr-only">{{ __('Show as a list') }}</span></a>
                     </li>
                 </ul>
             </div>
         </div>
     </div>
 </div>

@once
    @push('scripts')
        <script>
            // Grid or list view for the Bills below; the choice is remembered on this device.
            (function () {
                var block = document.getElementById('bill-listing-block');
                var buttons = document.querySelectorAll('[data-bill-view]');
                if (!block || !buttons.length) return;

                function show(view) {
                    block.classList.toggle('lt-bills-grid', view === 'grid');
                    buttons.forEach(function (button) {
                        var on = button.getAttribute('data-bill-view') === view;
                        button.classList.toggle('text-info', on);
                        button.setAttribute('aria-pressed', on ? 'true' : 'false');
                    });
                    try { localStorage.setItem('lt-bill-view', view); } catch (e) {}
                }

                buttons.forEach(function (button) {
                    button.addEventListener('click', function (event) {
                        event.preventDefault();
                        show(button.getAttribute('data-bill-view'));
                    });
                });

                var saved = null;
                try { saved = localStorage.getItem('lt-bill-view'); } catch (e) {}
                show(saved === 'grid' ? 'grid' : 'list');
            })();
        </script>
    @endpush
@endonce

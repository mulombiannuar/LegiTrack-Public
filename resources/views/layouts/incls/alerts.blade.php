@php
    // Flash messages shown as toasts. Keys used across controllers: success, danger, error, warning, info.
    $toastTypes = [
        'success' => ['icon' => 'fa-check-circle', 'title' => 'Success', 'auto' => true],
        'info' => ['icon' => 'fa-info-circle', 'title' => 'Note', 'auto' => true],
        'warning' => ['icon' => 'fa-exclamation-triangle', 'title' => 'Heads up', 'auto' => false],
        'danger' => ['icon' => 'fa-exclamation-circle', 'title' => 'Something went wrong', 'auto' => false],
        'error' => ['icon' => 'fa-exclamation-circle', 'title' => 'Something went wrong', 'auto' => false],
    ];
    $toasts = collect($toastTypes)->filter(fn($meta, $type) => session()->has($type));
@endphp

@if ($toasts->isNotEmpty())
    <div class="lt-toasts" aria-live="polite">
        @foreach ($toasts as $type => $meta)
            <div class="lt-toast lt-toast--{{ $type === 'error' ? 'danger' : $type }}"
                role="{{ $meta['auto'] ? 'status' : 'alert' }}" @if ($meta['auto']) data-autohide="7000" @endif>
                <i class="fa {{ $meta['icon'] }} lt-toast__icon" aria-hidden="true"></i>
                <div class="lt-toast__body">
                    <strong class="lt-toast__title">{{ $meta['title'] }}</strong>
                    <p class="lt-toast__text">{{ session($type) }}</p>
                </div>
                <button type="button" class="lt-toast__close" aria-label="Dismiss">&times;</button>
                @if ($meta['auto'])
                    <span class="lt-toast__timer" aria-hidden="true"></span>
                @endif
            </div>
        @endforeach
    </div>
@endif

@if ($errors->any())
    <div class="container">
        <div class="alert alert-danger lt-form-errors mt-3" role="alert">
            <strong><i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                Please fix the following {{ count($errors->all()) > 1 ? 'errors' : 'error' }}:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

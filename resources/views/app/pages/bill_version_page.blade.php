@extends('layouts.main')

@php
    // Go back to where the reader came from when that is a page on this site, otherwise to the Bill itself.
    $previous = url()->previous();
    $cameFromSite = $previous !== url()->current() && str_starts_with($previous, url('/'));
    $billUrl = route('get-bill-details', $bill_version['bill_slug'] ?? request()->route('slug'));
    $backUrl = $cameFromSite ? $previous : $billUrl;
    $backLabel = $cameFromSite ? 'Back' : 'This Bill';
@endphp

@section('content')
    @if ($bill_version)
        @php
            $versionDate = ($bill_version['date_published'] ?? null) ?: $bill_version['created_at'];
            $facts = array_filter([
                'Stage' => $bill_version['bill_stage_name'] ?? null,
                'Outcome' => $bill_version['bill_stage_outcome_name'] ?? null,
                'Published' => format_date($versionDate, 'j F Y'),
                'Reference no.' => $bill_version['reference_number'] ?? null,
            ]);
            $fileName = \Illuminate\Support\Str::slug($bill_version['bill_title']) . '-v' . $bill_version['version_number'] . '.pdf';
        @endphp

        <section class="bv-hero">
            <div class="container">
                <a href="{{ $backUrl }}" class="bv-back"><i class="fa fa-arrow-left" aria-hidden="true"></i>
                    {{ $backLabel }}</a>
                <p class="bv-eyebrow">Bill text &middot; Version {{ $bill_version['version_number'] }}</p>
                <h1 class="bv-title">{{ $bill_version['bill_title'] }}</h1>
                @if (!empty($bill_version['bill_published_number']))
                    <p class="bv-number">{{ $bill_version['bill_published_number'] }}</p>
                @endif
            </div>
        </section>

        <section class="bv-main">
            <div class="container">
                <dl class="bv-facts">
                    @foreach ($facts as $label => $value)
                        <div class="bv-fact">
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                @if (!empty($bill_version['bill_subject']) || !empty($bill_version['remarks']))
                    <div class="bv-notes">
                        @if (!empty($bill_version['bill_subject']))
                            <div>
                                <h2 class="bv-notes__label">What the Bill is about</h2>
                                <p>{{ $bill_version['bill_subject'] }}</p>
                            </div>
                        @endif
                        @if (!empty($bill_version['remarks']))
                            <div>
                                <h2 class="bv-notes__label">About this version</h2>
                                <p>{{ $bill_version['remarks'] }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="bv-viewer">
                    <div class="bv-viewer__bar">
                        <span class="bv-viewer__name">
                            <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                            {{ $fileName }}
                        </span>
                        <span class="bv-viewer__actions">
                            <button type="button" class="bv-btn bv-btn--ghost" id="bv-open">
                                <i class="fa fa-external-link" aria-hidden="true"></i> Open in new tab
                            </button>
                            <button type="button" class="bv-btn" id="bv-download">
                                <i class="fa fa-download" aria-hidden="true"></i> Download PDF
                            </button>
                        </span>
                    </div>
                    <div class="bv-viewer__stage">
                        <div id="flipbookContainer"></div>
                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="bv-main">
            <div class="container">
                <div class="bv-empty">
                    <i class="fa fa-file-text-o" aria-hidden="true"></i>
                    <h1>This version is not available</h1>
                    <p>We could not find the text of this Bill version. It may have been moved, or it may not be
                        published yet.</p>
                    <a href="{{ $backUrl }}" class="bv-btn">{{ $cameFromSite ? 'Go back' : 'View this Bill' }}</a>
                </div>
            </div>
        </section>
    @endif
@endsection

@push('styles')
    @if ($bill_version)
        <link href="{{ asset('lib/css/min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('lib/css/themify-icons.min.css') }}" rel="stylesheet" type="text/css" />
    @endif
    <style>
        .bv-hero {
            padding: 36px 0 72px;
            background: linear-gradient(120deg, var(--lt-navy-900, #14264a) 0%, var(--lt-navy, #26447b) 60%, var(--lt-sky-600, #3f86bf) 100%);
            color: #fff;
        }

        .bv-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
        }

        .bv-back:hover {
            color: #fff;
            text-decoration: none;
        }

        .bv-eyebrow {
            margin: 0 0 8px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--lt-sky-100, #e3eff9);
        }

        .bv-title {
            max-width: 900px;
            margin: 0;
            font-size: clamp(1.6rem, 3vw, 2.4rem);
            font-weight: 800;
            line-height: 1.2;
            color: #fff;
        }

        .bv-number {
            margin: 10px 0 0;
            color: rgba(255, 255, 255, 0.8);
        }

        .bv-main {
            padding-bottom: 64px;
        }

        /* Facts card overlaps the hero. */
        .bv-facts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            margin: -40px 0 24px;
            background: #fff;
            border: 1px solid var(--lt-line, #e2e8f0);
            border-radius: var(--lt-radius, 12px);
            box-shadow: 0 12px 30px rgba(20, 38, 74, 0.1);
            overflow: hidden;
        }

        .bv-fact {
            padding: 18px 22px;
            border-right: 1px solid var(--lt-line, #e2e8f0);
        }

        .bv-fact:last-child {
            border-right: 0;
        }

        .bv-fact dt {
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #8a94a6;
        }

        .bv-fact dd {
            margin: 0;
            font-weight: 600;
            color: var(--lt-ink, #1a2333);
        }

        .bv-notes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px 32px;
            margin-bottom: 24px;
            padding: 20px 22px;
            background: var(--lt-sky-50, #f2f7fc);
            border-radius: var(--lt-radius, 12px);
        }

        .bv-notes p {
            margin: 0;
        }

        .bv-notes__label {
            margin: 0 0 4px;
            font-size: 13px;
            font-weight: 700;
            color: var(--lt-navy, #26447b);
        }

        .bv-viewer {
            background: #fff;
            border: 1px solid var(--lt-line, #e2e8f0);
            border-radius: var(--lt-radius, 12px);
            overflow: hidden;
        }

        .bv-viewer__bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--lt-line, #e2e8f0);
        }

        .bv-viewer__name {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            overflow: hidden;
            font-size: 14px;
            font-weight: 600;
            color: var(--lt-ink, #1a2333);
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .bv-viewer__name i {
            font-size: 18px;
            color: #c53030;
        }

        .bv-viewer__actions {
            display: flex;
            gap: 8px;
        }

        .bv-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border: 1px solid var(--lt-navy, #26447b);
            border-radius: var(--lt-radius-sm, 8px);
            background: var(--lt-navy, #26447b);
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
        }

        .bv-btn:hover {
            background: var(--lt-navy-700, #1d3561);
            color: #fff;
            text-decoration: none;
        }

        .bv-btn--ghost {
            background: #fff;
            color: var(--lt-navy, #26447b);
        }

        .bv-btn--ghost:hover {
            background: var(--lt-sky-50, #f2f7fc);
            color: var(--lt-navy, #26447b);
        }

        .bv-viewer__stage {
            background: #eef1f5;
        }

        .bv-empty {
            max-width: 520px;
            margin: 64px auto 0;
            text-align: center;
        }

        .bv-empty > i {
            font-size: 48px;
            color: #8a94a6;
        }

        .bv-empty h1 {
            margin: 16px 0 8px;
            font-size: 1.6rem;
        }

        .bv-empty p {
            margin-bottom: 24px;
        }

        @media (max-width: 767.98px) {
            .bv-fact {
                border-right: 0;
                border-bottom: 1px solid var(--lt-line, #e2e8f0);
            }

            .bv-fact:last-child {
                border-bottom: 0;
            }

            .bv-viewer__actions,
            .bv-viewer__actions .bv-btn {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
@endpush

@if ($bill_version)
    @push('scripts')
        <script src="{{ asset('lib/js/dflip.min.js') }}" type="text/javascript"></script>
        <script>
            jQuery(function($) {
                var base64 = @json($bill_version['version_url']);
                var fileName = @json($fileName);
                var blobUrl = null;

                // One Blob URL serves "Open in new tab" and "Download", so the PDF is decoded only once.
                function pdfUrl() {
                    if (!blobUrl) {
                        var bytes = atob(base64);
                        var buffer = new Uint8Array(bytes.length);
                        for (var i = 0; i < bytes.length; i++) {
                            buffer[i] = bytes.charCodeAt(i);
                        }
                        blobUrl = URL.createObjectURL(new Blob([buffer], { type: 'application/pdf' }));
                    }
                    return blobUrl;
                }

                $('#bv-open').on('click', function() {
                    window.open(pdfUrl(), '_blank', 'noopener');
                });

                $('#bv-download').on('click', function() {
                    var link = document.createElement('a');
                    link.href = pdfUrl();
                    link.download = fileName;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                });

                $('#flipbookContainer').flipBook('data:application/pdf;base64,' + base64, {
                    height: Math.max(520, Math.min(window.innerHeight - 160, 860)),
                    duration: 700,
                    backgroundColor: '#eef1f5',
                });
            });
        </script>
    @endpush
@endif

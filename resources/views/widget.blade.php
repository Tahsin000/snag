@php($snag = app(\Tahsin000\Snag\Support\FeedbackManager::class))

@if($snag->enabled())
    @include('snag::partials.styles')

    <div
        class="snag-root {{ $snag->positionClass() }} {{ $snag->themeClass() }}"
        data-snag-root
        @if($snag->colorStyle()) style="{{ $snag->colorStyle() }}" @endif
    >
        @include('snag::components.launcher', ['snag' => $snag])

        <div class="snag-modal" id="snag-modal" data-snag-modal hidden>
            <div class="snag-modal__backdrop" data-snag-backdrop></div>

            <div
                class="snag-modal__panel"
                role="dialog"
                aria-modal="true"
                aria-labelledby="snag-modal-title"
                data-snag-panel
            >
                <div class="snag-modal__header">
                    <h2 class="snag-modal__title" id="snag-modal-title">{{ $snag->label('title', 'How can we help?') }}</h2>

                    <button type="button" class="snag-modal__close" data-snag-close>
                        <span class="snag-sr-only">{{ $snag->label('close_text', 'Close') }}</span>
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="snag-modal__body">
                    @include('snag::components.form', ['snag' => $snag])
                </div>
            </div>
        </div>

        @if($snag->screenshotEnabled())
            {{-- Region picker. Rendered outside the panel so the user can see
                 the page while dragging; never asks for screen permissions. --}}
            <div class="snag-crop" data-snag-crop hidden>
                <p class="snag-crop__hint" data-snag-crop-hint>{{ $snag->label('screenshot_hint', 'Drag to select the area you want to report') }}</p>
                <div class="snag-crop__selection" data-snag-crop-selection hidden></div>
            </div>
        @endif
    </div>

    @include('snag::partials.scripts', ['snag' => $snag])
@endif

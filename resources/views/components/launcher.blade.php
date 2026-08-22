<button
    type="button"
    class="snag-launcher"
    data-snag-launcher
    aria-haspopup="dialog"
    aria-expanded="false"
    aria-controls="snag-modal"
>
    <svg class="snag-launcher__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>
    </svg>
    <span class="snag-launcher__label">{{ $snag->label('button_text', 'Feedback') }}</span>
</button>

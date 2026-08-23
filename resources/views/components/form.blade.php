@php
    $snagErrors = isset($errors) ? $errors : null;
    $snagHasErrors = $snagErrors !== null && $snagErrors->any();
    $snagSuccess = session('snag_success');
@endphp

<div
    class="snag-alert snag-alert--success @if($snagSuccess) snag-is-visible @endif"
    data-snag-success
    role="status"
    aria-live="polite"
>{{ $snagSuccess ?: $snag->label('success_message', 'Thank you for your feedback.') }}</div>

<div class="snag-alert snag-alert--error" data-snag-form-error role="alert"></div>

<form
    class="snag-form"
    method="POST"
    action="{{ route('snag.submit') }}"
    enctype="multipart/form-data"
    data-snag-form
    @if($snagSuccess) hidden @endif
>
    @csrf

    {{-- Context. Filled server side where possible so the widget still
         reports useful context with JavaScript disabled. --}}
    <input type="hidden" name="page_url" value="{{ $snag->collectsPageUrl() ? request()->fullUrl() : '' }}" data-snag-page-url>
    <input type="hidden" name="page_title" value="" data-snag-page-title>
    <input type="hidden" name="route_name" value="{{ $snag->collectsRouteName() ? (request()->route()?->getName() ?? '') : '' }}">
    <input type="hidden" name="viewport_width" value="" data-snag-viewport-width>
    <input type="hidden" name="viewport_height" value="" data-snag-viewport-height>

    <fieldset class="snag-fieldset">
        <legend class="snag-legend">{{ $snag->label('type_legend', 'What kind of feedback is this?') }}</legend>

        <div class="snag-options">
            @foreach($snag->types() as $snagTypeKey => $snagTypeLabel)
                @php($snagChecked = (string) old('type', (string) array_key_first($snag->types())) === (string) $snagTypeKey)
                <label class="snag-option @if($snagChecked) snag-option--selected @endif" data-snag-option>
                    <input
                        class="snag-option__input"
                        type="radio"
                        name="type"
                        value="{{ $snagTypeKey }}"
                        {{-- Written out rather than using @checked, which only
                             exists from Laravel 9.24. --}}
                        @if($snagChecked) checked="checked" @endif
                    >
                    <span>{{ $snagTypeLabel }}</span>
                </label>
            @endforeach
        </div>

        <p class="snag-field__error @if($snagHasErrors && $snagErrors->has('type')) snag-is-visible @endif" data-snag-error="type">
            {{ $snagHasErrors ? $snagErrors->first('type') : '' }}
        </p>
    </fieldset>

    <div class="snag-field">
        <label class="snag-field__label" for="snag-message">{{ $snag->label('message_label', 'Tell us more') }}</label>

        <textarea
            class="snag-textarea"
            id="snag-message"
            name="message"
            rows="4"
            maxlength="{{ $snag->messageMax() }}"
            placeholder="{{ $snag->label('placeholder', 'Tell us what happened...') }}"
            aria-describedby="snag-message-error snag-message-counter"
            @if($snagHasErrors && $snagErrors->has('message')) aria-invalid="true" @endif
            required
        >{{ old('message') }}</textarea>

        <span class="snag-counter" id="snag-message-counter" data-snag-counter aria-live="off">0 / {{ $snag->messageMax() }}</span>

        <p
            class="snag-field__error @if($snagHasErrors && $snagErrors->has('message')) snag-is-visible @endif"
            id="snag-message-error"
            data-snag-error="message"
        >{{ $snagHasErrors ? $snagErrors->first('message') : '' }}</p>
    </div>

    @if($snag->attachmentsEnabled())
        <div class="snag-field">
            <label class="snag-field__label" for="snag-attachment">{{ $snag->label('attachment_label', 'Screenshot or image (optional)') }}</label>

            @if($snag->screenshotEnabled())
                <div class="snag-capture" data-snag-capture>
                    <button type="button" class="snag-capture__start" data-snag-capture-start>
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M6 2v14a2 2 0 0 0 2 2h14"/>
                            <path d="M18 22V8a2 2 0 0 0-2-2H2"/>
                        </svg>
                        <span data-snag-capture-start-label>{{ $snag->label('screenshot_button_text', 'Select an area of the page') }}</span>
                    </button>

                    <div class="snag-capture__result" data-snag-capture-result hidden>
                        <img class="snag-capture__preview" data-snag-capture-preview alt="">

                        <div class="snag-capture__actions">
                            <button type="button" class="snag-linkbutton" data-snag-capture-start>{{ $snag->label('screenshot_retake_text', 'Select again') }}</button>
                            <button type="button" class="snag-linkbutton" data-snag-capture-remove>{{ $snag->label('screenshot_remove_text', 'Remove') }}</button>
                        </div>
                    </div>
                </div>
            @endif

            <input
                class="snag-file"
                id="snag-attachment"
                type="file"
                name="attachment"
                accept="{{ $snag->attachmentAccept() }}"
                aria-describedby="snag-attachment-hint snag-attachment-error"
                @if($snagHasErrors && $snagErrors->has('attachment')) aria-invalid="true" @endif
            >

            <span class="snag-field__hint" id="snag-attachment-hint">{{ $snag->attachmentAccept() }} &middot; max {{ intdiv($snag->maxAttachmentKb(), 1024) ?: 1 }} MB</span>

            <p
                class="snag-field__error @if($snagHasErrors && $snagErrors->has('attachment')) snag-is-visible @endif"
                id="snag-attachment-error"
                data-snag-error="attachment"
            >{{ $snagHasErrors ? $snagErrors->first('attachment') : '' }}</p>
        </div>
    @endif

    <div class="snag-actions">
        <button type="button" class="snag-button snag-button--ghost" data-snag-close>{{ $snag->label('close_text', 'Close') }}</button>
        <button type="submit" class="snag-button snag-button--primary" data-snag-submit>{{ $snag->label('submit_text', 'Send feedback') }}</button>
    </div>
</form>

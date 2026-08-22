<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Http\Requests;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Validation rules for a feedback submission.
 *
 * Intentionally *not* an Illuminate\Foundation\Http\FormRequest: that class
 * lives in illuminate/foundation, and this package deliberately depends only
 * on the individual Illuminate components it actually uses. The behaviour is
 * identical - a failed check throws ValidationException, which Laravel turns
 * into a 422 for JSON callers and a redirect-with-errors for HTML callers.
 */
final class StoreFeedbackRequest
{
    public function __construct(
        private readonly ValidationFactory $validator,
        private readonly Config $config,
    ) {}

    /**
     * @return array<string, mixed>
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function validate(Request $request): array
    {
        return $this->validator
            ->make($request->all(), $this->rules(), $this->messages())
            ->validate();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $types = array_keys((array) $this->config->get('snag.types', []));
        $min = (int) $this->config->get('snag.validation.message_min', 3);
        $max = (int) $this->config->get('snag.validation.message_max', 5000);

        return [
            'type' => ['required', 'string', Rule::in($types)],

            'message' => ['required', 'string', "min:{$min}", "max:{$max}"],

            'page_url' => ['nullable', 'string', 'max:2000'],
            'page_title' => ['nullable', 'string', 'max:255'],
            'route_name' => ['nullable', 'string', 'max:255'],

            'viewport_width' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'viewport_height' => ['nullable', 'integer', 'min:1', 'max:100000'],

            'attachment' => $this->attachmentRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.in' => 'Please choose one of the available feedback types.',
            'attachment.prohibited' => 'Attachments are not accepted.',
        ];
    }

    /**
     * Built from configuration so applications can widen or narrow the
     * accepted files without touching package source. When attachments are
     * disabled the field is prohibited outright rather than silently ignored.
     *
     * @return array<int, mixed>
     */
    private function attachmentRules(): array
    {
        if (! (bool) $this->config->get('snag.attachments.enabled', false)) {
            return ['prohibited'];
        }

        $mimes = (array) $this->config->get('snag.attachments.allowed_mimes', []);
        $maxKb = (int) $this->config->get('snag.attachments.max_size_kb', 5120);

        $rules = ['nullable', 'file', "max:{$maxKb}"];

        if ($mimes !== []) {
            // `mimes` checks the file's real content through the guessed
            // extension: the client supplied mime type is never trusted.
            $rules[] = 'mimes:'.implode(',', array_map('strval', $mimes));
        }

        return $rules;
    }
}

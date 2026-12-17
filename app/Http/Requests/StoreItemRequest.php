<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Валідація форми створення події.
 * authorize() додатково перевіряє роль: навіть прямий POST від учасника отримає 403.
 */
class StoreItemRequest extends FormRequest
{
    public const MAX_IMAGE_KB = 2048;

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'location' => $this->filled('location') ? trim((string) $this->input('location')) : null,
            'ends_at' => $this->filled('ends_at') ? $this->input('ends_at') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'type' => ['required', Rule::in(array_keys(config('hackarena.types')))],
            'level' => ['required', Rule::in(array_keys(config('hackarena.levels')))],
            'format' => ['required', Rule::in(array_keys(config('hackarena.formats')))],
            'location' => ['nullable', 'required_if:format,offline', 'string', 'max:150'],
            'starts_at' => $this->startsAtRules(),
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'capacity' => $this->capacityRules(),
            'status' => ['required', Rule::in(array_keys(config('hackarena.statuses')))],
            'image' => $this->imageRules(),
        ];
    }

    /**
     * @return array<int, mixed>
     */
    protected function startsAtRules(): array
    {
        return ['required', 'date', 'after:now'];
    }

    /**
     * @return array<int, mixed>
     */
    protected function capacityRules(): array
    {
        return ['required', 'integer', 'min:1', 'max:10000'];
    }

    /**
     * Перевіряється реальний вміст файлу (MIME), а не лише розширення:
     * PHP-скрипт, перейменований на .jpg, не пройде.
     *
     * @return array<int, mixed>
     */
    protected function imageRules(): array
    {
        return [
            'nullable', 'file', 'image',
            'mimes:jpeg,jpg,png,webp',
            'mimetypes:image/jpeg,image/png,image/webp',
            'max:'.self::MAX_IMAGE_KB,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'starts_at.after' => 'Дата початку має бути в майбутньому.',
            'ends_at.after' => 'Завершення має бути пізніше за початок.',
            'location.required_if' => 'Для офлайн-події вкажіть місце проведення.',
            'image.max' => 'Зображення не може бути більшим за 2 МБ.',
            'image.mimes' => 'Дозволені формати зображення: JPEG, PNG, WebP.',
            'image.mimetypes' => 'Дозволені формати зображення: JPEG, PNG, WebP.',
        ];
    }
}

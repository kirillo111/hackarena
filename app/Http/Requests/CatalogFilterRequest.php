<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rule;

/**
 * Параметри пошуку й фільтрів каталогу.
 * Некоректне значення (?date_from=abc, невідома категорія) не призводить
 * до помилки: такий фільтр просто не застосовується, а поле підсвічується.
 */
class CatalogFilterRequest extends FormRequest
{
    private MessageBag $filterErrors;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->filterErrors = new MessageBag;

        if ($this->has('q')) {
            $this->merge(['q' => preg_replace('/\s+/u', ' ', trim((string) $this->input('q')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $dateTo = ['nullable', 'date_format:Y-m-d'];

        if ($this->validDate($this->input('date_from'))) {
            $dateTo[] = 'after_or_equal:date_from';
        }

        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', Rule::exists('categories', 'slug')],
            'type' => ['nullable', Rule::in(array_keys(config('hackarena.types')))],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => $dateTo,
            'free' => ['nullable', 'boolean'],
            'sort' => ['nullable', Rule::in(array_keys(config('hackarena.sorts')))],
        ];
    }

    public function messages(): array
    {
        return [
            'date_from.date_format' => 'Невірний формат дати «від».',
            'date_to.date_format' => 'Невірний формат дати «до».',
            'date_to.after_or_equal' => 'Дата «до» не може бути раніше за дату «від».',
            'category.exists' => 'Такої категорії не існує.',
            'type.in' => 'Невідомий тип події.',
            'sort.in' => 'Невідомий спосіб сортування.',
        ];
    }

    /** Замість перенаправлення з помилками — запам'ятовуємо їх і йдемо далі. */
    protected function failedValidation(Validator $validator): void
    {
        $this->filterErrors = $validator->errors();
    }

    public function filterErrors(): MessageBag
    {
        return $this->filterErrors;
    }

    /**
     * Лише коректні й заповнені фільтри.
     *
     * @return array{q?: string, category?: string, type?: string, date_from?: string, date_to?: string, free?: bool, sort: string}
     */
    public function filters(): array
    {
        $filters = [];

        foreach (['q', 'category', 'type', 'date_from', 'date_to'] as $key) {
            $value = $this->input($key);

            if (is_string($value) && $value !== '' && ! $this->filterErrors->has($key)) {
                $filters[$key] = $value;
            }
        }

        if ($this->boolean('free') && ! $this->filterErrors->has('free')) {
            $filters['free'] = true;
        }

        $sort = $this->input('sort');
        $filters['sort'] = is_string($sort) && ! $this->filterErrors->has('sort') && $sort !== '' ? $sort : 'soon';

        return $filters;
    }

    private function validDate(mixed $value): bool
    {
        if (! is_string($value) || $value === '') {
            return false;
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Item;

/**
 * Валідація редагування події. Відмінності від створення:
 *  - минулу дату початку можна зберегти без змін, але змінити — лише на майбутню;
 *  - кількість місць не може бути меншою за кількість активних заявок;
 *  - можна видалити поточне зображення.
 */
class UpdateItemRequest extends StoreItemRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    protected function startsAtRules(): array
    {
        $current = $this->item()->starts_at;
        $submitted = strtotime((string) $this->input('starts_at'));
        $unchanged = $submitted !== false && $current->format('Y-m-d H:i') === date('Y-m-d H:i', $submitted);

        return $unchanged ? ['required', 'date'] : ['required', 'date', 'after:now'];
    }

    protected function capacityRules(): array
    {
        $active = $this->item()->activeApplications()->count();

        return ['required', 'integer', 'min:'.max(1, $active), 'max:10000'];
    }

    public function messages(): array
    {
        $active = $this->item()->activeApplications()->count();

        return parent::messages() + [
            'capacity.min' => $active > 0
                ? "Кількість місць не може бути меншою за кількість активних заявок ({$active})."
                : 'Кількість місць має бути не меншою за 1.',
            'starts_at.after' => 'Нова дата початку має бути в майбутньому.',
        ];
    }

    private function item(): Item
    {
        return $this->route('item');
    }
}

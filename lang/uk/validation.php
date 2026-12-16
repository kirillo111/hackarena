<?php

/*
|--------------------------------------------------------------------------
| Українські повідомлення валідації
|--------------------------------------------------------------------------
| :attribute замінюється на назву поля з масиву attributes унизу.
*/

return [

    'accepted' => 'Потрібно погодитися з полем «:attribute».',
    'after' => 'Поле «:attribute» має бути датою після :date.',
    'after_or_equal' => 'Поле «:attribute» має бути датою не раніше :date.',
    'alpha_dash' => 'Поле «:attribute» може містити лише літери, цифри, дефіси та підкреслення.',
    'array' => 'Поле «:attribute» має бути масивом.',
    'before' => 'Поле «:attribute» має бути датою до :date.',
    'before_or_equal' => 'Поле «:attribute» має бути датою не пізніше :date.',
    'between' => [
        'numeric' => 'Поле «:attribute» має бути між :min і :max.',
        'string' => 'Поле «:attribute» має містити від :min до :max символів.',
        'file' => 'Розмір файлу «:attribute» має бути від :min до :max КБ.',
    ],
    'boolean' => 'Поле «:attribute» має бути «так» або «ні».',
    'confirmed' => 'Підтвердження поля «:attribute» не збігається.',
    'current_password' => 'Невірний пароль.',
    'date' => 'Поле «:attribute» має бути коректною датою.',
    'date_format' => 'Поле «:attribute» має відповідати формату :format.',
    'different' => 'Поля «:attribute» і «:other» мають відрізнятися.',
    'digits_between' => 'Поле «:attribute» має містити від :min до :max цифр.',
    'email' => 'Поле «:attribute» має бути коректною адресою електронної пошти.',
    'exists' => 'Вибране значення поля «:attribute» не існує.',
    'extensions' => 'Файл «:attribute» має бути одного з типів: :values.',
    'file' => 'Поле «:attribute» має бути файлом.',
    'filled' => 'Поле «:attribute» не може бути порожнім.',
    'gt' => [
        'numeric' => 'Поле «:attribute» має бути більшим за :value.',
    ],
    'gte' => [
        'numeric' => 'Поле «:attribute» має бути не меншим за :value.',
    ],
    'image' => 'Файл «:attribute» має бути зображенням.',
    'in' => 'Вибране значення поля «:attribute» недопустиме.',
    'integer' => 'Поле «:attribute» має бути цілим числом.',
    'lowercase' => 'Поле «:attribute» має бути в нижньому регістрі.',
    'lt' => [
        'numeric' => 'Поле «:attribute» має бути меншим за :value.',
    ],
    'lte' => [
        'numeric' => 'Поле «:attribute» має бути не більшим за :value.',
    ],
    'max' => [
        'numeric' => 'Поле «:attribute» не може бути більшим за :max.',
        'string' => 'Поле «:attribute» не може містити більше :max символів.',
        'file' => 'Файл «:attribute» не може бути більшим за :max КБ.',
        'array' => 'Поле «:attribute» не може містити більше :max елементів.',
    ],
    'mimes' => 'Файл «:attribute» має бути одного з типів: :values.',
    'mimetypes' => 'Файл «:attribute» має бути одного з типів: :values.',
    'min' => [
        'numeric' => 'Поле «:attribute» має бути не меншим за :min.',
        'string' => 'Поле «:attribute» має містити щонайменше :min символів.',
        'file' => 'Файл «:attribute» має бути не меншим за :min КБ.',
        'array' => 'Поле «:attribute» має містити щонайменше :min елементів.',
    ],
    'numeric' => 'Поле «:attribute» має бути числом.',
    'password' => [
        'letters' => 'Поле «:attribute» має містити хоча б одну літеру.',
        'mixed' => 'Поле «:attribute» має містити великі й малі літери.',
        'numbers' => 'Поле «:attribute» має містити хоча б одну цифру.',
        'symbols' => 'Поле «:attribute» має містити хоча б один спецсимвол.',
        'uncompromised' => 'Цей пароль знайдено у витоках даних. Оберіть інший.',
    ],
    'present' => 'Поле «:attribute» має бути присутнім.',
    'prohibited' => 'Поле «:attribute» заборонене.',
    'regex' => 'Поле «:attribute» має неправильний формат.',
    'required' => 'Поле «:attribute» обов\'язкове.',
    'required_if' => 'Поле «:attribute» обов\'язкове, коли «:other» — :value.',
    'required_with' => 'Поле «:attribute» обов\'язкове, коли заповнено «:values».',
    'same' => 'Поля «:attribute» і «:other» мають збігатися.',
    'size' => [
        'numeric' => 'Поле «:attribute» має дорівнювати :size.',
        'string' => 'Поле «:attribute» має містити :size символів.',
    ],
    'string' => 'Поле «:attribute» має бути рядком.',
    'unique' => 'Таке значення поля «:attribute» вже зайняте.',
    'uploaded' => 'Не вдалося завантажити файл «:attribute». Можливо, він завеликий.',
    'url' => 'Поле «:attribute» має бути коректним посиланням.',

    'custom' => [
        'email' => [
            'unique' => 'Користувач з такою електронною поштою вже зареєстрований.',
        ],
    ],

    'attributes' => [
        'name' => 'ім\'я',
        'email' => 'електронна пошта',
        'password' => 'пароль',
        'password_confirmation' => 'підтвердження пароля',
        'remember' => 'запам\'ятати мене',
        'title' => 'назва',
        'description' => 'опис',
        'category_id' => 'категорія',
        'type' => 'тип події',
        'level' => 'рівень',
        'format' => 'формат',
        'location' => 'місце проведення',
        'starts_at' => 'дата й час початку',
        'ends_at' => 'дата й час завершення',
        'capacity' => 'кількість місць',
        'status' => 'статус',
        'image' => 'зображення',
        'remove_image' => 'видалити зображення',
        'q' => 'пошук',
        'category' => 'категорія',
        'date_from' => 'дата від',
        'date_to' => 'дата до',
        'sort' => 'сортування',
        'free' => 'є вільні місця',
        'code' => 'код квитка',
        'role' => 'роль',
    ],

];

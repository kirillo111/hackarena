{{-- Спільна форма створення й редагування події --}}
@php
    $value = fn (string $field, $default = null) => old($field, $item->{$field} ?? $default);
    $dt = fn (string $field) => old($field, $item->{$field}?->format('Y-m-d\TH:i'));
    $err = fn (string $field) => $errors->has($field) ? 'input-error' : '';
@endphp

@if ($errors->any())
    <div class="mb-6 border border-danger/40 bg-danger/5 px-5 py-4" role="alert">
        <p class="flex items-center gap-3 text-sm font-medium text-fg">
            <span class="font-mono text-[10.5px] font-bold tracking-[0.16em] text-danger">[ERR]</span>
            Виправте помилки у формі ({{ $errors->count() }}):
        </p>
        <ul class="mt-2 list-inside list-disc space-y-0.5 text-sm text-fg-2">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <fieldset class="border border-line bg-panel p-5 sm:p-6">
            <legend class="mono-label bg-void px-2 text-acid">01 · Основне</legend>

            <div class="space-y-5">
                <div>
                    <label for="title" class="label">Назва *</label>
                    <input id="title" name="title" type="text" value="{{ $value('title') }}" minlength="5" maxlength="150" required class="input {{ $err('title') }}">
                    @error('title') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="category_id" class="label">Категорія *</label>
                        <select id="category_id" name="category_id" required class="input {{ $err('category_id') }}">
                            <option value="">— оберіть —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $value('category_id') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="type" class="label">Тип *</label>
                        <select id="type" name="type" required class="input {{ $err('type') }}">
                            @foreach (config('hackarena.types') as $key => $label)
                                <option value="{{ $key }}" @selected($value('type') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="level" class="label">Рівень *</label>
                        <select id="level" name="level" required class="input {{ $err('level') }}">
                            @foreach (config('hackarena.levels') as $key => $label)
                                <option value="{{ $key }}" @selected($value('level') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('level') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="label">Опис *</label>
                    <textarea id="description" name="description" rows="9" maxlength="5000" required class="input {{ $err('description') }}">{{ $value('description') }}</textarea>
                    @error('description')
                        <p class="field-error">{{ $message }}</p>
                    @else
                        <p class="hint">Від 20 до 5000 символів. Порожній рядок розділяє абзаци.</p>
                    @enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="border border-line bg-panel p-5 sm:p-6">
            <legend class="mono-label bg-void px-2 text-acid">02 · Час і місце</legend>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="starts_at" class="label">Початок *</label>
                    <input id="starts_at" name="starts_at" type="datetime-local" value="{{ $dt('starts_at') }}" required class="input {{ $err('starts_at') }}">
                    @error('starts_at') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ends_at" class="label">Завершення</label>
                    <input id="ends_at" name="ends_at" type="datetime-local" value="{{ $dt('ends_at') }}" class="input {{ $err('ends_at') }}">
                    @error('ends_at') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="format" class="label">Формат *</label>
                    <select id="format" name="format" required class="input {{ $err('format') }}">
                        @foreach (config('hackarena.formats') as $key => $label)
                            <option value="{{ $key }}" @selected($value('format') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('format') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="location" class="label">Місце проведення</label>
                    <input id="location" name="location" type="text" value="{{ $value('location') }}" maxlength="150" placeholder="Київ, вул. … / Онлайн · Zoom" class="input {{ $err('location') }}">
                    @error('location')
                        <p class="field-error">{{ $message }}</p>
                    @else
                        <p class="hint">Обов'язкове для офлайн-подій.</p>
                    @enderror
                </div>
            </div>
        </fieldset>
    </div>

    <div class="space-y-6">
        <fieldset class="border border-line bg-panel p-5 sm:p-6">
            <legend class="mono-label bg-void px-2 text-acid">03 · Реєстрація</legend>

            <div class="space-y-5">
                <div>
                    <label for="capacity" class="label">Кількість місць *</label>
                    <input id="capacity" name="capacity" type="number" min="{{ max(1, $activeCount) }}" max="10000" value="{{ $value('capacity') }}" required class="input tabular {{ $err('capacity') }}">
                    @error('capacity')
                        <p class="field-error">{{ $message }}</p>
                    @else
                        @if ($activeCount > 0)
                            <p class="hint">Зараз активних заявок: <span class="text-fg">{{ $activeCount }}</span> — менше місць зробити не можна.</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <span class="label">Статус *</span>
                    <div class="grid gap-px border border-line-2 bg-line-2">
                        @foreach (config('hackarena.statuses') as $key => $label)
                            <label class="flex cursor-pointer items-center gap-3 bg-void px-3.5 py-3 text-sm text-fg-2 has-checked:bg-panel-3 has-checked:text-fg">
                                <input type="radio" name="status" value="{{ $key }}" class="checkbox rounded-full" @checked($value('status') === $key)>
                                {{ $label }}
                                <span class="ml-auto text-xs text-muted">
                                    {{ ['draft' => 'не видно в каталозі', 'published' => 'видно всім', 'archived' => 'прихована, заявки збережено'][$key] }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('status') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="border border-line bg-panel p-5 sm:p-6">
            <legend class="mono-label bg-void px-2 text-acid">04 · Обкладинка</legend>

            <div class="space-y-4">
                @if ($item->exists && $item->image_path)
                    <img src="{{ $item->imageUrl() }}" alt="Поточна обкладинка" class="aspect-[16/8] w-full border border-line object-cover">
                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-fg-2">
                        <input type="checkbox" name="remove_image" value="1" class="checkbox" @checked(old('remove_image'))>
                        Видалити поточне зображення
                    </label>
                @elseif ($item->exists)
                    <x-cover :item="$item" class="border border-line" />
                    <p class="hint">Зображення немає — показується згенерована обкладинка.</p>
                @endif

                <img id="image-preview" alt="Попередній перегляд" class="aspect-[16/8] w-full border border-acid/40 object-cover" hidden>

                <div>
                    <label for="image" class="label">{{ $item->exists && $item->image_path ? 'Замінити зображення' : 'Зображення' }}</label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                           data-image-preview="#image-preview" data-image-hint="#image-hint"
                           data-max-kb="{{ \App\Http\Requests\StoreItemRequest::MAX_IMAGE_KB }}" data-hard-limit-kb="7680"
                           class="block w-full text-sm text-muted file:mr-4 file:h-9 file:cursor-pointer file:border file:border-line-2 file:bg-panel-3 file:px-3 file:font-mono file:text-[10.5px] file:tracking-[0.12em] file:text-fg file:uppercase hover:file:border-fg {{ $errors->has('image') ? 'text-danger' : '' }}">
                    <p id="image-hint" class="field-error" aria-live="polite"></p>
                    @error('image')
                        <p class="field-error">{{ $message }}</p>
                    @else
                        <p class="hint">JPEG, PNG або WebP, до 2 МБ.</p>
                    @enderror
                </div>
            </div>
        </fieldset>
    </div>
</div>

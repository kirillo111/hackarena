{{--
    Кнопка «Видалити» / «В архів». Якщо на подію є заявки, сервер її не видалить,
    а заархівує — тому кнопка заздалегідь показує, що станеться.
--}}
@php
    $hasApplications = ($item->applications_count ?? $item->applications()->count()) > 0;
    $compact = $compact ?? false;
@endphp

@unless ($hasApplications && $item->isArchived())
    <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
          data-confirm="{{ $hasApplications ? 'На подію вже є заявки, тому вона не буде видалена, а перейде в архів і зникне з каталогу. Квитки учасників збережуться.' : 'Подію буде видалено назавжди разом з обкладинкою. Цю дію неможливо скасувати.' }}"
          data-confirm-title="{{ $hasApplications ? 'Перенести в архів' : 'Видалити' }} «{{ $item->title }}»?"
          data-confirm-button="{{ $hasApplications ? 'В архів' : 'Видалити' }}"
          data-confirm-tone="{{ $hasApplications ? 'warning' : 'danger' }}">
        @csrf
        @method('DELETE')
        @if ($compact)
            <button type="submit" class="btn btn-ghost btn-sm btn-icon {{ $hasApplications ? 'hover:text-warn' : 'hover:text-danger' }}"
                    title="{{ $hasApplications ? 'В архів' : 'Видалити' }}" aria-label="{{ $hasApplications ? 'В архів' : 'Видалити' }}">
                <x-icon :name="$hasApplications ? 'archive' : 'trash'" />
            </button>
        @else
            <button type="submit" class="btn {{ $hasApplications ? 'btn-warn' : 'btn-danger' }}">
                <x-icon :name="$hasApplications ? 'archive' : 'trash'" /> {{ $hasApplications ? 'В архів' : 'Видалити' }}
            </button>
        @endif
    </form>
@endunless

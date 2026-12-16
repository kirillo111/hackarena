<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ItemApplicationsController extends Controller
{
    /**
     * Список учасників події у CSV. BOM на початку — щоб Excel одразу
     * правильно показав кирилицю; «;» — роздільник для української локалі Excel.
     */
    public function export(Item $item): StreamedResponse
    {
        $applications = $item->applications()->with('user')->orderBy('created_at')->get();
        $filename = 'hackarena-'.$item->id.'-'.Str::limit(Str::slug($item->title), 50, '').'.csv';

        return response()->streamDownload(function () use ($applications) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['№', 'Учасник', 'E-mail', 'Статус', 'Код квитка', 'Подано', 'Скасовано'], ';', escape: '');

            foreach ($applications as $index => $application) {
                fputcsv($out, array_map([self::class, 'safe'], [
                    $index + 1,
                    $application->user->name,
                    $application->user->email,
                    $application->statusLabel(),
                    $application->ticket_code,
                    $application->created_at->format('d.m.Y H:i'),
                    $application->cancelled_at?->format('d.m.Y H:i') ?? '',
                ]), ';', escape: '');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Захист від CSV-ін'єкції: значення, що починаються з = + - @, Excel не виконає як формулу. */
    private static function safe(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}

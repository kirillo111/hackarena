<?php

namespace App\Support;

use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Генерує QR-код у форматі SVG на сервері (бібліотека bacon/bacon-qr-code).
 * SVG не потребує розширень GD/Imagick і чітко друкується.
 */
class QrCode
{
    public static function svg(string $text, int $size = 240): string
    {
        $style = new RendererStyle(
            $size,
            1,
            null,
            null,
            Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(10, 11, 13)),
        );

        $svg = (new Writer(new ImageRenderer($style, new SvgImageBackEnd)))->writeString($text);

        // Прибираємо XML-заголовок, щоб вбудувати SVG прямо в HTML
        return trim(preg_replace('/^<\?xml[^>]*>\s*/', '', $svg) ?? $svg);
    }
}

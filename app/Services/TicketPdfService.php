<?php

namespace App\Services;

use App\Models\Attendee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Builds the ticket PDF from the saved Ticket Design Studio data.
 *
 * Used by BOTH the admin "Ticket" download and TicketConfirmationMail,
 * so they can never drift apart again.
 *
 * It mirrors what checkout/success.blade.php draws in the browser:
 * a 1600 x 517 px canvas, a background image, and absolutely positioned
 * elements (x, y, width, height, fontSize, color, rotation).
 */
class TicketPdfService
{
    public const WIDTH  = 1600;
    public const HEIGHT = 517;

    public function make(Attendee $attendee)
    {
        $attendee->loadMissing('ticketCategory.event');

        $category = $attendee->ticketCategory;
        $event    = $category?->event;

        if (empty($attendee->verification_token)) {
            $attendee->verification_token = Str::random(64);
            $attendee->save();
        }

        $design   = is_array($category?->ticket_design) ? $category->ticket_design : [];
        $elements = is_array($design['elements'] ?? null) ? $design['elements'] : [];

        $values = [
            'attendee_name' => (string) ($attendee->full_name ?? ''),
            'phone'         => (string) ($attendee->phone ?? ''),
            'ticket_number' => (string) ($attendee->ticket_code ?? ''),
            'bib_number'    => (string) ($attendee->bib_number ?? ''),
            'event_name'    => (string) ($event->title ?? ''),
        ];

        $verificationUrl = route('ticket.verify', ['token' => $attendee->verification_token]);

        return Pdf::setOptions([
                'isHtml5ParserEnabled'    => true,
                'isRemoteEnabled'         => false,
                'defaultFont'             => $this->defaultFont(),
                'isFontSubsettingEnabled' => true,
            ])
            ->loadView('emails.ticket_pdf', [
                'width'        => self::WIDTH,
                'height'       => self::HEIGHT,
                'background'   => $this->loadBackground($design),
                'fontFaces'    => $this->fontFaces(),
                'defaultFont'  => $this->defaultFont(),
                'items'        => $this->prepareElements($elements, $values, $this->qrBase64($verificationUrl)),
            ])
            // 1600px x 517px at 96 dpi = 1200pt x 387.75pt (388 avoids a blank 2nd page)
            ->setPaper([0, 0, 1200, 388]);
    }

    private function defaultFont(): string
    {
        return (string) config('ticket.default_font', 'DejaVu Sans');
    }

    private function prepareElements(array $elements, array $values, ?string $qr): array
    {
        $items = [];

        foreach ($elements as $el) {
            if (!is_array($el)) {
                continue;
            }

            $type = $el['type'] ?? '';

            if ($type !== 'qr' && !array_key_exists($type, $values)) {
                continue;
            }

            $color = $el['color'] ?? '#222222';
            if (!is_string($color) || !preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
                $color = '#222222';
            }

            $family = preg_replace('/[^A-Za-z0-9 _-]/', '', (string) ($el['fontFamily'] ?? ''));
            $family = trim($family) !== '' ? trim($family) : $this->defaultFont();

            $weight = strtolower((string) ($el['fontWeight'] ?? 'normal'));
            $bold   = in_array($weight, ['bold', '600', '700', '800', '900'], true);

            $items[] = [
                'type'       => $type,
                'x'          => $this->num($el['x'] ?? 0, 0, self::WIDTH),
                'y'          => $this->num($el['y'] ?? 0, 0, self::HEIGHT),
                'w'          => $this->num($el['width'] ?? 100, 1, self::WIDTH),
                'h'          => $this->num($el['height'] ?? 40, 1, self::HEIGHT),
                'fontSize'   => $this->num($el['fontSize'] ?? 24, 6, 120),
                'rotation'   => $this->num($el['rotation'] ?? 0, -360, 360),
                'color'      => $color,
                'fontFamily' => $family,
                'bold'       => $bold,
                'text'       => $values[$type] ?? '',
                'qr'         => $type === 'qr' ? $qr : null,
            ];
        }

        return $items;
    }

    /** Clamp and format with a dot decimal separator (locale safe for CSS). */
    private function num($value, float $min, float $max): string
    {
        return number_format(max($min, min($max, (float) $value)), 2, '.', '');
    }

    private function loadBackground(array $design): ?string
    {
        $background = $design['background'] ?? null;

        if (!is_string($background) || $background === '') {
            return null;
        }

        $data = null;

        try {
            if (preg_match('~^https?://~i', $background)) {
                $data = @file_get_contents($background, false, stream_context_create([
                    'http' => ['timeout' => 5],
                ]));
            } else {
                $path = ltrim($background, '/');

                if (str_starts_with($path, 'storage/')) {
                    $path = substr($path, strlen('storage/'));
                }

                $disk = Storage::disk('public');
                $data = $disk->exists($path) ? $disk->get($path) : null;
            }
        } catch (\Throwable $e) {
            Log::warning('Could not load ticket background.', [
                'background' => $background,
                'error'      => $e->getMessage(),
            ]);
        }

        if (empty($data)) {
            return null;
        }

        $mime = null;
        if (function_exists('finfo_open') && ($finfo = finfo_open(FILEINFO_MIME_TYPE))) {
            $mime = finfo_buffer($finfo, $data);
            finfo_close($finfo);
        }

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif'], true)) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }

    private function qrBase64(string $url): ?string
    {
        $api = 'https://api.qrserver.com/v1/create-qr-code/?size=310x310&format=png&data=' . urlencode($url);

        $png = @file_get_contents($api, false, stream_context_create([
            'http' => ['timeout' => 8],
        ]));

        if ($png !== false && str_starts_with($png, "\x89PNG")) {
            return 'data:image/png;base64,' . base64_encode($png);
        }

        Log::warning('Ticket QR code could not be generated.', ['url' => $url]);

        return null;
    }

    /**
     * Optional custom fonts, defined in config/ticket.php (see notes).
     * Font files live in storage/fonts.
     */
    private function fontFaces(): array
    {
        $faces = [];

        foreach ((array) config('ticket.fonts', []) as $family => $weights) {
            foreach ((array) $weights as $weight => $file) {
                $path = storage_path('fonts/' . $file);

                if (is_file($path)) {
                    $faces[] = [
                        'family' => $family,
                        'weight' => $weight === 'bold' ? 'bold' : 'normal',
                        'path'   => str_replace('\\', '/', $path),
                    ];
                }
            }
        }

        return $faces;
    }
}
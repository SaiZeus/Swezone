<?php

namespace App\Mail;

use App\Models\Attendee;
use App\Services\TicketPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $attendee;

    public function __construct(Attendee $attendee)
    {
        $this->attendee = $attendee;
    }

    public function build()
    {
        $attendee = $this->attendee->loadMissing([
            'ticketCategory.event',
        ]);

        $category = $attendee->ticketCategory;
        $event = $category->event;

        $formattedTicketRef = $attendee->ticket_code;

        /*
         * Build the ticket PDF with the same service used by the admin
         * "Ticket" download, so both always match the saved ticket design.
         */
        $pdf = app(TicketPdfService::class)->make($attendee);

        $data = [
            'attendee' => $attendee,
            'event' => $event,
            'formattedTicketRef' => $formattedTicketRef,
        ];

        $mail = $this
            ->subject('Congratulations! Your Event Ticket - ' . $event->title)
            ->view('emails.ticket_notification', $data)
            ->attachData(
                $pdf->output(),
                'Ticket_' . $formattedTicketRef . '.pdf',
                [
                    'mime' => 'application/pdf',
                ]
            );

        /*
         * Preserve event item attachments.
         */
        if ($event->items && $event->items->count() > 0) {
            foreach ($event->items as $item) {
                if (
                    $item->image
                    && Storage::disk('public')->exists($item->image)
                ) {
                    $mail->attach(
                        Storage::disk('public')->path($item->image),
                        [
                            'as' => Str::slug($item->title)
                                . '.'
                                . pathinfo(
                                    $item->image,
                                    PATHINFO_EXTENSION
                                ),
                        ]
                    );
                }
            }
        }

        /*
         * Preserve waiver, consent, and race guide attachments.
         */
        $attachments = [
            'english_waiver' => 'English_Waiver.pdf',
            'burmese_waiver' => 'Burmese_Waiver.pdf',
            'english_consent' => 'English_Consent.pdf',
            'burmese_consent' => 'Burmese_Consent.pdf',
            'english_race_guide' => 'English_Race_Guide.pdf',
            'burmese_race_guide' => 'Burmese_Race_Guide.pdf',
        ];

        foreach ($attachments as $field => $filename) {
            $path = $event->{$field};

            if (
                $path
                && Storage::disk('public')->exists($path)
            ) {
                $mail->attach(
                    Storage::disk('public')->path($path),
                    ['as' => $filename]
                );
            }
        }

        return $mail;
    }

    private function resizeImageToBase64(
        $filePath,
        $maxWidth,
        $maxHeight
    ) {
        if (!file_exists($filePath)) {
            return null;
        }

        if (!function_exists('imagecreatefromjpeg')) {
            $imageBinary = @file_get_contents($filePath);
            $mime = mime_content_type($filePath) ?: 'image/jpeg';

            return $imageBinary
                ? 'data:' . $mime . ';base64,' . base64_encode($imageBinary)
                : null;
        }

        $imageInfo = @getimagesize($filePath);

        if (!$imageInfo) {
            return null;
        }

        list($origWidth, $origHeight, $imageType) = $imageInfo;

        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $sourceImage = @imagecreatefromjpeg($filePath);
                break;

            case IMAGETYPE_PNG:
                $sourceImage = @imagecreatefrompng($filePath);
                break;

            case IMAGETYPE_GIF:
                $sourceImage = @imagecreatefromgif($filePath);
                break;

            default:
                return null;
        }

        if (!$sourceImage) {
            return null;
        }

        $ratio = min(
            $maxWidth / $origWidth,
            $maxHeight / $origHeight
        );

        if ($ratio > 1) {
            $ratio = 1;
        }

        $newWidth = max(1, round($origWidth * $ratio));
        $newHeight = max(1, round($origHeight * $ratio));

        $virtualImage = imagecreatetruecolor($newWidth, $newHeight);

        if (
            $imageType === IMAGETYPE_PNG
            || $imageType === IMAGETYPE_GIF
        ) {
            imagecolortransparent(
                $virtualImage,
                imagecolorallocatealpha($virtualImage, 0, 0, 0, 127)
            );

            imagealphablending($virtualImage, false);
            imagesavealpha($virtualImage, true);
        }

        imagecopyresampled(
            $virtualImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            $origWidth,
            $origHeight
        );

        ob_start();

        if ($imageType === IMAGETYPE_JPEG) {
            imagejpeg($virtualImage, null, 75);
            $mime = 'image/jpeg';
        } else {
            imagepng($virtualImage, null, 6);
            $mime = 'image/png';
        }

        $imageData = ob_get_clean();

        imagedestroy($sourceImage);
        imagedestroy($virtualImage);

        return 'data:' . $mime . ';base64,' . base64_encode($imageData);
    }
}
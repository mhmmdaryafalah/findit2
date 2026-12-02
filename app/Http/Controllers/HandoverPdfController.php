<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class HandoverPdfController extends Controller
{
    public function download(Item $item)
    {
        abort_unless($item->status === 'returned', 404);

        $photoData = null;

        if (
            $item->handover_photo &&
            Storage::disk('local')->exists($item->handover_photo)
        ) {
            $mime = Storage::disk('local')->mimeType($item->handover_photo)
                ?: 'image/jpeg';

            $photoData = 'data:' . $mime . ';base64,' .
                base64_encode(
                    Storage::disk('local')->get($item->handover_photo)
                );
        }

        $pdf = Pdf::loadView(
            'admin.handovers.pdf',
            compact('item', 'photoData')
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'bukti-serah-terima-' . $item->id . '.pdf'
        );
    }
}

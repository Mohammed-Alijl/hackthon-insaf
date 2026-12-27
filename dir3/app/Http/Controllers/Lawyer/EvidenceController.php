<?php

namespace App\Http\Controllers\Lawyer;

use App\Http\Controllers\Controller;
use App\Models\Evidence;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EvidenceController extends Controller
{
    public function show(Evidence $evidence): StreamedResponse
    {
        $disk = Storage::disk('evidence');

        if (! $disk->exists($evidence->file_path)) {
            abort(404);
        }

        $extension = match ($evidence->file_type) {
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            default => 'bin',
        };

        return $disk->response($evidence->file_path, 'evidence-'.$evidence->id.'.'.$extension, [
            'Content-Type' => $evidence->file_type,
            'Cache-Control' => 'private, no-store',
        ]);
    }
}

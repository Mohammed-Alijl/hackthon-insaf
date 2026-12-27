<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Services\PhoneNumberService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LookupController extends Controller
{
    public function store(Request $request, PhoneNumberService $phones): Response
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:32'],
            'country' => ['nullable', 'in:970,972'],
        ]);

        $normalized = $phones->normalize(
            $validated['phone'],
            isset($validated['country']) ? '+'.$validated['country'] : null
        );

        return response()
            ->view('welcome', [
                'lookedUp' => true,
                'hasWarning' => $phones->hasActiveWarning($normalized),
                'lookupCountry' => substr($normalized, 1, 3),
            ])
            ->header('Cache-Control', 'private, no-store');
    }
}

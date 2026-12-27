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

        $hasWarning = $phones->hasActiveWarning(
            $validated['phone'],
            isset($validated['country']) ? '+'.$validated['country'] : null
        );

        return response()
            ->view('welcome', ['lookedUp' => true, 'hasWarning' => $hasWarning])
            ->header('Cache-Control', 'private, no-store');
    }
}

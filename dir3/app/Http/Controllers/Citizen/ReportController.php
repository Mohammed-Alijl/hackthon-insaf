<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Services\PhoneNumberService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ReportController extends Controller
{
    public function store(Request $request, PhoneNumberService $phones): Response
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:32'],
            'country' => ['nullable', 'in:970,972'],
            'category' => ['required', Rule::in(array_keys(config('dir3.categories', [])))],
            'platform' => ['required', Rule::in(array_keys(config('dir3.platforms', [])))],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'incident_date' => ['nullable', 'date', 'before_or_equal:today'],
            'reporter_name' => ['nullable', 'string', 'max:100'],
            'reporter_phone' => ['nullable', 'string', 'max:32'],
            'contact_consent' => ['nullable', 'boolean'],
            'evidences' => ['required', 'array', 'min:1', 'max:3'],
            'evidences.*' => ['file', 'image', 'mimetypes:image/jpeg,image/png', 'max:2048'],
        ], [
            'evidences.*.uploaded' => 'تعذّر رفع الصورة. الحد الأقصى ٢ ميغابايت للصورة.',
            'evidences.*.image' => 'اختر لقطة شاشة صالحة بصيغة JPEG أو PNG.',
            'evidences.*.mimetypes' => 'الصور المقبولة بصيغة JPEG أو PNG فقط.',
            'evidences.*.max' => 'الحد الأقصى ٢ ميغابايت للصورة.',
            'evidences.required' => 'أرفق صورة واحدة على الأقل.',
            'evidences.max' => 'اختر ثلاث صور على الأكثر.',
            'description.min' => 'اكتب وصفًا من ١٠ أحرف على الأقل.',
            'incident_date.before_or_equal' => 'لا يمكن أن يكون تاريخ الواقعة في المستقبل.',
            'required' => 'أكمل الحقول المطلوبة.',
            'in' => 'اختر قيمة من الخيارات المتاحة.',
        ]);

        // Throws ValidationException (phone/country) before any file is stored.
        $phones->normalize(
            $validated['phone'],
            isset($validated['country']) ? '+'.$validated['country'] : null
        );

        $consent = $request->boolean('contact_consent');
        $rawToken = base64_encode(random_bytes(32));
        $storedPaths = [];

        try {
            DB::transaction(function () use ($validated, $phones, $consent, $rawToken, &$storedPaths): void {
                $phone = $phones->findOrCreate(
                    $validated['phone'],
                    isset($validated['country']) ? '+'.$validated['country'] : null
                );

                $report = $phone->reports()->create([
                    'reference_token_hash' => hash('sha256', $rawToken),
                    'category' => $validated['category'],
                    'platform' => $validated['platform'],
                    'description' => $validated['description'],
                    'incident_date' => $validated['incident_date'] ?? null,
                    'reporter_name' => $consent ? ($validated['reporter_name'] ?? null) : null,
                    'reporter_phone' => $consent ? ($validated['reporter_phone'] ?? null) : null,
                    'contact_consent' => $consent,
                ]);

                $disk = Storage::disk('evidence');

                foreach ($validated['evidences'] as $file) {
                    $extension = $file->getMimeType() === 'image/png' ? 'png' : 'jpg';
                    $path = 'reports/'.Str::random(40).'.'.$extension;
                    $disk->putFileAs('', $file, $path);
                    $storedPaths[] = $path;

                    $report->evidences()->create([
                        'file_path' => $path,
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'file_hash' => hash_file('sha256', $file->getRealPath()),
                    ]);
                }
            });
        } catch (Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('evidence')->delete($path);
            }

            throw $e;
        }

        return response()
            ->view('pages.receipt', ['reference' => $rawToken])
            ->header('Cache-Control', 'private, no-store');
    }
}

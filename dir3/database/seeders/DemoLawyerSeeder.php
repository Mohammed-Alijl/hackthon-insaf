<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\User;
use App\Services\PhoneNumberService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoLawyerSeeder extends Seeder
{
    public function run(PhoneNumberService $phones): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('Demo data is restricted to local installations.');

            return;
        }

        $email = env('DEMO_LAWYER_EMAIL', 'lawyer@dir3.test');
        $lawyer = User::firstWhere('email', $email);

        if (! $lawyer) {
            $password = env('DEMO_LAWYER_PASSWORD');
            if (! $password && $this->command) {
                $password = $this->command->secret('Choose a local demo lawyer password (at least 12 characters)');
            }

            if (! is_string($password) || mb_strlen($password) < 12) {
                $this->command?->warn('Set DEMO_LAWYER_PASSWORD in .env (at least 12 characters).');

                return;
            }

            $lawyer = new User;
            $lawyer->email = $email;
            $lawyer->name = env('DEMO_LAWYER_NAME', 'محامي تجريبي');
            $lawyer->password = Hash::make($password);
            $lawyer->role = 'lawyer';
            $lawyer->save();
        }

        $phone = $phones->findOrCreate('+970591234567');

        $report = Report::query()->firstOrNew([
            'reference_token_hash' => hash('sha256', 'dir3-demo-report-v1'),
        ]);

        if (! $report->exists) {
            $report->phone_number_id = $phone->id;
            $report->category = 'financial_fraud';
            $report->platform = 'whatsapp';
            $report->description = 'بلاغ تجريبي اصطناعي: ادّعى المتصل أنه ممثل جهة توزيع وطلب رسوم تحويل عبر محفظة إلكترونية مقابل مساعدة وهمية. بيانات للعرض التجريبي فقط وليست حالة حقيقية.';
            $report->incident_date = now()->subDays(2)->toDateString();
            $report->contact_consent = false;
            $report->save();
        }

        if ($report->evidences()->exists()) {
            $this->command?->info("Demo lawyer ready: {$email} (demo report #{$report->id} already seeded).");

            return;
        }

        $contents = $this->syntheticPng();
        $path = 'demo/'.Str::random(40).'.png';

        Storage::disk('evidence')->put($path, $contents);

        $report->evidences()->create([
            'file_path' => $path,
            'file_type' => 'image/png',
            'file_size' => strlen($contents),
            'file_hash' => hash('sha256', $contents),
        ]);

        $this->command?->info("Demo lawyer ready: {$email} · synthetic pending report #{$report->id} with private evidence.");
    }

    /** Minimal valid PNG (brand panel + white card) drawn without GD. */
    private function syntheticPng(): string
    {
        $width = 800;
        $height = 400;
        $brand = [17, 94, 89];
        $white = [255, 255, 255];
        $line = [180, 200, 198];

        $raw = '';
        for ($y = 0; $y < $height; $y++) {
            $raw .= "\x00";
            for ($x = 0; $x < $width; $x++) {
                $inCard = $x >= 60 && $x < 740 && $y >= 60 && $y < 340;
                $onLine = $inCard && $y > 120 && $y < 310 && ($y - 120) % 45 < 4 && $x >= 100 && $x < 700;
                $rgb = $onLine ? $line : ($inCard ? $white : $brand);
                $raw .= chr($rgb[0]).chr($rgb[1]).chr($rgb[2]);
            }
        }

        $chunk = fn (string $type, string $data): string => pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));

        return "\x89PNG\r\n\x1a\n"
            .$chunk('IHDR', pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0))
            .$chunk('IDAT', gzcompress($raw, 9))
            .$chunk('IEND', '');
    }
}

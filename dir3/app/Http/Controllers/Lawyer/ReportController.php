<?php

namespace App\Http\Controllers\Lawyer;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = ReportStatus::cases();

        $reports = Report::query()
            ->with(['phoneNumber', 'reviewer'])
            ->withCount('evidences')
            ->when(
                in_array($request->query('status'), array_column($statuses, 'value'), true),
                fn ($query) => $query->where('status', $request->query('status'))
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'pending' => Report::where('status', ReportStatus::Pending->value)->count(),
            'approved' => Report::where('status', ReportStatus::Approved->value)
                ->where(fn ($query) => $query->whereNull('warning_expires_at')->orWhere('warning_expires_at', '>', now()))
                ->count(),
            'total' => Report::count(),
        ];

        return view('lawyer.reports.index', [
            'reports' => $reports,
            'counts' => $counts,
            'statuses' => $statuses,
            'activeStatus' => $request->query('status'),
        ]);
    }

    public function show(Report $report): View
    {
        $report->load(['phoneNumber', 'reviewer', 'evidences', 'reviewLogs.lawyer']);

        $report->reviewLogs = $report->reviewLogs->sortByDesc('created_at')->values();

        return view('lawyer.reports.show', ['report' => $report]);
    }

    public function review(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(ReportStatus::class)->except(ReportStatus::Pending)],
            'decision_reason' => ['required', 'string', 'min:10', 'max:2000'],
            'warning_expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $newStatus = $validated['status'] instanceof ReportStatus
            ? $validated['status']
            : ReportStatus::from($validated['status']);
        $expiresAt = $newStatus === ReportStatus::Approved && ! empty($validated['warning_expires_at'])
            ? $validated['warning_expires_at']
            : null;

        DB::transaction(function () use ($report, $newStatus, $validated, $expiresAt, $request): void {
            $locked = Report::whereKey($report->getKey())->lockForUpdate()->firstOrFail();

            if ($newStatus === ReportStatus::Approved && $locked->evidences()->count() < 1) {
                throw ValidationException::withMessages([
                    'status' => 'لا يمكن اعتماد البلاغ قبل إرفاق دليل واحد على الأقل.',
                ]);
            }

            $previousStatus = $locked->status;

            $locked->status = $newStatus;
            $locked->reviewed_by = $request->user()->id;
            $locked->reviewed_at = now();
            $locked->warning_expires_at = $expiresAt;
            $locked->save();

            $locked->reviewLogs()->create([
                'lawyer_id' => $request->user()->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'decision_reason' => $validated['decision_reason'],
            ]);
        });

        return redirect()->route('lawyer.reports.show', $report)
            ->with('success', 'تم حفظ القرار وسجله في سجل المراجعة.');
    }
}

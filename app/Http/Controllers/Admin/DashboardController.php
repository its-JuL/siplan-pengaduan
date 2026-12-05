<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $statusCounts = Complaint::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byStatus = collect(ComplaintStatus::cases())
            ->mapWithKeys(fn (ComplaintStatus $s) => [$s->value => (int) ($statusCounts[$s->value] ?? 0)]);

        $totalComplaints = $byStatus->sum();

        $byCategory = ComplaintCategory::withCount('complaints')
            ->orderByDesc('complaints_count')
            ->get();

        // Tren 6 bulan terakhir (dihitung di PHP agar kompatibel dengan SQLite/MySQL).
        $start = now()->startOfMonth()->subMonths(5);
        $monthly = Complaint::where('submitted_at', '>=', $start)
            ->pluck('submitted_at')
            ->groupBy(fn (Carbon $d) => $d->format('Y-m'))
            ->map->count();

        $trend = collect(range(0, 5))->map(function (int $i) use ($start, $monthly) {
            $m = $start->copy()->addMonths($i);

            return ['label' => $m->translatedFormat('M Y'), 'total' => (int) ($monthly[$m->format('Y-m')] ?? 0)];
        });

        return view('admin.dashboard', [
            'stats' => [
                'pelapor' => User::role(UserRole::Pelapor)->count(),
                'petugas' => User::role(UserRole::Petugas)->count(),
                'total' => $totalComplaints,
                'baru' => $byStatus[ComplaintStatus::Diajukan->value],
                'proses' => collect(ComplaintStatus::inProgress())->sum(fn ($s) => $byStatus[$s->value]),
                'selesai' => $byStatus[ComplaintStatus::Selesai->value],
                'ditolak' => $byStatus[ComplaintStatus::Ditolak->value],
            ],
            'byStatus' => $byStatus,
            'byCategory' => $byCategory,
            'trend' => $trend,
            'latest' => Complaint::with(['category', 'reporter', 'assignee'])->latest('submitted_at')->latest('id')->take(6)->get(),
            'officers' => User::role(UserRole::Petugas)
                ->withCount([
                    'assignedComplaints as active_count' => fn ($q) => $q->whereIn('status', array_map(fn ($s) => $s->value, ComplaintStatus::inProgress())),
                    'assignedComplaints as done_count' => fn ($q) => $q->where('status', ComplaintStatus::Selesai->value),
                ])->orderBy('name')->get(),
        ]);
    }
}

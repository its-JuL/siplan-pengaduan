<?php

namespace App\Http\Controllers\Petugas;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $counts = Complaint::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $count = fn (ComplaintStatus $s) => (int) ($counts[$s->value] ?? 0);

        $user = $request->user();

        return view('petugas.dashboard', [
            'stats' => [
                'total' => (int) $counts->sum(),
                'menunggu' => $count(ComplaintStatus::Diajukan),
                'proses' => $count(ComplaintStatus::Diverifikasi) + $count(ComplaintStatus::Diproses) + $count(ComplaintStatus::Ditindaklanjuti),
                'selesai' => $count(ComplaintStatus::Selesai),
                'ditolak' => $count(ComplaintStatus::Ditolak),
            ],
            'mine' => Complaint::with('category')
                ->where('assigned_to', $user->id)
                ->whereNotIn('status', [ComplaintStatus::Selesai->value, ComplaintStatus::Ditolak->value])
                ->latest('updated_at')->take(5)->get(),
            'waiting' => Complaint::with(['category', 'reporter'])
                ->where('status', ComplaintStatus::Diajukan->value)
                ->oldest('submitted_at')->take(5)->get(),
            'latest' => Complaint::with(['category', 'reporter', 'assignee'])
                ->latest('submitted_at')->latest('id')->take(8)->get(),
        ]);
    }
}

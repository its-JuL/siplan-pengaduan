<?php

namespace App\Http\Controllers\Pelapor;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $counts = Complaint::ownedBy($user)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $count = fn (ComplaintStatus $s) => (int) ($counts[$s->value] ?? 0);

        return view('pelapor.dashboard', [
            'stats' => [
                'total' => (int) $counts->sum(),
                'menunggu' => $count(ComplaintStatus::Diajukan),
                'proses' => $count(ComplaintStatus::Diverifikasi) + $count(ComplaintStatus::Diproses) + $count(ComplaintStatus::Ditindaklanjuti),
                'selesai' => $count(ComplaintStatus::Selesai),
                'ditolak' => $count(ComplaintStatus::Ditolak),
            ],
            'latest' => Complaint::ownedBy($user)->with('category')->latest('submitted_at')->latest('id')->take(5)->get(),
        ]);
    }
}

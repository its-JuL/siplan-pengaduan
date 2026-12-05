<?php

namespace App\Http\Controllers\Petugas;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

/** Petugas mengelola laporan: melihat, mencari, memfilter, mengubah status, dan menindaklanjuti. */
class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'category', 'assigned']);

        if (($filters['assigned'] ?? null) === 'me') {
            $filters['assigned'] = (string) $request->user()->id;
        }

        return view('petugas.complaints.index', [
            'complaints' => Complaint::with(['category', 'reporter', 'assignee'])
                ->filter($filters)
                ->latest('submitted_at')->latest('id')
                ->paginate(10)->withQueryString(),
            'filters' => $request->only(['q', 'status', 'category', 'assigned']),
            'categories' => ComplaintCategory::orderBy('name')->get(),
        ]);
    }

    public function show(Complaint $complaint): View
    {
        Gate::authorize('view', $complaint);

        $complaint->load(['category', 'reporter', 'assignee', 'updates.user']);

        return view('petugas.complaints.show', compact('complaint'));
    }

    public function storeUpdate(Request $request, Complaint $complaint, ComplaintService $service): RedirectResponse
    {
        Gate::authorize('process', $complaint);

        $data = $request->validate([
            'status' => ['nullable', new Enum(ComplaintStatus::class)],
            'note' => [
                'nullable', 'string', 'max:2000',
                // Catatan wajib saat menolak laporan agar pelapor mengetahui alasannya.
                'required_if:status,'.ComplaintStatus::Ditolak->value,
            ],
        ], [
            'note.required_if' => 'Alasan penolakan wajib diisi pada catatan.',
        ]);

        $newStatus = filled($data['status'] ?? null) ? ComplaintStatus::from($data['status']) : null;

        $before = $complaint->status;

        $service->addUpdate($complaint, $request->user(), $newStatus, $data['note'] ?? null);

        return redirect()->route('petugas.complaints.show', $complaint)
            ->with('success', $newStatus && $newStatus !== $before
                ? "Status pengaduan diperbarui menjadi {$complaint->status->label()}."
                : 'Catatan tindak lanjut berhasil ditambahkan.');
    }
}

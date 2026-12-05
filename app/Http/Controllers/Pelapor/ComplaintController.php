<?php

namespace App\Http\Controllers\Pelapor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Pelapor membuat dan memantau pengaduan miliknya sendiri. */
class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'category']);

        return view('pelapor.complaints.index', [
            'complaints' => Complaint::ownedBy($request->user())
                ->with('category')
                ->filter($filters)
                ->latest('submitted_at')->latest('id')
                ->paginate(10)->withQueryString(),
            'filters' => $filters,
            'categories' => ComplaintCategory::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Complaint::class);

        return view('pelapor.complaints.create', [
            'categories' => ComplaintCategory::orderBy('name')->get(),
        ]);
    }

    public function store(StoreComplaintRequest $request, ComplaintService $service): RedirectResponse
    {
        Gate::authorize('create', Complaint::class);

        $complaint = $service->create($request->user(), $request->validated());

        return redirect()->route('pelapor.complaints.show', $complaint)
            ->with('success', "Pengaduan berhasil dikirim dengan nomor tiket {$complaint->ticket_number}.");
    }

    public function show(Complaint $complaint): View
    {
        Gate::authorize('view', $complaint);

        $complaint->load(['category', 'assignee', 'updates.user']);

        return view('pelapor.complaints.show', compact('complaint'));
    }
}

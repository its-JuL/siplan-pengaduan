<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\User;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Administrator memantau seluruh pengaduan dan menugaskan petugas. */
class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'category', 'assigned']);

        return view('admin.complaints.index', [
            'complaints' => Complaint::with(['category', 'reporter', 'assignee'])
                ->filter($filters)
                ->latest('submitted_at')->latest('id')
                ->paginate(10)->withQueryString(),
            'filters' => $filters,
            'categories' => ComplaintCategory::orderBy('name')->get(),
            'officers' => User::role(UserRole::Petugas)->orderBy('name')->get(),
        ]);
    }

    public function show(Complaint $complaint): View
    {
        Gate::authorize('view', $complaint);

        $complaint->load(['category', 'reporter', 'assignee', 'updates.user']);

        return view('admin.complaints.show', [
            'complaint' => $complaint,
            'officers' => User::role(UserRole::Petugas)->orderBy('name')->get(),
        ]);
    }

    public function assign(Request $request, Complaint $complaint, ComplaintService $service): RedirectResponse
    {
        Gate::authorize('assign', $complaint);

        $data = $request->validate([
            'assigned_to' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', UserRole::Petugas->value),
            ],
        ]);

        $officer = filled($data['assigned_to'] ?? null) ? User::find($data['assigned_to']) : null;

        if ($officer?->id === $complaint->assigned_to) {
            return back()->with('error', 'Petugas tersebut sudah menjadi penanggung jawab.');
        }

        $service->assign($complaint, $request->user(), $officer);

        return back()->with('success', $officer ? "Pengaduan ditugaskan kepada {$officer->name}." : 'Penugasan dilepas.');
    }
}

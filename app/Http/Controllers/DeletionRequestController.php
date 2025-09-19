<?php

namespace App\Http\Controllers;

use App\Models\DeletionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeletionRequestController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(DeletionRequest::class, 'deletion_request');
    }

    // قائمة الطلبات للإدارة
    public function index(Request $request)
    {
        $this->authorize('viewAny', DeletionRequest::class);

        $status = $request->string('status', 'pending');
        $items = DeletionRequest::with(['requester','approver'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('deletions.index', compact('items', 'status'));
    }

    public function show(DeletionRequest $deletion_request)
    {
        $this->authorize('view', $deletion_request);
        $deletion_request->load('requester','approver','subject');
        return view('deletions.show', ['dr' => $deletion_request]);
    }

    // يُستدعى من أي مكان لطلب حذف
    public function store(Request $request)
    {
        $this->authorize('create', DeletionRequest::class);

        $data = $request->validate([
            'subject_type' => ['required','string'],
            'subject_id'   => ['required','integer'],
            'reason'       => ['nullable','string','max:1000'],
        ]);

        // لا تكرّر طلب pending لنفس العنصر
        $exists = DeletionRequest::where($data + ['status' => 'pending'])->exists();
        if ($exists) {
            return back()->with('info', 'A pending deletion request already exists for this item.');
        }

        DeletionRequest::create([
            'requester_id' => $request->user()->id,
            'subject_type' => $data['subject_type'],
            'subject_id'   => $data['subject_id'],
            'status'       => 'pending',
            'reason'       => $data['reason'] ?? null,
            'message'      => 'Pending… waiting for Admin/Super Admin confirmation.',
        ]);

        return back()->with('warning', 'Pending… waiting for Admin/Super Admin confirmation.');
    }

    // اعتماد (يُحدِث Soft Delete)
    public function approve(DeletionRequest $deletion_request)
    {
        $this->authorize('approve', $deletion_request);

        if ($deletion_request->status !== 'pending') {
            return back()->with('info', 'This request is already processed.');
        }

        DB::transaction(function () use ($deletion_request) {
            $model = $deletion_request->subject;
            if ($model) {
                // Soft delete
                $model->delete();
            }

            $deletion_request->update([
                'status'      => 'approved',
                'approver_id' => auth()->id(),
                'approved_at' => now(),
                'message'     => 'Approved and archived (soft-deleted).',
            ]);
        });

        return redirect()->route('deletions.index', ['status' => 'pending'])
            ->with('success', 'Deletion request approved. Item archived.');
    }

    public function reject(DeletionRequest $deletion_request)
    {
        $this->authorize('reject', $deletion_request);

        if ($deletion_request->status !== 'pending') {
            return back()->with('info', 'This request is already processed.');
        }

        $deletion_request->update([
            'status'      => 'rejected',
            'approver_id' => auth()->id(),
            'rejected_at' => now(),
            'message'     => 'Deletion request rejected.',
        ]);

        return redirect()->route('deletions.index', ['status' => 'pending'])
            ->with('success', 'Deletion request rejected.');
    }
}

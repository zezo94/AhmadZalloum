<?php

namespace App\Http\Controllers;

use App\Enums\ProfileStatus;
use App\Enums\UserRole;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct()
    {
        // يربط كل أكشن بتفويض الـ policy تلقائيًا
        $this->authorizeResource(User::class, 'user');
    }

    public function index(Request $request)
    {
        $q        = $request->string('q')->toString();
        $role     = $request->string('role')->toString();        // super_admin, admin, manager, user
        $status   = $request->string('status')->toString();      // active, not_active, pinned, blocked
        $sort     = $request->string('sort')->toString() ?: 'id';// id, name, email, created_at
        $dir      = $request->string('dir')->toString() ?: 'desc';// asc/desc
        $perPage  = (int) $request->integer('per_page') ?: 10;
        $perPage  = in_array($perPage, [10,25,50,100], true) ? $perPage : 10;

        $users = User::query()
            ->when($q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%$q%")
                        ->orWhere('email', 'like', "%$q%")
                        ->orWhere('username', 'like', "%$q%")
                        ->orWhere('vis_number', 'like', "%$q%");
                });
            })
            ->when($role, fn($qry) => $qry->where('role', $role))
            ->when($status, fn($qry) => $qry->where('profile_status', $status))
            ->when(in_array($sort, ['id','name','email','created_at'], true), function ($qry) use ($sort, $dir) {
                $qry->orderBy($sort, $dir === 'asc' ? 'asc' : 'desc');
            }, fn($qry) => $qry->orderByDesc('id'))
            ->paginate($perPage)
            ->withQueryString();

        return view('users.index', compact('users', 'q', 'role', 'status', 'sort', 'dir', 'perPage'));
    }

    public function create()
    {
        $roles = UserRole::cases();
        $statuses = ProfileStatus::cases();

        return view('users.create', compact('roles', 'statuses'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('profile_pic')) {
            $data['profile_pic'] = $request->file('profile_pic')->store('profile_pics', 'public');
        }

        // password سيتم تهشيشه تلقائيًا عبر cast
        $user = User::create($data);

        return redirect()->route('users.show', $user)->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = UserRole::cases();
        $statuses = ProfileStatus::cases();

        return view('users.edit', compact('user', 'roles', 'statuses'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        // لو الباسورد فاضي ما نحدّثه
        if (empty($data['password'])) {
            unset($data['password']);
        }

        if (! auth()->user()->isSuperAdmin()) {
            $data['vis_number'] = $user->vis_number;
        }

        if ($request->hasFile('profile_pic')) {
            // احذف الصورة القديمة لو فيه
            if ($user->profile_pic) {
                Storage::disk('public')->delete($user->profile_pic);
            }
            $data['profile_pic'] = $request->file('profile_pic')->store('profile_pics', 'public');
        }

        $user->update($data);

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully.');
    }

    public function destroy(\App\Models\User $user)
    {
        $actor = auth()->user();

        // لو بتحمي نفسك من حذف نفسك:
        if ($actor->id === $user->id) {
            return back()->with('error', 'You cannot request deletion of your own account here.');
        }

        // أنشئ طلب حذف (لو مش موجود Pending)
        $exists = \App\Models\DeletionRequest::where([
            'subject_type' => \App\Models\User::class,
            'subject_id'   => $user->id,
            'status'       => 'pending',
        ])->exists();

        if (!$exists) {
            \App\Models\DeletionRequest::create([
                'requester_id' => $actor->id,
                'subject_type' => \App\Models\User::class,
                'subject_id'   => $user->id,
                'status'       => 'pending',
                'message'      => 'Pending… waiting for Admin/Super Admin confirmation.',
            ]);
        }

        return redirect()->route('users.index')
            ->with('warning', 'Pending… waiting for Admin/Super Admin confirmation.');
    }






    public function archive()
    {
        $users = User::onlyTrashed()->latest('deleted_at')->paginate(15);
        return view('users.archive', compact('users'));
    }

    public function restore(int $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $this->authorize('restore', $user);

        $user->restore();

        return redirect()
            ->route('users.archive')
            ->with('success', 'User restored successfully.');
    }

    public function forceDelete(int $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $user);

        $user->forceDelete();

        return redirect()
            ->route('users.archive')
            ->with('success', 'User permanently deleted.');
    }
}

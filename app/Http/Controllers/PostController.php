<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Post;
use App\Models\DeletionRequest;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Post::class, 'post');
    }

    // Public list
    public function index(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Post::with('author')->latest();

        // Only mine: if ?mine=1 AND user logged in
        if ($request->boolean('mine') && auth()->check()) {
            $query->where('user_id', auth()->id());
        }

        $posts = $query->paginate(12)->withQueryString();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Post::class);

        $data = $request->validate([
            'title' => ['required','string','max:200'],
            'body'  => ['required','string'],
        ]);

        $post = Post::create([
            'user_id' => $request->user()->id,
            'title'   => $data['title'],
            'body'    => $data['body'],
        ]);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        $post->load(['author','comments.user']);
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validate([
            'title' => ['required','string','max:200'],
            'body'  => ['required','string'],
        ]);

        $post->update($data);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully.');
    }

    // ✅ لا نحذف فعليًا — ننشئ طلب حذف Pending ينتظر موافقة Admin/Super Admin
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $exists = DeletionRequest::where([
            'subject_type' => Post::class,
            'subject_id'   => $post->id,
            'status'       => 'pending',
        ])->exists();

        if (! $exists) {
            DeletionRequest::create([
                'requester_id' => auth()->id(),
                'subject_type' => Post::class,
                'subject_id'   => $post->id,
                'status'       => 'pending',
                'message'      => 'Pending… waiting for Admin/Super Admin confirmation.',
            ]);
        }

        return redirect()->route('posts.index')->with('warning', 'Pending… waiting for Admin/Super Admin confirmation.');
    }



    public function weeklyStats(\Illuminate\Http\Request $request)
    {
        $from = Carbon::now()->subDays(6)->startOfDay();
        $scopeAll = $request->boolean('all'); // ?all=1 لعرض إجمالي النظام (Admin/SuperAdmin فقط)

        $queryPosts = DB::table('posts')->select(DB::raw("DATE(created_at) as d"), DB::raw("COUNT(*) c"))
            ->where('created_at', '>=', $from);

        $queryComments = DB::table('comments')->select(DB::raw("DATE(created_at) as d"), DB::raw("COUNT(*) c"))
            ->where('created_at', '>=', $from);

        if (! $scopeAll || ! auth()->user()?->can('viewAny', \App\Models\User::class)) {
            // غير الإداري: إحصائياته الشخصية فقط
            $uid = auth()->id();
            $queryPosts->where('user_id', $uid);
            $queryComments->where('user_id', $uid);
        }

        $posts = $queryPosts->groupBy('d')->pluck('c', 'd');
        $comments = $queryComments->groupBy('d')->pluck('c', 'd');

        $days = collect(range(0,6))->map(fn($i)=>Carbon::now()->subDays(6-$i)->toDateString());

        return response()->json([
            'labels'   => $days,
            'posts'    => $days->map(fn($d)=> (int)($posts[$d] ?? 0)),
            'comments' => $days->map(fn($d)=> (int)($comments[$d] ?? 0)),
        ]);
    }

    public function archived()
    {
        // نستخدم نفس الصلاحية الموجودة لعرض طلبات الحذف
        $this->authorize('viewAny', \App\Models\DeletionRequest::class);

        $posts = \App\Models\Post::onlyTrashed()
            ->with('user:id,name')
            ->latest('deleted_at')
            ->paginate(20);

        return view('posts.archived', compact('posts'));
    }
}

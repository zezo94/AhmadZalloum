<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\DeletionRequest;
use App\Models\ActivityLog;
use App\Enums\UserRole;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user();

        // قدرات حسب الـ Policy
        $canManageUsers   = $me->can('viewAny', User::class);
        $canSeeLogs       = $me->can('viewAny', ActivityLog::class);        // Super Admin فقط حسب إعداداتنا
        $canSeeDeletions  = $me->can('viewAny', DeletionRequest::class);    // Admin أو Super Admin

        // إحصائيات شخصية
        $myPostsCount     = Post::where('user_id', $me->id)->count();
        $myCommentsCount  = Comment::where('user_id', $me->id)->count();

        // إحصائيات إدارية (لو مسموح)
        $usersCount           = $canManageUsers  ? User::count() : null;
        $pendingDeletionsCnt  = $canSeeDeletions ? DeletionRequest::pending()->count() : null;
        $logsCount            = $canSeeLogs      ? ActivityLog::count() : null;
        $archivedPostsCount   = $canSeeDeletions ? Post::onlyTrashed()->count() : null;

        // أحدث العناصر لعرضها كبطاقات/قوائم
        $latestMyPosts    = Post::where('user_id', $me->id)->latest()->limit(5)->get(['id','title','created_at']);
        $latestMyComments = Comment::with('post:id,title')
            ->where('user_id', $me->id)->latest()->limit(5)->get(['id','post_id','body','created_at']);

        return view('dashboard.index', compact(
            'me',
            'myPostsCount', 'myCommentsCount',
            'usersCount','pendingDeletionsCnt','logsCount','archivedPostsCount',
            'latestMyPosts','latestMyComments',
            'canManageUsers','canSeeLogs','canSeeDeletions'
        ));
    }
}

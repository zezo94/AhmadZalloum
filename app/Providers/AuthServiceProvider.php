<?php

namespace App\Providers;
use App\Models\Post;
use App\Policies\PostPolicy;
use App\Models\Comment;
use App\Policies\CommentPolicy;
use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\ActivityLog;
use App\Policies\ActivityLogPolicy;
use App\Models\DeletionRequest;
use App\Policies\DeletionRequestPolicy;
class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [

        User::class => UserPolicy::class,
        ActivityLog::class             => ActivityLogPolicy::class,
        DeletionRequest::class => DeletionRequestPolicy::class,
        Post::class    => PostPolicy::class,
        Comment::class => CommentPolicy::class,

    ];

    public function boot(): void
    {
        // Laravel سيسجّل الـ policies تلقائيًا من المصفوفة أعلاه
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $this->authorize('create', Comment::class);

        $data = $request->validate([
            'body' => ['required','string','max:5000'],
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'body'    => $data['body'],
        ]);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Comment added.');
    }

    public function edit(Comment $comment)
    {
        $this->authorize('update', $comment);
        $comment->load('post');
        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $data = $request->validate([
            'body' => ['required','string','max:5000'],
        ]);

        $comment->update($data);

        return redirect()->route('posts.show', $comment->post_id)
            ->with('success', 'Comment updated.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $postId = $comment->post_id;
        $comment->delete(); // حذف فوري للتعليقات (مسموح لصاحب التعليق)
        return redirect()->route('posts.show', $postId)->with('success', 'Comment deleted.');
    }
}

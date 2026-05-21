<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        Comment::create($request->validate([
            'topic_id' => 'required|exists:topics,id',
            'author' => 'required',
            'content' => 'required',
        ]));

        return redirect('/');
    }

    public function update(Request $request, Comment $comment)
    {
        $comment->update($request->validate([
            'author' => 'required',
            'content' => 'required',
        ]));

        return redirect('/');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect('/');
    }
}
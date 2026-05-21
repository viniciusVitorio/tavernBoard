<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index()
    {
        $topics = Topic::with('comments')->latest()->get();

        return view('topics.index', compact('topics'));
    }

    public function store(Request $request)
    {
        Topic::create($request->validate([
            'title' => 'required',
            'author' => 'required',
            'category' => 'required',
            'content' => 'required',
        ]));

        return redirect('/');
    }

    public function update(Request $request, Topic $topic)
    {
        $topic->update($request->validate([
            'title' => 'required',
            'author' => 'required',
            'category' => 'required',
            'content' => 'required',
        ]));

        return redirect('/');
    }

    public function destroy(Topic $topic)
    {
        $topic->delete();

        return redirect('/');
    }
}
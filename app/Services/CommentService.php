<?php

namespace App\Services;

use App\Models\Comment;

class CommentService
{
    public function index()
    {
        return Comment::with(['issue','user'])->latest()->get();
    }

    public function store(array $data)
    {
        return Comment::create($data);
    }

    public function show($id)
    {
        return Comment::with(['issue','user'])->findOrFail($id);
    }

    public function update($id, array $data)
    {
        $comment = Comment::findOrFail($id);
        $comment->update($data);
        return $comment;
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        return $comment->delete();
    }
}

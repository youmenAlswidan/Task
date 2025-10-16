<?php

namespace App\Services;

use App\Models\Issue;
use Illuminate\Support\Facades\DB;

class IssueService
{
    public function index()
    {
        return Issue::with(['creator', 'assignee', 'labels', 'comments'])
                    ->withCount('comments')
                    ->latest()
                    ->get();
    }

    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            $issue = Issue::create($data);

            if (!empty($data['initial_comment'])) {
                $issue->comments()->create([
                    'user_id' => $data['creator_id'],
                    'body' => $data['initial_comment'],
                ]);
            }

            if (!empty($data['labels'])) {
                $issue->labels()->sync($data['labels']);
            }

            return $issue;
        });
    }

    public function show($id)
    {
        return Issue::with(['creator','assignee','labels','comments'])->findOrFail($id);
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $issue = Issue::findOrFail($id);
            $issue->update($data);

            if (!empty($data['labels'])) {
                $issue->labels()->sync($data['labels']);
            }

            return $issue;
        });
    }

    public function destroy($id)
    {
        $issue = Issue::findOrFail($id);
        return $issue->delete();
    }

    public function openUrgentByProject($projectId)
    {
        return Issue::with(['creator', 'assignee', 'labels'])
                    ->open()
                    ->urgent()
                    ->where('project_id', $projectId)
                    ->withCount('comments')
                    ->latest()
                    ->get();
    }
}

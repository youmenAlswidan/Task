<?php

namespace App\Services;

use App\Models\Project;

class ProjectService
{
    public function index()
    {
        return Project::latest()->get();
    }

    public function store(array $data)
    {
        return Project::create($data);
    }

    public function show($id)
    {
        return Project::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $project = Project::findOrFail($id);
        $project->update($data);
        return $project;
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        return $project->delete();
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Services\ProjectService;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

      use ResponseTrait;

    protected $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = $this->projectService->index();
        return $this->successResponse($projects, 'Projects fetched successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(StoreProjectRequest $request)
    {
         $project = $this->projectService->store($request->validated());
        return $this->successResponse($project, 'Project created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       $project = $this->projectService->show($id);
        return $this->successResponse($project, 'Project details');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, $id)
    {
        $project = $this->projectService->update($id, $request->validated());
        return $this->successResponse($project, 'Project updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->projectService->destroy($id);
        return $this->successResponse(null, 'Project deleted successfully');
    }
}

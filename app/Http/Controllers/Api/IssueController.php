<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Issue\StoreIssueRequest;
use App\Http\Requests\Issue\UpdateIssueRequest;
use App\Services\IssueService;
use App\Traits\ResponseTrait;

class IssueController extends Controller
{
    use ResponseTrait;

    protected $issueService;

    public function __construct(IssueService $issueService)
    {
        $this->issueService = $issueService;
    }

    public function index()
    {
        return $this->successResponse($this->issueService->index(), 'Issues fetched successfully');
    }

    public function store(StoreIssueRequest $request)
    {
        return $this->successResponse($this->issueService->store($request->validated()), 'Issue created successfully', 201);
    }

    public function show($id)
    {
        return $this->successResponse($this->issueService->show($id), 'Issue details');
    }

    public function update(UpdateIssueRequest $request, $id)
    {
        return $this->successResponse($this->issueService->update($id, $request->validated()), 'Issue updated successfully');
    }

    public function destroy($id)
    {
        $this->issueService->destroy($id);
        return $this->successResponse(null, 'Issue deleted successfully');
    }

    public function openUrgentByProject($projectId)
{
    $issues = $this->issueService->openUrgentByProject($projectId);
    return $this->successResponse($issues, 'Open & urgent issues fetched successfully');
}

}

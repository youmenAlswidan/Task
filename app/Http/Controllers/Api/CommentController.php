<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Http\Requests\Comment\UpdateCommentRequest;
use App\Services\CommentService;
use App\Traits\ResponseTrait;


class CommentController extends Controller
{

     use ResponseTrait;

    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $comments = $this->commentService->index();
        return $this->successResponse($comments, 'Comments fetched successfully');
    }

   

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request)
    {
        $comment = $this->commentService->store($request->validated());
        return $this->successResponse($comment, 'Comment created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $comment = $this->commentService->show($id);
        return $this->successResponse($comment, 'Comment details');
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(UpdateCommentRequest $request, $id)
    {
        $comment = $this->commentService->update($id, $request->validated());
        return $this->successResponse($comment, 'Comment updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
    {
        $this->commentService->destroy($id);
        return $this->successResponse(null, 'Comment deleted successfully');
    }
}

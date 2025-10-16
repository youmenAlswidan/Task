<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Label\StoreLabelRequest;
use App\Http\Requests\Label\UpdateLabelRequest;
use App\Services\LabelService;
use App\Traits\ResponseTrait;

class LabelController extends Controller
{
      use ResponseTrait;

    protected $labelService;

    public function __construct(LabelService $labelService)
    {
        $this->labelService = $labelService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $labels = $this->labelService->index();
        return $this->successResponse($labels, 'Labels fetched successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLabelRequest $request)
    {
        $label = $this->labelService->store($request->validated());
        return $this->successResponse($label, 'Label created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $label = $this->labelService->show($id);
        return $this->successResponse($label, 'Label details');
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(UpdateLabelRequest $request, $id)
    {
        $label = $this->labelService->update($id, $request->validated());
        return $this->successResponse($label, 'Label updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

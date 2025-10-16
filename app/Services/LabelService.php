<?php

namespace App\Services;

use App\Models\Label;

class LabelService
{
    public function index()
    {
        return Label::latest()->get();
    }

    public function store(array $data)
    {
        return Label::create($data);
    }

    public function show($id)
    {
        return Label::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $label = Label::findOrFail($id);
        $label->update($data);
        return $label;
    }

    public function destroy($id)
    {
        $label = Label::findOrFail($id);
        return $label->delete();
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateSectionRequest;
use App\Models\Section;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::all();

        return view('sections.index', ['sections' => $sections]);
    }

    public function create()
    {
        return view('sections.create');
    }

    public function store(StoreSectionRequest $request)
    {
        $data = $request->validated();
        Section::create($data);

        return redirect()->route('sections.index');
    }

    public function show(Section $section)
    {
        return view('sections.show', ['sections' => $section]);
    }

    public function edit(Section $section)
    {
        return view('sections.edit', ['section' => $section]);
    }

    public function update(UpdateSectionRequest $request, Section $section)
    {
        $data = $request->validated();
        $section->update($data);

        return redirect()->route('sections.index');
    }

    public function destroy(Section $section)
    {
        if ($section->menuItems()->exists()) {
            return redirect()->route('sections.index')
                ->with('error', 'Cannot delete a section that still has menu items.');
        }

        $section->delete();

        return redirect()->route('sections.index');
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenueItemRequest;
use App\Models\MenuItem;
use Illuminate\View\View;
use App\Models\Section;

class MenuItemController extends Controller
{
    public function index(): View
    {
        $menuItems = MenuItem::with('section')->get();

        return view('menuitems.index', ['menuItems' => $menuItems]);
    }

    public function create()
    {
        return view('menuitems.create', ['sections' => Section::orderBy('name')->get()]);
    }

    public function store(StoreMenuItemRequest $request)
    {
        $data = $request->validated();
        MenuItem::create($data);

        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item created successfully.');
    }

    public function show(MenuItem $menuItem): View
    {
        return view('menuitems.show', ['menuItem' => $menuItem]);
    }

    public function edit(MenuItem $menuItem)
    {
        return view('menuitems.edit', [
        'menuItem' => $menuItem,
        'sections' => Section::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateMenueItemRequest $request, MenuItem $menuItem)
    {
        $data = $request->validated();
        $menuItem->update($data);

        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item created successfully.');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        return redirect()->route('menuitems.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
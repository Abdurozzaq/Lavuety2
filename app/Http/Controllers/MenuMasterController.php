<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;

class MenuMasterController extends Controller
{
    public function index(): Response
    {
        $menus = Menu::query()->orderBy('sort_order')->orderBy('id')->get();

        $permissions = Permission::query()->orderBy('name')->pluck('name');

        return Inertia::render('Menus/Index', [
            'menus' => $menus,
            'permissions' => $permissions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:128'],
            'route_name' => ['nullable', 'string', 'max:255'],
            'permission_name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'parent_id' => ['nullable', 'exists:menus,id'],
            'is_active' => ['boolean'],
        ]);

        Permission::firstOrCreate(
            ['name' => $validated['permission_name'], 'guard_name' => 'web']
        );

        Menu::create([
            'label' => $validated['label'],
            'icon' => $validated['icon'],
            'route_name' => $validated['route_name'] ?: null,
            'permission_name' => $validated['permission_name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'parent_id' => $validated['parent_id'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu created.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:128'],
            'route_name' => ['nullable', 'string', 'max:255'],
            'permission_name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'parent_id' => ['nullable', 'exists:menus,id', Rule::notIn([$menu->id])],
            'is_active' => ['boolean'],
        ]);

        Permission::firstOrCreate(
            ['name' => $validated['permission_name'], 'guard_name' => 'web']
        );

        $menu->update([
            'label' => $validated['label'],
            'icon' => $validated['icon'],
            'route_name' => $validated['route_name'] ?: null,
            'permission_name' => $validated['permission_name'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'parent_id' => $validated['parent_id'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu updated.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->children()->exists()) {
            return redirect()->route('menus.index')->with('error', 'Remove child menus first.');
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu removed.');
    }
}

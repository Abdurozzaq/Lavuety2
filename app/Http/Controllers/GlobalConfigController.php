<?php

namespace App\Http\Controllers;

use App\Models\GlobalConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GlobalConfigController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Settings/Index', [
            'groups' => GlobalConfig::grouped(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'configs' => ['required', 'array'],
            'configs.*.key' => ['required', 'string', 'exists:global_configs,key'],
            'configs.*.value' => ['nullable', 'string', 'max:2000'],
        ]);

        foreach ($data['configs'] as $item) {
            GlobalConfig::set($item['key'], $item['value'] ?? null);
        }

        return back()->with('success', 'Configuration saved.');
    }
}

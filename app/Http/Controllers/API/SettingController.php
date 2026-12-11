<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // PUBLIC: Get website settings
    public function publicIndex()
    {
        // Only expose settings intended for public use.
        $settings = Setting::whereIn('group', [
            'general',
            'branding',
            'contact',
            'social',
        ])
            ->get(['key', 'value', 'type', 'group']);

        return response()->json([
            'success' => true,
            'message' => 'Public settings retrieved successfully.',
            'data' => $settings,
        ]);
    }

    // ADMIN: Get all settings
    public function index()
    {
        $settings = Setting::with('updater:id,name')
            ->orderBy('group')
            ->orderBy('key')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Settings retrieved successfully.',
            'data' => $settings,
        ]);
    }

    // ADMIN: Get settings by group
    public function group($group)
    {
        $settings = Setting::with('updater:id,name')
            ->where('group', $group)
            ->orderBy('key')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Settings retrieved successfully.',
            'data' => $settings,
        ]);
    }

    // ADMIN: Get one setting
    public function show($id)
    {
        $setting = Setting::with('updater:id,name')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Setting retrieved successfully.',
            'data' => $setting,
        ]);
    }

    // ADMIN: Create a setting
    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:150|unique:settings,key',
            'value' => 'nullable|string',
            'type' => 'nullable|string|max:50',
            'group' => 'nullable|string|max:100',
        ]);

        $validated['updated_by'] = $request->user()->id;

        $setting = Setting::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Setting created successfully.',
            'data' => $setting,
        ], 201);
    }

    // ADMIN: Update a setting
    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);

        $validated = $request->validate([
            'key' => 'sometimes|required|string|max:150|unique:settings,key,' . $id,
            'value' => 'sometimes|nullable|string',
            'type' => 'sometimes|nullable|string|max:50',
            'group' => 'sometimes|nullable|string|max:100',
        ]);

        $validated['updated_by'] = $request->user()->id;

        $setting->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Setting updated successfully.',
            'data' => $setting->fresh('updater:id,name'),
        ]);
    }

    // ADMIN: Create or update a setting using its key
    public function updateByKey(Request $request, $key)
    {
        $validated = $request->validate([
            'value' => 'present|nullable|string',
            'type' => 'sometimes|nullable|string|max:50',
            'group' => 'sometimes|nullable|string|max:100',
        ]);

        $setting = Setting::updateOrCreate(
            ['key' => $key],
            [
                ...$validated,
                'updated_by' => $request->user()->id,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Setting saved successfully.',
            'data' => $setting,
        ]);
    }

    // ADMIN: Delete a setting
    public function destroy($id)
    {
        $setting = Setting::findOrFail($id);
        $setting->delete();

        return response()->json([
            'success' => true,
            'message' => 'Setting deleted successfully.',
        ]);
    }
}

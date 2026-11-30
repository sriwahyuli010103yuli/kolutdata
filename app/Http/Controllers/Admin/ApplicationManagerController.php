<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppCategory;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApplicationManagerController extends Controller
{
    /**
     * Display admin applications management listing.
     */
    public function index(): View
    {
        $applications = Application::with('category')->orderBy('order')->get();
        $categories = AppCategory::orderBy('order')->get();

        return view('admin.applications.index', [
            'applications' => $applications,
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created application.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'full_name' => 'nullable|string|max:255',
            'pj' => 'nullable|string|max:150',
            'category_id' => 'nullable|exists:app_categories,id',
            'type' => 'required|in:internal,external',
            'sub_group' => 'nullable|in:pst,sektoral,mitra',
            'link' => 'nullable|string|max:500',
            'guide_link' => 'nullable|string|max:500',
            'latar_belakang' => 'nullable|string',
            'proses_bisnis' => 'nullable|string',
            'badge_color' => 'required|string|max:50',
            'status' => 'required|in:active,template_development,maintenance',
            'order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(4);
        $validated['order'] = $validated['order'] ?? (Application::max('order') + 1);

        Application::create($validated);

        return redirect()->route('admin.applications.index')->with('success', 'Aplikasi berhasil ditambahkan ke Rumah Besar BPS.');
    }

    /**
     * Update the specified application.
     */
    public function update(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'full_name' => 'nullable|string|max:255',
            'pj' => 'nullable|string|max:150',
            'category_id' => 'nullable|exists:app_categories,id',
            'type' => 'required|in:internal,external',
            'sub_group' => 'nullable|in:pst,sektoral,mitra',
            'link' => 'nullable|string|max:500',
            'guide_link' => 'nullable|string|max:500',
            'latar_belakang' => 'nullable|string',
            'proses_bisnis' => 'nullable|string',
            'badge_color' => 'required|string|max:50',
            'status' => 'required|in:active,template_development,maintenance',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $application->update($validated);

        return redirect()->route('admin.applications.index')->with('success', 'Data aplikasi berhasil diperbarui.');
    }

    /**
     * Toggle active status.
     */
    public function toggle(Application $application): RedirectResponse
    {
        $application->update(['is_active' => ! $application->is_active]);

        return redirect()->route('admin.applications.index')->with('success', 'Status keterlihatan aplikasi berhasil diubah.');
    }

    /**
     * Remove the specified application.
     */
    public function destroy(Application $application): RedirectResponse
    {
        $application->delete();

        return redirect()->route('admin.applications.index')->with('success', 'Aplikasi telah dihapus dari sistem.');
    }
}

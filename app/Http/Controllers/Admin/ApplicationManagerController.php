<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppCategory;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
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
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(4);
        $validated['order'] = $validated['order'] ?? (Application::max('order') + 1);

        if ($request->hasFile('logo')) {
            $uploadsDir = public_path('images/apps/uploads');
            File::ensureDirectoryExists($uploadsDir);

            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $filename = Str::slug($validated['name']).'-'.time().'-'.Str::random(4).'.'.$extension;
            $file->move($uploadsDir, $filename);

            $validated['icon_image'] = 'images/apps/uploads/'.$filename;
        }

        unset($validated['logo']);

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
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'remove_logo' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_logo')) {
            if ($application->icon_image && str_starts_with($application->icon_image, 'images/apps/uploads/')) {
                File::delete(public_path($application->icon_image));
            }
            $validated['icon_image'] = null;
        }

        if ($request->hasFile('logo')) {
            $uploadsDir = public_path('images/apps/uploads');
            File::ensureDirectoryExists($uploadsDir);

            if ($application->icon_image && str_starts_with($application->icon_image, 'images/apps/uploads/')) {
                File::delete(public_path($application->icon_image));
            }

            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $filename = Str::slug($validated['name']).'-'.time().'-'.Str::random(4).'.'.$extension;
            $file->move($uploadsDir, $filename);

            $validated['icon_image'] = 'images/apps/uploads/'.$filename;
        }

        unset($validated['logo'], $validated['remove_logo']);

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
        if ($application->icon_image && str_starts_with($application->icon_image, 'images/apps/uploads/')) {
            File::delete(public_path($application->icon_image));
        }

        $application->delete();

        return redirect()->route('admin.applications.index')->with('success', 'Aplikasi telah dihapus dari sistem.');
    }
}

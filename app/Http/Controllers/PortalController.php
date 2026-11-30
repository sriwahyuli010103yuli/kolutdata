<?php

namespace App\Http\Controllers;

use App\Models\AppCategory;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Display the main Rumah Inovasi BPS dashboard.
     */
    public function index(Request $request): View
    {
        $categories = AppCategory::with(['applications' => function ($query) {
            $query->where('is_active', true)->orderBy('order');
        }])->orderBy('order')->get();

        $activeType = $request->query('type', 'all');

        $query = Application::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('order');

        if ($activeType !== 'all' && in_array($activeType, ['internal', 'external'], true)) {
            $query->where('type', $activeType);
        }

        $applications = $query->get();
        $allApplications = Application::with('category')->where('is_active', true)->orderBy('order')->get();

        $pstApps = Application::where('is_active', true)
            ->where('type', 'external')
            ->where('sub_group', 'pst')
            ->orderBy('order')
            ->get();

        $pstTopApps = $pstApps->whereIn('slug', ['siul', 'laku'])->values();
        $pstBottomApps = $pstApps->whereNotIn('slug', ['siul', 'laku'])->values();

        $sektoralApps = Application::where('is_active', true)
            ->where('type', 'external')
            ->where('sub_group', 'sektoral')
            ->orderBy('order')
            ->get();

        $mitraApps = Application::where('is_active', true)
            ->where('type', 'external')
            ->where('sub_group', 'mitra')
            ->orderBy('order')
            ->get();

        $internalApps = Application::where('is_active', true)
            ->where('type', 'internal')
            ->orderBy('order')
            ->get();

        $stats = [
            'total' => $allApplications->count(),
            'internal' => $allApplications->where('type', 'internal')->count(),
            'external' => $allApplications->where('type', 'external')->count(),
            'pst' => $pstApps->count(),
            'sektoral' => $sektoralApps->count(),
            'mitra' => $mitraApps->count(),
            'active' => $allApplications->where('status', 'active')->count(),
            'development' => $allApplications->where('status', 'template_development')->count(),
        ];

        return view('portal.index', [
            'categories' => $categories,
            'applications' => $applications,
            'allApplications' => $allApplications,
            'pstApps' => $pstApps,
            'pstTopApps' => $pstTopApps,
            'pstBottomApps' => $pstBottomApps,
            'sektoralApps' => $sektoralApps,
            'mitraApps' => $mitraApps,
            'internalApps' => $internalApps,
            'activeType' => $activeType,
            'stats' => $stats,
        ]);
    }

    /**
     * Track click on an application card and redirect to its URL.
     */
    public function track(Application $application): RedirectResponse
    {
        $application->increment('click_count');

        if (! empty($application->link) && $application->link !== '#') {
            return redirect()->away($application->link);
        }

        return redirect()->route('portal.index')->with('notice', "Aplikasi {$application->name} masih dalam tahap penyiapan template/hosting.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CoverageLocation;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'projects' => Project::query()
                ->active()
                ->orderBy('sort_order')
                ->get(),
            'services' => Service::query()
                ->active()
                ->with('category')
                ->orderBy('sort_order')
                ->get(),
            'coverageLocations' => CoverageLocation::query()
                ->active()
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'services' => Service::query()
                ->active()
                ->with('category')
                ->orderBy('sort_order')
                ->get(),
            'categories' => ServiceCategory::query()
                ->active()
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function product(string $slug): View
    {
        $service = Service::query()
            ->active()
            ->with(['category', 'priceItems'])
            ->where('slug', $slug)
            ->first();

        abort_if($service === null, 404);

        return view('pages.product', [
            'service' => $service,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }
}

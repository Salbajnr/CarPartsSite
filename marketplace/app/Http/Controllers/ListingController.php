<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\VehicleMake;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    private const COUNTIES = [
        'Carlow','Cavan','Clare','Cork','Donegal','Dublin','Galway','Kerry',
        'Kildare','Kilkenny','Laois','Leitrim','Limerick','Longford','Louth',
        'Mayo','Meath','Monaghan','Offaly','Roscommon','Sligo','Tipperary',
        'Waterford','Westmeath','Wexford','Wicklow',
    ];

    public function index(Request $request)
    {
        $query = Listing::with(['user', 'images', 'category'])
            ->active();

        // Search
        if ($q = $request->get('q')) {
            $query->where(function ($qb) use ($q) {
                $qb->where('title', 'ilike', "%{$q}%")
                   ->orWhere('description', 'ilike', "%{$q}%");
            });
        }

        // Category filter
        if ($catSlug = $request->get('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $catSlug)
                ->orWhereHas('parent', fn ($pq) => $pq->where('slug', $catSlug))
            );
        }

        // Make filter
        if ($makeSlug = $request->get('make')) {
            $query->whereHas('compatibility.make', fn ($q) => $q->where('slug', $makeSlug));
        }

        // Price
        if ($min = $request->get('min_price')) {
            $query->where('price', '>=', (float) $min);
        }
        if ($max = $request->get('max_price')) {
            $query->where('price', '<=', (float) $max);
        }

        // Condition
        if ($condition = $request->get('condition')) {
            $query->where('condition', $condition);
        }

        // County
        if ($county = $request->get('county')) {
            $query->where('county', $county);
        }

        // Seller type
        if ($sellerType = $request->get('seller_type')) {
            $query->whereHas('user', fn ($q) => $q->where('seller_type', $sellerType));
        }

        // Options
        if ($request->boolean('has_warranty')) {
            $query->where('has_warranty', true);
        }
        if ($request->boolean('has_delivery')) {
            $query->where('has_delivery', true);
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'views'      => $query->orderByDesc('views_count'),
            default      => $query->orderByDesc('is_featured')->orderByDesc('published_at'),
        };

        $listings   = $query->paginate(24)->withQueryString();
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        $makes      = VehicleMake::orderBy('name')->get();
        $counties   = self::COUNTIES;

        // Active category name for display
        $activeCategory = null;
        if ($catSlug) {
            $activeCategory = Category::where('slug', $catSlug)->first();
        }

        return view('listings.index', compact(
            'listings', 'categories', 'makes', 'counties', 'sort', 'activeCategory'
        ));
    }

    public function show(Listing $listing)
    {
        abort_if($listing->status !== 'active', 404);

        $listing->increment('views_count');
        $listing->load([
            'user', 'user.dealer', 'images', 'category', 'category.parent',
            'compatibility.make', 'compatibility.model',
        ]);

        $related = Listing::active()
            ->where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->with(['user', 'images'])
            ->orderByDesc('is_featured')
            ->limit(6)
            ->get();

        $isFavorited = auth()->check()
            && auth()->user()->favorites()->where('listing_id', $listing->id)->exists();

        return view('listings.show', compact('listing', 'related', 'isFavorited'));
    }
}

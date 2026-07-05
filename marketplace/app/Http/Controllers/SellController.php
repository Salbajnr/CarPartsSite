<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\ListingVehicleCompatibility;
use App\Models\VehicleMake;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SellController extends Controller
{
    public function index()
    {
        $categories  = Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $makes       = VehicleMake::orderBy('name')->get();
        $makesWithModels = $makes->map(fn ($m) => [
            'id'     => $m->id,
            'name'   => $m->name,
            'models' => VehicleModel::where('make_id', $m->id)->orderBy('name')->get(['id', 'name'])->toArray(),
        ]);

        $counties = [
            'Carlow','Cavan','Clare','Cork','Donegal','Dublin','Galway','Kerry',
            'Kildare','Kilkenny','Laois','Leitrim','Limerick','Longford','Louth',
            'Mayo','Meath','Monaghan','Offaly','Roscommon','Sligo','Tipperary',
            'Waterford','Westmeath','Wexford','Wicklow',
        ];

        return view('sell.index', compact('categories', 'makes', 'makesWithModels', 'counties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|min:10|max:200',
            'description'    => 'required|string|min:30',
            'price'          => 'required|numeric|min:1',
            'original_price' => 'nullable|numeric|min:1',
            'condition'      => 'required|in:new,used,refurbished',
            'county'         => 'required|string',
            'town'           => 'nullable|string|max:100',
            'has_warranty'   => 'boolean',
            'warranty_months'=> 'nullable|integer|min:1|max:60',
            'has_delivery'   => 'boolean',
            'part_number'    => 'nullable|string|max:100',
            'make_id'        => 'nullable|exists:vehicle_makes,id',
            'model_id'       => 'nullable|exists:vehicle_models,id',
            'year_from'      => 'nullable|integer|min:1980|max:' . date('Y'),
            'year_to'        => 'nullable|integer|min:1980|max:' . (date('Y') + 1),
            'images.*'       => 'nullable|image|max:8192',
        ]);

        $listing = Listing::create([
            'user_id'        => auth()->id(),
            'category_id'    => $validated['category_id'],
            'title'          => $validated['title'],
            'slug'           => '',
            'description'    => $validated['description'],
            'price'          => $validated['price'],
            'original_price' => $validated['original_price'] ?? null,
            'condition'      => $validated['condition'],
            'county'         => $validated['county'],
            'town'           => $validated['town'] ?? null,
            'has_warranty'   => $request->boolean('has_warranty'),
            'warranty_months'=> $validated['warranty_months'] ?? null,
            'has_delivery'   => $request->boolean('has_delivery'),
            'part_number'    => $validated['part_number'] ?? null,
            'status'         => 'active',
            'published_at'   => now(),
        ]);

        // Images
        if ($request->hasFile('images')) {
            $sort = 0;
            foreach ($request->file('images') as $img) {
                $path = $img->store('listings/' . $listing->id, 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'path'       => '/storage/' . $path,
                    'sort_order' => $sort,
                    'is_cover'   => $sort === 0,
                ]);
                $sort++;
            }
        }

        // Vehicle compatibility
        if (!empty($validated['make_id'])) {
            ListingVehicleCompatibility::create([
                'listing_id' => $listing->id,
                'make_id'    => $validated['make_id'],
                'model_id'   => $validated['model_id'] ?? null,
                'year_from'  => $validated['year_from'] ?? null,
                'year_to'    => $validated['year_to'] ?? null,
            ]);
        }

        return redirect()->route('listings.show', $listing->slug)
            ->with('success', 'Your listing has been published!');
    }

    public function edit(Listing $listing)
    {
        abort_unless(auth()->id() === $listing->user_id, 403);
        $listing->load(['images', 'compatibility']);

        $categories      = Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get();
        $makes           = VehicleMake::orderBy('name')->get();
        $makesWithModels = $makes->map(fn ($m) => [
            'id'     => $m->id,
            'name'   => $m->name,
            'models' => VehicleModel::where('make_id', $m->id)->orderBy('name')->get(['id', 'name'])->toArray(),
        ]);
        $counties = [
            'Carlow','Cavan','Clare','Cork','Donegal','Dublin','Galway','Kerry',
            'Kildare','Kilkenny','Laois','Leitrim','Limerick','Longford','Louth',
            'Mayo','Meath','Monaghan','Offaly','Roscommon','Sligo','Tipperary',
            'Waterford','Westmeath','Wexford','Wicklow',
        ];

        return view('sell.edit', compact('listing', 'categories', 'makes', 'makesWithModels', 'counties'));
    }

    public function update(Request $request, Listing $listing)
    {
        abort_unless(auth()->id() === $listing->user_id, 403);

        $validated = $request->validate([
            'title'          => 'required|string|min:10|max:200',
            'description'    => 'required|string|min:30',
            'price'          => 'required|numeric|min:1',
            'original_price' => 'nullable|numeric|min:1',
            'condition'      => 'required|in:new,used,refurbished',
            'county'         => 'required|string',
            'town'           => 'nullable|string|max:100',
            'has_warranty'   => 'boolean',
            'warranty_months'=> 'nullable|integer|min:1|max:60',
            'has_delivery'   => 'boolean',
        ]);

        $listing->update([
            ...$validated,
            'has_warranty' => $request->boolean('has_warranty'),
            'has_delivery' => $request->boolean('has_delivery'),
        ]);

        return redirect()->route('account.index')
            ->with('success', 'Listing updated successfully.');
    }

    public function destroy(Listing $listing)
    {
        abort_unless(auth()->id() === $listing->user_id, 403);
        $listing->delete();
        return redirect()->route('account.index')->with('success', 'Listing deleted.');
    }

    public function toggleStatus(Listing $listing)
    {
        abort_unless(auth()->id() === $listing->user_id, 403);
        $listing->update(['status' => $listing->status === 'active' ? 'paused' : 'active']);
        return back()->with('success', 'Listing status updated.');
    }
}

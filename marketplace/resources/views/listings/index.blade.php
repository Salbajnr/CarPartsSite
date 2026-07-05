@extends('layouts.app')
@section('title', ($activeCategory ? $activeCategory->name . ' — ' : '') . 'Browse Car Parts')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">

    {{-- Page header --}}
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-gray-900">
            {{ $activeCategory ? $activeCategory->name : 'Car Parts for Sale' }}
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            {{ number_format($listings->total()) }} {{ Str::plural('listing', $listings->total()) }} found
            @if(request('q')) for "<strong class="text-gray-700">{{ request('q') }}</strong>"@endif
        </p>
    </div>

    {{-- Active filter chips --}}
    @php
        $activeFilters = array_filter([
            'category'     => request('category'),
            'make'         => request('make'),
            'condition'    => request('condition'),
            'county'       => request('county'),
            'seller_type'  => request('seller_type'),
            'min_price'    => request('min_price') ? '€' . request('min_price') . '+' : null,
            'max_price'    => request('max_price') ? 'up to €' . request('max_price') : null,
            'has_warranty' => request('has_warranty') ? 'Warranty' : null,
            'has_delivery' => request('has_delivery') ? 'Delivery' : null,
        ]);
    @endphp
    @if(count($activeFilters) > 0)
    <div class="flex flex-wrap gap-2 mb-4">
        @foreach($activeFilters as $key => $val)
        <a href="{{ request()->fullUrlWithoutQuery($key) }}"
           class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-3 py-1.5 rounded-full hover:bg-blue-100 transition-colors">
            {{ $val }}
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </a>
        @endforeach
        <a href="{{ route('listings.index') }}{{ request('q') ? '?q=' . request('q') : '' }}" class="text-xs text-gray-500 hover:text-gray-700 underline py-1.5">Clear all filters</a>
    </div>
    @endif

    <div class="flex gap-6">

        {{-- ===== SIDEBAR ===== --}}
        <aside class="hidden lg:block w-64 flex-shrink-0">
            <x-filter-sidebar
                :categories="$categories"
                :makes="$makes"
                :counties="$counties"
                :filters="request()->all()"
            />
        </aside>

        {{-- ===== MAIN AREA ===== --}}
        <div class="flex-1 min-w-0">

            {{-- Sort bar + mobile filter toggle --}}
            <div class="flex items-center justify-between mb-4 gap-3">
                {{-- Mobile filter button --}}
                <button onclick="document.getElementById('mobile-filters').classList.toggle('hidden')"
                        class="lg:hidden flex items-center gap-2 bg-white border border-gray-200 text-sm font-medium text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filters
                    @if(count($activeFilters))
                    <span class="bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ count($activeFilters) }}</span>
                    @endif
                </button>

                {{-- Sort dropdown --}}
                <form method="GET" action="{{ route('listings.index') }}" class="flex items-center gap-2 ml-auto">
                    @foreach(request()->except('sort') as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <label class="text-sm text-gray-500">Sort:</label>
                    <select name="sort" onchange="this.form.submit()"
                            class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-700">
                        <option value="newest"     {{ $sort === 'newest'     ? 'selected' : '' }}>Newest First</option>
                        <option value="price_low"  {{ $sort === 'price_low'  ? 'selected' : '' }}>Price: Low → High</option>
                        <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Price: High → Low</option>
                        <option value="views"      {{ $sort === 'views'      ? 'selected' : '' }}>Most Viewed</option>
                    </select>
                </form>
            </div>

            {{-- Mobile filter panel --}}
            <div id="mobile-filters" class="hidden lg:hidden mb-4">
                <x-filter-sidebar :categories="$categories" :makes="$makes" :counties="$counties" :filters="request()->all()" />
            </div>

            {{-- Listing grid --}}
            @if($listings->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($listings as $listing)
                <x-listing-card :listing="$listing" />
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8 flex justify-center">
                {{ $listings->links() }}
            </div>
            @else
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No listings found</h3>
                <p class="text-gray-500 mb-4">Try adjusting your filters or search terms.</p>
                <a href="{{ route('listings.index') }}" class="text-blue-600 font-medium hover:underline">Browse all parts</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

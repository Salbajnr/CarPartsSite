@props(['categories', 'makes', 'counties', 'filters' => []])
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden" x-data="{
    catOpen: true, makeOpen: true, priceOpen: true, conditionOpen: true, locationOpen: true, sellerOpen: false, deliveryOpen: false
}">
    {{-- Header --}}
    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-900 text-sm">Filters</h2>
        @if(array_filter($filters))
        <a href="{{ route('listings.index') }}" class="text-xs text-blue-600 hover:text-blue-700 font-medium">Clear all</a>
        @endif
    </div>

    <form action="{{ route('listings.index') }}" method="GET" id="filter-form">
        @if(request('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
        @endif
        @if(request('sort'))
        <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif

        {{-- Category --}}
        <div class="border-b border-gray-100">
            <button type="button" @click="catOpen = !catOpen" class="w-full px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 hover:bg-gray-50">
                Category
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="catOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="catOpen" class="px-4 pb-3 space-y-1 max-h-64 overflow-y-auto scrollbar-thin">
                @foreach($categories as $cat)
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="radio" name="category" value="{{ $cat->slug }}"
                           {{ request('category') === $cat->slug ? 'checked' : '' }}
                           onchange="document.getElementById('filter-form').submit()"
                           class="text-blue-600 rounded-full">
                    <span class="text-sm text-gray-700 group-hover:text-blue-600 flex-1">{{ $cat->name }}</span>
                    <span class="text-xs text-gray-400">{{ $cat->listings_count ?? '' }}</span>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Vehicle Make --}}
        <div class="border-b border-gray-100">
            <button type="button" @click="makeOpen = !makeOpen" class="w-full px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 hover:bg-gray-50">
                Vehicle Make
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="makeOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="makeOpen" class="px-4 pb-3 max-h-56 overflow-y-auto scrollbar-thin space-y-1">
                @foreach($makes as $make)
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="radio" name="make" value="{{ $make->slug }}"
                           {{ request('make') === $make->slug ? 'checked' : '' }}
                           onchange="document.getElementById('filter-form').submit()"
                           class="text-blue-600">
                    <span class="text-sm text-gray-700 group-hover:text-blue-600">{{ $make->name }}</span>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Price --}}
        <div class="border-b border-gray-100">
            <button type="button" @click="priceOpen = !priceOpen" class="w-full px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 hover:bg-gray-50">
                Price
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="priceOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="priceOpen" class="px-4 pb-3 space-y-2">
                <div class="flex items-center gap-2">
                    <div class="flex-1">
                        <label class="text-xs text-gray-500">Min €</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0"
                               class="w-full mt-0.5 px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <span class="text-gray-400 mt-4">–</span>
                    <div class="flex-1">
                        <label class="text-xs text-gray-500">Max €</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Any"
                               class="w-full mt-0.5 px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Condition --}}
        <div class="border-b border-gray-100">
            <button type="button" @click="conditionOpen = !conditionOpen" class="w-full px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 hover:bg-gray-50">
                Condition
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="conditionOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="conditionOpen" class="px-4 pb-3 space-y-1">
                @foreach(['new' => 'New', 'used' => 'Used', 'refurbished' => 'Refurbished'] as $val => $label)
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="condition" value="{{ $val }}"
                           {{ request('condition') === $val ? 'checked' : '' }}
                           onchange="document.getElementById('filter-form').submit()"
                           class="text-blue-600">
                    <span class="text-sm text-gray-700">{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Location --}}
        <div class="border-b border-gray-100">
            <button type="button" @click="locationOpen = !locationOpen" class="w-full px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 hover:bg-gray-50">
                Location
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="locationOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="locationOpen" class="px-4 pb-3">
                <select name="county" onchange="document.getElementById('filter-form').submit()"
                        class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700">
                    <option value="">All Ireland</option>
                    @foreach($counties as $county)
                    <option value="{{ $county }}" {{ request('county') === $county ? 'selected' : '' }}>{{ $county }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Seller type --}}
        <div class="border-b border-gray-100">
            <button type="button" @click="sellerOpen = !sellerOpen" class="w-full px-4 py-3 flex items-center justify-between text-sm font-medium text-gray-700 hover:bg-gray-50">
                Seller Type
                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="sellerOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="sellerOpen" class="px-4 pb-3 space-y-1">
                @foreach(['private' => 'Private Seller', 'dealer' => 'Dealer', 'franchise' => 'Trusted Dealership'] as $val => $label)
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="seller_type" value="{{ $val }}"
                           {{ request('seller_type') === $val ? 'checked' : '' }}
                           onchange="document.getElementById('filter-form').submit()"
                           class="text-blue-600">
                    <span class="text-sm text-gray-700">{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Options --}}
        <div class="px-4 py-3 space-y-2">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="has_warranty" value="1"
                       {{ request('has_warranty') ? 'checked' : '' }}
                       onchange="document.getElementById('filter-form').submit()"
                       class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Has Warranty</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="has_delivery" value="1"
                       {{ request('has_delivery') ? 'checked' : '' }}
                       onchange="document.getElementById('filter-form').submit()"
                       class="rounded text-blue-600">
                <span class="text-sm text-gray-700">Delivery Available</span>
            </label>
        </div>

        {{-- Apply button --}}
        <div class="px-4 pb-4">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm transition-colors">
                Apply Filters
            </button>
        </div>
    </form>
</div>

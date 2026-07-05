@props(['listing', 'favorited' => false])
@php
    $cover = $listing->images->firstWhere('is_cover', true) ?? $listing->images->first();
    $isFav = $favorited || (auth()->check() && auth()->user()->favorites()->where('listing_id', $listing->id)->exists());
@endphp
<div class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden group flex flex-col {{ $listing->is_featured ? 'ring-2 ring-amber-400 ring-offset-1' : '' }}">
    {{-- Featured ribbon --}}
    @if($listing->is_featured)
    <div class="bg-amber-400 text-amber-900 text-xs font-bold px-3 py-0.5 text-center tracking-wide">
        ⭐ FEATURED
    </div>
    @endif

    {{-- Image area --}}
    <a href="{{ route('listings.show', $listing->slug) }}" class="block relative aspect-[4/3] bg-gray-100 overflow-hidden flex-shrink-0">
        @if($cover)
            <img src="{{ $cover->url }}" alt="{{ $listing->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 ease-out"
                 loading="lazy">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        @endif

        {{-- Photo count pill --}}
        @if($listing->images->count() > 1)
        <div class="absolute bottom-2 left-2 bg-black/60 text-white text-xs px-2 py-0.5 rounded-full flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            {{ $listing->images->count() }}
        </div>
        @endif

        {{-- Condition badge --}}
        @if($listing->condition === 'new')
        <div class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">NEW</div>
        @endif

        {{-- Favorite button --}}
        @auth
        <form method="POST" action="{{ route('favorites.toggle', $listing) }}" class="absolute top-2 right-2">
            @csrf
            <button type="submit" class="w-8 h-8 bg-white/90 hover:bg-white rounded-full flex items-center justify-center shadow-sm transition-colors" onclick="event.stopPropagation()">
                <svg class="w-4 h-4 {{ $isFav ? 'text-red-500' : 'text-gray-400' }} transition-colors"
                     fill="{{ $isFav ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </button>
        </form>
        @endauth
    </a>

    {{-- Content --}}
    <div class="p-3 flex flex-col flex-1">
        {{-- Title --}}
        <a href="{{ route('listings.show', $listing->slug) }}" class="block flex-1">
            <h3 class="font-semibold text-gray-900 text-sm leading-snug line-clamp-2 hover:text-blue-600 transition-colors">
                {{ $listing->title }}
            </h3>
        </a>

        {{-- Location + time --}}
        <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            {{ $listing->county }}
            <span class="text-gray-300">·</span>
            {{ $listing->published_at?->diffForHumans() ?? 'Recently' }}
        </p>

        {{-- Price --}}
        <div class="mt-2 flex items-baseline gap-2">
            <span class="text-lg font-bold text-gray-900">{{ $listing->formatted_price }}</span>
            @if($listing->original_price && $listing->original_price > $listing->price)
            <span class="text-sm text-gray-400 line-through">{{ $listing->formatted_original_price }}</span>
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-1.5 py-0.5 rounded">
                -{{ round(($listing->original_price - $listing->price) / $listing->original_price * 100) }}%
            </span>
            @endif
        </div>

        {{-- Seller + rating row --}}
        <div class="mt-2 flex items-center gap-2 flex-wrap">
            <x-seller-badge :type="$listing->user->seller_type" />
            @if($listing->user->rating_count > 0)
            <x-star-rating :rating="$listing->user->rating_avg" :count="$listing->user->rating_count" />
            @endif
        </div>

        {{-- Tags --}}
        @if($listing->has_warranty || $listing->has_delivery)
        <div class="mt-2 flex flex-wrap gap-1">
            @if($listing->has_warranty)
            <span class="inline-flex items-center gap-0.5 text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full">
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Warranty
            </span>
            @endif
            @if($listing->has_delivery)
            <span class="inline-flex items-center gap-0.5 text-xs bg-purple-50 text-purple-700 px-2 py-0.5 rounded-full">
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                Delivery
            </span>
            @endif
        </div>
        @endif
    </div>
</div>

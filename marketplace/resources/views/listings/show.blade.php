@extends('layouts.app')
@section('title', $listing->title)
@section('description', Str::limit(strip_tags($listing->description), 160))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-5">
        <a href="{{ route('listings.index') }}" class="hover:text-blue-600">Browse Parts</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        @if($listing->category?->parent)
        <a href="{{ route('listings.index') }}?category={{ $listing->category->parent->slug }}" class="hover:text-blue-600">{{ $listing->category->parent->name }}</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        @endif
        @if($listing->category)
        <a href="{{ route('listings.index') }}?category={{ $listing->category->slug }}" class="hover:text-blue-600">{{ $listing->category->name }}</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        @endif
        <span class="text-gray-700 truncate max-w-xs">{{ Str::limit($listing->title, 50) }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- ===== LEFT COLUMN ===== --}}
        <div class="flex-1 min-w-0">

            {{-- Image Gallery --}}
            @if($listing->images->count() > 0)
            <div x-data="{ active: 0 }" class="mb-6">
                {{-- Main image --}}
                <div class="relative rounded-xl overflow-hidden bg-gray-100 aspect-[16/9]">
                    @foreach($listing->images as $i => $img)
                    <img x-show="active === {{ $i }}" src="{{ $img->url }}" alt="{{ $listing->title }} image {{ $i + 1 }}"
                         class="w-full h-full object-cover" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                    @endforeach

                    {{-- Nav arrows --}}
                    @if($listing->images->count() > 1)
                    <button @click="active = active > 0 ? active - 1 : {{ $listing->images->count() - 1 }}"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 hover:bg-white rounded-full flex items-center justify-center shadow-md transition-colors">
                        <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button @click="active = active < {{ $listing->images->count() - 1 }} ? active + 1 : 0"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 hover:bg-white rounded-full flex items-center justify-center shadow-md transition-colors">
                        <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>

                    {{-- Counter pill --}}
                    <div class="absolute bottom-3 right-3 bg-black/60 text-white text-xs px-2.5 py-1 rounded-full">
                        <span x-text="active + 1"></span>/{{ $listing->images->count() }}
                    </div>
                    @endif
                </div>

                {{-- Thumbnail strip --}}
                @if($listing->images->count() > 1)
                <div class="flex gap-2 mt-3 overflow-x-auto pb-1">
                    @foreach($listing->images as $i => $img)
                    <button @click="active = {{ $i }}"
                            :class="active === {{ $i }} ? 'ring-2 ring-blue-600 ring-offset-1' : 'ring-1 ring-gray-200'"
                            class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden transition-all">
                        <img src="{{ $img->url }}" alt="" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>
            @else
            <div class="rounded-xl bg-gray-100 aspect-[16/9] flex items-center justify-center mb-6">
                <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            @endif

            {{-- Title + Price (mobile) --}}
            <div class="lg:hidden mb-5">
                <div class="flex items-start justify-between gap-3">
                    <h1 class="text-xl font-bold text-gray-900 leading-snug">{{ $listing->title }}</h1>
                    @if($listing->is_featured)
                    <span class="flex-shrink-0 bg-amber-100 text-amber-800 text-xs font-bold px-2.5 py-1 rounded-full">⭐ FEATURED</span>
                    @endif
                </div>
                <div class="flex items-baseline gap-3 mt-2">
                    <span class="text-3xl font-bold text-gray-900">{{ $listing->formatted_price }}</span>
                    @if($listing->original_price)
                    <span class="text-lg text-gray-400 line-through">{{ $listing->formatted_original_price }}</span>
                    @endif
                </div>
            </div>

            {{-- Key specs --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
                <h2 class="font-semibold text-gray-900 mb-4">Key Details</h2>
                <dl class="grid grid-cols-2 gap-x-6 gap-y-3">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Condition</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-gray-900 capitalize">{{ $listing->condition }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Location</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-gray-900">{{ $listing->town ? $listing->town . ', ' : '' }}{{ $listing->county }}</dd>
                    </div>
                    @if($listing->part_number)
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Part Number</dt>
                        <dd class="mt-0.5 text-sm font-mono text-gray-900">{{ $listing->part_number }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Listed</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-gray-900">{{ $listing->published_at?->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Views</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-gray-900">{{ number_format($listing->views_count) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Delivery</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-gray-900">{{ $listing->has_delivery ? 'Available' : 'Collection only' }}</dd>
                    </div>
                    @if($listing->has_warranty)
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Warranty</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-green-700">{{ $listing->warranty_months }} month{{ $listing->warranty_months > 1 ? 's' : '' }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Vehicle Compatibility --}}
            @if($listing->compatibility->count() > 0)
            <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
                <h2 class="font-semibold text-gray-900 mb-3">Compatible Vehicles</h2>
                <div class="space-y-2">
                    @foreach($listing->compatibility as $compat)
                    <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-4 py-3">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path>
                        </svg>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">{{ $compat->make?->name }} {{ $compat->model?->name }}</p>
                            @if($compat->year_from || $compat->year_to)
                            <p class="text-xs text-gray-500">{{ $compat->year_from }}–{{ $compat->year_to }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Description --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
                <h2 class="font-semibold text-gray-900 mb-3">Description</h2>
                <div class="prose prose-sm text-gray-700 max-w-none whitespace-pre-line leading-relaxed">{{ $listing->description }}</div>
            </div>

            {{-- Related listings --}}
            @if($related->count() > 0)
            <div class="mb-5">
                <h2 class="font-bold text-gray-900 text-lg mb-4">Similar Parts</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($related as $rel)
                    <x-listing-card :listing="$rel" />
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- ===== RIGHT COLUMN (sticky sidebar) ===== --}}
        <aside class="w-full lg:w-80 flex-shrink-0">
            <div class="lg:sticky lg:top-20 space-y-4">

                {{-- Price card --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5 hidden lg:block">
                    @if($listing->is_featured)
                    <div class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full mb-3">⭐ Featured Listing</div>
                    @endif
                    <h1 class="text-xl font-bold text-gray-900 leading-snug mb-3">{{ $listing->title }}</h1>
                    <div class="flex items-baseline gap-3">
                        <span class="text-3xl font-bold text-gray-900">{{ $listing->formatted_price }}</span>
                        @if($listing->original_price)
                        <span class="text-lg text-gray-400 line-through">{{ $listing->formatted_original_price }}</span>
                        @endif
                    </div>
                    @if($listing->has_warranty || $listing->has_delivery)
                    <div class="flex flex-wrap gap-2 mt-3">
                        @if($listing->has_warranty)
                        <span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full font-medium">✓ Warranty {{ $listing->warranty_months }}mo</span>
                        @endif
                        @if($listing->has_delivery)
                        <span class="text-xs bg-purple-50 text-purple-700 px-2.5 py-1 rounded-full font-medium">✓ Delivery available</span>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- Seller card --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold text-lg flex-shrink-0">
                            {{ strtoupper(substr($listing->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-900 truncate">{{ $listing->user->name }}</p>
                            <x-seller-badge :type="$listing->user->seller_type" size="sm" />
                        </div>
                        @if($listing->user->is_verified)
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0 ml-auto" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        @endif
                    </div>

                    @if($listing->user->rating_count > 0)
                    <div class="flex items-center gap-2 mb-4 pb-4 border-b border-gray-100">
                        <x-star-rating :rating="$listing->user->rating_avg" :count="$listing->user->rating_count" size="md" />
                    </div>
                    @endif

                    @if($listing->user->dealer)
                    <div class="text-sm text-gray-600 mb-4 pb-4 border-b border-gray-100">
                        <p class="font-semibold text-gray-800">{{ $listing->user->dealer->business_name }}</p>
                        @if($listing->user->dealer->address)
                        <p class="mt-0.5 flex items-start gap-1">
                            <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            {{ $listing->user->dealer->address }}
                        </p>
                        @endif
                    </div>
                    @endif

                    {{-- Contact / Message form --}}
                    @auth
                    @if($listing->user_id !== auth()->id())
                    <div x-data="{ showForm: false }">
                        <button @click="showForm = !showForm"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors text-center">
                            Send Message
                        </button>
                        <div x-show="showForm" x-cloak class="mt-3">
                            <form method="POST" action="{{ route('messages.store', $listing) }}">
                                @csrf
                                <textarea name="body" rows="4" required minlength="10"
                                          placeholder="Hi, I'm interested in this part. Is it still available?"
                                          class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
                                <button type="submit" class="mt-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm transition-colors">
                                    Send
                                </button>
                            </form>
                        </div>
                    </div>
                    @elseif($listing->user_id === auth()->id())
                    <div class="text-center text-sm text-gray-500 py-2">This is your listing</div>
                    <a href="{{ route('sell.edit', $listing) }}" class="w-full mt-2 border border-gray-300 text-gray-700 font-medium py-2 rounded-lg text-sm hover:bg-gray-50 transition-colors text-center block">Edit Listing</a>
                    @endif
                    @else
                    <a href="{{ route('login') }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors text-center block">
                        Log in to Contact Seller
                    </a>
                    @endauth

                    {{-- Action buttons --}}
                    <div class="flex items-center gap-2 mt-3">
                        {{-- Favorite --}}
                        @auth
                        <form method="POST" action="{{ route('favorites.toggle', $listing) }}" class="flex-1">
                            @csrf
                            <button class="w-full flex items-center justify-center gap-2 border border-gray-200 text-gray-700 hover:text-red-500 hover:border-red-300 py-2 rounded-lg text-sm font-medium transition-colors">
                                <svg class="w-4 h-4 {{ $isFavorited ? 'text-red-500' : '' }}" fill="{{ $isFavorited ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                {{ $isFavorited ? 'Saved' : 'Save' }}
                            </button>
                        </form>
                        @endauth

                        {{-- Share --}}
                        <button onclick="navigator.share ? navigator.share({ title: '{{ addslashes($listing->title) }}', url: window.location.href }) : navigator.clipboard.writeText(window.location.href)"
                                class="flex-1 flex items-center justify-center gap-2 border border-gray-200 text-gray-700 hover:bg-gray-50 py-2 rounded-lg text-sm font-medium transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                            Share
                        </button>
                    </div>

                    {{-- Dealer storefront link --}}
                    @if($listing->user->dealer)
                    <a href="{{ route('dealers.show', $listing->user->dealer->slug) }}" class="mt-3 block w-full text-center text-sm text-blue-600 hover:text-blue-700 font-medium py-2 border border-blue-100 rounded-lg hover:bg-blue-50 transition-colors">
                        View all ads from {{ $listing->user->dealer->business_name }}
                    </a>
                    @endif

                    {{-- Report --}}
                    <div class="mt-3 text-center">
                        <a href="#" class="text-xs text-gray-400 hover:text-red-500 transition-colors">Report this listing</a>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Dispatch success toast if session success
@if(session('success'))
document.addEventListener('DOMContentLoaded', () => {
    window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: '{{ addslashes(session('success')) }}' } }));
});
@endif
</script>
@endpush

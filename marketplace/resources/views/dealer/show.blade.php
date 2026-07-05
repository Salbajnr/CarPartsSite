@extends('layouts.app')
@section('title', $dealer->business_name . ' — Dealer')

@section('content')
{{-- Dealer banner --}}
<div class="bg-gradient-to-br from-blue-700 to-blue-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <div class="flex items-center gap-5">
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center text-white font-bold text-3xl flex-shrink-0 border-2 border-white/30">
                {{ strtoupper(substr($dealer->business_name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-1">
                    <h1 class="text-2xl font-bold">{{ $dealer->business_name }}</h1>
                    @if($dealer->user->is_verified)
                    <svg class="w-6 h-6 text-blue-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    @endif
                </div>
                <x-seller-badge :type="$dealer->user->seller_type" size="lg" />
                <div class="flex flex-wrap items-center gap-4 mt-3 text-blue-200 text-sm">
                    @if($dealer->county)
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        {{ $dealer->town ? $dealer->town . ', ' : '' }}{{ $dealer->county }}
                    </span>
                    @endif
                    @if($dealer->phone)
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        {{ $dealer->phone }}
                    </span>
                    @endif
                    @if($dealer->user->rating_count > 0)
                    <span class="flex items-center gap-1.5">
                        <x-star-rating :rating="$dealer->user->rating_avg" :count="$dealer->user->rating_count" size="md" />
                    </span>
                    @endif
                </div>
            </div>
        </div>

        @if($dealer->description)
        <p class="mt-5 text-blue-100 text-sm leading-relaxed max-w-3xl">{{ $dealer->description }}</p>
        @endif
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    {{-- Opening hours & info bar --}}
    @if($dealer->opening_hours || $dealer->address || $dealer->website)
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        @if($dealer->opening_hours)
        <div>
            <h3 class="font-semibold text-gray-900 text-sm mb-2">Opening Hours</h3>
            <dl class="space-y-1">
                @foreach($dealer->opening_hours as $days => $hours)
                <div class="flex items-center justify-between text-sm">
                    <dt class="text-gray-600">{{ $days }}</dt>
                    <dd class="font-medium text-gray-900">{{ $hours }}</dd>
                </div>
                @endforeach
            </dl>
        </div>
        @endif
        @if($dealer->address)
        <div>
            <h3 class="font-semibold text-gray-900 text-sm mb-2">Address</h3>
            <p class="text-sm text-gray-600 leading-relaxed">{{ $dealer->address }}</p>
        </div>
        @endif
        @if($dealer->website)
        <div>
            <h3 class="font-semibold text-gray-900 text-sm mb-2">Website</h3>
            <a href="{{ $dealer->website }}" target="_blank" rel="noopener" class="text-sm text-blue-600 hover:text-blue-700 font-medium break-all">{{ $dealer->website }}</a>
        </div>
        @endif
    </div>
    @endif

    {{-- Category filter tabs --}}
    @if($categories->count() > 0)
    <div class="flex gap-2 mb-6 overflow-x-auto pb-1">
        <a href="{{ route('dealers.show', $dealer->slug) }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition-colors {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-blue-300 hover:text-blue-600' }}">
            All Parts
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('dealers.show', $dealer->slug) }}?category={{ $cat->slug }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition-colors {{ request('category') === $cat->slug ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-blue-300 hover:text-blue-600' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>
    @endif

    {{-- Listings count --}}
    <div class="flex items-center justify-between mb-5">
        <p class="text-sm text-gray-600">
            <span class="font-semibold text-gray-900">{{ $listings->total() }}</span> {{ Str::plural('listing', $listings->total()) }} available
        </p>
    </div>

    {{-- Listing grid --}}
    @if($listings->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($listings as $listing)
        <x-listing-card :listing="$listing" />
        @endforeach
    </div>
    {{ $listings->links() }}
    @else
    <div class="text-center py-16 text-gray-500">No listings in this category.</div>
    @endif
</div>
@endsection

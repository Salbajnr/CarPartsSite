@extends('layouts.app')
@section('title', 'Dealers')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-7">
        <h1 class="text-2xl font-bold text-gray-900">Car Part Dealers</h1>
        <p class="text-gray-500 mt-1">Professional dealers and trusted dealerships across Ireland</p>
    </div>

    @if($dealers->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($dealers as $dealer)
        <a href="{{ route('dealers.show', $dealer->slug) }}" class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-md hover:border-blue-200 transition-all group">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center text-blue-700 font-bold text-xl flex-shrink-0">
                    {{ strtoupper(substr($dealer->business_name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $dealer->business_name }}</h3>
                    <x-seller-badge :type="$dealer->user->seller_type" />
                </div>
            </div>
            @if($dealer->description)
            <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $dealer->description }}</p>
            @endif
            <div class="flex items-center gap-4 text-xs text-gray-500">
                @if($dealer->county)
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    {{ $dealer->county }}
                </span>
                @endif
                @if($dealer->user->rating_count > 0)
                <x-star-rating :rating="$dealer->user->rating_avg" :count="$dealer->user->rating_count" />
                @endif
            </div>
        </a>
        @endforeach
    </div>
    {{ $dealers->links() }}
    @else
    <div class="text-center py-20 text-gray-500">No dealers registered yet.</div>
    @endif
</div>
@endsection

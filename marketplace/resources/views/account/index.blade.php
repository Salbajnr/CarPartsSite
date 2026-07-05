@extends('layouts.app')
@section('title', 'My Account')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-7">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Account</h1>
            <p class="text-gray-500 text-sm mt-0.5">{{ auth()->user()->email }}</p>
        </div>
        <a href="{{ route('sell.index') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg transition-colors text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Place New Ad
        </a>
    </div>

    {{-- Tab nav --}}
    <div class="border-b border-gray-200 mb-7">
        <nav class="flex gap-0 -mb-px overflow-x-auto">
            @php $currentTab = request('tab', 'ads'); @endphp
            @foreach(['ads' => ['label' => 'My Ads', 'count' => $myListings->total()], 'saved' => ['label' => 'Saved', 'count' => $savedListings->total()], 'messages' => ['label' => 'Messages', 'count' => $unreadCount, 'badge' => true]] as $tabKey => $tabCfg)
            <a href="{{ route('account.index') }}?tab={{ $tabKey }}"
               class="flex items-center gap-2 px-5 py-3 text-sm font-medium whitespace-nowrap border-b-2 transition-colors {{ $currentTab === $tabKey ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                {{ $tabCfg['label'] }}
                @if(isset($tabCfg['badge']) && $tabCfg['count'] > 0)
                <span class="bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 min-w-5 text-center">{{ $tabCfg['count'] }}</span>
                @elseif($tabCfg['count'] > 0)
                <span class="bg-gray-100 text-gray-600 text-xs rounded-full px-2 py-0.5">{{ $tabCfg['count'] }}</span>
                @endif
            </a>
            @endforeach
        </nav>
    </div>

    {{-- ======== MY ADS TAB ======== --}}
    @if($currentTab === 'ads')
    @if($myListings->count() > 0)
    <div class="space-y-3">
        @foreach($myListings as $listing)
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-4">
            {{-- Thumbnail --}}
            <div class="w-20 h-20 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                @php $img = $listing->images->first(); @endphp
                @if($img)
                <img src="{{ $img->url }}" alt="" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <a href="{{ route('listings.show', $listing->slug) }}" class="font-semibold text-gray-900 hover:text-blue-600 truncate block">{{ $listing->title }}</a>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-sm font-bold text-gray-900">{{ $listing->formatted_price }}</span>
                    <span class="text-xs text-gray-500">{{ $listing->views_count }} views</span>
                    <span class="text-xs {{ $listing->status === 'active' ? 'text-green-600' : 'text-amber-600' }} font-medium capitalize">● {{ $listing->status }}</span>
                </div>
                <p class="text-xs text-gray-400 mt-0.5">{{ $listing->category?->name }} · {{ $listing->published_at?->format('d M Y') }}</p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('sell.edit', $listing) }}" class="text-sm text-gray-600 hover:text-blue-600 font-medium px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">Edit</a>
                <form method="POST" action="{{ route('sell.toggle', $listing) }}">
                    @csrf @method('PATCH')
                    <button class="text-sm text-gray-600 hover:text-amber-600 font-medium px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-amber-50 transition-colors">
                        {{ $listing->status === 'active' ? 'Pause' : 'Activate' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('sell.destroy', $listing) }}" onsubmit="return confirm('Delete this listing?')">
                    @csrf @method('DELETE')
                    <button class="text-sm text-red-500 hover:text-red-600 font-medium px-3 py-1.5 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    {{ $myListings->appends(['tab' => 'ads'])->links() }}
    @else
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-700 mb-2">No listings yet</h3>
        <p class="text-gray-500 mb-5">Start selling your car parts today</p>
        <a href="{{ route('sell.index') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Place Your First Ad
        </a>
    </div>
    @endif

    {{-- ======== SAVED TAB ======== --}}
    @elseif($currentTab === 'saved')
    @if($savedListings->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($savedListings as $fav)
        @if($fav->listing)
        <x-listing-card :listing="$fav->listing" :favorited="true" />
        @endif
        @endforeach
    </div>
    {{ $savedListings->appends(['tab' => 'saved'])->links() }}
    @else
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-700 mb-2">No saved listings</h3>
        <p class="text-gray-500 mb-5">Heart listings to save them for later</p>
        <a href="{{ route('listings.index') }}" class="text-blue-600 font-medium hover:underline">Browse parts</a>
    </div>
    @endif

    {{-- ======== MESSAGES TAB ======== --}}
    @elseif($currentTab === 'messages')
    @if($messages->count() > 0)
    <div class="space-y-2">
        @foreach($messages as $message)
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-start gap-4 {{ is_null($message->read_at) ? 'bg-blue-50 border-blue-200' : '' }}">
            {{-- Avatar --}}
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold flex-shrink-0">
                {{ strtoupper(substr($message->sender->name, 0, 1)) }}
            </div>
            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="font-semibold text-gray-900 text-sm">{{ $message->sender->name }}</span>
                    @if(is_null($message->read_at))
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    @endif
                    <span class="text-xs text-gray-400 ml-auto">{{ $message->created_at->diffForHumans() }}</span>
                </div>
                @if($message->listing)
                <p class="text-xs text-blue-600 mb-1">Re: <a href="{{ route('listings.show', $message->listing->slug) }}" class="hover:underline">{{ Str::limit($message->listing->title, 60) }}</a></p>
                @endif
                <p class="text-sm text-gray-700 line-clamp-2">{{ $message->body }}</p>
            </div>
        </div>
        @endforeach
    </div>
    {{ $messages->appends(['tab' => 'messages'])->links() }}
    @else
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-700 mb-2">No messages yet</h3>
        <p class="text-gray-500">Messages from buyers will appear here</p>
    </div>
    @endif
    @endif
</div>
@endsection

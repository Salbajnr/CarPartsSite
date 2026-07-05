@extends('layouts.app')
@section('title', 'Edit Listing')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
    <div class="mb-7">
        <h1 class="text-2xl font-bold text-gray-900">Edit Listing</h1>
        <p class="text-gray-500 mt-1 text-sm">Update your listing details below</p>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <ul class="text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $err)<li>• {{ $err }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('sell.update', $listing) }}" class="space-y-6">
        @csrf @method('PUT')

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $listing->title) }}" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Description <span class="text-red-500">*</span></label>
                <textarea name="description" rows="8" required
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('description', $listing->description) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Price (€) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $listing->price) }}" required min="1" step="0.01"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Original Price (€)</label>
                    <input type="number" name="original_price" value="{{ old('original_price', $listing->original_price) }}" min="1" step="0.01"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Condition <span class="text-red-500">*</span></label>
                <div class="flex gap-3">
                    @foreach(['used' => 'Used', 'new' => 'New', 'refurbished' => 'Refurbished'] as $val => $label)
                    <label class="cursor-pointer flex-1">
                        <input type="radio" name="condition" value="{{ $val }}" {{ old('condition', $listing->condition) === $val ? 'checked' : '' }} class="sr-only peer">
                        <div class="border-2 border-gray-200 rounded-lg p-3 text-center peer-checked:border-blue-600 peer-checked:bg-blue-50 text-sm font-medium text-gray-700 transition-all cursor-pointer">{{ $label }}</div>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">County</label>
                    <select name="county" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700">
                        @foreach($counties as $county)
                        <option value="{{ $county }}" {{ old('county', $listing->county) === $county ? 'selected' : '' }}>{{ $county }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Town/Area</label>
                    <input type="text" name="town" value="{{ old('town', $listing->town) }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="flex gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="has_delivery" value="1" {{ old('has_delivery', $listing->has_delivery) ? 'checked' : '' }} class="rounded text-blue-600">
                    <span class="text-sm text-gray-700">Delivery Available</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="has_warranty" value="1" {{ old('has_warranty', $listing->has_warranty) ? 'checked' : '' }} class="rounded text-blue-600">
                    <span class="text-sm text-gray-700">Warranty Included</span>
                </label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Warranty Duration (months)</label>
                <input type="number" name="warranty_months" value="{{ old('warranty_months', $listing->warranty_months) }}" min="1" max="60"
                       class="w-full max-w-xs px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('account.index') }}" class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</a>
            <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold text-sm transition-colors">Save Changes</button>
        </div>
    </form>
</div>
@endsection

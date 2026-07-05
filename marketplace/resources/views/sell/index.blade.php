@extends('layouts.app')
@section('title', 'Place an Ad')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">

    {{-- Header --}}
    <div class="mb-7">
        <h1 class="text-2xl font-bold text-gray-900">Place an Ad</h1>
        <p class="text-gray-500 mt-1">List your car part for free. Reach thousands of buyers across Ireland.</p>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <ul class="text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $err)
            <li>• {{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('sell.store') }}" enctype="multipart/form-data"
          x-data="{
              step: 1,
              totalSteps: 5,
              categoryId: {{ old('category_id', 'null') }},
              makeId: {{ old('make_id', 'null') }},
              selectedModels: [],
              makesData: {{ $makesWithModels->toJson() }},
              updateModels() {
                  const make = this.makesData.find(m => m.id == this.makeId);
                  this.selectedModels = make ? make.models : [];
              },
              imagePreviews: [],
              handleImages(e) {
                  this.imagePreviews = [];
                  Array.from(e.target.files).forEach(file => {
                      const reader = new FileReader();
                      reader.onload = ev => this.imagePreviews.push(ev.target.result);
                      reader.readAsDataURL(file);
                  });
              }
          }"
          x-init="updateModels()">
        @csrf

        {{-- Step indicator --}}
        <div class="flex items-center gap-2 mb-8">
            @foreach(range(1, 5) as $s)
            <div class="flex items-center gap-2 flex-1">
                <div :class="step >= {{ $s }} ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500'"
                     class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0 transition-colors">
                    <span x-show="step > {{ $s }}" class="text-xs">✓</span>
                    <span x-show="step <= {{ $s }}">{{ $s }}</span>
                </div>
                @if($s < 5)
                <div :class="step > {{ $s }} ? 'bg-blue-600' : 'bg-gray-200'" class="flex-1 h-1 rounded-full transition-colors"></div>
                @endif
            </div>
            @endforeach
        </div>

        {{-- ====== STEP 1: Category ====== --}}
        <div x-show="step === 1" class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-1">Choose Category</h2>
            <p class="text-sm text-gray-500 mb-5">What type of part are you selling?</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($categories as $cat)
                <label class="cursor-pointer">
                    <input type="radio" name="category_id" value="{{ $cat->id }}"
                           x-model.number="categoryId" {{ old('category_id') == $cat->id ? 'checked' : '' }} class="sr-only peer">
                    <div class="border-2 border-gray-200 rounded-xl p-4 text-center peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-blue-300 transition-all">
                        <div class="text-2xl mb-2">{{ $cat->icon ?? '🔧' }}</div>
                        <div class="text-sm font-medium text-gray-700 leading-tight">{{ $cat->name }}</div>
                    </div>
                </label>
                @endforeach
            </div>
            <div class="mt-6 flex justify-end">
                <button type="button" @click="categoryId && (step = 2)"
                        :disabled="!categoryId"
                        :class="categoryId ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                        class="px-8 py-2.5 rounded-lg font-semibold text-sm transition-colors">
                    Next →
                </button>
            </div>
        </div>

        {{-- ====== STEP 2: Part Details ====== --}}
        <div x-show="step === 2" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-1">Part Details</h2>
                <p class="text-sm text-gray-500">Describe your part accurately</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required minlength="10" maxlength="200"
                       placeholder="e.g. BMW E46 N42 Engine Complete — 78k Miles"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-400 mt-1">Be specific: include make, model, year range, and any important details</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Description <span class="text-red-500">*</span></label>
                <textarea name="description" rows="6" required minlength="30"
                          placeholder="Describe the part's condition, compatibility, removal history, any faults or recent service..."
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Price (€) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="1" step="0.01"
                           placeholder="0.00"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Original Price (€) <span class="text-gray-400">(optional)</span></label>
                    <input type="number" name="original_price" value="{{ old('original_price') }}" min="1" step="0.01"
                           placeholder="RRP or was"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Condition <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach(['used' => ['label' => 'Used', 'desc' => 'Removed from vehicle'], 'new' => ['label' => 'New', 'desc' => 'Brand new, never fitted'], 'refurbished' => ['label' => 'Refurbished', 'desc' => 'Professionally rebuilt']] as $val => $cfg)
                    <label class="cursor-pointer">
                        <input type="radio" name="condition" value="{{ $val }}" {{ old('condition', 'used') === $val ? 'checked' : '' }} class="sr-only peer">
                        <div class="border-2 border-gray-200 rounded-lg p-3 peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-blue-300 transition-all">
                            <div class="font-semibold text-sm text-gray-800">{{ $cfg['label'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $cfg['desc'] }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Part Number <span class="text-gray-400">(optional)</span></label>
                <input type="text" name="part_number" value="{{ old('part_number') }}" placeholder="e.g. 11 12 7 793 163"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex justify-between pt-2">
                <button type="button" @click="step = 1" class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-lg font-medium text-sm hover:bg-gray-50 transition-colors">← Back</button>
                <button type="button" @click="step = 3" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold text-sm transition-colors">Next →</button>
            </div>
        </div>

        {{-- ====== STEP 3: Vehicle Compatibility ====== --}}
        <div x-show="step === 3" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-1">Vehicle Compatibility</h2>
                <p class="text-sm text-gray-500">Tell buyers which vehicles this part fits</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Make</label>
                    <select name="make_id" x-model.number="makeId" @change="updateModels()"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700">
                        <option value="">Select make</option>
                        @foreach($makes as $make)
                        <option value="{{ $make->id }}" {{ old('make_id') == $make->id ? 'selected' : '' }}>{{ $make->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Model</label>
                    <select name="model_id"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700">
                        <option value="">Select model</option>
                        <template x-for="model in selectedModels" :key="model.id">
                            <option :value="model.id" x-text="model.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Year From</label>
                    <input type="number" name="year_from" value="{{ old('year_from') }}" min="1980" max="{{ date('Y') }}"
                           placeholder="{{ date('Y') - 10 }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Year To</label>
                    <input type="number" name="year_to" value="{{ old('year_to') }}" min="1980" max="{{ date('Y') + 1 }}"
                           placeholder="{{ date('Y') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <p class="text-xs text-gray-400">Leave blank if this part fits multiple vehicles or you're unsure.</p>

            <div class="flex justify-between pt-2">
                <button type="button" @click="step = 2" class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-lg font-medium text-sm hover:bg-gray-50 transition-colors">← Back</button>
                <button type="button" @click="step = 4" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold text-sm transition-colors">Next →</button>
            </div>
        </div>

        {{-- ====== STEP 4: Photos ====== --}}
        <div x-show="step === 4" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-1">Add Photos</h2>
                <p class="text-sm text-gray-500">Good photos get 3× more enquiries. First photo becomes the cover.</p>
            </div>

            <label class="block w-full border-2 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-all">
                <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <p class="text-sm font-medium text-gray-700">Click to upload photos</p>
                <p class="text-xs text-gray-400 mt-1">PNG, JPG up to 8MB each. Up to 10 photos.</p>
                <input type="file" name="images[]" multiple accept="image/*" @change="handleImages($event)" class="sr-only">
            </label>

            {{-- Previews --}}
            <div x-show="imagePreviews.length > 0" class="grid grid-cols-4 gap-3">
                <template x-for="(src, i) in imagePreviews" :key="i">
                    <div class="relative aspect-square rounded-lg overflow-hidden bg-gray-100">
                        <img :src="src" class="w-full h-full object-cover">
                        @if(false){{-- Alpine handles this --}}@endif
                        <div x-show="i === 0" class="absolute top-1 left-1 bg-blue-600 text-white text-xs px-1.5 py-0.5 rounded font-bold">Cover</div>
                    </div>
                </template>
            </div>

            <div class="flex justify-between pt-2">
                <button type="button" @click="step = 3" class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-lg font-medium text-sm hover:bg-gray-50 transition-colors">← Back</button>
                <button type="button" @click="step = 5" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold text-sm transition-colors">Next →</button>
            </div>
        </div>

        {{-- ====== STEP 5: Location & Options ====== --}}
        <div x-show="step === 5" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-1">Location & Options</h2>
                <p class="text-sm text-gray-500">Help buyers find you and understand what's included</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">County <span class="text-red-500">*</span></label>
                    <select name="county" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700">
                        <option value="">Select county</option>
                        @foreach($counties as $county)
                        <option value="{{ $county }}" {{ old('county', auth()->user()->county) === $county ? 'selected' : '' }}>{{ $county }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Town/Area</label>
                    <input type="text" name="town" value="{{ old('town') }}" placeholder="e.g. Tallaght"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <label class="flex items-center gap-3 cursor-pointer p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                       x-data="{ checked: false }">
                    <input type="checkbox" name="has_delivery" value="1" x-model="checked" {{ old('has_delivery') ? 'checked' : '' }}
                           class="rounded text-blue-600 w-4 h-4">
                    <div>
                        <div class="font-medium text-gray-800 text-sm">Delivery Available</div>
                        <div class="text-xs text-gray-500">You can ship this part to the buyer</div>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                       x-data="{ checked: false }">
                    <input type="checkbox" name="has_warranty" value="1" x-model="checked" {{ old('has_warranty') ? 'checked' : '' }}
                           class="rounded text-blue-600 w-4 h-4">
                    <div>
                        <div class="font-medium text-gray-800 text-sm">Warranty Included</div>
                        <div class="text-xs text-gray-500">This part comes with a warranty</div>
                    </div>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Warranty Duration (months)</label>
                <input type="number" name="warranty_months" value="{{ old('warranty_months') }}" min="1" max="60" placeholder="e.g. 3"
                       class="w-full max-w-xs px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            {{-- Summary panel --}}
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                <h3 class="font-semibold text-gray-900 text-sm mb-3">Review before publishing</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>✓ Category selected</li>
                    <li>✓ Part details completed</li>
                    <li>✓ Location set</li>
                </ul>
            </div>

            <div class="flex justify-between pt-2">
                <button type="button" @click="step = 4" class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-lg font-medium text-sm hover:bg-gray-50 transition-colors">← Back</button>
                <button type="submit" class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-bold text-sm transition-colors shadow-sm shadow-green-200">
                    🎉 Publish Listing
                </button>
            </div>
        </div>

    </form>
</div>
@endsection

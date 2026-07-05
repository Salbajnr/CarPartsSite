<div x-data="{
    messages: [],
    add(msg) {
        const id = Date.now();
        this.messages.push({ id, ...msg });
        setTimeout(() => this.remove(id), 4000);
    },
    remove(id) { this.messages = this.messages.filter(m => m.id !== id); }
}"
x-on:toast.window="add($event.detail)"
class="fixed top-4 right-4 z-50 space-y-2 pointer-events-none">

    {{-- Alpine-dispatched toasts --}}
    <template x-for="msg in messages" :key="msg.id">
        <div x-show="true"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-4"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             :class="{
                 'bg-green-600': msg.type === 'success',
                 'bg-red-600': msg.type === 'error',
                 'bg-blue-600': msg.type === 'info',
                 'bg-amber-500': msg.type === 'warning'
             }"
             class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-white text-sm font-medium min-w-64 max-w-sm pointer-events-auto">
            <span x-text="msg.message" class="flex-1"></span>
            <button @click="remove(msg.id)" class="text-white/70 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </template>

    {{-- Session flash toasts (server-side) --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-4"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-init="setTimeout(() => show = false, 4000)"
         class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-white text-sm font-medium bg-green-600 min-w-64 max-w-sm pointer-events-auto">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span class="flex-1">{{ session('success') }}</span>
        <button @click="show = false" class="text-white/70 hover:text-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" x-show="show"
         x-init="setTimeout(() => show = false, 5000)"
         class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-white text-sm font-medium bg-red-600 min-w-64 max-w-sm pointer-events-auto">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        <span class="flex-1">{{ session('error') }}</span>
        <button @click="show = false" class="text-white/70 hover:text-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    @endif
</div>

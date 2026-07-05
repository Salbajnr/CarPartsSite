@props(['type' => 'private', 'size' => 'sm'])
@php
$config = match($type) {
    'franchise' => ['label' => 'Trusted Dealer', 'classes' => 'bg-amber-100 text-amber-800', 'dot' => 'bg-amber-500'],
    'dealer'    => ['label' => 'Dealer',          'classes' => 'bg-blue-100 text-blue-800',   'dot' => 'bg-blue-500'],
    default     => ['label' => 'Private',         'classes' => 'bg-gray-100 text-gray-600',   'dot' => 'bg-gray-400'],
};
$padding = $size === 'lg' ? 'px-3 py-1 text-sm' : 'px-2 py-0.5 text-xs';
@endphp
<span class="inline-flex items-center gap-1 {{ $config['classes'] }} {{ $padding }} rounded-full font-medium">
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}"></span>
    {{ $config['label'] }}
</span>

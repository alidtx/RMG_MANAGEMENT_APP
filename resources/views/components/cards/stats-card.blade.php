@props([
    'title'=>'Total Suppliers',
    'value'=>$value,
    'icon' => 'fas fa-chart-line',
    'iconBg' => 'bg-blue-100',
    'iconColor' => 'text-blue-600'
])

<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-500">{{ $title }}</p>
            <h3 class="text-2xl font-bold">{{ $value }}</h3>
        </div>
        <div class="{{ $iconBg }} p-3 rounded-full">
            <i class="{{ $icon }} {{ $iconColor }} text-xl"></i>
        </div>
    </div>
</div>
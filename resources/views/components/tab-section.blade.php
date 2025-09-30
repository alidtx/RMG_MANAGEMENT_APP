<div id="{{ $id }}-content" class="tab-content p-6 {{ $active ? '' : 'hidden' }}">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold">{{ $title }}</h2>
        {{ $actions }}
    </div>

    {{ $slot }}
</div>

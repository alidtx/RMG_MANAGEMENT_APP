@if ($paginator->hasPages())
    <div class="flex items-center justify-between mt-6">

        <div class="text-sm text-gray-700">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
        </div>

        <div class="flex space-x-2">

            @if ($paginator->onFirstPage())
                <span class="px-3 py-1 rounded border bg-gray-200 text-gray-400">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" 
                   class="px-3 py-1 rounded border bg-white text-gray-700 hover:bg-gray-50">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-3 py-1">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="px-3 py-1 rounded border bg-blue-600 text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" 
                               class="px-3 py-1 rounded border bg-white text-gray-700 hover:bg-gray-50">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" 
                   class="px-3 py-1 rounded border bg-white text-gray-700 hover:bg-gray-50">Next</a>
            @else
                <span class="px-3 py-1 rounded border bg-gray-200 text-gray-400">Next</span>
            @endif
        </div>
    </div>
@endif

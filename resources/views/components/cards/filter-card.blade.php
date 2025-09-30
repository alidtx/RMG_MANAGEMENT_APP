@props(['action' => '#', 'method' => 'GET'])

<div class="bg-gray-50 p-4 rounded-lg mb-6">
    <form action="{{ $action }}" method="{{ $method }}" id="filter-form">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- {{ $filters }} --}}
        </div>
        <div class="flex justify-end mt-4">
            <button type="button" onclick="resetFilters()" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg mr-2">Reset</button>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Apply Filters</button>
        </div>
    </form>
</div>

<script>
function resetFilters() {
    document.getElementById('filter-form').reset();
}
</script>
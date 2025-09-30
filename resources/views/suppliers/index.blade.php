<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold">Supplier Management</h2>
    <button onclick="openModal('supplier-modal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
        <i class="fas fa-plus mr-2"></i> Add New Supplier
    </button>
</div>

<!-- Filters -->
@php
    $filters = '
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
            <select name="country" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                <option value="">All Countries</option>
                <option value="BD">Bangladesh</option>
                <option value="CN">China</option>
                <option value="IN">India</option>
                <option value="PK">Pakistan</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
            <input type="text" name="company" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Search...">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Representative</label>
            <input type="text" name="representative" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Search...">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
            <input type="date" name="date" class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
    ';
@endphp

<x-cards.filter-card action="" :filters="$filters" />
{{-- <x-cards.filter-card action="{{ route('suppliers.index') }}" :filters="$filters" /> --}}

<!-- Suppliers Table -->
@php
    $suppliers = [
        [
            'code' => 'SUP-001',
            'company' => 'Textile Masters Ltd.',
            'representative' => 'John Doe',
            'country' => 'Bangladesh',
            'email' => 'contact@textilemasters.com',
            'phone' => '+880 1234 567890',
            'added_date' => '15 Jan, 2024'
        ],
        [
            'code' => 'SUP-002',
            'company' => 'Fabric World Inc.',
            'representative' => 'Jane Smith',
            'country' => 'China',
            'email' => 'info@fabricworld.com',
            'phone' => '+86 123 4567 8901',
            'added_date' => '20 Jan, 2024'
        ]
    ];
@endphp

<x-tables.suppliers-table :suppliers="$suppliers" />

<!-- Pagination -->
<x-ui.pagination 
    :total="42" 
    :perPage="10" 
    :currentPage="1" 
/>
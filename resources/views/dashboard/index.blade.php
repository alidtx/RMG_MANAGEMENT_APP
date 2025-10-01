<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <x-cards.stats-card title="Total Suppliers" value="{{ $totalSupplier }}" icon="fas fa-truck" iconBg="bg-blue-100"
            iconColor="text-blue-600" />
        <x-cards.stats-card title="Total Fabrics" value="{{ $totalFabric }}" icon="fas fa-tshirt" iconBg="bg-green-100"
            iconColor="text-green-600" />
        <x-cards.stats-card title="Total Remaining Balance" value="{{ $fabricBalance }}"
            icon="fas fa-exclamation-triangle" iconBg="bg-yellow-100" iconColor="text-yellow-600" />
    </div>

    <!-- Main Content Tabs -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="border-b">
            <div class="flex">
                <button id="suppliers-tab"
                    class="tab-button py-4 px-6 font-medium border-b-2 {{ request('active_tab', 'suppliers') == 'suppliers' ? 'border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                    Suppliers
                </button>

                <button id="fabrics-tab"
                    class="tab-button py-4 px-6 font-medium {{ request('active_tab') == 'fabrics' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                    Fabrics
                </button>
                <button id="trash-tab" class="tab-button py-4 px-6 font-medium text-gray-500 hover:text-gray-700">Trash</button>
            </div>
        </div>

        <!-- Suppliers Section -->
        <div id="suppliers-content" class="tab-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Supplier Management</h2>
                <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'create-supplier' }))"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-plus mr-2"></i> Add New Supplier
                </button>
            </div>
            <form method="GET" action="{{ route('dashboard') }}">
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                placeholder="Search by company, code or representative...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                            <input type="text" name="country" value="{{ request('country') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                placeholder="Search country...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                            <input type="text" name="company_name" value="{{ request('company_name') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                placeholder="Search company...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Representative</label>
                            <input type="text" name="representative_name"
                                value="{{ request('representative_name') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                placeholder="Search representative...">
                        </div>
                    </div>

                    <div class="flex justify-end mt-4">
                        {{-- Reset --}}
                        <a href="{{ route('dashboard') }}"
                            class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg mr-2">
                            Reset
                        </a>

                        {{-- Apply Filters --}}
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </form>


            <!-- Suppliers Table -->
            <x-data-table :headers="['#', 'Code', 'Company', 'Country', 'Email', 'Added Date', 'Actions']">
                @if ($suppliers->isNotEmpty())
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $supplier->code }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $supplier->company_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $supplier->country }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $supplier->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $supplier->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button type="button" onclick="openEditSupplierModal({{ $supplier->id }})"
                                    class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <button type="button" onclick="openEyeSupplierModal({{ $supplier->id }})"
                                    class="text-green-600 hover:text-green-900 mr-3">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="submit" class="text-red-600 hover:text-red-900"
                                    onclick="deleteSupplier({{ $supplier->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No data available
                        </td>
                    </tr>
                @endif
            </x-data-table>
            <br>
            <!-- Pagination -->
            {{ $suppliers->links() }}
        </div>

        <!-- Fabrics Section -->
        <div id="fabrics-content" class="tab-content p-6 hidden">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Fabric Management</h2>
                <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'create-fabric' }))"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-plus mr-2"></i> Add New Fabric
                </button>
            </div>
            <!-- Filters -->
            <form method="GET" action="{{ route('dashboard') }}">
                <input type="hidden" name="active_tab" value="fabrics">

                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Search...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                            <input type="text" name="company" value="{{ request('company') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Search...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fabric No</label>
                            <input type="text" name="fabric_no" value="{{ request('fabric_no') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Search...">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Composition</label>
                            <input type="text" name="composition" value="{{ request('composition') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Search...">
                        </div>
                    </div>

                    <div class="flex justify-end mt-4">
                        <a href="{{ route('dashboard') }}"
                            class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg mr-2">Reset</a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Apply
                            Filters</button>
                    </div>
                </div>
            </form>


            <!-- Fabrics Table -->
            <x-data-table :headers="[
                '#',
                'Fabric',
                'Supplier',
                'Composition',
                'GSM',
                'Production_type',
                'Color Panton Code',
                'Actions',
            ]">
                @if ($suppliers->isNotEmpty())


                    @foreach ($fabrics as $fabric)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $fabric->fabric_no }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $fabric['supplier']['company_name'] ?? '' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $fabric->composition }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $fabric->gsm }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $fabric->production_type }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $fabric->color_pantone_code }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button type="button" onclick="openEditFabricModal({{ $fabric->id }})"
                                    class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <button type="button" onclick="openEyeFabricModal({{ $fabric->id }})"
                                    class="text-green-600 hover:text-green-900 mr-3">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <button class="text-purple-600 hover:text-purple-900 mr-3"
                                    onclick="BarcodeGenerator('{{ route('fabric.barcode', $fabric->id) }}')"><i
                                        class="fas fa-barcode"></i></button>

                                <button type="submit" class="text-red-600 hover:text-red-900"
                                    onclick="deleteFabric({{ $fabric->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No data available
                        </td>
                    </tr>
                @endif
            </x-data-table>
            <!-- Pagination -->
            <br>
            {{ $fabrics->links() }}
        </div>

   <!-- Trash Section -->
            <div id="trash-content" class="tab-content p-6 hidden">
                <!-- Trash Table -->
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                <x-data-table :headers="[
                '#',
                'Fabric',
                'Supplier',
                'Composition',
                'GSM',
                'Production_type',
                'Color Panton Code',
            ]">
                @if ($trashRecords->isNotEmpty())


                    @foreach ($trashRecords as $trashRecord)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $trashRecord->fabric_no }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $trashRecord['supplier']['company_name'] ?? '' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $trashRecord->composition }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $trashRecord->gsm }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $trashRecord->production_type }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $trashRecord->color_pantone_code }}
                            </td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No data available
                        </td>
                    </tr>
                @endif
            </x-data-table>
                </div>
            </div>
     </div>

    <!-- Create Supplier Modal -->
    <x-modal name="create-supplier" :show="false" maxWidth="2xl">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">Add Supplier</h2>

            <form id='CreateSupplier' class="mt-4">
                <div class="flex flex-wrap -mx-2">
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Country<span
                                class="text-red-500">*</span> </label>
                        <input type="text" name="country" placeholder="Country"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text country-error"></span>
                    </div>

                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Company Name<span
                                class="text-red-500">*</span></label>
                        <input type="text" name="company_name" placeholder="Company Name"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text company_name-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Code<span
                                class="text-red-500">*</span></label>
                        <input type="number" name="code" value="" placeholder="Code" disabled
                            class="mt-1 block w-full border rounded-md px-3 py-2" />

                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="" placeholder="Email"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text email-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="number" name="phone" value="" placeholder="Phone"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text phone-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Address</label>
                        <input type="text" name="address" value="" placeholder="Address"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text address-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Representative Name</label>
                        <input type="text" name="representative_name" value=""
                            placeholder="Representative Name" class="mt-1 block w-full border rounded-md px-3 py-2" />

                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Representative Email</label>
                        <input type="text" name="representative_email" value=""
                            placeholder="Representative Email"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />

                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Representative Phone</label>
                        <input type="text" name="representative_phone" value=""
                            placeholder="Representative Phone"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                    </div>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" x-on:click="$dispatch('close-modal', 'create-supplier')"
                        class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <!-- Edit Supplier Modal -->
    <x-modal name="update-supplier" :show="false" maxWidth="2xl">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">Update Supplier</h2>

            <form id='update-supplier' class="mt-4">
                <input type="text" name="supplier_id" hidden>
                <div class="flex flex-wrap -mx-2">
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Country<span
                                class="text-red-500">*</span> </label>
                        <input type="text" name="country" placeholder="Country"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text country-error"></span>
                    </div>

                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Company Name<span
                                class="text-red-500">*</span></label>
                        <input type="text" name="company_name" placeholder="Company Name"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text company_name-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Code<span
                                class="text-red-500">*</span></label>
                        <input type="text" name="code" value="" placeholder="Code" disabled
                            class="mt-1 block w-full border rounded-md px-3 py-2" />

                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="" placeholder="Email"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text email-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="number" name="phone" value="" placeholder="Phone"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text phone-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Address</label>
                        <input type="text" name="address" value="" placeholder="Address"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text address-error"></span>
                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Representative Name</label>
                        <input type="text" name="representative_name" value=""
                            placeholder="Representative Name" class="mt-1 block w-full border rounded-md px-3 py-2" />

                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Representative Email</label>
                        <input type="text" name="representative_email" value=""
                            placeholder="Representative Email"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />

                    </div>
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Representative Phone</label>
                        <input type="text" name="representative_phone" value=""
                            placeholder="Representative Phone"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                    </div>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" x-on:click="$dispatch('close-modal', 'update-supplier')"
                        class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <!-- View Supplier Modal (Eye Icon) -->
    <x-modal name="view-supplier" :show="false" maxWidth="2xl">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-gray-900">Supplier Details</h2>
                <button type="button" x-on:click="$dispatch('close-modal', 'view-supplier')"
                    class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <!-- Header Section -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-building text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900" id="view-company-name"></h3>
                            <p class="text-gray-500" id="view-supplier-code"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800"
                            id="view-status">
                            Active
                        </span>
                        <p class="text-sm text-gray-500 mt-1">Member since <span id="view-created-at"></span></p>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Contact Information -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-address-card text-blue-600 mr-2"></i>
                            Contact Information
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Email</p>
                                    <p class="text-gray-900" id="view-email"></p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Phone</p>
                                    <p class="text-gray-900" id="view-phone">Not provided</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-globe text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Code</p>
                                    <p class="text-gray-900" id="view-code">Not provided</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                            Address Information
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-flag text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Country</p>
                                    <p class="text-gray-900" id="view-country"></p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-city text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Company</p>
                                    <p class="text-gray-900" id="view-company">Not provided</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-pin text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Address</p>
                                    <p class="text-gray-900" id="view-address">Not provided</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Notes Section -->
                <div class="border-t pt-6 mt-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-sticky-note text-yellow-600 mr-2"></i>
                        Notes
                    </h4>
                    <p class="text-gray-600 bg-yellow-50 rounded-lg p-4" id="view-notes">
                        No additional notes available for this supplier.
                    </p>
                </div>
            </div>

            <div class="flex justify-end space-x-2 mt-6">
                <button type="button" x-on:click="$dispatch('close-modal', 'view-supplier')"
                    class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                    Close
                </button>
            </div>
        </div>
    </x-modal>


    <x-modal name="view-fabric" :show="false" maxWidth="2xl">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-gray-900">Fabric Details</h2>
                <button type="button" x-on:click="$dispatch('close-modal', 'view-fabric')"
                    class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <!-- Header Section -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-building text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900" id="view-company-name"></h3>
                            <p class="text-gray-500" id="view-supplier-code"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800"
                            id="view-status">
                            Active
                        </span>
                        <p class="text-sm text-gray-500 mt-1">Member since <span id="view-created-at"></span></p>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Contact Information -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-address-card text-blue-600 mr-2"></i>
                            OUtLook INfo
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Bar Code</p>
                                    <p class="text-gray-900" id="view-barcode"></p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Fabric No</p>
                                    <p class="text-gray-900" id="view-fabricNo">Not provided</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-globe text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Composition</p>
                                    <p class="text-gray-900" id="view-view-composition">Not provided</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                            Quantity INfo
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-flag text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">GSM</p>
                                    <p class="text-gray-900" id="view-gsm"></p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-city text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">QTY</p>
                                    <p class="text-gray-900" id="view-qty">Not provided</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-pin text-gray-400 w-5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Production Type</p>
                                    <p class="text-gray-900" id="view-productionType">Not provided</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Notes Section -->
                <div class="border-t pt-6 mt-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-sticky-note text-yellow-600 mr-2"></i>
                        Notes
                    </h4>
                    <p class="text-gray-600 bg-yellow-50 rounded-lg p-4" id="view-notes">
                        No additional notes available for this supplier.
                    </p>
                </div>
            </div>

            <div class="flex justify-end space-x-2 mt-6">
                <button type="button" x-on:click="$dispatch('close-modal', 'view-supplier')"
                    class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                    Close
                </button>
            </div>
        </div>
    </x-modal>

    <x-modal name="create-fabric" :show="false" maxWidth="2xl">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">Add Fabric</h2>

            <form id='createFabric' class="mt-4">
                <input type="text" name="fabric_id" hidden>
                <div class="flex flex-wrap -mx-2">
                    <!-- Supplier -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Supplier<span
                                class="text-red-500">*</span></label>
                        <select name="supplier_id" class="mt-1 block w-full border rounded-md px-3 py-2">
                            <option value="">Select Supplier</option>
                            <option value="1">Supplier 1</option>
                            <option value="2">Supplier 2</option>
                            <option value="3">Supplier 3</option>
                            <option value="4">Supplier 4</option>
                        </select>
                        <span class="text-red-500 text-sm error-text supplier_id-error"></span>
                    </div>

                    <!-- Fabric Number -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Fabric No.<span
                                class="text-red-500">*</span></label>
                        <input type="text" name="fabric_no" placeholder="Fabric Number"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text fabric_no-error"></span>
                    </div>

                    <!-- Composition -->
                    <div class="w-full px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Composition<span
                                class="text-red-500">*</span></label>
                        <textarea name="composition" placeholder="Composition" rows="3"
                            class="mt-1 block w-full border rounded-md px-3 py-2"></textarea>
                        <span class="text-red-500 text-sm error-text composition-error"></span>
                    </div>

                    <!-- GSM -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">GSM<span
                                class="text-red-500">*</span></label>
                        <input type="number" name="gsm" placeholder="GSM"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text gsm-error"></span>
                    </div>

                    <!-- Quantity -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Quantity<span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="qty" placeholder="Quantity"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text qty-error"></span>
                    </div>

                    <!-- Cuttable Width -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Cuttable Width<span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="cuttable_width" placeholder="Cuttable Width"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text cuttable_width-error"></span>
                    </div>

                    <!-- Production Type -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Production Type<span
                                class="text-red-500">*</span></label>
                        <select name="production_type" class="mt-1 block w-full border rounded-md px-3 py-2">
                            <option value="">Select Production Type</option>
                            <option value="Sample Yardage">Sample Yardage</option>
                            <option value="SMS">SMS</option>
                            <option value="Bulk">Bulk</option>
                        </select>
                        <span class="text-red-500 text-sm error-text production_type-error"></span>
                    </div>

                    <!-- Construction -->
                    <div class="w-full px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Construction</label>
                        <textarea name="construction" placeholder="Construction" rows="2"
                            class="mt-1 block w-full border rounded-md px-3 py-2"></textarea>
                        <span class="text-red-500 text-sm error-text construction-error"></span>
                    </div>

                    <!-- Color Pantone Code -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Color Pantone Code</label>
                        <input type="text" name="color_pantone_code" placeholder="Color Pantone Code"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text color_pantone_code-error"></span>
                    </div>

                    <!-- Weave Type -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Weave Type</label>
                        <input type="text" name="weave_type" placeholder="Weave Type"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text weave_type-error"></span>
                    </div>

                    <!-- Finish Type -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Finish Type</label>
                        <input type="text" name="finish_type" placeholder="Finish Type"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text finish_type-error"></span>
                    </div>

                    <!-- Dyeing Method -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Dyeing Method</label>
                        <input type="text" name="dyeing_method" placeholder="Dyeing Method"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text dyeing_method-error"></span>
                    </div>

                    <!-- Printing Method -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Printing Method</label>
                        <input type="text" name="printing_method" placeholder="Printing Method"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text printing_method-error"></span>
                    </div>

                    <!-- Lead Time -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Lead Time (Days)</label>
                        <input type="number" name="lead_time" placeholder="Lead Time in Days"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text lead_time-error"></span>
                    </div>

                    <!-- MOQ -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">MOQ (Minimum Order Quantity)</label>
                        <input type="number" step="0.01" name="moq" placeholder="Minimum Order Quantity"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text moq-error"></span>
                    </div>

                    <!-- Shrinkage -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Shrinkage (%)</label>
                        <input type="number" step="0.01" name="shrinkage" placeholder="Shrinkage Percentage"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text shrinkage-error"></span>
                    </div>

                    <!-- Fabric Selected By -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Fabric Selected By</label>
                        <input type="text" name="fabric_selected_by" placeholder="Fabric Selected By"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text fabric_selected_by-error"></span>
                    </div>

                    <!-- Remarks -->
                    <div class="w-full px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Remarks</label>
                        <textarea name="remarks" placeholder="Remarks" rows="3" class="mt-1 block w-full border rounded-md px-3 py-2"></textarea>
                        <span class="text-red-500 text-sm error-text remarks-error"></span>
                    </div>

                    {{-- <!-- Image Upload -->
        <div class="w-full px-2 mb-4">
            <label class="block text-sm font-medium text-gray-700">Fabric Image</label>
            <input type="file" name="image" 
                   class="mt-1 block w-full border rounded-md px-3 py-2" 
                   accept="image/*" />
            <span class="text-red-500 text-sm error-text image-error"></span>
        </div> --}}
                </div>

                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" x-on:click="$dispatch('close-modal', 'create-fabric')"
                        class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Save Fabric
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <x-modal name="update-fabric" :show="false" maxWidth="2xl">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">Edit Fabric</h2>

            <form id='updateFabric' class="mt-4">
                <input type="text" name="fabric_id" hidden>
                <div class="flex flex-wrap -mx-2">
                    <!-- Supplier -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Supplier<span
                                class="text-red-500">*</span></label>
                        <select name="supplier_id" class="mt-1 block w-full border rounded-md px-3 py-2">
                            <option value="">Select Supplier</option>
                            <option value="1">Supplier 1</option>
                            <option value="2">Supplier 2</option>
                            <option value="3">Supplier 3</option>
                            <option value="4">Supplier 4</option>
                        </select>
                        <span class="text-red-500 text-sm error-text supplier_id-error"></span>
                    </div>

                    <!-- Fabric Number -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Fabric No.<span
                                class="text-red-500">*</span></label>
                        <input type="text" name="fabric_no" placeholder="Fabric Number"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text fabric_no-error"></span>
                    </div>

                    <!-- Composition -->
                    <div class="w-full px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Composition<span
                                class="text-red-500">*</span></label>
                        <textarea name="composition" placeholder="Composition" rows="3"
                            class="mt-1 block w-full border rounded-md px-3 py-2"></textarea>
                        <span class="text-red-500 text-sm error-text composition-error"></span>
                    </div>

                    <!-- GSM -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">GSM<span
                                class="text-red-500">*</span></label>
                        <input type="number" name="gsm" placeholder="GSM"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text gsm-error"></span>
                    </div>

                    <!-- Quantity -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Quantity<span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="qty" placeholder="Quantity"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text qty-error"></span>
                    </div>

                    <!-- Cuttable Width -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Cuttable Width<span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="cuttable_width" placeholder="Cuttable Width"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text cuttable_width-error"></span>
                    </div>

                    <!-- Production Type -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Production Type<span
                                class="text-red-500">*</span></label>
                        <select name="production_type" class="mt-1 block w-full border rounded-md px-3 py-2">
                            <option value="">Select Production Type</option>
                            <option value="Sample Yardage">Sample Yardage</option>
                            <option value="SMS">SMS</option>
                            <option value="Bulk">Bulk</option>
                        </select>
                        <span class="text-red-500 text-sm error-text production_type-error"></span>
                    </div>

                    <!-- Construction -->
                    <div class="w-full px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Construction</label>
                        <textarea name="construction" placeholder="Construction" rows="2"
                            class="mt-1 block w-full border rounded-md px-3 py-2"></textarea>
                        <span class="text-red-500 text-sm error-text construction-error"></span>
                    </div>

                    <!-- Color Pantone Code -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Color Pantone Code</label>
                        <input type="text" name="color_pantone_code" placeholder="Color Pantone Code"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text color_pantone_code-error"></span>
                    </div>

                    <!-- Weave Type -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Weave Type</label>
                        <input type="text" name="weave_type" placeholder="Weave Type"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text weave_type-error"></span>
                    </div>

                    <!-- Finish Type -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Finish Type</label>
                        <input type="text" name="finish_type" placeholder="Finish Type"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text finish_type-error"></span>
                    </div>

                    <!-- Dyeing Method -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Dyeing Method</label>
                        <input type="text" name="dyeing_method" placeholder="Dyeing Method"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text dyeing_method-error"></span>
                    </div>

                    <!-- Printing Method -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Printing Method</label>
                        <input type="text" name="printing_method" placeholder="Printing Method"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text printing_method-error"></span>
                    </div>

                    <!-- Lead Time -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Lead Time (Days)</label>
                        <input type="number" name="lead_time" placeholder="Lead Time in Days"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text lead_time-error"></span>
                    </div>

                    <!-- MOQ -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">MOQ (Minimum Order Quantity)</label>
                        <input type="number" step="0.01" name="moq" placeholder="Minimum Order Quantity"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text moq-error"></span>
                    </div>

                    <!-- Shrinkage -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Shrinkage (%)</label>
                        <input type="number" step="0.01" name="shrinkage" placeholder="Shrinkage Percentage"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text shrinkage-error"></span>
                    </div>

                    <!-- Fabric Selected By -->
                    <div class="w-1/2 px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Fabric Selected By</label>
                        <input type="text" name="fabric_selected_by" placeholder="Fabric Selected By"
                            class="mt-1 block w-full border rounded-md px-3 py-2" />
                        <span class="text-red-500 text-sm error-text fabric_selected_by-error"></span>
                    </div>

                    <!-- Remarks -->
                    <div class="w-full px-2 mb-4">
                        <label class="block text-sm font-medium text-gray-700">Remarks</label>
                        <textarea name="remarks" placeholder="Remarks" rows="3" class="mt-1 block w-full border rounded-md px-3 py-2"></textarea>
                        <span class="text-red-500 text-sm error-text remarks-error"></span>
                    </div>

                    <!-- Image Upload -->

                </div>

                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" x-on:click="$dispatch('close-modal', 'update-fabric')"
                        class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Save Fabric
                    </button>
                </div>
            </form>
        </div>
    </x-modal>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    tabButtons.forEach(btn => {
                        btn.classList.remove('border-blue-600', 'text-blue-600');
                        btn.classList.add('text-gray-500');
                    });
                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                    });
                    button.classList.remove('text-gray-500');
                    button.classList.add('border-blue-600', 'text-blue-600');

                    const tabId = button.id.replace('-tab', '-content');
                    document.getElementById(tabId).classList.remove('hidden');
                });
            });
        });


        function openEditSupplierModal(supplierId) {
            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'update-supplier'
            }));

            $.ajax({
                url: "/suppliers/" + supplierId,
                type: "GET",
                success: function(response) {
                    $('input[name="country"]').val(response.data.country);
                    $('input[name="company_name"]').val(response.data.company_name);
                    $('input[name="code"]').val(response.data.code);
                    $('input[name="email"]').val(response.data.email);
                    $('input[name="phone"]').val(response.data.phone);
                    $('input[name="address"]').val(response.data.address);
                    $('input[name="representative_name"]').val(response.data.representative_name);
                    $('input[name="representative_email"]').val(response.data.representative_email);
                    $('input[name="representative_phone"]').val(response.data.representative_phone);
                    $('input[name="supplier_id"]').val(response.data.id);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching supplier:', error);
                    alert('Error loading supplier data');
                }
            });
        }

        function openEyeSupplierModal(id) {
            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'view-supplier'
            }));

            $.ajax({
                url: "/suppliers/" + id,
                type: "GET",
                success: function(response) {
                    $('#view-email').text(response.data.email ?? 'Not provided');
                    $('#view-phone').text(response.data.phone ?? 'Not provided');
                    $('#view-country').text(response.data.country ?? 'Not provided');
                    $('#view-company').text(response.data.company_name ?? 'Not provided');
                    $('#view-address').text(response.data.address ?? 'Not provided');
                    $('#view-representative').text(response.data.representative_name ?? 'Not provided');
                    $('#view-code').text(response.data.code ?? 'Not provided');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching supplier:', error);
                    alert('Error loading supplier data');
                }
            });
        }



        $(document).ready(function() {
            $('#CreateSupplier').on('submit', function(e) {
                e.preventDefault();
                $('.error-text').text('');
                let formData = $(this).serialize();
                $.ajax({
                    url: "{{ route('suppliers.store') }}",
                    type: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert('Supplier Created successfully');
                        window.dispatchEvent(new CustomEvent('close-modal'));
                        location.reload();
                        $('#CreateSupplier')[0].reset();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.' + key + '-error').text(value[0]);
                            });
                        } else {
                            alert("Something went wrong. Please try again.");
                        }
                    }
                });
            });
        });




        $('#update-supplier').on('submit', function(e) {
            e.preventDefault();

            const formData = $(this).serialize();
            const supplierId = $('input[name="supplier_id"]').val();
            $.ajax({
                url: "/suppliers/" + supplierId,
                type: "put",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert('Supplier updated successfully');
                    window.dispatchEvent(new CustomEvent('close-modal'));
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error updating supplier');
                }
            });
        });

        function deleteSupplier(supplierId) {
            if (!confirm("Are you sure you want to delete this supplier?")) {
                return;
            }

            fetch(`/suppliers/${supplierId}`, {
                    method: "DELETE",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message || "Something went wrong");
                    }
                })
                .catch(error => console.error("Error:", error));
        }



        //fabric
        $(document).ready(function() {
            $('#createFabric').on('submit', function(e) {
                e.preventDefault();
                $('.error-text').text('');
                let formData = $(this).serialize();
                $.ajax({
                    url: "{{ route('fabric.store') }}",
                    type: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert('fabric Created successfully');
                        window.dispatchEvent(new CustomEvent('close-modal'));
                        location.reload();
                        $('#CreateSupplier')[0].reset();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.' + key + '-error').text(value[0]);
                            });
                        } else {
                            alert("Something went wrong. Please try again.");
                        }
                    }
                });
            });
        });


        function openEditFabricModal(fabricID) {
            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'update-fabric'
            }));

            $.ajax({
                url: "/fabric/" + fabricID,
                type: "GET",
                success: function(response) {

                    $('select[name="supplier_id"]').val(response.data.supplier_id);
                    $('input[name="fabric_no"]').val(response.data.fabric_no);
                    $('textarea[name="composition"]').val(response.data.composition);
                    $('input[name="gsm"]').val(response.data.gsm);
                    $('input[name="qty"]').val(response.data.qty);
                    $('input[name="cuttable_width"]').val(response.data.cuttable_width);
                    $('select[name="production_type"]').val(response.data.production_type);
                    $('textarea[name="construction"]').val(response.data.construction);
                    $('input[name="color_pantone_code"]').val(response.data.color_pantone_code);
                    $('input[name="weave_type"]').val(response.data.weave_type);
                    $('input[name="finish_type"]').val(response.data.finish_type);
                    $('input[name="dyeing_method"]').val(response.data.dyeing_method);
                    $('input[name="printing_method"]').val(response.data.printing_method);
                    $('input[name="lead_time"]').val(response.data.lead_time);
                    $('input[name="moq"]').val(response.data.moq);
                    $('input[name="shrinkage"]').val(response.data.shrinkage);
                    $('input[name="fabric_selected_by"]').val(response.data.fabric_selected_by);
                    $('textarea[name="remarks"]').val(response.data.remarks)
                    $('input[name="fabric_id"]').val(response.data.id);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching supplier:', error);
                    alert('Error loading supplier data');
                }
            });
        }


        $('#updateFabric').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();
            const fabricID = $('input[name="fabric_id"]').val();

            $.ajax({
                url: "/fabric/" + fabricID,
                type: "put",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert('Supplier updated successfully');
                    window.dispatchEvent(new CustomEvent('close-modal'));
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error updating fabric');
                }
            });
        });


        function deleteFabric(FabricIdDelete) {
            if (!confirm("Are you sure you want to delete this fabric?")) {
                return;
            }

            fetch(`/fabric/${FabricIdDelete}`, {
                    method: "DELETE",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message || "Something went wrong");
                    }
                })
                .catch(error => console.error("Error:", error));
        }

        function openEyeFabricModal(FabricEyeId) {
            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'view-fabric'
            }));

            $.ajax({
                url: "/fabric/" + FabricEyeId,
                type: "GET",
                success: function(response) {

                    $('#view-barcode').text(response.data.barcode ?? 'Not provided');
                    $('#view-fabricNo').text(response.data.fabric_no ?? 'Not provided');
                    $('#view-composition').text(response.data.composition ?? 'Not provided');
                    $('#view-gsm').text(response.data.gsm ?? 'Not provided');
                    $('#view-qty').text(response.data.qty ?? 'Not provided');
                    $('#view-productionType').text(response.data.production_type ?? 'Not provided');
                    $('#view-construction').text(response.data.construction ?? 'Not provided');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching supplier:', error);
                    alert('Error loading supplier data');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const activeTab = "{{ request('active_tab', 'suppliers') }}";

            if (activeTab === "fabrics") {
                document.getElementById('fabrics-tab').click();
            } else {
                document.getElementById('suppliers-tab').click();
            }
        })

        function BarcodeGenerator(url) {
            window.location.href = url;
        }
    </script>
</x-app-layout>

<x-modal name="create-supplier" :show="false" maxWidth="2xl">
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">Add Supplier</h2>

        <form method="POST" action="" class="mt-4">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Company Name</label>
                <input type="text" name="company_name" class="mt-1 block w-full border rounded-md px-3 py-2" />
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button"
                        x-on:click="$dispatch('close-modal', 'create-supplier')"
                        class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Save
                </button>
            </div>
        </form>
    </div>
</x-modal>
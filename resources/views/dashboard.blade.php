<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('CLT Toolbox Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="cltApp()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Global Messages -->
            <div x-show="message" x-transition class="p-4 rounded-md shadow-sm" :class="isError ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" style="display: none;">
                <p x-text="message" class="font-medium"></p>
            </div>

            <!-- Top Actions Bar -->
            <div class="flex justify-between items-center bg-white dark:bg-gray-800 p-6 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Supplier Management</h3>
                <div class="flex space-x-3">
                    <button @click="showAddSupplierModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        + New Supplier
                    </button>
                    <button @click="showImportModal = true" class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 transition">
                        ↓ Import Data
                    </button>
                </div>
            </div>

            <!-- Suppliers List -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <template x-if="isLoading">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">Loading suppliers...</td>
                            </tr>
                        </template>
                        <template x-if="!isLoading && suppliers.length === 0">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No suppliers found. Add one or import data.</td>
                            </tr>
                        </template>
                        <template x-for="supplier in suppliers" :key="supplier.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="supplier.id"></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100" x-text="supplier.name"></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                    <button @click="viewDetails(supplier)" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">View Layups</button>
                                    <button @click="exportSupplier(supplier.id)" class="text-amber-600 dark:text-amber-400 hover:text-amber-900 dark:hover:text-amber-300">Export</button>
                                    <button @click="deleteSupplier(supplier.id)" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300">Delete</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            
            <!-- Details Modal (Layups & Layers) -->
            <div x-show="selectedSupplier" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="selectedSupplier" @click="selectedSupplier = null" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    
                    <div x-show="selectedSupplier" class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title">
                                        Layups for <span x-text="selectedSupplier?.name" class="font-bold text-indigo-600 dark:text-indigo-400"></span>
                                    </h3>
                                    
                                    <div class="mt-4 border border-gray-200 dark:border-gray-700 rounded-md overflow-hidden">
                                        <template x-if="layups.length === 0">
                                            <p class="p-4 text-gray-500 text-sm">No layups found for this supplier.</p>
                                        </template>
                                        <div class="divide-y divide-gray-200 dark:divide-gray-700 max-h-96 overflow-y-auto">
                                            <template x-for="layup in layups" :key="layup.id">
                                                <div class="p-4 bg-gray-50 dark:bg-gray-700/30">
                                                    <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-2" x-text="layup.name"></h4>
                                                    
                                                    <!-- Layers Table -->
                                                    <div class="shadow overflow-hidden border-b border-gray-200 dark:border-gray-600 sm:rounded-lg">
                                                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                                                            <thead class="bg-gray-100 dark:bg-gray-600">
                                                                <tr>
                                                                    <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Order</th>
                                                                    <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Thickness (mm)</th>
                                                                    <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Width (mm)</th>
                                                                    <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Angle (°)</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                                                <template x-if="!layup.layers || layup.layers.length === 0">
                                                                    <tr><td colspan="4" class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">No layers</td></tr>
                                                                </template>
                                                                <template x-for="layer in layup.layers">
                                                                    <tr>
                                                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100" x-text="layer.layer_order"></td>
                                                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="layer.thickness"></td>
                                                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="layer.width"></td>
                                                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="layer.angle"></td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button @click="selectedSupplier = null" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Import Modal -->
            <div x-show="showImportModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showImportModal" @click="showImportModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    
                    <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">Import Supplier JSON</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Select JSON File</label>
                                    <input type="file" accept=".json" @change="handleFileSelect" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/30 dark:file:text-indigo-300">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Conflict Resolution Strategy</label>
                                    <select x-model="importStrategy" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md text-gray-300">
                                        <option value="skip">Skip Conflicting Layups</option>
                                        <option value="overwrite">Overwrite Conflicting Layups/Layers</option>
                                        <option value="duplicate">Duplicate (Append '- Imported')</option>
                                        <option value="reject">Reject Entire Import on Conflict</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button @click="submitImport" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Import
                            </button>
                            <button @click="showImportModal = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Supplier Modal -->
            <div x-show="showAddSupplierModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <!-- Background overlay -->
                    <div x-show="showAddSupplierModal" @click="showAddSupplierModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    
                    <!-- Modal panel -->
                    <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4" id="modal-title">
                                Add New Supplier
                            </h3>
                            <div class="mt-2">
                                <label for="supplierName" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Supplier Name</label>
                                <input type="text" x-model="newSupplierName" id="supplierName" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-gray-300 rounded-md py-2 px-3 border" placeholder="Enter supplier name...">
                                <p x-show="addSupplierError" x-text="addSupplierError" class="mt-2 text-sm text-red-600 dark:text-red-400" style="display: none;"></p>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button @click="createSupplier" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm" :disabled="isSaving" :class="isSaving ? 'opacity-50 cursor-not-allowed' : ''">
                                <span x-show="!isSaving">Save Supplier</span>
                                <span x-show="isSaving">Saving...</span>
                            </button>
                            <button @click="closeAddSupplierModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('cltApp', () => ({
                suppliers: [],
                isLoading: false,
                isSaving: false,
                message: '',
                isError: false,
                
                // Layup Viewing
                selectedSupplier: null,
                layups: [],
                
                // Add Supplier
                showAddSupplierModal: false,
                newSupplierName: '',
                addSupplierError: '',
                
                // Import
                showImportModal: false,
                importStrategy: 'skip',
                importFileContent: null,
                
                init() {
                    this.fetchSuppliers();
                },
                
                showMessage(text, isError = false) {
                    this.message = text;
                    this.isError = isError;
                    setTimeout(() => { this.message = ''; }, 5000);
                },

                async fetchSuppliers() {
                    this.isLoading = true;
                    try {
                        const response = await axios.get('/api/suppliers');
                        this.suppliers = response.data;
                    } catch (error) {
                        this.showMessage('Failed to load suppliers.', true);
                    } finally {
                        this.isLoading = false;
                    }
                },
                
                async viewDetails(supplier) {
                    this.selectedSupplier = supplier;
                    this.layups = [];
                    try {
                        // Fetch Layups for the supplier. Wait, we don't have a direct /suppliers/{id}/layups with layers included?
                        // Let's use the export endpoint which returns everything!
                        const response = await axios.get(`/api/suppliers/${supplier.id}/export`);
                        if(response.data && response.data.layups) {
                            this.layups = response.data.layups;
                        }
                    } catch (error) {
                        this.showMessage('Failed to load layups.', true);
                    }
                },
                
                closeAddSupplierModal() {
                    this.showAddSupplierModal = false;
                    this.newSupplierName = '';
                    this.addSupplierError = '';
                },

                async createSupplier() {
                    if (!this.newSupplierName.trim()) {
                        this.addSupplierError = 'Supplier name is required.';
                        return;
                    }
                    this.isSaving = true;
                    this.addSupplierError = '';
                    
                    try {
                        await axios.post('/api/suppliers', { name: this.newSupplierName });
                        this.showMessage('Supplier created successfully!');
                        this.closeAddSupplierModal();
                        this.fetchSuppliers();
                    } catch (error) {
                        if (error.response?.status === 422) {
                            this.addSupplierError = error.response.data.errors?.name?.[0] || 'Validation error.';
                        } else {
                            this.addSupplierError = 'An error occurred while creating.';
                        }
                    } finally {
                        this.isSaving = false;
                    }
                },

                async deleteSupplier(id) {
                    if (!confirm('Are you sure you want to delete this supplier? All layups and layers will be lost.')) return;
                    
                    try {
                        await axios.delete(`/api/suppliers/${id}`);
                        this.showMessage('Supplier deleted.');
                        this.fetchSuppliers();
                    } catch (error) {
                        this.showMessage('Failed to delete supplier.', true);
                    }
                },
                
                async exportSupplier(id) {
                    try {
                        const response = await axios.get(`/api/suppliers/${id}/export`);
                        
                        // Create downloadable JSON file
                        const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(response.data, null, 2));
                        const downloadAnchorNode = document.createElement('a');
                        downloadAnchorNode.setAttribute("href",     dataStr);
                        downloadAnchorNode.setAttribute("download", `supplier_${id}_export.json`);
                        document.body.appendChild(downloadAnchorNode); // required for firefox
                        downloadAnchorNode.click();
                        downloadAnchorNode.remove();
                        this.showMessage(`Export successful for Supplier #${id}`);
                    } catch (error) {
                        this.showMessage('Failed to export data.', true);
                    }
                },
                
                handleFileSelect(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        try {
                            // Parse immediately to validate JSON correctness
                            this.importFileContent = JSON.parse(e.target.result);
                        } catch (err) {
                            alert("Invalid JSON file formatting.");
                            event.target.value = null; // Clear input
                            this.importFileContent = null;
                        }
                    };
                    reader.readAsText(file);
                },
                
                async submitImport() {
                    if (!this.importFileContent) {
                        alert("Please select a valid JSON file first.");
                        return;
                    }
                    
                    try {
                        const payload = {
                            strategy: this.importStrategy,
                            data: this.importFileContent
                        };
                        
                        await axios.post('/api/suppliers/import', payload);
                        this.showMessage('Import processed successfully!');
                        this.showImportModal = false;
                        this.importFileContent = null;
                        this.fetchSuppliers();
                    } catch (error) {
                        if (error.response?.data?.error) {
                            alert(`Import Failed: ${error.response.data.error}`);
                        } else {
                            alert("An unexpected error occurred during import.");
                        }
                    }
                }
            }))
        })
    </script>
</x-app-layout>

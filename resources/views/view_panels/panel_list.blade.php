@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Panel List</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter panel name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Type</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter panel type">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter contact number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Pending</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div class="flex gap-3">
            <button class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m4 4h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                </svg>
                Show Print
            </button>
            <button class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export to Excel
            </button>
        </div>
    </div>

    <!-- Panel Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Category</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Type</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Coordinator Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rider Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Discount Allowed</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reports Online</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Send SMS on Booking</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Send SMS on Report</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Show Credentials</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Print Rate List</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Export to Excel</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data row -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">ABC Corporation</td>
                    <td class="px-4 py-4 text-sm">Corporate</td>
                    <td class="px-4 py-4 text-sm">Company</td>
                    <td class="px-4 py-4 text-sm">John Smith</td>
                    <td class="px-4 py-4 text-sm">Mike Johnson</td>
                    <td class="px-4 py-4 text-sm">011-23456789</td>
                    <td class="px-4 py-4 text-sm">123 Business Rd</td>
                    <td class="px-4 py-4 text-sm">Yes (15%)</td>
                    <td class="px-4 py-4 text-sm">Yes</td>
                    <td class="px-4 py-4 text-sm">Yes</td>
                    <td class="px-4 py-4 text-sm">Yes</td>
                    <td class="px-4 py-4 text-sm">No</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <div class="flex flex-col gap-1">
                            <button class="text-green-600 hover:text-green-900 text-xs edit-rate-btn">Edit Rate List</button>
                            <button class="text-blue-600 hover:text-blue-900 text-xs view-rate-btn">View Rate List</button>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-purple-600 hover:text-purple-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Active</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 1 of 10 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>

<!-- Edit Panel Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Edit Panel</h3>
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="ABC Corporation">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Mode</label>
                        <select class="w-full px-3 py-2 border rounded-md">
                            <option>Credit</option>
                            <option>Cash</option>
                            <option>Prepaid</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panel Category</label>
                        <select class="w-full px-3 py-2 border rounded-md">
                            <option>Corporate</option>
                            <option>Insurance</option>
                            <option>Government</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Coordinator Name</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="John Smith">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="011-23456789">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <textarea class="w-full px-3 py-2 border rounded-md h-20">123 Business Rd</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rate Profile</label>
                        <select class="w-full px-3 py-2 border rounded-md">
                            <option>Corporate Rates</option>
                            <option>Standard Rates</option>
                            <option>Premium Rates</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panel Logo</label>
                        <input type="file" class="w-full px-3 py-2 border rounded-md">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-4">
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                            <div class="ml-3 text-sm">Discount Allowed</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Is Discount Card Panel</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                            <div class="ml-3 text-sm">Reports Online</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                            <div class="ml-3 text-sm">Send SMS on Booking</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                            <div class="ml-3 text-sm">Send SMS on Report</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Show Credentials on Slip</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Don't Show Rates at Booking</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Don't Show Rates on Slip</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                            <div class="ml-3 text-sm">Is Active</div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Discount Percentage</label>
                    <input type="number" class="w-full px-3 py-2 border rounded-md" value="15">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Add Branch Name</label>
                    <div class="flex gap-2">
                        <select class="flex-1 px-3 py-2 border rounded-md">
                            <option>Select Branch</option>
                            <option>Main Branch</option>
                            <option>North Branch</option>
                            <option>South Branch</option>
                        </select>
                        <button type="button" class="px-3 py-2 bg-blue-600 text-white rounded-md">+</button>
                    </div>
                    <div class="mt-2 p-2 border rounded-md">
                        <div class="text-sm text-gray-500">No branches selected</div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50" onclick="closeModal()">Close</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Rate List Modal -->
<div id="rateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Edit Rate List - ABC Corporation</h3>
            
            <!-- Rate Adjustment Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">All Test Rate</label>
                    <div class="flex items-center">
                        <button class="px-3 py-2 bg-gray-200 rounded-l-md">-</button>
                        <input type="number" class="w-16 px-2 py-2 border-y text-center" value="0">
                        <button class="px-3 py-2 bg-gray-200 rounded-r-md">+</button>
                        <span class="ml-2 text-sm">% adjustment</span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Special Test Rate</label>
                    <div class="flex items-center">
                        <button class="px-3 py-2 bg-gray-200 rounded-l-md">-</button>
                        <input type="number" class="w-16 px-2 py-2 border-y text-center" value="0">
                        <button class="px-3 py-2 bg-gray-200 rounded-r-md">+</button>
                        <span class="ml-2 text-sm">% adjustment</span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Routine Test Rate</label>
                    <div class="flex items-center">
                        <button class="px-3 py-2 bg-gray-200 rounded-l-md">-</button>
                        <input type="number" class="w-16 px-2 py-2 border-y text-center" value="0">
                        <button class="px-3 py-2 bg-gray-200 rounded-r-md">+</button>
                        <span class="ml-2 text-sm">% adjustment</span>
                    </div>
                </div>
            </div>

            <!-- Test Rates Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate (Rs)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-4 py-4 text-sm">Complete Blood Count</td>
                            <td class="px-4 py-4 text-sm">
                                <input type="number" class="w-24 px-2 py-1 border rounded-md" value="500">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-4 text-sm">Blood Glucose</td>
                            <td class="px-4 py-4 text-sm">
                                <input type="number" class="w-24 px-2 py-1 border rounded-md" value="300">
                            </td>
                        </tr>
                        <tr>
                            <td class="px-4 py-4 text-sm">Liver Function Test</td>
                            <td class="px-4 py-4 text-sm">
                                <input type="number" class="w-24 px-2 py-1 border rounded-md" value="1200">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end gap-3 pt-6">
                <button type="button" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50" onclick="closeRateModal()">Close</button>
                <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save Rates</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
function openModal() {
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function openRateModal() {
    document.getElementById('rateModal').classList.remove('hidden');
}

function closeRateModal() {
    document.getElementById('rateModal').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    // Edit panel modal
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', openModal);
    });

    // Edit rate list modal
    document.querySelectorAll('.edit-rate-btn').forEach(btn => {
        btn.addEventListener('click', openRateModal);
    });

    // Close modals when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    document.getElementById('rateModal').addEventListener('click', function(e) {
        if (e.target === this) closeRateModal();
    });

    // Rate adjustment buttons
    document.querySelectorAll('.bg-gray-200').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const currentValue = parseInt(input.value);
            
            if (this.textContent === '+') {
                input.value = currentValue + 1;
            } else {
                input.value = currentValue - 1;
            }
        });
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}

/* Toggle switch styling */
.w-10.h-4 {
    transition: background-color 0.2s;
}

/* Modal scrollbar styling */
.overflow-y-auto {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e0 #f7fafc;
}

.overflow-y-auto::-webkit-scrollbar {
    width: 8px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f7fafc;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background-color: #cbd5e0;
    border-radius: 4px;
}
</style>
@stop
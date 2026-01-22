@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Panel Order List</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Order ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter order ID">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Panels</option>
                    <option value="corporate">Corporate Panel</option>
                    <option value="insurance">Insurance Panel</option>
                    <option value="government">Government Panel</option>
                    <option value="abc">ABC Corporation</option>
                    <option value="xyz">XYZ Industries</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Branches</option>
                    <option value="main">Main Branch</option>
                    <option value="north">North Branch</option>
                    <option value="south">South Branch</option>
                    <option value="east">East Branch</option>
                    <option value="west">West Branch</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reset</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">Select Status</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Panel Order Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S. NO</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order Date/Time</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">MR/Ref No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lab Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Print</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Take Order / Delete</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">ORD-001</td>
                    <td class="px-4 py-4 text-sm">2023-12-15 10:30 AM</td>
                    <td class="px-4 py-4 text-sm">MR-12345</td>
                    <td class="px-4 py-4 text-sm font-medium">John Doe</td>
                    <td class="px-4 py-4 text-sm">9876543210</td>
                    <td class="px-4 py-4 text-sm">john.doe@email.com</td>
                    <td class="px-4 py-4 text-sm">Main Laboratory</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">CBC, LFT, KFT</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Fasting sample</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-green-600 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m4 4h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <div class="flex flex-col gap-1">
                            <button class="bg-green-600 text-white px-2 py-1 rounded text-xs hover:bg-green-700">
                                Take Order
                            </button>
                            <button class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">ORD-002</td>
                    <td class="px-4 py-4 text-sm">2023-12-15 11:45 AM</td>
                    <td class="px-4 py-4 text-sm">MR-12346</td>
                    <td class="px-4 py-4 text-sm font-medium">Jane Smith</td>
                    <td class="px-4 py-4 text-sm">9876543211</td>
                    <td class="px-4 py-4 text-sm">jane.smith@email.com</td>
                    <td class="px-4 py-4 text-sm">North Branch</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Thyroid Profile, Vitamin D</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Urgent</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-green-600 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m4 4h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <div class="flex flex-col gap-1">
                            <button class="bg-green-600 text-white px-2 py-1 rounded text-xs hover:bg-green-700">
                                Take Order
                            </button>
                            <button class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">ORD-003</td>
                    <td class="px-4 py-4 text-sm">2023-12-15 02:15 PM</td>
                    <td class="px-4 py-4 text-sm">MR-12347</td>
                    <td class="px-4 py-4 text-sm font-medium">Robert Johnson</td>
                    <td class="px-4 py-4 text-sm">9876543212</td>
                    <td class="px-4 py-4 text-sm">robert.j@email.com</td>
                    <td class="px-4 py-4 text-sm">South Branch</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">ECG, X-Ray Chest</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Senior citizen discount</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-green-600 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m4 4h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <div class="flex flex-col gap-1">
                            <button class="bg-green-600 text-white px-2 py-1 rounded text-xs hover:bg-green-700">
                                Take Order
                            </button>
                            <button class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 3 of 15 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">4</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">5</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        alert('Search functionality would be implemented here');
    });
    
    resetBtn.addEventListener('click', function() {
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            if (input.type === 'text') input.value = '';
            if (input.tagName === 'SELECT') input.selectedIndex = 0;
        });
    });

    // Action buttons functionality
    const editButtons = document.querySelectorAll('button.text-blue-600');
    const printButtons = document.querySelectorAll('button.text-green-600');
    const takeOrderButtons = document.querySelectorAll('button.bg-green-600');
    const deleteButtons = document.querySelectorAll('button.bg-red-600');
    
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            alert('Edit functionality would be implemented here');
        });
    });
    
    printButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            alert('Print functionality would be implemented here');
        });
    });
    
    takeOrderButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const orderId = this.closest('tr').cells[1].textContent;
            alert('Taking order: ' + orderId);
        });
    });
    
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this order?')) {
                alert('Order deleted successfully');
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

/* Ensure tables are responsive on mobile */
.overflow-x-auto {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Style for pagination active state */
.bg-blue-600 {
    background-color: #2563eb;
}
</style>
@stop
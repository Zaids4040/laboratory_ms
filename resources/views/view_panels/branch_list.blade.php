@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Branch List</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter branch name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter contact number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Manager Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter manager name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Manager Contact No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter manager contact">
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Branch Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Branch Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Branch Prefix</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No 2</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Timing</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cut Off</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Travel Time</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Discount</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Default Panel</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Holidays</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delete</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">Main Branch</td>
                    <td class="px-4 py-4 text-sm">MB</td>
                    <td class="px-4 py-4 text-sm">011-23456789</td>
                    <td class="px-4 py-4 text-sm">011-23456780</td>
                    <td class="px-4 py-4 text-sm">John Smith</td>
                    <td class="px-4 py-4 text-sm">9876543210</td>
                    <td class="px-4 py-4 text-sm">123 Main St, City</td>
                    <td class="px-4 py-4 text-sm">8:00 AM - 8:00 PM</td>
                    <td class="px-4 py-4 text-sm">4:00 PM</td>
                    <td class="px-4 py-4 text-sm">2 days</td>
                    <td class="px-4 py-4 text-sm">Yes (10%)</td>
                    <td class="px-4 py-4 text-sm">Corporate</td>
                    <td class="px-4 py-4 text-sm">Sunday</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <!-- Additional sample rows would go here -->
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

<!-- Edit Branch Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Edit Branch</h3>
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="Main Branch" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch Prefix</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="MB">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch Phone No <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="011-23456789" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch Phone No 2</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="011-23456780">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Manager Name <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="John Smith" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Manager Contact No <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="9876543210" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Address <span class="text-red-500">*</span></label>
                        <textarea class="w-full px-3 py-2 border rounded-md h-20" required>123 Main St, City</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Timing <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="8:00 AM - 8:00 PM" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cut Off <span class="text-red-500">*</span></label>
                        <input type="time" class="w-full px-3 py-2 border rounded-md" value="16:00" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Travel Time in Days <span class="text-red-500">*</span></label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount Percentage</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="10" disabled>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Default Panel <span class="text-red-500">*</span></label>
                        <select class="w-full px-3 py-2 border rounded-md" required>
                            <option>Corporate</option>
                            <option>Insurance</option>
                            <option>Government</option>
                            <option>Individual</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Holidays</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="Sunday">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 pt-4">
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                            <div class="ml-3 text-sm">Discount Allowed <span class="text-red-500">*</span></div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Use Thermal Printer Slip</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                            <div class="ml-3 text-sm">Is Active</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Hide Logo On Prescription</div>
                        </label>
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
@stop

@section('scripts')
<script>
function openModal() {
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to all edit buttons
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', openModal);
    });

    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Toggle switch functionality
    const toggleSwitches = document.querySelectorAll('input[type="checkbox"]');
    
    toggleSwitches.forEach(switchEl => {
        switchEl.addEventListener('change', function() {
            const slider = this.parentElement.querySelector('div');
            if (this.checked) {
                slider.classList.add('bg-blue-600');
                slider.classList.remove('bg-gray-400');
            } else {
                slider.classList.remove('bg-blue-600');
                slider.classList.add('bg-gray-400');
            }
        });
    });

    // Enable/disable discount percentage based on discount allowed toggle
    const discountAllowed = document.querySelector('input[type="checkbox"]');
    const discountPercentage = document.querySelector('input[value="10"]');
    
    discountAllowed.addEventListener('change', function() {
        discountPercentage.disabled = !this.checked;
    });

    // Search and reset functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        alert('Search functionality would be implemented here');
    });
    
    resetBtn.addEventListener('click', function() {
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            if (input.type === 'text') input.value = '';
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
.relative input:checked ~ .dot {
    transform: translateX(100%);
}

/* Modal scrollbar styling */
.modal-content {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e0 #f7fafc;
}

.modal-content::-webkit-scrollbar {
    width: 8px;
}

.modal-content::-webkit-scrollbar-track {
    background: #f7fafc;
}

.modal-content::-webkit-scrollbar-thumb {
    background-color: #cbd5e0;
    border-radius: 4px;
}
</style>
@stop
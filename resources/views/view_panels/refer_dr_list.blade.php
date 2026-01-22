@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Referred Doctor List</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Doctor Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter doctor name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter contact number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Specialty</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter specialty">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter location">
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
        </div>
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Doctor Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reg Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Specialty</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Branch Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Send SMS on Booking</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reg By</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delete</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">DR-001</td>
                    <td class="px-4 py-4 text-sm">2023-11-15</td>
                    <td class="px-4 py-4 text-sm font-medium">Dr. John Smith</td>
                    <td class="px-4 py-4 text-sm">9876543210</td>
                    <td class="px-4 py-4 text-sm">Cardiology</td>
                    <td class="px-4 py-4 text-sm">City Center</td>
                    <td class="px-4 py-4 text-sm">Main Branch</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Yes</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Admin</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 极速赛车开奖直播 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5极速赛车开奖直播" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium">DR-002</td>
                    <td class="px-4 py-4极速赛车开奖直播 text-sm">2023-11-16</td>
                    <td class="px-4 py-4 text-sm font-medium">Dr. Sarah Johnson</td>
                    <td class="px-4 py-4 text-sm">9876543211</td>
                    <td class="px-4 py-4 text-sm">Neurology</td>
                    <td class="px-4 py-4 text-sm">North Area</td>
                    <td class="px-4 py-4 text-sm">North Branch</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Yes</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Manager</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2极速赛车开奖直播 v11a2 2 0 002 2h11a2 2 0 002-2v-5极速赛车开奖直播 m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10极速赛车开奖直播 V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm font-medium">DR-003</td>
                    <td class="px-4 py-4 text-sm">2023-11-17</td>
                    <td class="px-4 py-4 text-sm font-medium">Dr. Michael Brown</td>
                    <td class="px-4 py-4 text-sm">9876543212</td>
                    <td class="px-4 py-4 text-sm">Orthopedics</td>
                    <td class="px-4 py-4 text-sm">South Area</td>
                    <td class="px-4 py-4 text-sm">South Branch</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">No</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Admin</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="current极速赛车开奖直播 Color" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586极速赛车开奖直播 z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </极速赛车开奖直播 svg>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 3 of 25 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:极速赛车开奖直播 bg-gray-100">4</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">5</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>

<!-- Edit Doctor Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Edit Referred Doctor</h3>
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Doctor Name <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="Dr. John Smith" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name <span class="text-red-500">*</span></label>
                        <select class="w-full px-3 py-2 border rounded-md" required>
                            <option>Main Branch</option>
                            <option>North Branch</option>
                            <option>South Branch</option>
                            <option>East Branch</option>
                            <option>West Branch</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="9876543210">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Specialty</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="Cardiology">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" value="City Center">
                    </div>
                </div>

                <!-- Share Settings -->
                <div class="pt-4">
                    <h4 class="text-lg font-medium text-gray-800 mb-3">Share Settings</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only" checked>
                                <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                                <div class="ml-3 text-sm">Give Share To Dr</div>
                            </label>
                        </div>
                        <div class="flex items-center">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only">
                                <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                                <div class="ml-3 text-sm">Give Discount To Patient</div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Percentage Settings -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Routine %</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="15">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Special %</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="20">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">X-Ray %</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="10">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-极速赛车开奖直播 700 mb-1">Ultrasound %</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="12">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ECG %</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="8">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">OPG %</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md" value="5">
                    </div>
                </div>

                <!-- Discount Settings -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient Discount %</label>
                    <input type="number" class="w-full px-3 py-2 border rounded-md" value="10" disabled>
                </div>

                <!-- SMS Settings -->
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only" checked>
                        <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                        <div class="ml-3 text-sm">Send SMS on their patient's booking</div>
                    </label>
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
            
            // Enable/disable patient discount percentage
            if (this.parentElement.textContent.includes('Give Discount To Patient')) {
                const discountPercentage = document.querySelector('input[value="10"]');
                discountPercentage.disabled = !this.checked;
            }
        });
    });

    // Search and reset functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        alert('Search functionality would be implemented here');
    });
    
    resetBtn.addEventListener('click', function() {
        const inputs = document.querySelectorAll('input');
        const selects = document.querySelectorAll('select');
        
        inputs.forEach(input => {
            if (input.type === 'text') input.value = '';
        });
        
        selects.forEach(select => {
            select.selectedIndex = 0;
        });
    });

    // Delete functionality
    const deleteButtons = document.querySelectorAll('button.text-red-600');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const doctorName = this.closest('tr').cells[3].textContent;
            if (confirm('Are you sure you want to delete ' + doctorName + '?')) {
                alert(doctorName + ' has been deleted successfully');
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
@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test Information</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Panels</option>
                    <option value="corporate">Corporate Panel</option>
                    <option value="insurance">Insurance Panel</option>
                    <option value="government">Government Panel</option>
                    <option value="individual">Individual</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Search test name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Show All</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="all">All Tests</option>
                    <option value="active">Active Tests Only</option>
                    <option value="inactive">Inactive Tests Only</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Departments</option>
                    <option value="pathology">Pathology</option>
                    <option value="radiology">Radiology</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                    <option value="microbiology">Microbiology</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reference Ranges</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All</option>
                    <option value="with">With Reference Ranges</option>
                    <option value="without">Without Reference Ranges</option>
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Show Rate List of All Panels
            </button>
        </div>
    </div>

    <!-- Test Information Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking Category</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sample Collect</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Report Day(s)</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate (Rs)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">Complete Blood Count (CBC)</td>
                    <td class="px-4 py-4 text-sm">Routine</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                    <td class="px-4 py-4 text-sm">Blood</td>
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">500.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">Urine Routine Examination</td>
                    <td class="px-4 py-4 text-sm">Routine</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                    <td class="px-4 py-4 text-sm">Urine</td>
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">250.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">X-Ray Chest PA View</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">NA</td>
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">800.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">4</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">ECG</td>
                    <td class="px-4 py-4 text-sm">Cardiology</td>
                    <td class="px-4 py-4 text-sm">Cardiology</td>
                    <td class="px-4 py-4 text-sm">NA</td>
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">600.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">5</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">Lipid Profile</td>
                    <td class="px-4 py-4 text-sm">Package</td>
                    <td class="px-4 py-4 text-sm">Biochemistry</td>
                    <td class="px-4 py-4 text-sm">Blood</td>
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium">1200.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">6</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">Liver Function Test</td>
                    <td class="px-4 py-4 text-sm">Package</td>
                    <td class="px-4 py-4 text-sm">Biochemistry</td>
                    <td class="px-4 py-4 text-sm">Blood</td>
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium">1500.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">7</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">Ultrasound Whole Abdomen</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">NA</td>
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">2000.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">8</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CT Scan Head</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">NA</td>
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium">4500.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">9</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">MRI Brain</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">NA</td>
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm font-medium">8000.00</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">10</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">Thyroid Profile</td>
                    <td class="px-4 py-4 text-sm">Package</td>
                    <td class="px-4 py-4 text-sm">Biochemistry</td>
                    <td class="px-4 py-4 text-sm">Blood</td>
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium">1800.00</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 10 of 50 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">4</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality would be implemented here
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
    const printBtn = document.querySelector('.bg-green-600');
    const rateListBtn = document.querySelector('.bg-purple-600');
    
    printBtn.addEventListener('click', function() {
        alert('Print functionality would be implemented here');
    });
    
    rateListBtn.addEventListener('click', function() {
        alert('Rate list functionality would be implemented here');
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}
</style>
@stop
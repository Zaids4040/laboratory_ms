@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Pending Test</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Department Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Departments</option>
                    <option value="pathology">Pathology</option>
                    <option value="radiology">Radiology</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                    <option value="microbiology">Microbiology</option>
                    <option value="biochemistry">Biochemistry</option>
                </select>
            </div>
            
            <!-- Booking ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter booking ID">
            </div>
            
            <!-- Panel Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Panels</option>
                    <option value="corporate">Corporate Panel</option>
                    <option value="insurance">Insurance Panel</option>
                    <option value="government">Government Panel</option>
                    <option value="abc">ABC Corporation</option>
                    <option value="xyz">XYZ Industries</option>
                    <option value="healthcare">Healthcare Solutions</option>
                </select>
            </div>
            
            <!-- Test Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Tests</option>
                    <option value="cbc">Complete Blood Count (CBC)</option>
                    <option value="lft">Liver Function Test (LFT)</option>
                    <option value="kft">Kidney Function Test (KFT)</option>
                    <option value="thyroid">Thyroid Profile</option>
                    <option value="diabetes">Diabetes Profile</option>
                    <option value="lipid">Lipid Profile</option>
                    <option value="ecg">ECG</option>
                    <option value="xray">X-Ray Chest</option>
                    <option value="mri">MRI Scan</option>
                </select>
            </div>
            
            <!-- Branch Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Branches</option>
                    <option value="main">Main Branch</option>
                    <option value="north">North Branch</option>
                    <option value="south">South Branch</option>
                    <option value="east">East Branch</option>
                    <option value="west">West Branch</option>
                </select>
            </div>
            
            <!-- Rider Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rider Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Riders</option>
                    <option value="rider1">John Smith</option>
                    <option value="rider2">Mike Johnson</option>
                    <option value="rider3">David Wilson</option>
                    <option value="rider4">Robert Brown</option>
                    <option value="rider5">James Davis</option>
                </select>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-between items-center mt-6">
            <div class="flex gap-3">
                <button class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m4 4h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                    </svg>
                    Show Print
                </button>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Show Print Summary
                </button>
            </div>
            <div class="flex gap-3">
                <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                    Reset
                </button>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Search
                </button>
            </div>
        </div>
    </div>

    <!-- Pending Test Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Pending Test Records
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reporting Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">MR/Ref No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Sample data rows -->
                    <tr class="hover:bg-yellow-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">1</td>
                        <td class="px-4 py-4 text-sm">2023-12-15</td>
                        <td class="px-4 py-4 text-sm text-red-600 font-medium">2023-12-16</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-001</td>
                        <td class="px-4 py-4 text-sm">ABC Corporation</td>
                        <td class="px-4 py-4 text-sm">MR-001</td>
                        <td class="px-4 py-4 text-sm">John Doe</td>
                        <td class="px-4 py-4 text-sm">Male</td>
                        <td class="px-4 py-4 text-sm">MRI Brain</td>
                        <td class="px-4 py-4 text-sm">Radiology</td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-green-600 hover:text-green-900 text-sm">Mark Complete</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-yellow-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">2</td>
                        <td class="px-4 py-4 text-sm">2023-12-15</td>
                        <td class="px-4 py-4 text-sm text-red-600 font-medium">2023-12-17</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-002</td>
                        <td class="px-4 py-4 text-sm">XYZ Industries</td>
                        <td class="px-4 py-4 text-sm">MR-002</td>
                        <td class="px-4 py-4 text-sm">Jane Smith</td>
                        <td class="px-4 py-4 text-sm">Female</td>
                        <td class="px-4 py-4 text-sm">CT Scan Chest</td>
                        <td class="px-4 py-4 text-sm">Radiology</td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-green-600 hover:text-green-900 text-sm">Mark Complete</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-yellow-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">3</td>
                        <td class="px-4 py-4 text-sm">2023-12-14</td>
                        <td class="px-4 py-4 text-sm text-red-600 font-medium">2023-12-16</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-003</td>
                        <td class="px-4 py-4 text-sm">Healthcare Solutions</td>
                        <td class="px-4 py-4 text-sm">MR-003</td>
                        <td class="px-4 py-4 text-sm">Robert Johnson</td>
                        <td class="px-4 py-4 text-sm">Male</td>
                        <td class="px-4 py-4 text-sm">Liver Function Test</td>
                        <td class="px-4 py-4 text-sm">Pathology</td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-green-600 hover:text-green-900 text-sm">Mark Complete</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-yellow-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">4</td>
                        <td class="px-4 py-4 text-sm">2023-12-14</td>
                        <td class="px-4 py-4 text-sm text-red-600 font-medium">2023-12-18</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-004</td>
                        <td class="px-4 py-4 text-sm">Medicare Providers</td>
                        <td class="px-4 py-4 text-sm">MR-004</td>
                        <td class="px-4 py-4 text-sm">Sarah Wilson</td>
                        <td class="px-4 py-4 text-sm">Female</td>
                        <td class="px-4 py-4 text-sm">Genetic Testing</td>
                        <td class="px-4 py-4 text-sm">Microbiology</td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-green-600 hover:text-green-900 text-sm">Mark Complete</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-yellow-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">5</td>
                        <td class="px-4 py-4 text-sm">2023-12-13</td>
                        <td class="px-4 py-4 text-sm text-red-600 font-medium">2023-12-15</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-005</td>
                        <td class="px-4 py-4 text-sm">Wellness Center</td>
                        <td class="px-4 py-4 text-sm">MR-005</td>
                        <td class="px-4 py-4 text-sm">Michael Brown</td>
                        <td class="px-4 py-4 text-sm">Male</td>
                        <td class="px-4 py-4 text-sm">ECG</td>
                        <td class="px-4 py-4 text-sm">Cardiology</td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-green-600 hover:text-green-900 text-sm">Mark Complete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 5 of 18 results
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
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    const printBtn = document.querySelector('.bg-green-600');
    const printSummaryBtn = document.querySelectorAll('.bg-blue-600')[1];
    
    searchBtn.addEventListener('click', function() {
        const deptName = document.querySelectorAll('select')[0].value;
        const bookingId = document.querySelector('input[type="text"]').value;
        const panelName = document.querySelectorAll('select')[1].value;
        const testName = document.querySelectorAll('select')[2].value;
        const branchName = document.querySelectorAll('select')[3].value;
        const riderName = document.querySelectorAll('select')[4].value;
        
        console.log('Search criteria:', { 
            deptName, bookingId, panelName, testName, branchName, riderName 
        });
        
        alert('Search functionality would filter pending tests based on your criteria');
    });
    
    resetBtn.addEventListener('click', function() {
        document.querySelector('input[type="text"]').value = '';
        document.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        alert('All filters have been reset');
    });
    
    printBtn.addEventListener('click', function() {
        alert('Print functionality would generate a detailed printout of pending tests');
    });
    
    printSummaryBtn.addEventListener('click', function() {
        alert('Print Summary functionality would generate a summary report of pending tests');
    });
    
    // Mark Complete functionality
    const completeButtons = document.querySelectorAll('button.text-green-600');
    completeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.closest('tr').querySelector('td:nth-child(4)').textContent;
            const testName = this.closest('tr').querySelector('td:nth-child(9)').textContent;
            
            if (confirm(`Mark test "${testName}" for booking ${bookingId} as complete?`)) {
                alert(`Test marked as complete for booking ${bookingId}`);
                // In real application, you would update the status in the database
                this.textContent = 'Completed';
                this.classList.remove('text-green-600', 'hover:text-green-900');
                this.classList.add('text-gray-500', 'cursor-default');
                this.disabled = true;
            }
        });
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-yellow-50:hover {
    background-color: #fefce8;
}

/* Ensure tables are responsive on mobile */
.overflow-x-auto {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Smooth transitions */
.transition-colors {
    transition: background-color 0.2s ease;
}

/* Style for pagination active state */
.bg-blue-600 {
    background-color: #2563eb;
}

/* Gradient background for table header */
.bg-gradient-to-r {
    background-image: linear-gradient(to right, var(--tw-gradient-stops));
}

/* Red color for overdue reporting dates */
.text-red-600 {
    color: #dc2626;
}
</style>
@stop
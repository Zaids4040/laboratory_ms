@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Sample Outsource Sheet</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- From Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <!-- To Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <!-- Panel Type -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Type</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Types</option>
                    <option value="corporate">Corporate</option>
                    <option value="insurance">Insurance</option>
                    <option value="government">Government</option>
                    <option value="individual">Individual</option>
                </select>
            </div>
            
            <!-- Panel Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Panels</option>
                    <option value="abc">ABC Corporation</option>
                    <option value="xyz">XYZ Industries</option>
                    <option value="healthcare">Healthcare Solutions</option>
                    <option value="medicare">Medicare Providers</option>
                </select>
            </div>
            
            <!-- Department -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Departments</option>
                    <option value="pathology">Pathology</option>
                    <option value="radiology">Radiology</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                </select>
            </div>
            
            <!-- Test Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Tests</option>
                    <option value="mri">MRI Scan</option>
                    <option value="ct">CT Scan</option>
                    <option value="pet">PET Scan</option>
                    <option value="special">Specialized Tests</option>
                    <option value="genetic">Genetic Testing</option>
                </select>
            </div>
            
            <!-- Laboratory -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Laboratory</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Laboratories</option>
                    <option value="lab1">Advanced Diagnostics Lab</option>
                    <option value="lab2">City Medical Laboratory</option>
                    <option value="lab3">National Testing Center</option>
                    <option value="lab4">Specialized Research Lab</option>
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
                </select>
            </div>
            
            <!-- Include -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Include <span class="text-red-500">*</span></label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="all">All Samples</option>
                    <option value="pending">Pending Only</option>
                    <option value="completed">Completed Only</option>
                    <option value="outsourced">Outsourced Only</option>
                </select>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <button class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200">
                Reset
            </button>
            <button class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                Search
            </button>
        </div>
    </div>

    <!-- Outsource Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                Outsource Samples
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S. No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Time</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">MR/Ref No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Age</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Sample data rows -->
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">1</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-001</td>
                        <td class="px-4 py-4 text-sm">2023-12-15 10:30</td>
                        <td class="px-4 py-4 text-sm">ABC Corporation</td>
                        <td class="px-4 py-4 text-sm">MR-001</td>
                        <td class="px-4 py-4 text-sm">John Doe</td>
                        <td class="px-4 py-4 text-sm">Male</td>
                        <td class="px-4 py-4 text-sm">35</td>
                        <td class="px-4 py-4 text-sm">MRI Brain</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">2</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-002</td>
                        <td class="px-4 py-4 text-sm">2023-12-15 11:45</td>
                        <td class="px-4 py-4 text-sm">XYZ Industries</td>
                        <td class="px-4 py-4 text-sm">MR-002</td>
                        <td class="px-4 py-4 text-sm">Jane Smith</td>
                        <td class="px-4 py-4 text-sm">Female</td>
                        <td class="px-4 py-4 text-sm">28</td>
                        <td class="px-4 py-4 text-sm">CT Scan Chest</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">3</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-003</td>
                        <td class="px-4 py-4 text-sm">2023-12-14 09:15</td>
                        <td class="px-4 py-4 text-sm">Healthcare Solutions</td>
                        <td class="px-4 py-4 text-sm">MR-003</td>
                        <td class="px-4 py-4 text-sm">Robert Johnson</td>
                        <td class="px-4 py-4 text-sm">Male</td>
                        <td class="px-4 py-4 text-sm">42</td>
                        <td class="px-4 py-4 text-sm">PET Scan</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">4</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-004</td>
                        <td class="px-4 py-4 text-sm">2023-12-14 14:20</td>
                        <td class="px-4 py-4 text-sm">Medicare Providers</td>
                        <td class="px-4 py-4 text-sm">MR-004</td>
                        <td class="px-4 py-4 text-sm">Sarah Wilson</td>
                        <td class="px-4 py-4 text-sm">Female</td>
                        <td class="px-4 py-4 text-sm">31</td>
                        <td class="px-4 py-4 text-sm">Genetic Testing</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">5</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-005</td>
                        <td class="px-4 py-4 text-sm">2023-12-13 16:30</td>
                        <td class="px-4 py-4 text-sm">Wellness Center</td>
                        <td class="px-4 py-4 text-sm">MR-005</td>
                        <td class="px-4 py-4 text-sm">Michael Brown</td>
                        <td class="px-4 py-4 text-sm">Male</td>
                        <td class="px-4 py-4 text-sm">55</td>
                        <td class="px-4 py-4 text-sm">Specialized Blood Test</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Outsource Action Section -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Outsource Action</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Outsource Laboratory -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Outsource Laboratory</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Laboratory</option>
                    <option value="lab1">Advanced Diagnostics Lab</option>
                    <option value="lab2">City Medical Laboratory</option>
                    <option value="lab3">National Testing Center</option>
                    <option value="lab4">Specialized Research Lab</option>
                    <option value="lab5">Metro Health Laboratory</option>
                </select>
            </div>
            
            <!-- Rider Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rider Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Rider</option>
                    <option value="rider1">John Smith</option>
                    <option value="rider2">Mike Johnson</option>
                    <option value="rider3">David Wilson</option>
                    <option value="rider4">Robert Brown</option>
                    <option value="rider5">James Davis</option>
                </select>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <button class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200">
                Cancel
            </button>
            <button class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-200">
                Confirm Outsource
            </button>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 5 of 15 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default dates
    const today = new Date();
    const sevenDaysAgo = new Date();
    sevenDaysAgo.setDate(today.getDate() - 7);
    
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs[0].value = formatDate(sevenDaysAgo);
    dateInputs[1].value = formatDate(today);
    
    // Select All checkbox functionality
    const selectAll = document.getElementById('selectAll');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');
    
    selectAll.addEventListener('change', function() {
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Individual checkbox functionality
    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (!this.checked) {
                selectAll.checked = false;
            } else {
                // Check if all checkboxes are checked
                const allChecked = Array.from(rowCheckboxes).every(cb => cb.checked);
                selectAll.checked = allChecked;
            }
        });
    });
    
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        const fromDate = dateInputs[0].value;
        const toDate = dateInputs[1].value;
        const panelType = document.querySelectorAll('select')[0].value;
        const panelName = document.querySelectorAll('select')[1].value;
        const department = document.querySelectorAll('select')[2].value;
        const testName = document.querySelectorAll('select')[3].value;
        const laboratory = document.querySelectorAll('select')[4].value;
        const branchName = document.querySelectorAll('select')[5].value;
        const include = document.querySelectorAll('select')[6].value;
        
        console.log('Search criteria:', { 
            fromDate, toDate, panelType, panelName, department, testName, laboratory, branchName, include 
        });
        
        alert('Search functionality would filter results based on your criteria');
    });
    
    resetBtn.addEventListener('click', function() {
        dateInputs[0].value = formatDate(sevenDaysAgo);
        dateInputs[1].value = formatDate(today);
        
        document.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        
        // Uncheck all checkboxes
        selectAll.checked = false;
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        
        alert('All filters have been reset');
    });
    
    // Confirm Outsource functionality
    const confirmBtn = document.querySelector('.bg-green-600');
    confirmBtn.addEventListener('click', function() {
        const selectedRows = Array.from(rowCheckboxes).filter(cb => cb.checked);
        const labSelect = document.querySelectorAll('select')[7];
        const riderSelect = document.querySelectorAll('select')[8];
        
        if (selectedRows.length === 0) {
            alert('Please select at least one sample to outsource.');
            return;
        }
        
        if (!labSelect.value) {
            alert('Please select an outsource laboratory.');
            return;
        }
        
        if (!riderSelect.value) {
            alert('Please select a rider.');
            return;
        }
        
        alert(`Confirming outsource of ${selectedRows.length} samples to ${labSelect.options[labSelect.selectedIndex].text} via ${riderSelect.options[riderSelect.selectedIndex].text}`);
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-blue-50:hover {
    background-color: #eff6ff;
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

/* Checkbox styling */
input[type="checkbox"] {
    cursor: pointer;
}
</style>
@stop
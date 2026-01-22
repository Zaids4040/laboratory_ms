@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Worksheet</h2>
    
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
                    <option value="microbiology">Microbiology</option>
                    <option value="biochemistry">Biochemistry</option>
                    <option value="hematology">Hematology</option>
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
                    <option value="vitamin">Vitamin D Test</option>
                    <option value="ecg">ECG</option>
                    <option value="xray">X-Ray Chest</option>
                    <option value="ultrasound">Ultrasound</option>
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

    <!-- Worksheet Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    Worksheet Records
                </h3>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600" id="selectedCount">0 selected</span>
                    <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 hidden" id="bulkActionBtn">
                        Process Selected
                    </button>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">MR/Ref No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Lab No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="worksheetTableBody">
                    <!-- Sample data rows -->
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">1</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-001</td>
                        <td class="px-4 py-4 text-sm">2023-12-15</td>
                        <td class="px-4 py-4 text-sm">MR-001</td>
                        <td class="px-4 py-4 text-sm">PL-001</td>
                        <td class="px-4 py-4 text-sm">ABC Corporation</td>
                        <td class="px-4 py-4 text-sm">John Doe</td>
                        <td class="px-4 py-4 text-sm">Complete Blood Count</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">2</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-002</td>
                        <td class="px-4 py-4 text-sm">2023-12-15</td>
                        <td class="px-4 py-4 text-sm">MR-002</td>
                        <td class="px-4 py-4 text-sm">PL-002</td>
                        <td class="px-4 py-4 text-sm">XYZ Industries</td>
                        <td class="px-4 py-4 text-sm">Jane Smith</td>
                        <td class="px-4 py-4 text-sm">Liver Function Test</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">3</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-003</td>
                        <td class="px-4 py-4 text-sm">2023-12-14</td>
                        <td class="px-4 py-4 text-sm">MR-003</td>
                        <td class="px-4 py-4 text-sm">PL-003</td>
                        <td class="px-4 py-4 text-sm">Healthcare Solutions</td>
                        <td class="px-4 py-4 text-sm">Robert Johnson</td>
                        <td class="px-4 py-4 text-sm">Kidney Function Test</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">4</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-004</td>
                        <td class="px-4 py-4 text-sm">2023-12-14</td>
                        <td class="px-4 py-4 text-sm">MR-004</td>
                        <td class="px-4 py-4 text-sm">PL-004</td>
                        <td class="px-4 py-4 text-sm">Medicare Providers</td>
                        <td class="px-4 py-4 text-sm">Sarah Wilson</td>
                        <td class="px-4 py-4 text-sm">Thyroid Profile</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">5</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-005</td>
                        <td class="px-4 py-4 text-sm">2023-12-13</td>
                        <td class="px-4 py-4 text-sm">MR-005</td>
                        <td class="px-4 py-4 text-sm">PL-005</td>
                        <td class="px-4 py-4 text-sm">Wellness Center</td>
                        <td class="px-4 py-4 text-sm">Michael Brown</td>
                        <td class="px-4 py-4 text-sm">Diabetes Profile</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">6</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-006</td>
                        <td class="px-4 py-4 text-sm">2023-12-13</td>
                        <td class="px-4 py-4 text-sm">MR-006</td>
                        <td class="px-4 py-4 text-sm">PL-006</td>
                        <td class="px-4 py-4 text-sm">City Hospital</td>
                        <td class="px-4 py-4 text-sm">Emily Davis</td>
                        <td class="px-4 py-4 text-sm">Lipid Profile</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">7</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-007</td>
                        <td class="px-4 py-4 text-sm">2023-12-12</td>
                        <td class="px-4 py-4 text-sm">MR-007</td>
                        <td class="px-4 py-4 text-sm">PL-007</td>
                        <td class="px-4 py-4 text-sm">Government Panel</td>
                        <td class="px-4 py-4 text-sm">David Wilson</td>
                        <td class="px-4 py-4 text-sm">Vitamin D Test</td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-4 text-sm">8</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-2023-008</td>
                        <td class="px-4 py-4 text-sm">2023-12-12</td>
                        <td class="px-4 py-4 text-sm">MR-008</td>
                        <td class="px-4 py-4 text-sm">PL-008</td>
                        <td class="px-4 py-4 text-sm">Insurance Panel</td>
                        <td class="px-4 py-4 text-sm">Jennifer Lee</td>
                        <td class="px-4 py-4 text-sm">ECG</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 8 of 25 results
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
    const selectedCount = document.getElementById('selectedCount');
    const bulkActionBtn = document.getElementById('bulkActionBtn');
    
    selectAll.addEventListener('change', function() {
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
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
            updateSelectedCount();
        });
    });
    
    // Update selected count and show/hide bulk action button
    function updateSelectedCount() {
        const selectedRows = Array.from(rowCheckboxes).filter(cb => cb.checked);
        selectedCount.textContent = `${selectedRows.length} selected`;
        
        if (selectedRows.length > 0) {
            bulkActionBtn.classList.remove('hidden');
        } else {
            bulkActionBtn.classList.add('hidden');
        }
    }
    
    // Bulk action functionality
    bulkActionBtn.addEventListener('click', function() {
        const selectedRows = Array.from(rowCheckboxes).filter(cb => cb.checked);
        alert(`Processing ${selectedRows.length} selected records...`);
        // In real application, you would process the selected records
    });
    
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        const fromDate = dateInputs[0].value;
        const toDate = dateInputs[1].value;
        const panelName = document.querySelectorAll('select')[0].value;
        const department = document.querySelectorAll('select')[1].value;
        const testName = document.querySelectorAll('select')[2].value;
        
        console.log('Search criteria:', { 
            fromDate, toDate, panelName, department, testName 
        });
        
        alert('Search functionality would filter worksheet records based on your criteria');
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
        updateSelectedCount();
        
        alert('All filters have been reset');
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
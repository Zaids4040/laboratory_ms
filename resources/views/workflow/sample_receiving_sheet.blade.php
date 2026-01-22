@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Sample Receiving Sheet</h2>
    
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
                    <option value="walkin">Walk-in</option>
                </select>
            </div>
            
            <!-- Panel Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Panels</option>
                    <option value="abc">ABC Corporation</option>
                    <option value="xyz">XYZ Industries</option>
                    <option value="healthcare">Healthcare Solutions Ltd.</option>
                    <option value="medicare">Medicare Providers</option>
                    <option value="wellness">Wellness Center</option>
                    <option value="cityhospital">City Hospital</option>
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
                    <option value="central">Central Branch</option>
                    <option value="citycenter">City Center Branch</option>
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

    <!-- Sample Receiving Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                Sample Receiving Records
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Receiving ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sample Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Branch</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Sample data rows -->
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">1</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">RCV-2023-001</td>
                        <td class="px-4 py-4 text-sm">2023-12-15</td>
                        <td class="px-4 py-4 text-sm">John Doe</td>
                        <td class="px-4 py-4 text-sm">ABC Corporation</td>
                        <td class="px-4 py-4 text-sm">Complete Blood Count</td>
                        <td class="px-4 py-4 text-sm">Pathology</td>
                        <td class="px-4 py-4 text-sm">Main Branch</td>
                        <td class="px-4 py-4 text-sm">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Received</span>
                        </td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-blue-600 hover:text-blue-900 text-sm">View Details</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">2</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">RCV-2023-002</td>
                        <td class="px-4 py-4 text-sm">2023-12-15</td>
                        <td class="px-4 py-4 text-sm">Jane Smith</td>
                        <td class="px-4 py-4 text-sm">XYZ Industries</td>
                        <td class="px-4 py-4 text-sm">Liver Function Test</td>
                        <td class="px-4 py-4 text-sm">Biochemistry</td>
                        <td class="px-4 py-4 text-sm">North Branch</td>
                        <td class="px-4 py-4 text-sm">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending</span>
                        </td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-blue-600 hover:text-blue-900 text-sm">View Details</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">3</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">RCV-2023-003</td>
                        <td class="px-4 py-4 text-sm">2023-12-14</td>
                        <td class="px-4 py-4 text-sm">Robert Johnson</td>
                        <td class="px-4 py-4 text-sm">Healthcare Solutions</td>
                        <td class="px-4 py-4 text-sm">ECG</td>
                        <td class="px-4 py-4 text-sm">Cardiology</td>
                        <td class="px-4 py-4 text-sm">South Branch</td>
                        <td class="px-4 py-4 text-sm">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Received</span>
                        </td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-blue-600 hover:text-blue-900 text-sm">View Details</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">4</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">RCV-2023-004</td>
                        <td class="px-4 py-4 text-sm">2023-12-14</td>
                        <td class="px-4 py-4 text-sm">Sarah Wilson</td>
                        <td class="px-4 py-4 text-sm">Medicare Providers</td>
                        <td class="px-4 py-4 text-sm">X-Ray Chest</td>
                        <td class="px-4 py-4 text-sm">Radiology</td>
                        <td class="px-4 py-4 text-sm">East Branch</td>
                        <td class="px-4 py-4 text-sm">
                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Rejected</span>
                        </td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-blue-600 hover:text-blue-900 text-sm">View Details</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                        <td class="px-4 py-4 text-sm">5</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">RCV-2023-005</td>
                        <td class="px-4 py-4 text-sm">2023-12-13</td>
                        <td class="px-4 py-4 text-sm">Michael Brown</td>
                        <td class="px-4 py-4 text-sm">Wellness Center</td>
                        <td class="px-4 py-4 text-sm">Vitamin D Test</td>
                        <td class="px-4 py-4 text-sm">Microbiology</td>
                        <td class="px-4 py-4 text-sm">West Branch</td>
                        <td class="px-4 py-4 text-sm">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Received</span>
                        </td>
                        <td class="px-4 py-4 text-sm">
                            <button class="text-blue-600 hover:text-blue-900 text-sm">View Details</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 5 of 25 results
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
    // Set default dates (today for To Date, 7 days ago for From Date)
    const today = new Date();
    const sevenDaysAgo = new Date();
    sevenDaysAgo.setDate(today.getDate() - 7);
    
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    // Set default date values
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs[0].value = formatDate(sevenDaysAgo);
    dateInputs[1].value = formatDate(today);
    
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
        const branchName = document.querySelectorAll('select')[4].value;
        
        // In a real application, you would filter the table based on these criteria
        console.log('Search criteria:', { 
            fromDate, toDate, panelType, panelName, department, testName, branchName 
        });
        
        alert('Search functionality would filter results based on your criteria');
    });
    
    resetBtn.addEventListener('click', function() {
        // Reset date inputs
        dateInputs[0].value = formatDate(sevenDaysAgo);
        dateInputs[1].value = formatDate(today);
        
        // Reset all select dropdowns
        document.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        
        alert('All filters have been reset to default values');
    });
    
    // View Details button functionality
    const viewButtons = document.querySelectorAll('button.text-blue-600');
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const receivingId = this.closest('tr').querySelector('td:nth-child(2)').textContent;
            alert(`Viewing details for: ${receivingId}\nThis would open a detailed view in a real application.`);
        });
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-blue-50:hover {
    background-color: #eff6ff;
}

/* Status badge styling */
.bg-green-100 { background-color: #dcfce7; }
.text-green-800 { color: #166534; }
.bg-yellow-100 { background-color: #fef9c3; }
.text-yellow-800 { color: #854d0e; }
.bg-red-100 { background-color: #fee2e2; }
.text-red-800 { color: #991b1b; }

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
</style>
@stop
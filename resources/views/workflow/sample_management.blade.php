@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Sample Management</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter booking ID">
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
        </div>
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8">
            <button id="samples-tab" class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-blue-500 text-blue-600">
                Samples
            </button>
            <button id="forward-tab" class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                Forward
            </button>
            <button id="tobe-received-tab" class="tab-button py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                To be received
            </button>
        </nav>
    </div>

    <!-- Tab Contents -->
    <div id="tab-contents">
        <!-- Samples Tab Content -->
        <div id="samples-content" class="tab-content active">
            <div class="overflow-x-auto bg-white rounded-lg shadow">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.no</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Collection Time</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm">1</td>
                            <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-001</td>
                            <td class="px-4 py-4 text-sm">John Doe</td>
                            <td class="px-4 py-4 text-sm">Complete Blood Count</td>
                            <td class="px-4 py-4 text-sm">Pathology</td>
                            <td class="px-4 py-4 text-sm">2023-12-15 10:30 AM</td>
                            <td class="px-4 py-4 text-sm">
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Collected</span>
                            </td>
                            <td class="px-4 py-4 text-sm">
                                <button class="text-blue-600 hover:text-blue-900">View Details</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm">2</td>
                            <td class="px-4 py-4 text-sm font-medium text-blue-600">BK-002</td>
                            <td class="px-4 py-4 text-sm">Jane Smith</td>
                            <td class="px-4 py-4 text-sm">Liver Function Test</td>
                            <td class="px-4 py-4 text-sm">Pathology</td>
                            <td class="px-4 py-4 text-sm">2023-12-15 11:45 AM</td>
                            <td class="px-4 py-4 text-sm">
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending</span>
                            </td>
                            <td class="px-4 py-4 text-sm">
                                <button class="text-blue-600 hover:text-blue-900">View Details</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Forward Tab Content -->
        <div id="forward-content" class="tab-content hidden">
            <div class="overflow-x-auto bg-white rounded-lg shadow">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.no</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sample ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">From Department</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">To Department</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Forward Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm">1</td>
                            <td class="px-4 py-4 text-sm font-medium text-blue-600">SMP-001</td>
                            <td class="px-4 py-4 text-sm">Robert Johnson</td>
                            <td class="px-4 py-4 text-sm">Biopsy Analysis</td>
                            <td class="px-4 py-4 text-sm">Pathology</td>
                            <td class="px-4 py-4 text-sm">Histopathology</td>
                            <td class="px-4 py-4 text-sm">2023-12-15 09:15 AM</td>
                            <td class="px-4 py-4 text-sm">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">In Transit</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm">2</td>
                            <td class="px-4 py-4 text-sm font-medium text-blue-600">SMP-002</td>
                            <td class="px-4 py-4 text-sm">Sarah Wilson</td>
                            <td class="px-4 py-4 text-sm">Culture Test</td>
                            <td class="px-4 py-4 text-sm">Microbiology</td>
                            <td class="px-4 py-4 text-sm">Molecular Lab</td>
                            <td class="px-4 py-4 text-sm">2023-12-15 02:30 PM</td>
                            <td class="px-4 py-4 text-sm">
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Received</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- To be received Tab Content -->
        <div id="tobe-received-content" class="tab-content hidden">
            <div class="overflow-x-auto bg-white rounded-lg shadow">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.no</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sample ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">From Branch</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expected Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm">1</td>
                            <td class="px-4 py-4 text-sm font-medium text-blue-600">SMP-003</td>
                            <td class="px-4 py-4 text-sm">Michael Brown</td>
                            <td class="px-4 py-4 text-sm">Genetic Testing</td>
                            <td class="px-4 py-4 text-sm">North Branch</td>
                            <td class="px-4 py-4 text-sm">2023-12-16</td>
                            <td class="px-4 py-4 text-sm">
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending</span>
                            </td>
                            <td class="px-4 py-4 text-sm">
                                <button class="text-green-600 hover:text-green-900">Mark Received</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm">2</td>
                            <td class="px-4 py-4 text-sm font-medium text-blue-600">SMP-004</td>
                            <td class="px-4 py-4 text-sm">Emily Davis</td>
                            <td class="px-4 py-4 text-sm">Specialized Blood Test</td>
                            <td class="px-4 py-4 text-sm">South Branch</td>
                            <td class="px-4 py-4 text-sm">2023-12-17</td>
                            <td class="px-4 py-4 text-sm">
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending</span>
                            </td>
                            <td class="px-4 py-4 text-sm">
                                <button class="text-green-600 hover:text-green-900">Mark Received</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing <span id="showing-count">1</span> to <span id="total-count">2</span> of <span id="total-items">8</span> results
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
    
    document.querySelector('input[type="date"]').value = formatDate(sevenDaysAgo);
    document.querySelectorAll('input[type="date"]')[1].value = formatDate(today);
    
    // Tab functionality
    const tabs = {
        'samples-tab': 'samples-content',
        'forward-tab': 'forward-content',
        'tobe-received-tab': 'tobe-received-content'
    };
    
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabId = this.id;
            
            // Remove active class from all tabs
            tabButtons.forEach(btn => {
                btn.classList.remove('border-blue-500', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Add active class to clicked tab
            this.classList.add('border-blue-500', 'text-blue-600');
            this.classList.remove('border-transparent', 'text-gray-500');
            
            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.add('hidden');
                content.classList.remove('active');
            });
            
            // Show selected tab content
            const contentId = tabs[tabId];
            document.getElementById(contentId).classList.remove('hidden');
            document.getElementById(contentId).classList.add('active');
            
            // Update pagination info based on active tab
            updatePaginationInfo(contentId);
        });
    });
    
    function updatePaginationInfo(tabId) {
        const counts = {
            'samples-content': { showing: 2, total: 8 },
            'forward-content': { showing: 2, total: 5 },
            'tobe-received-content': { showing: 2, total: 3 }
        };
        
        const info = counts[tabId];
        document.getElementById('showing-count').textContent = info.showing;
        document.getElementById('total-count').textContent = info.showing;
        document.getElementById('total-items').textContent = info.total;
    }
    
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        const activeTab = document.querySelector('.tab-content.active').id;
        alert(`Searching within ${activeTab.replace('-content', '')} tab...`);
    });
    
    resetBtn.addEventListener('click', function() {
        document.querySelector('input[type="date"]').value = formatDate(sevenDaysAgo);
        document.querySelectorAll('input[type="date"]')[1].value = formatDate(today);
        document.querySelector('input[placeholder="Enter booking ID"]').value = '';
        document.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        alert('Filters have been reset');
    });
    
    // Initialize pagination info
    updatePaginationInfo('samples-content');
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}

/* Tab styling */
.tab-button {
    transition: all 0.3s ease;
    cursor: pointer;
}

.tab-button:hover {
    border-color: #d1d5db;
    color: #374151;
}

/* Status badge styling */
.bg-green-100 { background-color: #dcfce7; }
.text-green-800 { color: #166534; }
.bg-yellow-100 { background-color: #fef9c3; }
.text-yellow-800 { color: #854d0e; }
.bg-blue-100 { background-color: #dbeafe; }
.text-blue-800 { color: #1e40af; }

/* Ensure tables are responsive */
.overflow-x-auto {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Smooth transitions for tab content */
.tab-content {
    transition: opacity 0.3s ease;
}

/* Pagination active state */
.bg-blue-600 {
    background-color: #2563eb;
}
</style>
@stop
@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test Booking History</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Row 1 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter booking ID">
            </div>
            
            <!-- Row 2 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">MR/Ref No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter MR/Ref number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter patient name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter contact number">
            </div>
            
            <!-- Row 3 -->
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
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Lab No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter panel lab no">
            </div>
            
            <!-- Row 4 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter patient ID">
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Test Booking History Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">CNIC No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Discount Card No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Referred Dr</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Lab No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Discount</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Net Amount</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Received</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Balance</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Password</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Online URL</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Print</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barcode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit Patient Info</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delete</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm font-medium">John Doe</td>
                    <td class="px-4 py-4 text-sm">0300-1234567</td>
                    <td class="px-4 py-4 text-sm">12345-6789012-3</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00123</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm">Corporate Panel</td>
                    <td class="px-4 py-4 text-sm">DC-12345</td>
                    <td class="px-4 py-4 text-sm">Dr. Smith</td>
                    <td class="px-4 py-4 text-sm">PL-456</td>
                    <td class="px-4 py-4 text-sm">CBC, LFT, KFT</td>
                    <td class="px-4 py-4 text-sm">₹2,500.00</td>
                    <td class="px-4 py-4 text-sm">₹250.00</td>
                    <td class="px-4 py-4 text-sm font-medium">₹2,250.00</td>
                    <td class="px-4 py-4 text-sm">₹2,250.00</td>
                    <td class="px-4 py-4 text-sm">₹0.00</td>
                    <td class="px-4 py-4 text-sm">Fasting sample</td>
                    <td class="px-4 py-4 text-sm">john_doe</td>
                    <td class="px-4 py-4 text-sm">••••••••</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View URL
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
                        <button class="text-purple-600 hover:text-purple-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-yellow-600 hover:text-yellow-900">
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
                
                <!-- Additional sample rows would be here -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 1 of 25 results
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
    
    // Format dates to YYYY-MM-DD for input fields
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    // Set default date values
    const dateInputs = document.querySelectorAll('input[type="date"]');
    if (dateInputs.length >= 2) {
        dateInputs[0].value = formatDate(sevenDaysAgo);
        dateInputs[1].value = formatDate(today);
    }
    
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        const fromDate = document.querySelectorAll('input[type="date"]')[0].value;
        const toDate = document.querySelectorAll('input[type="date"]')[1].value;
        const bookingId = document.querySelector('input[placeholder="Enter booking ID"]').value;
        const mrRefNo = document.querySelector('input[placeholder="Enter MR/Ref number"]').value;
        const patientName = document.querySelector('input[placeholder="Enter patient name"]').value;
        const contactNo = document.querySelector('input[placeholder="Enter contact number"]').value;
        const panelName = document.querySelectorAll('select')[0].value;
        const branchName = document.querySelectorAll('select')[1].value;
        const panelLabNo = document.querySelector('input[placeholder="Enter panel lab no"]').value;
        const patientId = document.querySelector('input[placeholder="Enter patient ID"]').value;
        
        // In a real application, you would filter the table based on these criteria
        console.log('Search criteria:', { 
            fromDate, toDate, bookingId, mrRefNo, patientName, contactNo, 
            panelName, branchName, panelLabNo, patientId 
        });
        alert('Search functionality would filter results based on your criteria');
    });
    
    resetBtn.addEventListener('click', function() {
        // Reset date inputs
        const dateInputs = document.querySelectorAll('input[type="date"]');
        if (dateInputs.length >= 2) {
            dateInputs[0].value = formatDate(sevenDaysAgo);
            dateInputs[1].value = formatDate(today);
        }
        
        // Reset text inputs
        const textInputs = document.querySelectorAll('input[type="text"]');
        textInputs.forEach(input => {
            input.value = '';
        });
        
        // Reset selects
        document.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        
        alert('Filters have been reset');
    });
    
    // Action button functionality
    const actionButtons = document.querySelectorAll('button');
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.classList.contains('text-blue-600') && this.textContent.includes('View URL')) {
                alert('Opening online report URL...');
            } else if (this.classList.contains('text-green-600')) {
                alert('Printing report...');
            } else if (this.classList.contains('text-purple-600')) {
                alert('Generating barcode...');
            } else if (this.classList.contains('text-blue-600') && this.querySelector('svg')) {
                alert('Editing patient information...');
            } else if (this.classList.contains('text-yellow-600')) {
                alert('Editing booking...');
            } else if (this.classList.contains('text-red-600')) {
                if (confirm('Are you sure you want to delete this booking?')) {
                    alert('Booking deleted successfully');
                }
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

/* Compact table styling */
.min-w-full {
    min-width: max-content;
}

/* Button hover effects */
button:hover {
    transform: translateY(-1px);
    transition: transform 0.2s ease;
}

/* Text ellipsis for long content */
.text-ellipsis {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
@stop
@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Test Booking Edit/Delete History</h2>
        <button class="bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
            Test Booking Edit | Delete Log
        </button>
    </div>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Date Range -->
            <div class="md:col-span-2 lg:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <input type="date" id="fromDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <input type="date" id="toDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
            </div>
            
            <!-- Booking ID -->
            <div>
                <label for="bookingId" class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" id="bookingId" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter booking ID">
            </div>
            
            <!-- MR/Ref No -->
            <div>
                <label for="mrRefNo" class="block text-sm font-medium text-gray-700 mb-1">MR/Ref No</label>
                <input type="text" id="mrRefNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter MR/Ref No">
            </div>
            
            <!-- Patient Name -->
            <div>
                <label for="patientName" class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                <input type="text" id="patientName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter patient name">
            </div>
            
            <!-- Contact No -->
            <div>
                <label for="contactNo" class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" id="contactNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter contact number">
            </div>
            
            <!-- Panel Name Dropdown -->
            <div>
                <label for="panelName" class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select id="panelName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Panels</option>
                    <option value="corporate">Corporate Panel</option>
                    <option value="insurance">Insurance Panel</option>
                    <option value="government">Government Panel</option>
                    <option value="individual">Individual</option>
                </select>
            </div>
            
            <!-- Branch Name Dropdown -->
            <div>
                <label for="branchName" class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <select id="branchName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Branches</option>
                    <option value="main">Main Branch</option>
                    <option value="north">North Branch</option>
                    <option value="south">South Branch</option>
                    <option value="east">East Branch</option>
                    <option value="west">West Branch</option>
                </select>
            </div>
            
            <!-- Date Criteria Dropdown -->
            <div>
                <label for="dateCriteria" class="block text-sm font-medium text-gray-700 mb-1">Date Criteria</label>
                <select id="dateCriteria" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="booking_date">Booking Date</option>
                    <option value="edit_date">Edit Date</option>
                    <option value="both">Both Dates</option>
                </select>
            </div>
        </div>
        
        <!-- Search Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <button type="button" id="searchBtn" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Search
            </button>
            <button type="button" id="resetBtn" class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium">
                Reset
            </button>
        </div>
    </div>

    <!-- Results Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S. NO</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Edit Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">MR/Ref No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Panel Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">View</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Restore</th>
                </tr>
            </thead>
            <tbody id="historyTableBody" class="bg-white divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-15 14:30</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-15</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">BK001234</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">MR567890</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">John Doe</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">9876543210</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Corporate Panel</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-green-600 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-14 11:20</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-14</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">BK001235</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">MR567891</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Jane Smith</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">8765432109</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Insurance Panel</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-green-600 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 mt-4">
        <div class="flex flex-1 items-center justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Showing
                    <span class="font-medium">1</span>
                    to
                    <span class="font-medium">2</span>
                    of
                    <span class="font-medium">15</span>
                    results
                </p>
            </div>
            <div>
                <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                    <a href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                        <span class="sr-only">Previous</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#" aria-current="page" class="relative z-10 inline-flex items-center bg-blue-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">1</a>
                    <a href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">2</a>
                    <a href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">3</a>
                    <a href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                        <span class="sr-only">Next</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');
        const tableBody = document.getElementById('historyTableBody');
        
        // Search functionality
        searchBtn.addEventListener('click', function() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const bookingId = document.getElementById('bookingId').value.toLowerCase();
            const mrRefNo = document.getElementById('mrRefNo').value.toLowerCase();
            const patientName = document.getElementById('patientName').value.toLowerCase();
            const contactNo = document.getElementById('contactNo').value;
            const panelName = document.getElementById('panelName').value;
            const branchName = document.getElementById('branchName').value;
            const dateCriteria = document.getElementById('dateCriteria').value;
            
            const rows = tableBody.getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const rowBookingId = rows[i].cells[3].textContent.toLowerCase();
                const rowMrRefNo = rows[i].cells[4].textContent.toLowerCase();
                const rowPatientName = rows[i].cells[5].textContent.toLowerCase();
                const rowContactNo = rows[i].cells[6].textContent;
                const rowPanelName = rows[i].cells[7].textContent.toLowerCase();
                
                let showRow = true;
                
                // Apply filters
                if (bookingId && !rowBookingId.includes(bookingId)) {
                    showRow = false;
                }
                
                if (mrRefNo && !rowMrRefNo.includes(mrRefNo)) {
                    showRow = false;
                }
                
                if (patientName && !rowPatientName.includes(patientName)) {
                    showRow = false;
                }
                
                if (contactNo && rowContactNo !== contactNo) {
                    showRow = false;
                }
                
                if (panelName && !rowPanelName.includes(panelName.toLowerCase())) {
                    showRow = false;
                }
                
                rows[i].style.display = showRow ? '' : 'none';
            }
            
            alert('Search completed with applied filters');
        });
        
        // Reset functionality
        resetBtn.addEventListener('click', function() {
            document.getElementById('fromDate').value = '';
            document.getElementById('toDate').value = '';
            document.getElementById('bookingId').value = '';
            document.getElementById('mrRefNo').value = '';
            document.getElementById('patientName').value = '';
            document.getElementById('contactNo').value = '';
            document.getElementById('panelName').value = '';
            document.getElementById('branchName').value = '';
            document.getElementById('dateCriteria').value = 'booking_date';
            
            // Show all rows
            const rows = tableBody.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                rows[i].style.display = '';
            }
            
            alert('All filters have been reset');
        });
        
        // View button functionality
        const viewButtons = tableBody.querySelectorAll('button.text-blue-600');
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const bookingId = row.cells[3].textContent;
                const patientName = row.cells[5].textContent;
                
                alert('Viewing details for:\nBooking ID: ' + bookingId + '\nPatient: ' + patientName);
            });
        });
        
        // Restore button functionality
        const restoreButtons = tableBody.querySelectorAll('button.text-green-600');
        restoreButtons.forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const bookingId = row.cells[3].textContent;
                
                if (confirm('Are you sure you want to restore booking ' + bookingId + '?')) {
                    alert('Booking ' + bookingId + ' has been restored successfully!');
                }
            });
        });
    });
</script>
@stop

@section('styles')
<style>
    /* Hover effects for table rows */
    tbody tr {
        transition: background-color 0.2s ease;
    }
    
    tbody tr:hover {
        background-color: #f9fafb;
    }
    
    /* Button hover effects */
    button:hover {
        transform: translateY(-1px);
    }
    
    /* Input focus styles */
    input:focus, select:focus {
        outline: none;
        ring: 2px;
    }
</style>
@stop
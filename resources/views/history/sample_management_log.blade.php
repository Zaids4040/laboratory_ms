@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Sample Management Log</h2>
    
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
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S. No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Log Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Panel Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source Branch</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Destination Branch</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Objection</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    </tr>
                </thead>
                <tbody id="sampleTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Sample data rows -->
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">1</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">John Doe</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001234</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-15</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-15 14:30</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Corporate</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Blood Test, CBC</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Main Branch</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Lab Central</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Collected</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">None</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">admin</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">2</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Jane Smith</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001235</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-14</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-14 11:20</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Insurance</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Urine Analysis</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">North Branch</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Lab Central</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">In Transit</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Delay in pickup</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">tech01</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">3</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Robert Johnson</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001236</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-13</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-13 16:45</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Individual</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">X-Ray Chest</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">South Branch</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Radiology Dept</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Processing</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">None</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">radiologist</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">4</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Sarah Wilson</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001237</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-12</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-12 09:15</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Government</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">ECG, Cholesterol</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">East Branch</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Cardiology Lab</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Sample quality issue</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">cardio_tech</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">5</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Michael Brown</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001238</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-11</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-11 13:20</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Corporate</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">MRI Scan</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">West Branch</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Imaging Center</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Contaminated sample</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">mri_tech</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 mt-4">
        <div class="flex flex-1 items-center justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Showing
                    <span class="font-medium">1</span>
                    to
                    <span class="font-medium">5</span>
                    of
                    <span class="font-medium">27</span>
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
        const tableBody = document.getElementById('sampleTableBody');
        
        // Set default dates (current month)
        const today = new Date();
        const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        
        document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
        document.getElementById('toDate').valueAsDate = today;
        
        // Search functionality
        searchBtn.addEventListener('click', function() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const bookingId = document.getElementById('bookingId').value.toLowerCase();
            
            const rows = tableBody.getElementsByTagName('tr');
            let visibleCount = 0;
            
            for (let i = 0; i < rows.length; i++) {
                const rowBookingId = rows[i].cells[2].textContent.toLowerCase();
                const rowBookingDate = rows[i].cells[3].textContent;
                const rowLogDate = rows[i].cells[4].textContent;
                
                let showRow = true;
                
                // Apply filters
                if (bookingId && !rowBookingId.includes(bookingId)) {
                    showRow = false;
                }
                
                // Date range filter (simplified for demo)
                if (fromDate && rowBookingDate < fromDate) {
                    showRow = false;
                }
                
                if (toDate && rowBookingDate > toDate) {
                    showRow = false;
                }
                
                rows[i].style.display = showRow ? '' : 'none';
                
                if (showRow) {
                    visibleCount++;
                }
            }
            
            alert('Search completed. Found ' + visibleCount + ' matching records.');
        });
        
        // Reset functionality
        resetBtn.addEventListener('click', function() {
            document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
            document.getElementById('toDate').valueAsDate = today;
            document.getElementById('bookingId').value = '';
            
            // Show all rows
            const rows = tableBody.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                rows[i].style.display = '';
            }
            
            alert('All filters have been reset');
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
    
    /* Status badge styling */
    .bg-green-100 { background-color: #dcfce7; }
    .bg-yellow-100 { background-color: #fef9c3; }
    .bg-blue-100 { background-color: #dbeafe; }
    .bg-red-100 { background-color: #fee2e2; }
    
    .text-green-800 { color: #166534; }
    .text-yellow-800 { color: #854d0e; }
    .text-blue-800 { color: #1e40af; }
    .text-red-800 { color: #991b1b; }
    
    /* Button hover effects */
    button:hover {
        transform: translateY(-1px);
    }
    
    /* Input focus styles */
    input:focus {
        outline: none;
        ring: 2px;
    }
    
    /* Table responsive styles */
    .overflow-x-auto {
        overflow-x: auto;
    }
</style>
@stop
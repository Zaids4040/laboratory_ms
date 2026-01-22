@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Sample Outsource Sheet History</h2>
    
    <!-- Search Section -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            Search Filters
        </h3>
        
        <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label for="fromDate" class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" id="fromDate" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label for="toDate" class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" id="toDate" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label for="sheetId" class="block text-sm font-medium text-gray-700 mb-1">Sheet ID</label>
                <input type="text" id="sheetId" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter sheet ID">
            </div>
            
            <div>
                <label for="bookingId" class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" id="bookingId" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter booking ID">
            </div>
            
            <div>
                <label for="laboratory" class="block text-sm font-medium text-gray-700 mb-1">Laboratory</label>
                <select id="laboratory" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Laboratory</option>
                    <option value="lab1">ABC Diagnostics</option>
                    <option value="lab2">XYZ Pathology Lab</option>
                    <option value="lab3">MediTest Laboratories</option>
                    <option value="lab4">HealthCare Diagnostics</option>
                    <option value="lab5">Precision Labs</option>
                </select>
            </div>
            
            <div>
                <label for="riderName" class="block text-sm font-medium text-gray-700 mb-1">Rider Name</label>
                <input type="text" id="riderName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter rider name">
            </div>
            
            <div>
                <label for="branchName" class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <select id="branchName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Branch</option>
                    <option value="branch1">Main Branch</option>
                    <option value="branch2">North Branch</option>
                    <option value="branch3">South Branch</option>
                    <option value="branch4">East Branch</option>
                    <option value="branch5">West Branch</option>
                </select>
            </div>
            
            <div class="md:col-span-2 lg:col-span-3 flex justify-end gap-3 mt-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search
                </button>
                
                <button type="reset" class="bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Data Table Section -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                Outsource Sheet Records
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-blue-600 text-white">
                        <th class="px-4 py-3 text-left font-semibold text-sm">S.NO</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Sheet ID</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Laboratory</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Rider Name</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Generated By</th>
                        <th class="px-4 py-3 text-center font-semibold text-sm">Print</th>
                        <th class="px-4 py-3 text-center font-semibold text-sm">Edit</th>
                        <th class="px-4 py-3 text-center font-semibold text-sm">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Sample data row (to be replaced with dynamic data from DB) -->
                    <tr class="border-b border-gray-100 hover:bg-blue-50">
                        <td class="px-4 py-3 text-sm">1</td>
                        <td class="px-4 py-3 text-sm">15/08/2023</td>
                        <td class="px-4 py-3 text-sm">OSS-001245</td>
                        <td class="px-4 py-3 text-sm">ABC Diagnostics</td>
                        <td class="px-4 py-3 text-sm">John Smith</td>
                        <td class="px-4 py-3 text-sm">Admin User</td>
                        <td class="px-4 py-3 text-center">
                            <button class="text-blue-600 hover:text-blue-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button class="text-green-600 hover:text-green-800 edit-btn" data-id="1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Empty state for when no data exists -->
                    <tr id="noDataRow" class="hidden">
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d=""/>
                                </svg>
                                <div>
                                    <p class="font-medium text-gray-600">No outsource sheet records found</p>
                                    <p class="text-sm text-gray-400">Try adjusting your search filters</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
            <div class="hidden">
            </div>
        </div>
    </div>
    
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white max-h-screen overflow-y-auto">
        <div class="mt-3">
            <!-- Modal header -->
            <div class="flex items-center justify-between pb-3 border-b">
                <h3 class="text-xl font-semibold text-gray-800">Edit Outsource Sheet</h3>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Modal body -->
            <div class="my-4">
                <form id="editForm" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="modalRiderName" class="block text-sm font-medium text-gray-700 mb-1">Rider Name</label>
                        <input type="text" id="modalRiderName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter rider name">
                    </div>
                    
                    <div>
                        <label for="modalLabName" class="block text-sm font-medium text-gray-700 mb-1">Lab Name</label>
                        <select id="modalLabName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Laboratory</option>
                            <option value="lab1">ABC Diagnostics</option>
                            <option value="lab2">XYZ Pathology Lab</option>
                            <option value="lab3">MediTest Laboratories</option>
                            <option value="lab4">HealthCare Diagnostics</option>
                            <option value="lab5">Precision Labs</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="modalSheetDateTime" class="block text-sm font-medium text-gray-700 mb-1">Sheet Date Time</label>
                        <input type="datetime-local" id="modalSheetDateTime" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </form>
                
                <!-- Booking details table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S.NO</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Time</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">MR/Ref No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient Name</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rate</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Of Test</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Sample data rows -->
                            <tr>
                                <td class="px-4 py-2 text-sm">1</td>
                                <td class="px-4 py-2 text-sm">BK-78945</td>
                                <td class="px-4 py-2 text-sm">15/08/2023 10:30 AM</td>
                                <td class="px-4 py-2 text-sm">MR00125</td>
                                <td class="px-4 py-2 text-sm">John Doe</td>
                                <td class="px-4 py-2 text-sm">Male</td>
                                <td class="px-4 py-2 text-sm">35</td>
                                <td class="px-4 py-2 text-sm">Blood Test</td>
                                <td class="px-4 py-2 text-sm">
                                    <input type="number" class="w-20 px-2 py-1 border border-gray-300 rounded" value="500">
                                </td>
                                <td class="px-4 py-2 text-sm">1</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Modal footer -->
            <div class="flex justify-end gap-3 pt-4 border-t mt-6">
                <button id="saveChanges" class="bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                    Save Changes
                </button>
                <button id="closeModalBtn" class="bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set default dates (current month)
        const today = new Date();
        const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDayOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        
        document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
        document.getElementById('toDate').valueAsDate = lastDayOfMonth;
        
        // Modal functionality
        const modal = document.getElementById('editModal');
        const editButtons = document.querySelectorAll('.edit-btn');
        const closeModal = document.getElementById('closeModal');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const saveChanges = document.getElementById('saveChanges');
        
        // Open modal when edit button is clicked
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const sheetId = this.getAttribute('data-id');
                // In a real application, you would fetch data based on the sheetId
                // For now, we'll just show the modal with sample data
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            });
        });
        
        // Close modal
        function closeModalFunc() {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto'; // Enable background scrolling
        }
        
        closeModal.addEventListener('click', closeModalFunc);
        closeModalBtn.addEventListener('click', closeModalFunc);
        
        // Save changes
        saveChanges.addEventListener('click', function() {
            // Here you would typically make an AJAX request to save the changes
            alert('Changes saved successfully!');
            closeModalFunc();
        });
        
        // Close modal if clicked outside
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModalFunc();
            }
        });
        
        // Search form handling
        const searchForm = document.querySelector('form');
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Here you would typically make an AJAX request to fetch filtered data
            console.log('Search submitted');
            // For demonstration, we're just showing an alert
            alert('Search functionality would be implemented here with actual server-side processing');
        });
        
        // Print button handling
        const printButtons = document.querySelectorAll('button.text-blue-600');
        printButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Here you would typically trigger a print dialog or generate a PDF
                console.log('Print button clicked');
                // For demonstration, we're just showing an alert
                alert('Print functionality would be implemented here');
            });
        });
        
        // Delete button handling
        const deleteButtons = document.querySelectorAll('button.text-red-600');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                if(confirm('Are you sure you want to delete this outsource sheet record?')) {
                    // Here you would typically make an AJAX request to delete the record
                    console.log('Delete button clicked');
                    // For demonstration, we're just showing an alert
                    alert('Delete functionality would be implemented here with actual server-side processing');
                }
            });
        });
    });
</script>
@stop
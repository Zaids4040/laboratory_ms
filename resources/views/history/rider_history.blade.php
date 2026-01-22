@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Rider Sheet History</h2>
    
    <!-- Search Section -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            Search Filters
        </h3>
        
        <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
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
                <label for="riderName" class="block text-sm font-medium text-gray-700 mb-1">Rider Name</label>
                <select id="riderName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Rider</option>
                    <option value="rider1">John Smith</option>
                    <option value="rider2">Emma Johnson</option>
                    <option value="rider3">Michael Brown</option>
                    <option value="rider4">Sarah Williams</option>
                    <option value="rider5">Robert Davis</option>
                </select>
            </div>
            
            <div class="md:col-span-2 lg:col-span-4 flex justify-end gap-3 mt-2">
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
                Rider Sheet Records
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-blue-600 text-white">
                        <th class="px-4 py-3 text-left font-semibold text-sm">S.No</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Sheet ID</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">Rider</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">From Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-sm">To Date</th>
                        <th class="px-4 py-3 text-center font-semibold text-sm">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Sample data row (to be replaced with dynamic data from DB) -->
                    <tr class="border-b border-gray-100 hover:bg-blue-50">
                        <td class="px-4 py-3 text-sm">1</td>
                        <td class="px-4 py-3 text-sm">15/08/2023</td>
                        <td class="px-4 py-3 text-sm">SHT-001245</td>
                        <td class="px-4 py-3 text-sm">John Smith</td>
                        <td class="px-4 py-3 text-sm">10/08/2023</td>
                        <td class="px-4 py-3 text-sm">15/08/2023</td>
                        <td class="px-4 py-3 text-center">
                            <button class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Second sample row -->
                    <tr class="border-b border-gray-100 hover:bg-blue-50">
                        <td class="px-4 py-3 text-sm">2</td>
                        <td class="px-4 py-3 text-sm">18/08/2023</td>
                        <td class="px-4 py-3 text-sm">SHT-001267</td>
                        <td class="px-4 py-3 text-sm">Emma Johnson</td>
                        <td class="px-4 py-3 text-sm">12/08/2023</td>
                        <td class="px-4 py-3 text-sm">18/08/2023</td>
                        <td class="px-4 py-3 text-center">
                            <button class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </td>
                    </tr>

                    <!-- Third sample row -->
                    <tr class="border-b border-gray-100 hover:bg-blue-50">
                        <td class="px-4 py-3 text-sm">3</td>
                        <td class="px-4 py-3 text-sm">22/08/2023</td>
                        <td class="px-4 py-3 text-sm">SHT-001289</td>
                        <td class="px-4 py-3 text-sm">Michael Brown</td>
                        <td class="px-4 py-3 text-sm">15/08/2023</td>
                        <td class="px-4 py-3 text-sm">22/08/2023</td>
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
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="font-medium text-gray-600">No rider sheet records found</p>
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
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Showing
                        <span class="font-medium">1</span>
                        to
                        <span class="font-medium">3</span>
                        of
                        <span class="font-medium">3</span>
                        results
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Previous</span>
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" aria-current="page" class="z-10 bg-blue-50 border-blue-500 text-blue-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium"> 1 </a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"> 2 </a>
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Next</span>
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </nav>
                </div>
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
        
        // Search form handling
        const searchForm = document.querySelector('form');
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Here you would typically make an AJAX request to fetch filtered data
            console.log('Search submitted');
            // For demonstration, we're just showing an alert
            alert('Search functionality would be implemented here with actual server-side processing');
        });
        
        // Delete button handling
        const deleteButtons = document.querySelectorAll('button.text-red-600');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                if(confirm('Are you sure you want to delete this rider sheet record?')) {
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
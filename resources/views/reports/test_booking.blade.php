@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test Booking Report</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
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
           
            <!-- User Dropdown -->
            <div>
                <label for="user" class="block text-sm font-medium text-gray-700 mb-1">User</label>
                <select id="user" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Users</option>
                    <option value="admin">Administrator</option>
                    <option value="reception1">Receptionist 1</option>
                    <option value="reception2">Receptionist 2</option>
                    <option value="cashier1">Cashier 1</option>
                    <option value="cashier2">Cashier 2</option>
                    <option value="doctor1">Doctor 1</option>
                    <option value="doctor2">Doctor 2</option>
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
                    <option value="central">Central Lab</option>
                </select>
            </div>

             <!-- Sort By Dropdown -->
            <div>
                <label for="sortdd" class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                <select id="sortdd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Booking ID</option>
                    <option value="main">Panel</option>
                    <option value="north">Panel For Company</option>
                </select>
            </div>
        </div>
        
        <!-- Search Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <button type="button" id="searchBtn" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Generate Report
            </button>
            <button type="button" id="resetBtn" class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium">
                Reset
            </button>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');
        
        // Set default dates (current month)
        const today = new Date();
        const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        
        document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
        document.getElementById('toDate').valueAsDate = today;
        
        // Search functionality
        searchBtn.addEventListener('click', function() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const category = document.getElementById('category').value;
            const panelName = document.getElementById('panelName').value;
            const reportType = document.getElementById('reportType').value;
            const user = document.getElementById('user').value;
            const shift = document.getElementById('shift').value;
            const branchName = document.getElementById('branchName').value;
            
            // Simulate report generation
            const reportPreview = document.querySelector('.bg-gray-50');
            reportPreview.innerHTML = `
                <div class="animate-pulse">
                    <div class="h-4 bg-gray-300 rounded w-3/4 mx-auto mb-2"></div>
                    <div class="h-4 bg-gray-300 rounded w-1/2 mx-auto mb-4"></div>
                    <div class="h-8 bg-gray-300 rounded w-1/3 mx-auto"></div>
                </div>
            `;
            
            setTimeout(() => {
                reportPreview.innerHTML = `
                    <div class="text-green-600">
                        <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="font-semibold mb-2">Report Generated Successfully!</p>
                        <p class="text-sm text-gray-600">Based on your selected criteria</p>
                        <div class="mt-4 p-3 bg-green-50 rounded-md">
                            <p class="text-xs text-green-800">From: ${fromDate} | To: ${toDate}</p>
                            <p class="text-xs text-green-800">Type: ${reportType} | Branch: ${branchName || 'All'}</p>
                        </div>
                    </div>
                `;
            }, 1500);
            
            alert('Generating cash report with selected filters...');
        });
        
        // Reset functionality
        resetBtn.addEventListener('click', function() {
            document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
            document.getElementById('toDate').valueAsDate = today;
            document.getElementById('category').value = '';
            document.getElementById('panelName').value = '';
            document.getElementById('reportType').value = 'summary';
            document.getElementById('user').value = '';
            document.getElementById('shift').value = '';
            document.getElementById('branchName').value = '';
            
            // Reset report preview
            const reportPreview = document.querySelector('.bg-gray-50');
            reportPreview.innerHTML = `
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-极m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-600 mb-2">Your cash report will appear here</p>
                <p class="text-sm text-gray-500">Use the filters above to generate a customized cash report</p>
            `;
            
            alert('All filters have been reset');
        });
    });
</script>
@stop

@section('styles')
<style>
    /* Hover effects for cards */
    .bg-white {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .bg-white:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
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
    
    /* Animation for report generation */
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
</style>
@stop
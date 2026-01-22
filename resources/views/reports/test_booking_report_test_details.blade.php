@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test Booking Report (Dr Refere Wise)</h2>
    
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
           
            <!-- Department Name Dropdown -->
            <div>
                <label for="departmentdd" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select id="departmentdd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="admin">Administrator</option>
                    <option value="reception1">Receptionist 1</option>
                    <option value="reception2">Receptionist 2</option>
                    <option value="cashier1">Cashier 1</option>
                    <option value="cashier2">Cashier 2</option>
                    <option value="doctor1">Doctor 1</option>
                    <option value="doctor2">Doctor 2</option>
                </select>
            </div>
            
             <!-- Panel Name Dropdown -->
            <div>
                <label for="panelname" class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select id="panelname" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All</option>
                    <option value="main">Main Branch</option>
                </select>
            </div>
            <!-- Panel Type Dropdown -->
            <div>
                <label for="paneltype" class="block text-sm font-medium text-gray-700 mb-1">Panel Type</label>
                <select id="paneltype" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All</option>
                    <option value="main">Main Branch</option>
                </select>
            </div>

             <!-- Test Name Dropdown -->
            <div>
                <label for="testnamedd" class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                <select id="testnamedd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All</option>
                    <option value="main">Main Branch</option>
                </select>
            </div>

              <!-- Rider Name Dropdown -->
            <div>
                <label for="riderdd" class="block text-sm font-medium text-gray-700 mb-1">Rider Name</label>
                <select id="riderdd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All</option>
                    <option value="main">Main Branch</option>
                </select>
            </div>

            <!-- Coordinator Dropdown -->
            <div>
                <label for="coordinatordd" class="block text-sm font-medium text-gray-700 mb-1">Coordinator</label>
                <select id="coordinatordd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All</option>
                    <option value="main">Main Branch</option>
                </select>
            </div>

             <!-- Report Type Dropdown -->
            <div>
                <label for="reporttypedd" class="block text-sm font-medium text-gray-700 mb-1">Report Type</label>
                <select id="reporttypedd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All</option>
                    <option value="main">Main Branch</option>
                </select>
            </div>

            <!-- Referred By Dropdown -->
            <div>
                <label for="ReferredBydd" class="block text-sm font-medium text-gray-700 mb-1">Referred By</label>
                <select id="ReferredBydd" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All</option>
                    <option value="main">Main Branch</option>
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
        </div>
        
        <!-- Search Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <button type="button" id="searchbtn" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Search
            </button>
            <button type="button" id="formate2btn" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Formate 2
            </button>
            <button type="button" id="formate3btn" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Formate 3
            </button>
            <button type="button" id="formate4btn" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Formate 4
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
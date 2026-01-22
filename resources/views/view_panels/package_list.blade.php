@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8 grid grid-cols-1 md:grid-cols-2">
    
    <!-- Package List Container -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4 sm:mb-0">Package List</h3>
            
            <!-- Search Box -->
            <div class="w-full sm:w-64">
                <label class="block text-sm font-medium text-gray-700 mb-1">Package Name</label>
                <div class="relative">
                    <input type="text" id="packageSearch" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                        placeholder="Search package...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Package List Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Package Name</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">1</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Complete Health Checkup</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">2</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Diabetes Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">3</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Cardiac Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">4</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Liver Function Test</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">5</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Kidney Function Test</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">6</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Thyroid Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">7</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Vitamin Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">8</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Women's Health Package</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">9</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Men's Health Package</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">10</td>
                        <td class="px-4 py-4 text-sm font-medium text-blue-600">Executive Health Checkup</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination for Package List -->
        <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                Showing 1 to 10 of 25 packages
            </div>
            <div class="flex gap-1">
                <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
                <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
                <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
                <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
            </div>
        </div>
    </div>

    <!-- Package Test Container -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4 sm:mb-0">Package Test</h3>
            
            <!-- Search Box -->
            <div class="w-full sm:w-64">
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                <div class="relative">
                    <input type="text" id="testSearch" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                        placeholder="Search test...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Package Test Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Charges (Rs)</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Package Name</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">1</td>
                        <td class="px-4 py-4 text-sm font-medium">Complete Blood Count</td>
                        <td class="px-4 py-4 text-sm">500.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Complete Health Checkup</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">2</td>
                        <td class="px-4 py-4 text-sm font-medium">Blood Glucose Fasting</td>
                        <td class="px-4 py-4 text-sm">300.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Diabetes Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">3</td>
                        <td class="px-4 py-4 text-sm font-medium">ECG</td>
                        <td class="px-4 py-4 text-sm">600.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Cardiac Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">4</td>
                        <td class="px-4 py-4 text-sm font-medium">Liver Function Test</td>
                        <td class="px-4 py-4 text-sm">1200.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Liver Function Test</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">5</td>
                        <td class="px-4 py-4 text-sm font-medium">Kidney Function Test</td>
                        <td class="px-4 py-4 text-sm">900.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Kidney Function Test</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">6</td>
                        <td class="px-4 py-4 text-sm font-medium">Thyroid Profile (T3, T4, TSH)</td>
                        <td class="px-4 py-4 text-sm">800.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Thyroid Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">7</td>
                        <td class="px-4 py-4 text-sm font-medium">Vitamin D</td>
                        <td class="px-4 py-4 text-sm">1500.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Vitamin Profile</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">8</td>
                        <td class="px-4 py-4 text-sm font-medium">Pap Smear</td>
                        <td class="px-4 py-4 text-sm">700.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Women's Health Package</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">9</td>
                        <td class="px-4 py-4 text-sm font-medium">PSA Test</td>
                        <td class="px-4 py-4 text-sm">1000.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Men's Health Package</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-sm">10</td>
                        <td class="px-4 py-4 text-sm font-medium">CT Scan</td>
                        <td class="px-4 py-4 text-sm">3500.00</td>
                        <td class="px-4 py-4 text-sm text-blue-600">Executive Health Checkup</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination for Package Test -->
        <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                Showing 1 to 10 of 30 tests
            </div>
            <div class="flex gap-1">
                <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
                <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
                <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
                <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Package List Search
    const packageSearch = document.getElementById('packageSearch');
    const packageRows = document.querySelectorAll('.bg-white.rounded-lg.shadow-md.p-6.mb-8 tbody tr');
    
    packageSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        packageRows.forEach(row => {
            const packageName = row.cells[1].textContent.toLowerCase();
            if (packageName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Package Test Search
    const testSearch = document.getElementById('testSearch');
    const testRows = document.querySelectorAll('.bg-white.rounded-lg.shadow-md.p-6 tbody tr');
    
    testSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        testRows.forEach(row => {
            const testName = row.cells[1].textContent.toLowerCase();
            if (testName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Pagination functionality
    const paginationButtons = document.querySelectorAll('.flex.gap-1 button');
    paginationButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            paginationButtons.forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('hover:bg-gray-100');
            });
            
            // Add active class to clicked button
            this.classList.add('bg-blue-600', 'text-white');
            this.classList.remove('hover:bg-gray-100');
            
            // In a real application, you would load the corresponding page data here
            console.log('Page changed to:', this.textContent);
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
</style>
@stop
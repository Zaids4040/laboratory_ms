@extends('layout.master')

@section('content')
<div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Clinic List</h2>
    
    <!-- Search Section -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <div class="flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Clinic Name</label>
                <div class="relative">
                    <input type="text" id="clinicSearch" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                        placeholder="Search clinic name">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21极速赛车开奖直播 l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="flex-shrink-0">
                <button id="searchBtn" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Search
                </button>
            </div>
        </div>
    </div>

    <!-- Clinic Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reg Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium极速赛车开奖直播 text-gray-500 uppercase">Clinic Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reg By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="clinicTableBody">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-001</td>
                    <td class="px-4 py-4 text-sm">2023-11-10</td>
                    <td class="px-4 py-4 text-sm font-medium">City Health Clinic</td>
                    <td class="px-4 py-4 text-sm">Admin</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-002</td>
                    <td class="px-4 py-4 text-sm">2023-11-11</td>
                    <td class="px-4 py-4 text-sm font-medium">Sunrise Medical Center</td>
                    <td class="px-4 py-4 text-sm">Manager</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-003</td>
                    <td class="px-4 py-4 text-sm">2023-11-12</td>
                    <td class="px-4 py-4 text-sm font-medium">Prime Care Clinic</td>
                    <td class="px-4 py-4 text-sm">Admin</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">4</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-004</td>
                    <td class="px-4 py-4 text-sm">2023-11-13</td>
                    <td class="px-4 py-4 text-sm font-medium">Wellness Family Clinic</td>
                    <td class="px-4 py-4 text-sm">Reception</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">5</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-005</td>
                    <td class="px-4 py-4 text-sm">2023-11-14</td>
                    <td class="px-4 py-4 text-sm font-medium">Metro Health Services</td>
                    <td class="px-4 py-4 text-sm">Admin</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">6</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-006</td>
                    <td class="px-4 py-4 text-sm">2023-11-15</td>
                    <td class="px-4 py-4 text-sm font-medium">Community Health Center</td>
                    <td class="px-4 py-4 text-sm">Manager</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">7</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-007</td>
                    <td class="px-4 py-4 text-sm">2023-11-16</td>
                    <td class="px-4 py-4 text-sm font-medium">Elite Medical Clinic</td>
                    <td class="px-4 py-4 text-sm">Admin</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">8</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-008</td>
                    <td class="px-4 py-4 text-sm">2023-11-17</td>
                    <td class="px-4 py-4 text-sm font-medium">Prestige Health Clinic</td>
                    <td class="px-4 py-4 text-sm">Reception</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">9</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-009</td>
                    <td class="px-4 py-4 text-sm">2023-11-18</td>
                    <td class="px-4 py-4 text-sm font-medium">First Care Medical Center</td>
                    <td class="px-4 py-4 text-sm">Admin</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">10</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">CL-010</td>
                    <td class="px-4 py-4 text-sm">2023-11-19</td>
                    <td class="px-4 py-4 text-sm font-medium">Total Health Solutions</td>
                    <td class="px-4 py-4 text-sm">Manager</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 10 of 25 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchBtn = document.getElementById('searchBtn');
    const clinicSearch = document.getElementById('clinicSearch');
    const clinicTableBody = document.getElementById('clinicTableBody');
    const rows = clinicTableBody.getElementsByTagName('tr');
    
    // Search functionality
    searchBtn.addEventListener('click', function() {
        const searchTerm = clinicSearch.value.toLowerCase();
        
        for (let i = 0; i < rows.length; i++) {
            const clinicName = rows[i].cells[3].textContent.toLowerCase();
            
            if (clinicName.includes(searchTerm)) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    });

    // Enable search on Enter key
    clinicSearch.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchBtn.click();
        }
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
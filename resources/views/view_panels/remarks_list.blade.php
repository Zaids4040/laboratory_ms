@extends('layout.master')

@section('content')
<div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">View Remarks</h2>
    
    <!-- Search Section -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <div class="flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Search Remarks</label>
                <div class="relative">
                    <input type="text" id="remarksSearch" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                        placeholder="Search remarks...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 0 0114 0z"></path>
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

    <!-- Remarks Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Morphology</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="remarksTableBody">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm">Normal study. No significant abnormality detected.</td>
                    <td class="px-4 py-4 text-sm">Normal cellular morphology</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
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
    const remarksSearch = document.getElementById('remarksSearch');
    const remarksTableBody = document.getElementById('remarksTableBody');
    const rows = remarksTableBody.getElementsByTagName('tr');
    
    // Search functionality
    searchBtn.addEventListener('click', function() {
        const searchTerm = remarksSearch.value.toLowerCase();
        
        for (let i = 0; i < rows.length; i++) {
            const remarksText = rows[i].cells[1].textContent.toLowerCase();
            const morphologyText = rows[i].cells[2].textContent.toLowerCase();
            const departmentText = rows[i].cells[3].textContent.toLowerCase();
            
            if (remarksText.includes(searchTerm) || morphologyText.includes(searchTerm) || departmentText.includes(searchTerm)) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    });

    // Enable search on Enter key
    remarksSearch.addEventListener('keypress', function(e) {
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

/* Improve text readability for longer remarks */
.px-4.py-4.text-sm {
    max-width: 300px;
    word-wrap: break-word;
}
</style>
@stop
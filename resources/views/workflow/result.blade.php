@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Results</h2>
    
    <!-- Search Section -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <div class="flex flex-col sm:flex-row items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <div class="relative">
                    <input type="text" id="bookingIdSearch" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                        placeholder="Enter booking ID">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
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

    <!-- Results Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Lab No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">MR/Ref No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department Name</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="resultsTableBody">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00123</td>
                    <td class="px-4 py-4 text-sm">Corporate Panel</td>
                    <td class="px-4 py-4 text-sm">PL-456</td>
                    <td class="px-4 py-4 text-sm">MR-78910</td>
                    <td class="px-4 py-4 text-sm font-medium">John Doe</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px-4 py-4 text-sm">Complete Blood Count</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00124</td>
                    <td class="px-4 py-4 text-sm">Insurance Panel</td>
                    <td class="px-4 py-4 text-sm">PL-457</td>
                    <td class="px-4 py-4 text-sm">MR-78911</td>
                    <td class="px-4 py-4 text-sm font-medium">Jane Smith</td>
                    <td class="px-4 py-4 text-sm">Female</td>
                    <td class="px-4 py-4 text-sm">Liver Function Test</td>
                    <td class="px-4 py-4 text-sm">Biochemistry</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00125</td>
                    <td class="px-4 py-4 text-sm">Government Panel</td>
                    <td class="px-4 py-4 text-sm">PL-458</td>
                    <td class="px-4 py-4 text-sm">MR-78912</td>
                    <td class="px-4 py-4 text-sm font-medium">Robert Johnson</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px-4 py-4 text-sm">ECG</td>
                    <td class="px-4 py-4 text-sm">Cardiology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">4</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00126</td>
                    <td class="px-4 py-4 text-sm">ABC Corporation</td>
                    <td class="px-4 py-4 text-sm">PL-459</td>
                    <td class="px-4 py-4 text-sm">MR-78913</td>
                    <td class="px-4 py-4 text-sm font-medium">Sarah Wilson</td>
                    <td class="px-4 py-4 text-sm">Female</td>
                    <td class="px-4 py-4 text-sm">X-Ray Chest</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">5</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00127</td>
                    <td class="px-4 py-4 text-sm">XYZ Industries</td>
                    <td class="px-4 py-4 text-sm">PL-460</td>
                    <td class="px-4 py-4 text-sm">MR-78914</td>
                    <td class="px-4 py-4 text-sm font-medium">Michael Brown</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px-4 py-4 text-sm">Thyroid Profile</td>
                    <td class="px-4 py-4 text-sm">Endocrinology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">6</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00128</td>
                    <td class="px-4 py-4 text-sm">Corporate Panel</td>
                    <td class="px-4 py-4 text-sm">PL-461</td>
                    <td class="px-4 py-4 text-sm">MR-78915</td>
                    <td class="px-4 py-4 text-sm font-medium">Emily Davis</td>
                    <td class="px-4 py-4 text-sm">Female</td>
                    <td class="px-4 py-4 text-sm">Ultrasound Abdomen</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">7</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00129</td>
                    <td class="px-4 py-4 text-sm">Insurance Panel</td>
                    <td class="px-4 py-4 text-sm">PL-462</td>
                    <td class="px-4 py-4 text-sm">MR-78916</td>
                    <td class="px-4 py-4 text-sm font-medium">David Miller</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px-4 py-4 text-sm">CT Scan Head</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">8</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00130</td>
                    <td class="px-4 py-4 text-sm">Government Panel</td>
                    <td class="px-4 py-4 text-sm">PL-463</td>
                    <td class="px-4 py-4 text-sm">MR-78917</td>
                    <td class="px-4 py-4 text-sm font-medium">Jennifer Lopez</td>
                    <td class="px-4 py-4 text-sm">Female</td>
                    <td class="px-4 py-4 text-sm">Mammography</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">9</td>
                    <td class="px-4 py-4 text-sm">2023-12-11</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00131</td>
                    <td class="px-4 py-4 text-sm">ABC Corporation</td>
                    <td class="px-4 py-4 text-sm">PL-464</td>
                    <td class="px-4 py-4 text-sm">MR-78918</td>
                    <td class="px-4 py-4 text-sm font-medium">Christopher Lee</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px-4 py-4 text-sm">MRI Brain</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">10</td>
                    <td class="px-4 py-4 text-sm">2023-12-11</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00132</td>
                    <td class="px-4 py-4 text-sm">XYZ Industries</td>
                    <td class="px-4 py-4 text-sm">PL-465</td>
                    <td class="px-4 py-4 text-sm">MR-78919</td>
                    <td class="px-4 py-4 text-sm font-medium">Amanda Taylor</td>
                    <td class="px-4 py-4 text-sm">Female</td>
                    <td class="px-4 py-4 text-sm">Pap Smear</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 10 of 50 results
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
    const searchBtn = document.getElementById('searchBtn');
    const bookingIdSearch = document.getElementById('bookingIdSearch');
    const tableBody = document.getElementById('resultsTableBody');
    const rows = tableBody.getElementsByTagName('tr');
    
    // Search functionality
    searchBtn.addEventListener('click', function() {
        const searchTerm = bookingIdSearch.value.trim().toLowerCase();
        
        if (!searchTerm) {
            // Show all rows if search is empty
            for (let i = 0; i < rows.length; i++) {
                rows[i].style.display = '';
            }
            return;
        }
        
        let found = false;
        
        for (let i = 0; i < rows.length; i++) {
            const bookingId = rows[i].cells[2].textContent.toLowerCase();
            
            if (bookingId.includes(searchTerm)) {
                rows[i].style.display = '';
                found = true;
                
                // Highlight the matching text
                const bookingIdCell = rows[i].cells[2];
                const originalText = bookingIdCell.textContent;
                const highlightedText = originalText.replace(
                    new RegExp(searchTerm, 'gi'),
                    match => `<span class="bg-yellow-200">${match}</span>`
                );
                bookingIdCell.innerHTML = highlightedText;
            } else {
                rows[i].style.display = 'none';
            }
        }
        
        if (!found) {
            alert('No results found for Booking ID: ' + searchTerm);
        }
    });
    
    // Enable search on Enter key
    bookingIdSearch.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchBtn.click();
        }
    });
    
    // Clear highlighting when search is cleared
    bookingIdSearch.addEventListener('input', function() {
        if (this.value.trim() === '') {
            const bookingIdCells = tableBody.querySelectorAll('td:nth-child(3)');
            bookingIdCells.forEach(cell => {
                if (cell.querySelector('span')) {
                    cell.textContent = cell.textContent;
                }
            });
            
            // Show all rows
            for (let i = 0; i < rows.length; i++) {
                rows[i].style.display = '';
            }
        }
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

/* Highlight animation */
.bg-yellow-200 {
    background-color: #fef9c3;
    padding: 2px 0;
    border-radius: 2px;
    animation: highlight 1s ease;
}

@keyframes highlight {
    0% { background-color: #ffff00; }
    100% { background-color: #fef9c3; }
}

/* Search input focus */
input:focus {
    outline: none;
    ring: 2px;
    ring-color: #3b82f6;
}
</style>
@stop
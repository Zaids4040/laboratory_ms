@extends('layout.master')

@section('content')
<div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Auto Complete Lines For Other Report Formats List</h2>
    
    <!-- Search Section -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <div class="flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Search Auto Complete Lines</label>
                <div class="relative">
                    <input type="text" id="autoCompleteSearch" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                        placeholder="Search by short key or line text...">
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

    <!-- Auto Complete Lines Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Short Key</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Line Text</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delete</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="autoCompleteTableBody">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">normal</td>
                    <td class="px-4 py-4 text-sm">Within normal limits. No significant abnormality detected.</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586极速赛车开奖直播 z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class极速赛车开奖直播="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-极速赛车开奖直播 1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 5 of 15 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>

<!-- Edit Auto Complete Line Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-md w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Edit Auto Complete Line</h3>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Short Key</label>
                    <input type="text" id="shortKey" class="w-full px-3 py-2 border rounded-md" value="normal" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Line Text</label>
                    <textarea id="lineText" rows="4" class="w-full px-3 py-2 border rounded-md" required>Within normal limits. No significant abnormality detected.</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-6">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50" onclick="closeModal()">Close</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
function openModal() {
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to all edit buttons
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const shortKey = this.closest('tr').cells[1].textContent;
            const lineText = this.closest('tr').cells[2].textContent;
            
            document.getElementById('shortKey').value = shortKey;
            document.getElementById('lineText').value = lineText;
            
            openModal();
        });
    });

    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Search functionality
    const searchBtn = document.getElementById('searchBtn');
    const autoCompleteSearch = document.getElementById('autoCompleteSearch');
    const autoCompleteTableBody = document.getElementById('autoCompleteTableBody');
    const rows = autoCompleteTableBody.getElementsByTagName('tr');
    
    searchBtn.addEventListener('click', function() {
        const searchTerm = autoCompleteSearch.value.toLowerCase();
        
        for (let i = 0; i < rows.length; i++) {
            const shortKey = rows[i].cells[1].textContent.toLowerCase();
            const lineText = rows[i].cells[2].textContent.toLowerCase();
            
            if (shortKey.includes(searchTerm) || lineText.includes(searchTerm)) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    });

    // Enable search on Enter key
    autoCompleteSearch.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchBtn.click();
        }
    });

    // Form submission
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const shortKey = document.getElementById('shortKey').value.trim();
        const lineText = document.getElementById('lineText').value.trim();
        
        if (!shortKey || !lineText) {
            alert('Please fill in both fields');
            return;
        }
        
        alert('Auto complete line updated successfully!\nShort Key: ' + shortKey + '\nLine Text: ' + lineText);
        closeModal();
    });

    // Delete functionality
    const deleteButtons = document.querySelectorAll('button.text-red-600');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const shortKey = this.closest('tr').cells[1].textContent;
            if (confirm('Are you sure you want to delete the auto complete line for "' + shortKey + '"?')) {
                alert('Auto complete line for "' + shortKey + '" has been deleted successfully');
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

/* Modal scrollbar styling */
.overflow-y-auto {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e0 #f7fafc;
}

.overflow-y-auto::-webkit-scrollbar {
    width: 8px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f7fafc;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background-color: #cbd5e0;
    border-radius: 4px;
}

/* Improve text readability for longer line text */
#lineText {
    resize: vertical;
    min-height: 100px;
}
</style>
@stop
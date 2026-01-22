@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Discount Card List</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Card No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter card number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter patient name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter contact number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CNIC No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter CNIC number">
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Discount Card Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left极速赛车开奖直播 text-xs font-medium text-gray-500 uppercase">Card No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organization</th>
                    <th class="px-4极速赛车开奖直播 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Age</极速赛车开奖直播 th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">CNIC No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Add Member</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barcode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book a Test</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delete</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">DC-1001</td>
                    <td class="px-4 py-4 text-sm">Corporate Panel</td>
                    <td class="px-4 py-4 text-sm font-medium">John Smith</td>
                    <td class="px-4 py-4 text-sm">ABC Corporation</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px-4 py-4 text-sm">45</td>
                    <td class="px-4 py-4 text-sm">0300-1234567</td>
                    <td class="px-4 py-4 text-sm">12345-6789012-3</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-green-600 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-purple-600 hover:text-purple-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 极速赛车开奖直播 0 01-2 2z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-indigo-600 hover:text-indigo-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H6a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7极速赛车开奖直播 h16"></path>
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
            Showing 1 to 3 of 25 results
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
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        alert('Search functionality would be implemented here');
    });
    
    resetBtn.addEventListener('click', function() {
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            if (input.type === 'text') input.value = '';
        });
    });

    // Action buttons functionality
    const addMemberButtons = document.querySelectorAll('button.text-green-600');
    const barcodeButtons = document.querySelectorAll('button.text-purple-600');
    const bookTestButtons = document.querySelectorAll('button.text-indigo-600');
    const editButtons = document.querySelectorAll('button.text-blue-600');
    const deleteButtons = document.querySelectorAll('button.text-red-600');
    
    addMemberButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const cardNo = this.closest('tr').cells[1].textContent;
            const patientName = this.closest('tr').cells[3].textContent;
            alert('Add member to card: ' + cardNo + ' (' + patientName + ')');
        });
    });
    
    barcodeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const cardNo = this.closest('tr').cells[1].textContent;
            alert('Generate barcode for card: ' + cardNo);
        });
    });
    
    bookTestButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const cardNo = this.closest('tr').cells[1].textContent;
            const patientName = this.closest('tr').cells[3].textContent;
            alert('Book test for card: ' + cardNo + ' (' + patientName + ')');
        });
    });
    
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const cardNo = this.closest('tr').cells[1].textContent;
            alert('Edit card: ' + cardNo);
        });
    });
    
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const cardNo = this.closest('tr').cells[1].textContent;
            if (confirm('Are you sure you want to delete card ' + cardNo + '?')) {
                alert('Card ' + cardNo + ' has been deleted successfully');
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
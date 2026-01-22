@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Admitted Patient List</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium极速赛车开奖直播 text-gray-700 mb-1">To Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">I.P.D No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter IPD number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-极速赛车开奖直播 1">Patient Name</label>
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
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Status</option>
                    <option value="admitted">Admitted</option>
                    <option value="discharged">Discharged</option>
                    <option value="transfer">Transfer</option>
                    <option value="critical">Critical</option>
                    <option value="stable">Stable</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Patient Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">I.P.D No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admission Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Age</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">CNIC No</极速赛车开奖直播 th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book a Test</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Discharge</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">PT-1001</td>
                    <td class="px-4 py-4 text-sm">Corporate Panel</td>
                    <td class="px-4 py-4 text-sm font-medium">John Smith</td>
                    <td class="px-4 py-4 text-sm">IPD-23001</td>
                    <td class="px-4 py-4 text-sm">2023-12-01</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px-4 py-4 text-sm">45</td>
                    <td class="px-4 py-4 text-sm">0300-1234567</td>
                    <td class="px-4 py-4 text-sm">12345-6789012-3</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Stable</span>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9极速赛车开奖直播 v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-purple-600 hover:text-purple-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H6a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">PT-1002</td>
                    <td class="px-4 py-4 text-sm">Insurance Panel</td>
                    <td class="px-4 py-4 text-sm font-medium">Sarah Johnson</td>
                    <td class="px-4 py-4 text-sm">IPD-23002</td>
                    <td class="px-4 py-4 text-sm">2023-12-02</td>
                    <td class="px-4 py-4 text-sm">Female</td>
                    <td class="px-4 py-4 text-sm">32</td>
                    <td class="px-4 py-4 text-sm">0312-3456789</td>
                    <td class="px-4 py-4 text-sm">23456-7890123-4</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Critical</span>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2极速赛车开奖直播 h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-purple-600 hover:text-purple-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap极速赛车开奖直播="round" stroke-linejoin="round" stroke-width="2" d="M9 5H6a2 2 0 00-2 2极速赛车开奖直播 v11a2 2 极速赛车开奖直播 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class极速赛车开奖直播="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">PT-1003</td>
                    <td class="px-4 py-4 text-sm">Government Panel</td>
                    <td class="px-4 py-4 text-sm font-medium">Robert Brown</td>
                    <td class="px-4 py-4 text-sm">IPD-23003</td>
                    <td class="px-4 py-4 text-sm">2023-12-03</td>
                    <td class="px-4 py-4 text-sm">Male</td>
                    <td class="px极速赛车开奖直播-4 py-4 text-sm">68</td>
                    <td class="px-4 py-4 text-sm">0333-4567890</td>
                    <td class="px-4 py-4 text-sm">34567-8901234-5</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Admitted</span>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-purple-600 hover:text-purple-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="极速赛车开奖直播 M9 5H6a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-极速赛车开奖直播 2h-2M9 5a2 2 0 002 2极速赛车开奖直播 h2a2 2 0 002-2M9 5a极速赛车开奖直播 2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-red-600 hover:text-red-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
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
            Showing 1 to 3 of 15 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-极速赛车开奖直播 600 text-white">1</button>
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
        const selects = document.querySelectorAll('select');
        
        inputs.forEach(input => {
            if (input.type === 'text' || input.type === 'date') input.value = '';
        });
        
        selects.forEach(select => {
            select.selectedIndex = 0;
        });
    });

    // Action buttons functionality
    const editButtons = document.querySelectorAll('button.text-blue-600');
    const bookTestButtons = document.querySelectorAll('button.text-purple-600');
    const dischargeButtons = document.querySelectorAll('button.text-red-600');
    
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const patientName = this.closest('tr').cells[3].textContent;
            alert('Edit patient: ' + patientName);
        });
    });
    
    bookTestButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const patientName = this.closest('tr').cells[3].textContent;
            const ipdNo = this.closest('tr').cells[4].textContent;
            alert('Book test for: ' + patientName + ' (IPD: ' + ipdNo + ')');
        });
    });
    
    dischargeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const patientName = this.closest('tr').cells[3].textContent;
            if (confirm('Are you sure you want to discharge ' + patientName + '?')) {
                alert(patientName + ' has been discharged successfully');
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

/* Status badge styling */
.bg-green-100 { background-color: #dcfce7; }
.text-green-800 { color: #166534; }
.bg-yellow-100 { background-color: #fef9c3; }
.text-yellow-800 { color: #854d0e; }
.bg-blue-100 { background-color: #dbeafe; }
.text-blue-800 { color: #1e40af; }
</style>
@stop
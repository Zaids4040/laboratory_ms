@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Expenses Edit/Delete History</h2>
    </div>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Date Range -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" id="fromDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" id="toDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <!-- Voucher No -->
            <div>
                <label for="voucherNo" class="block text-sm font-medium text-gray-700 mb-1">Voucher No</label>
                <input type="text" id="voucherNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter voucher number">
            </div>
            
            <!-- Expense Head Dropdown -->
            <div>
                <label for="expenseHead" class="block text-sm font-medium text-gray-700 mb-1">Expense Head</label>
                <select id="expenseHead" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Expense Heads</option>
                    <option value="salary">Salary & Wages</option>
                    <option value="rent">Rent</option>
                    <option value="utilities">Utilities</option>
                    <option value="equipment">Equipment Maintenance</option>
                    <option value="medical">Medical Supplies</option>
                    <option value="office">Office Supplies</option>
                    <option value="travel">Travel Expenses</option>
                    <option value="marketing">Marketing & Advertising</option>
                    <option value="training">Training & Development</option>
                    <option value="other">Other Expenses</option>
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
                </select>
            </div>
        </div>
        
        <!-- Search Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <button type="button" id="searchBtn" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Search
            </button>
            <button type="button" id="resetBtn" class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium">
                Reset
            </button>
        </div>
    </div>

    <!-- Results Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S. NO</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Edit Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Voucher Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Voucher No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expense Head</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">View</th>
                </tr>
            </thead>
            <tbody id="expensesTableBody" class="bg-white divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-15 14:30:25</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-15</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">VCH001234</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Salary & Wages</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-14 11:20:15</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-14</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">VCH001235</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Medical Supplies</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">3</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-13 16:45:30</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-13</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">VCH001236</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Equipment Maintenance</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">4</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-12 09:15:42</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-12</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">VCH001237</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rent</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-11 13:20:18</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2023-10-11</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">VCH001238</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Utilities</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="text-blue-600 hover:text-blue-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 mt-4">
        <div class="flex flex-1 items-center justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Showing
                    <span class="font-medium">1</span>
                    to
                    <span class="font-medium">5</span>
                    of
                    <span class="font-medium">23</span>
                    results
                </p>
            </div>
            <div>
                <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                    <a href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                        <span class="sr-only">Previous</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#" aria-current="page" class="relative z-10 inline-flex items-center bg-blue-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">1</a>
                    <a href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">2</a>
                    <a href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">3</a>
                    <a href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                        <span class="sr-only">Next</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');
        const tableBody = document.getElementById('expensesTableBody');
        
        // Set default dates (current month)
        const today = new Date();
        const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        
        document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
        document.getElementById('toDate').valueAsDate = today;
        
        // Search functionality
        searchBtn.addEventListener('click', function() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const voucherNo = document.getElementById('voucherNo').value.toLowerCase();
            const expenseHead = document.getElementById('expenseHead').value;
            const branchName = document.getElementById('branchName').value;
            
            const rows = tableBody.getElementsByTagName('tr');
            let visibleCount = 0;
            
            for (let i = 0; i < rows.length; i++) {
                const rowVoucherNo = rows[i].cells[3].textContent.toLowerCase();
                const rowExpenseHead = rows[i].cells[4].textContent.toLowerCase();
                
                let showRow = true;
                
                // Apply filters
                if (voucherNo && !rowVoucherNo.includes(voucherNo)) {
                    showRow = false;
                }
                
                if (expenseHead && !rowExpenseHead.includes(expenseHead.toLowerCase())) {
                    showRow = false;
                }
                
                rows[i].style.display = showRow ? '' : 'none';
                
                if (showRow) {
                    visibleCount++;
                }
            }
            
            alert('Search completed. Found ' + visibleCount + ' matching records.');
        });
        
        // Reset functionality
        resetBtn.addEventListener('click', function() {
            document.getElementById('fromDate').valueAsDate = firstDayOfMonth;
            document.getElementById('toDate').valueAsDate = today;
            document.getElementById('voucherNo').value = '';
            document.getElementById('expenseHead').value = '';
            document.getElementById('branchName').value = '';
            
            // Show all rows
            const rows = tableBody.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                rows[i].style.display = '';
            }
            
            alert('All filters have been reset');
        });
        
        // View button functionality
        const viewButtons = tableBody.querySelectorAll('button.text-blue-600');
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const voucherNo = row.cells[3].textContent;
                const expenseHead = row.cells[4].textContent;
                const voucherDate = row.cells[2].textContent;
                
                alert('Viewing expense details:\n\nVoucher No: ' + voucherNo + 
                      '\nExpense Head: ' + expenseHead + 
                      '\nVoucher Date: ' + voucherDate);
            });
        });
    });
</script>
@stop

@section('styles')
<style>
    /* Hover effects for table rows */
    tbody tr {
        transition: background-color 0.2s ease;
    }
    
    tbody tr:hover {
        background-color: #f9fafb;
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
    
    /* Voucher number styling */
    .text-blue-600 {
        color: #2563eb;
    }
    
    .text-blue-600:hover {
        color: #1d4ed8;
    }
</style>
@stop
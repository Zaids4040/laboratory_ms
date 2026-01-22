@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">New Bill O.P.D</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Bill No -->
            <div>
                <label for="billNo" class="block text-sm font-medium text-gray-700 mb-1">Bill No</label>
                <input type="text" id="billNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter bill number">
            </div>
            
            <!-- Bill Date -->
            <div>
                <label for="billDate" class="block text-sm font-medium text-gray-700 mb-1">Bill Date</label>
                <input type="date" id="billDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <!-- Date Range -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date - To Date</label>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" id="fromDate" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <input type="date" id="toDate" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            
            <!-- Panel Name -->
            <div>
                <label for="panelName" class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <select id="panelName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Panels</option>
                    <option value="cash">Cash</option>
                    <option value="corporate">Corporate</option>
                    <option value="insurance">Insurance</option>
                    <option value="government">Government</option>
                </select>
            </div>
            
            <!-- MR/Ref No -->
            <div>
                <label for="mrRefNo" class="block text-sm font-medium text-gray-700 mb-1">MR/Ref No</label>
                <input type="text" id="mrRefNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter MR/Ref number">
            </div>
            
            <!-- Patient Name -->
            <div>
                <label for="patientName" class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                <input type="text" id="patientName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter patient name">
            </div>
            
            <!-- Contact No -->
            <div>
                <label for="contactNo" class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" id="contactNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter contact number">
            </div>
            
            <!-- Referred By -->
            <div>
                <label for="referredBy" class="block text-sm font-medium text-gray-700 mb-1">Referred By</label>
                <select id="referredBy" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Doctors</option>
                    <option value="dr_sharma">Dr. Sharma</option>
                    <option value="dr_patel">Dr. Patel</option>
                    <option value="dr_kumar">Dr. Kumar</option>
                    <option value="dr_mehta">Dr. Mehta</option>
                    <option value="dr_singh">Dr. Singh</option>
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
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S.No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Panel Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referred By</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">MR.No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Received</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Receivable</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Active</th>
                    </tr>
                </thead>
                <tbody id="billTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Sample data rows -->
                    <tr class="bg-blue-50">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">1</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001234</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-15</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Corporate</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Dr. Sharma</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">MR567890</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">John Doe</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">9876543210</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Blood Test, CBC</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹1,200.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">₹1,200.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹1,000.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-red-600 font-medium">₹200.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">2</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001235</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-14</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Insurance</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Dr. Patel</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">MR567891</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Jane Smith</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">8765432109</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">X-Ray Chest</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹800.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">₹800.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹800.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-green-600 font-medium">₹0.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">3</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">BK001236</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-13</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Cash</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Dr. Kumar</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">MR567892</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">Robert Johnson</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">7654321098</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">ECG, Ultrasound</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹2,500.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">₹2,500.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹2,000.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-red-600 font-medium">₹500.00</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Billing Summary -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Billing Summary</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Amount -->
            <div>
                <label for="totalAmount" class="block text-sm font-medium text-gray-700 mb-1">Total Amount</label>
                <input type="text" id="totalAmount" readonly class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 font-semibold" value="₹4,500.00">
            </div>
            
            <!-- Discount Rs -->
            <div>
                <label for="discountRs" class="block text-sm font-medium text-gray-700 mb-1">Discount Rs</label>
                <input type="number" id="discountRs" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
            </div>
            
            <!-- Net Amount -->
            <div>
                <label for="netAmount" class="block text-sm font-medium text-gray-700 mb-1">Net Amount</label>
                <input type="text" id="netAmount" readonly class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 font-semibold" value="₹4,500.00">
            </div>
            
            <!-- Remarks -->
            <div>
                <label for="remarks" class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                <input type="text" id="remarks" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter remarks">
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-end gap-3">
        <button type="button" class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-200 font-medium">
            Generate Bill
        </button>
        <button type="button" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
            Print Bill
        </button>
        <button type="button" class="bg-gray-600 text-white py-2 px-6 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium">
            Save Draft
        </button>
    </div>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');
        const discountInput = document.getElementById('discountRs');
        const totalAmountInput = document.getElementById('totalAmount');
        const netAmountInput = document.getElementById('netAmount');
        
        // Set default dates (current month)
        const today = new Date();
        document.getElementById('billDate').valueAsDate = today;
        document.getElementById('fromDate').valueAsDate = today;
        document.getElementById('toDate').valueAsDate = today;
        
        // Calculate net amount when discount changes
        discountInput.addEventListener('input', function() {
            calculateNetAmount();
        });
        
        function calculateNetAmount() {
            const totalAmount = parseFloat(totalAmountInput.value.replace('₹', '').replace(/,/g, '')) || 0;
            const discount = parseFloat(discountInput.value) || 0;
            const netAmount = totalAmount - discount;
            
            netAmountInput.value = '₹' + netAmount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
        
        // Search functionality
        searchBtn.addEventListener('click', function() {
            const billNo = document.getElementById('billNo').value;
            const billDate = document.getElementById('billDate').value;
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const panelName = document.getElementById('panelName').value;
            const mrRefNo = document.getElementById('mrRefNo').value;
            const patientName = document.getElementById('patientName').value;
            const contactNo = document.getElementById('contactNo').value;
            const referredBy = document.getElementById('referredBy').value;
            
            // Simulate search functionality
            alert('Searching bills with applied filters...\n' +
                  'Bill No: ' + (billNo || 'All') + '\n' +
                  'Patient: ' + (patientName || 'All') + '\n' +
                  'Panel: ' + (panelName || 'All'));
        });
        
        // Reset functionality
        resetBtn.addEventListener('click', function() {
            document.getElementById('billNo').value = '';
            document.getElementById('billDate').valueAsDate = today;
            document.getElementById('fromDate').valueAsDate = today;
            document.getElementById('toDate').valueAsDate = today;
            document.getElementById('panelName').value = '';
            document.getElementById('mrRefNo').value = '';
            document.getElementById('patientName').value = '';
            document.getElementById('contactNo').value = '';
            document.getElementById('referredBy').value = '';
            document.getElementById('discountRs').value = '';
            document.getElementById('remarks').value = '';
            
            calculateNetAmount();
            
            alert('All filters have been reset');
        });
        
        // Initialize calculations
        calculateNetAmount();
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
    
    /* Status badge styling */
    .bg-green-100 { background-color: #dcfce7; }
    .text-green-800 { color: #166534; }
    
    /* Amount styling */
    .text-red-600 { color: #dc2626; }
    .text-green-600 { color: #16a34a; }
    
    /* Button hover effects */
    button:hover {
        transform: translateY(-1px);
    }
    
    /* Input focus styles */
    input:focus, select:focus {
        outline: none;
        ring: 2px;
    }
    
    /* Highlighted row */
    .bg-blue-50 {
        background-color: #dbeafe;
    }
</style>
@stop
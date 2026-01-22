@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Bill Receiving</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Bills</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Voucher No -->
            <div>
                <label for="voucherNo" class="block text-sm font-medium text-gray-700 mb-1">Voucher No</label>
                <input type="text" id="voucherNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter voucher number">
            </div>
            
            <!-- Voucher Date -->
            <div>
                <label for="voucherDate" class="block text-sm font-medium text-gray-700 mb-1">Voucher Date</label>
                <input type="date" id="voucherDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <!-- Bill No -->
            <div>
                <label for="billNo" class="block text-sm font-medium text-gray-700 mb-1">Bill No</label>
                <input type="text" id="billNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter bill number">
            </div>
            
            <!-- I.P.D No -->
            <div>
                <label for="ipdNo" class="block text-sm font-medium text-gray-700 mb-1">I.P.D No</label>
                <input type="text" id="ipdNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter IPD number">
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

    <!-- Results Table (Initially Hidden) -->
    <div id="resultsSection" class="hidden bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SNo</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bill No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bill Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bill Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Received</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Receivable</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Received</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Discount</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">I.Tax</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Select</th>
                    </tr>
                </thead>
                <tbody id="billTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Sample data will be populated here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payment Form (Initially Hidden) -->
    <div id="paymentForm" class="hidden bg-gray-50 rounded-lg p-6 mb-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Payment Details</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Received Amount -->
            <div>
                <label for="receivedAmount" class="block text-sm font-medium text-gray-700 mb-1">Received Amount</label>
                <input type="number" id="receivedAmount" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
            </div>
            
            <!-- Voucher Discount -->
            <div>
                <label for="voucherDiscount" class="block text-sm font-medium text-gray-700 mb-1">Voucher Discount</label>
                <input type="number" id="voucherDiscount" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
            </div>
            
            <!-- I.Tax -->
            <div>
                <label for="itax" class="block text-sm font-medium text-gray-700 mb-1">I.Tax</label>
                <input type="number" id="itax" min="0" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
            </div>
            
            <!-- Bank Name -->
            <div>
                <label for="bankName" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select id="bankName" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Bank</option>
                    <option value="sbi">State Bank of India</option>
                    <option value="hdfc">HDFC Bank</option>
                    <option value="icici">ICICI Bank</option>
                    <option value="axis">Axis Bank</option>
                    <option value="kotak">Kotak Mahindra Bank</option>
                    <option value="other">Other Bank</option>
                </select>
            </div>
            
            <!-- Cheque No -->
            <div>
                <label for="chequeNo" class="block text-sm font-medium text-gray-700 mb-1">Cheque No</label>
                <input type="text" id="chequeNo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter cheque number">
            </div>
            
            <!-- Remarks -->
            <div>
                <label for="remarks" class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                <input type="text" id="remarks" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter remarks">
            </div>
        </div>
        
        <!-- Payment Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 p-4 bg-blue-50 rounded-md">
            <div>
                <p class="text-sm font-medium text-gray-700">Total Receivable: <span id="totalReceivable" class="font-semibold">₹0.00</span></p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-700">Amount Received: <span id="amountReceived" class="font-semibold">₹0.00</span></p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-700">Balance: <span id="balanceAmount" class="font-semibold text-red-600">₹0.00</span></p>
            </div>
        </div>
        
        <!-- Submit Buttons -->
        <div class="flex justify-end gap-3 mt-6">
            <button type="button" id="submitBtn" class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-200 font-medium">
                Submit Payment
            </button>
            <button type="button" id="resetPaymentBtn" class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium">
                Reset
            </button>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');
        const resultsSection = document.getElementById('resultsSection');
        const paymentForm = document.getElementById('paymentForm');
        const submitBtn = document.getElementById('submitBtn');
        const resetPaymentBtn = document.getElementById('resetPaymentBtn');
        
        const receivedAmountInput = document.getElementById('receivedAmount');
        const voucherDiscountInput = document.getElementById('voucherDiscount');
        const itaxInput = document.getElementById('itax');
        
        // Set default date to today
        const today = new Date();
        document.getElementById('voucherDate').valueAsDate = today;
        
        // Sample bill data
        const billData = [
            { sno: 1, billNo: 'BL001234', billDate: '2023-10-15', billAmount: 12500.00, totalReceived: 10000.00, receivable: 2500.00, received: 0, discount: 0, itax: 0 },
            { sno: 2, billNo: 'BL001235', billDate: '2023-10-14', billAmount: 8500.00, totalReceived: 5000.00, receivable: 3500.00, received: 0, discount: 0, itax: 0 },
            { sno: 3, billNo: 'BL001236', billDate: '2023-10-13', billAmount: 15600.00, totalReceived: 12000.00, receivable: 3600.00, received: 0, discount: 0, itax: 0 }
        ];
        
        // Search functionality
        searchBtn.addEventListener('click', function() {
            const voucherNo = document.getElementById('voucherNo').value;
            const voucherDate = document.getElementById('voucherDate').value;
            const billNo = document.getElementById('billNo').value;
            const ipdNo = document.getElementById('ipdNo').value;
            const panelName = document.getElementById('panelName').value;
            
            // Show results section
            resultsSection.classList.remove('hidden');
            
            // Populate table with sample data
            populateBillTable(billData);
            
            alert('Searching bills with applied filters...');
        });
        
        // Populate bill table
        function populateBillTable(data) {
            const tableBody = document.getElementById('billTableBody');
            tableBody.innerHTML = '';
            
            data.forEach(bill => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">${bill.sno}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">${bill.billNo}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">${bill.billDate}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹${bill.billAmount.toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹${bill.totalReceived.toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-red-600">₹${bill.receivable.toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹${bill.received.toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹${bill.discount.toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₹${bill.itax.toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                        <input type="checkbox" class="bill-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" data-bill-no="${bill.billNo}" data-receivable="${bill.receivable}">
                    </td>
                `;
                tableBody.appendChild(row);
            });
            
            // Add event listeners to checkboxes
            const checkboxes = document.querySelectorAll('.bill-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        paymentForm.classList.remove('hidden');
                        const receivable = parseFloat(this.getAttribute('data-receivable'));
                        document.getElementById('totalReceivable').textContent = '₹' + receivable.toFixed(2);
                        document.getElementById('receivedAmount').value = receivable.toFixed(2);
                        updateBalance();
                    }
                });
            });
        }
        
        // Update balance calculation
        function updateBalance() {
            const receivable = parseFloat(document.getElementById('totalReceivable').textContent.replace('₹', '')) || 0;
            const received = parseFloat(receivedAmountInput.value) || 0;
            const discount = parseFloat(voucherDiscountInput.value) || 0;
            const itax = parseFloat(itaxInput.value) || 0;
            
            const balance = receivable - received - discount - itax;
            
            document.getElementById('amountReceived').textContent = '₹' + received.toFixed(2);
            document.getElementById('balanceAmount').textContent = '₹' + balance.toFixed(2);
            
            if (balance < 0) {
                document.getElementById('balanceAmount').classList.add('text-red-600');
                document.getElementById('balanceAmount').classList.remove('text-green-600');
            } else if (balance === 0) {
                document.getElementById('balanceAmount').classList.remove('text-red-600');
                document.getElementById('balanceAmount').classList.add('text-green-600');
            } else {
                document.getElementById('balanceAmount').classList.add('text-red-600');
                document.getElementById('balanceAmount').classList.remove('text-green-600');
            }
        }
        
        // Add event listeners for amount calculations
        receivedAmountInput.addEventListener('input', updateBalance);
        voucherDiscountInput.addEventListener('input', updateBalance);
        itaxInput.addEventListener('input', updateBalance);
        
        // Reset functionality
        resetBtn.addEventListener('click', function() {
            document.getElementById('voucherNo').value = '';
            document.getElementById('voucherDate').valueAsDate = today;
            document.getElementById('billNo').value = '';
            document.getElementById('ipdNo').value = '';
            document.getElementById('panelName').value = '';
            
            resultsSection.classList.add('hidden');
            paymentForm.classList.add('hidden');
            
            alert('All search filters have been reset');
        });
        
        // Reset payment form
        resetPaymentBtn.addEventListener('click', function() {
            receivedAmountInput.value = '';
            voucherDiscountInput.value = '';
            itaxInput.value = '';
            document.getElementById('bankName').value = '';
            document.getElementById('chequeNo').value = '';
            document.getElementById('remarks').value = '';
            
            updateBalance();
            
            // Uncheck all checkboxes
            const checkboxes = document.querySelectorAll('.bill-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
        });
        
        // Submit payment
        submitBtn.addEventListener('click', function() {
            const receivedAmount = parseFloat(receivedAmountInput.value) || 0;
            const discount = parseFloat(voucherDiscountInput.value) || 0;
            const itax = parseFloat(itaxInput.value) || 0;
            const bankName = document.getElementById('bankName').value;
            const chequeNo = document.getElementById('chequeNo').value;
            const remarks = document.getElementById('remarks').value;
            
            if (receivedAmount <= 0) {
                alert('Please enter a valid received amount');
                return;
            }
            
            // Get selected bill
            const selectedBill = document.querySelector('.bill-checkbox:checked');
            if (!selectedBill) {
                alert('Please select a bill to process payment');
                return;
            }
            
            const billNo = selectedBill.getAttribute('data-bill-no');
            
            alert(`Payment submitted successfully!\n
Bill No: ${billNo}
Amount Received: ₹${receivedAmount.toFixed(2)}
Discount: ₹${discount.toFixed(2)}
I.Tax: ₹${itax.toFixed(2)}
Bank: ${bankName || 'N/A'}
Cheque No: ${chequeNo || 'N/A'}
Remarks: ${remarks || 'None'}`);
            
            // Reset forms
            resetPaymentBtn.click();
            paymentForm.classList.add('hidden');
        });
    });
</script>
@stop

@section('styles')
<style>
    /* Hover effects for table rows */
    tr:hover {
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
    
    /* Amount styling */
    .text-red-600 {
        color: #dc2626;
    }
    
    .text-green-600 {
        color: #16a34a;
    }
    
    /* Checkbox styling */
    .bill-checkbox:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }
</style>
@stop
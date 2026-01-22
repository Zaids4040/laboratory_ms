@extends('layout.master')

@section('content')
<div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test Booking</h2>
    
    <form class="space-y-6">
        <!-- Panel/Company Name -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel/Company Name</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Panel/Company</option>
                    <option value="corporate">Corporate Panel</option>
                    <option value="insurance">Insurance Panel</option>
                    <option value="government">Government Panel</option>
                    <option value="abc">ABC Corporation</option>
                    <option value="xyz">XYZ Industries</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Lab No <span class="text-red-500">*</span></label>
                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter panel lab number" required>
            </div>
        </div>

        <!-- Patient Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name <span class="text-red-500">*</span></label>
                <div class="flex gap-2">
                    <select class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option>Mr.</option>
                        <option>Mrs.</option>
                        <option>Miss</option>
                        <option>Dr.</option>
                    </select>
                    <input type="text" class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter patient name" required>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>

        <!-- Age and Referred Doctor -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                <div class="flex gap-2">
                    <input type="number" min="0" class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter age">
                    <select class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option>Years</option>
                        <option>Months</option>
                        <option>Weeks</option>
                        <option>Days</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Referred Dr <span class="text-red-500">*</span></label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">Select Referred Doctor</option>
                    <option value="dr1">Dr. John Smith</option>
                    <option value="dr2">Dr. Sarah Johnson</option>
                    <option value="dr3">Dr. Michael Brown</option>
                    <option value="dr4">Dr. Emily Davis</option>
                </select>
            </div>
        </div>

        <!-- Remarks -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="2" placeholder="Enter any remarks"></textarea>
        </div>

        <!-- Test Selection -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
            <div class="flex gap-2">
                <select id="testSelect" class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Test</option>
                    <option value="cbc" data-rate="500">Complete Blood Count (CBC) - ₹500</option>
                    <option value="lft" data-rate="1200">Liver Function Test (LFT) - ₹1200</option>
                    <option value="kft" data-rate="900">Kidney Function Test (KFT) - ₹900</option>
                    <option value="thyroid" data-rate="800">Thyroid Profile - ₹800</option>
                    <option value="diabetes" data-rate="600">Diabetes Profile - ₹600</option>
                    <option value="ecg" data-rate="400">ECG - ₹400</option>
                    <option value="xray" data-rate="700">X-Ray Chest - ₹700</option>
                </select>
                <button type="button" id="addTestBtn" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    + Add
                </button>
            </div>
        </div>

        <!-- Tests Table -->
        <div class="overflow-x-auto bg-white rounded-lg shadow mt-4">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate (₹)</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount (₹)</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Required Days</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delete</th>
                    </tr>
                </thead>
                <tbody id="testTableBody" class="divide-y divide-gray-200">
                    <!-- Tests will be added here dynamically -->
                    <tr id="noTestsRow">
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            No tests added yet. Please add tests using the form above.
                        </td>
                    </tr>
                </tbody>
                <tfoot id="tableFooter" class="bg-gray-50 hidden">
                    <tr>
                        <td class="px-4 py-3 font-medium">No of Tests:</td>
                        <td class="px-4 py-3" id="totalTests">0</td>
                        <td class="px-4 py-3 font-medium">Total Amount:</td>
                        <td class="px-4 py-3" id="totalAmount">0.00</td>
                        <td class="px-4 py-3 font-medium">Reporting Date:</td>
                        <td class="px-4 py-3" id="reportingDate">-</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Payment Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Discount</label>
                <div class="flex gap-2">
                    <input type="number" id="discountValue" class="flex-1 px-4 py-2 border border-gray-300 rounded-md" placeholder="Discount value" value="0">
                    <select id="discountType" class="w-32 px-3 py-2 border border-gray-300 rounded-md">
                        <option value="percentage">Percentage</option>
                        <option value="flat">Flat</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Net Amount (₹)</label>
                <input type="text" id="netAmount" class="w-full px-4 py-2 border border-gray-300 rounded-md bg-gray-100" readonly value="0.00">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Net Receivable (₹)</label>
                <div class="flex gap-2">
                    <input type="text" id="netReceivable" class="flex-1 px-4 py-2 border border-gray-300 rounded-md bg-gray-100" readonly value="0.00">
                    <select id="paymentMode" class="w-32 px-3 py-2 border border-gray-300 rounded-md">
                        <option value="cash">Cash</option>
                        <option value="online">Online</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dues</label>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" id="dueAmount" class="px-4 py-2 border border-gray-300 rounded-md bg-gray-100" readonly value="0.00">
                    <input type="text" class="px-4 py-2 border border-gray-300 rounded-md" placeholder="Username">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-6">
            <button type="submit" class="bg-blue-600 text-white py-2 px-8 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Submit Booking
            </button>
        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const testSelect = document.getElementById('testSelect');
    const addTestBtn = document.getElementById('addTestBtn');
    const testTableBody = document.getElementById('testTableBody');
    const noTestsRow = document.getElementById('noTestsRow');
    const tableFooter = document.getElementById('tableFooter');
    let testCounter = 0;
    let totalAmount = 0;

    // Add test functionality
    addTestBtn.addEventListener('click', function() {
        const selectedOption = testSelect.options[testSelect.selectedIndex];
        if (!selectedOption.value) return;

        const testId = selectedOption.value;
        const testName = selectedOption.text.split(' - ')[0];
        const testRate = parseFloat(selectedOption.getAttribute('data-rate'));
        
        // Remove no tests row if it exists
        if (noTestsRow.style.display !== 'none') {
            noTestsRow.style.display = 'none';
            tableFooter.classList.remove('hidden');
        }

        // Create new row
        const newRow = document.createElement('tr');
        newRow.className = 'hover:bg-gray-50';
        newRow.dataset.testId = testId;
        newRow.dataset.rate = testRate;
        
        newRow.innerHTML = `
            <td class="px-4 py-3 text-sm font-medium">${testName}</td>
            <td class="px-4 py-3">
                <input type="number" min="1" value="1" class="w-16 px-2 py-1 border rounded quantity-input" onchange="updateAmount(this)">
            </td>
            <td class="px-4 py-3 text-sm">${testRate.toFixed(2)}</td>
            <td class="px-4 py-3">
                <input type="text" class="w-24 px-2 py-1 border rounded bg-gray-100 amount-input" value="${testRate.toFixed(2)}" readonly>
            </td>
            <td class="px-4 py-3 text-sm">1</td>
            <td class="px-4 py-3">
                <button type="button" class="text-red-600 hover:text-red-900 delete-btn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </td>
        `;
        
        testTableBody.appendChild(newRow);
        testCounter++;
        totalAmount += testRate;
        updateTotals();
        
        // Add delete functionality
        const deleteBtn = newRow.querySelector('.delete-btn');
        deleteBtn.addEventListener('click', function() {
            const rowAmount = parseFloat(newRow.querySelector('.amount-input').value);
            totalAmount -= rowAmount;
            testCounter--;
            newRow.remove();
            
            if (testCounter === 0) {
                noTestsRow.style.display = '';
                tableFooter.classList.add('hidden');
            }
            
            updateTotals();
        });

        // Reset select
        testSelect.selectedIndex = 0;
    });

    // Update amount when quantity changes
    window.updateAmount = function(input) {
        const row = input.closest('tr');
        const rate = parseFloat(row.dataset.rate);
        const quantity = parseInt(input.value) || 1;
        const amountInput = row.querySelector('.amount-input');
        const oldAmount = parseFloat(amountInput.value);
        const newAmount = rate * quantity;
        
        amountInput.value = newAmount.toFixed(2);
        totalAmount = totalAmount - oldAmount + newAmount;
        updateTotals();
    };

    // Update totals and reporting date
    function updateTotals() {
        document.getElementById('totalTests').textContent = testCounter;
        document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
        
        // Calculate reporting date (today + max required days)
        const today = new Date();
        const reportingDate = new Date(today);
        reportingDate.setDate(today.getDate() + 2); // Assuming max 2 days for demo
        document.getElementById('reportingDate').textContent = reportingDate.toLocaleDateString();
        
        // Update net amount and receivable
        document.getElementById('netAmount').value = totalAmount.toFixed(2);
        document.getElementById('netReceivable').value = totalAmount.toFixed(2);
        document.getElementById('dueAmount').value = '0.00';
    }

    // Discount calculation
    const discountValue = document.getElementById('discountValue');
    const discountType = document.getElementById('discountType');
    
    discountValue.addEventListener('input', calculateNetAmount);
    discountType.addEventListener('change', calculateNetAmount);
    
    function calculateNetAmount() {
        const discount = parseFloat(discountValue.value) || 0;
        let netAmount = totalAmount;
        
        if (discountType.value === 'percentage') {
            netAmount = totalAmount - (totalAmount * discount / 100);
        } else {
            netAmount = totalAmount - discount;
        }
        
        netAmount = Math.max(0, netAmount); // Ensure net amount is not negative
        document.getElementById('netAmount').value = netAmount.toFixed(2);
        document.getElementById('netReceivable').value = netAmount.toFixed(2);
        document.getElementById('dueAmount').value = '0.00';
    }

    // Form submission
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (testCounter === 0) {
            alert('Please add at least one test before submitting.');
            return;
        }
        
        alert('Test booking submitted successfully!');
        // In real application, you would submit the form data here
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}

.quantity-input {
    text-align: center;
}

.amount-input {
    text-align: right;
}

/* Hide number input arrows */
input[type=number]::-webkit-outer-spin-button,
input[type=number]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type=number] {
    -moz-appearance: textfield;
}
</style>
@stop
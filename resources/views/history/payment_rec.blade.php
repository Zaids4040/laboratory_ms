@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Payment Receive History</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- From Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            
            <!-- To Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            
            <!-- Rec ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rec ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter receipt ID">
            </div>
            
            <!-- Booking ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter booking ID">
            </div>
            
            <!-- Rec Type Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rec Type</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Types</option>
                    <option value="full">Full Payment</option>
                    <option value="partial">Partial Payment</option>
                    <option value="advance">Advance Payment</option>
                    <option value="refund">Refund</option>
                </select>
            </div>
            
            <!-- Payment Method Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Methods</option>
                    <option value="cash">Cash</option>
                    <option value="card">Credit/Debit Card</option>
                    <option value="bank">Bank Transfer</option>
                    <option value="online">Online Payment</option>
                    <option value="cheque">Cheque</option>
                    <option value="wallet">Mobile Wallet</option>
                </select>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Payment History Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.NO</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rec ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rec Amount</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rec Type</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment Method</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00123</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00123</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹2,500.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Full Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Cash</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00124</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00124</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹1,200.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Partial Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Credit Card</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00125</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00125</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹3,000.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Full Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Bank Transfer</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">4</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00126</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00126</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹500.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Advance Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Online Payment</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">5</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00127</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00127</td>
                    <td class="px-4 py-4 text-sm font-medium text-red-600">₹-1,000.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Refund</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Cash</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">6</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00128</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00128</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹1,800.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Full Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Mobile Wallet</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">7</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00129</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00129</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹2,200.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Full Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Cheque</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">8</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00130</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00130</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹750.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Partial Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Credit Card</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">9</td>
                    <td class="px-4 py-4 text-sm">2023-12-11</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00131</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00131</td>
                    <td class="px-4 py-4 text-sm font-medium text-green-600">₹3,500.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Full Payment</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Bank Transfer</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">10</td>
                    <td class="px-4 py-4 text-sm">2023-12-11</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">REC-00132</td>
                    <td class="px-4 py-4 text-sm font-medium">BKG-00132</td>
                    <td class="px-4 py-4 text-sm font-medium text-red-600">₹-500.00</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Refund</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Online Payment</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center">
        <div class="text-sm text-gray-700 mb-4 sm:mb-0">
            Showing 1 to 10 of 45 results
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
    // Set default dates (today for To Date, 7 days ago for From Date)
    const today = new Date();
    const sevenDaysAgo = new Date();
    sevenDaysAgo.setDate(today.getDate() - 7);
    
    // Format dates to YYYY-MM-DD for input fields
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    // Set default date values
    const dateInputs = document.querySelectorAll('input[type="date"]');
    if (dateInputs.length >= 2) {
        dateInputs[0].value = formatDate(sevenDaysAgo);
        dateInputs[1].value = formatDate(today);
    }
    
    // Search functionality
    const searchBtn = document.querySelector('.bg-blue-600');
    const resetBtn = document.querySelector('.bg-gray-500');
    
    searchBtn.addEventListener('click', function() {
        const fromDate = document.querySelectorAll('input[type="date"]')[0].value;
        const toDate = document.querySelectorAll('input[type="date"]')[1].value;
        const recId = document.querySelector('input[placeholder="Enter receipt ID"]').value;
        const bookingId = document.querySelector('input[placeholder="Enter booking ID"]').value;
        const recType = document.querySelectorAll('select')[0].value;
        const paymentMethod = document.querySelectorAll('select')[1].value;
        
        // In a real application, you would filter the table based on these criteria
        console.log('Search criteria:', { 
            fromDate, toDate, recId, bookingId, recType, paymentMethod 
        });
        alert('Search functionality would filter results based on your criteria');
    });
    
    resetBtn.addEventListener('click', function() {
        // Reset date inputs
        const dateInputs = document.querySelectorAll('input[type="date"]');
        if (dateInputs.length >= 2) {
            dateInputs[0].value = formatDate(sevenDaysAgo);
            dateInputs[1].value = formatDate(today);
        }
        
        // Reset text inputs
        const textInputs = document.querySelectorAll('input[type="text"]');
        textInputs.forEach(input => {
            input.value = '';
        });
        
        // Reset selects
        document.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        
        alert('Filters have been reset');
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}

/* Status badge styling */
.bg-blue-100 { background-color: #dbeafe; }
.text-blue-800 { color: #1e40af; }
.bg-yellow-100 { background-color: #fef9c3; }
.text-yellow-800 { color: #854d0e; }
.bg-green-100 { background-color: #dcfce7; }
.text-green-800 { color: #166534; }
.bg-red-100 { background-color: #fee2e2; }
.text-red-800 { color: #991b1b; }

/* Amount colors */
.text-green-600 { color: #16a34a; }
.text-red-600 { color: #dc2626; }

/* Ensure tables are responsive on mobile */
.overflow-x-auto {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Style for pagination active state */
.bg-blue-600 {
    background-color: #2563eb;
}

/* Button hover effects */
button:hover {
    transform: translateY(-1px);
    transition: transform 0.2s ease;
}
</style>
@stop
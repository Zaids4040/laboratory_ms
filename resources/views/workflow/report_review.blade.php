@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Report Review</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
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
            
            <!-- Department Name Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Departments</option>
                    <option value="pathology">Pathology</option>
                    <option value="radiology">Radiology</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                    <option value="microbiology">Microbiology</option>
                    <option value="biochemistry">Biochemistry</option>
                    <option value="hematology">Hematology</option>
                </select>
            </div>
            
            <!-- Booking ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter booking ID">
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Report Review Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Collection Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Report Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reviewed By</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00123</td>
                    <td class="px-4 py-4 text-sm">John Doe</td>
                    <td class="px-4 py-4 text-sm">Complete Blood Count</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm">2023-12-16</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Approved</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Smith</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View Report
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">2</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00124</td>
                    <td class="px-4 py-4 text-sm">Jane Smith</td>
                    <td class="px-4 py-4 text-sm">Liver Function Test</td>
                    <td class="px-4 py-4 text-sm">Biochemistry</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm">2023-12-16</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending Review</span>
                    </td>
                    <td class="px-4 py-4 text-sm">-</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            Review
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">3</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00125</td>
                    <td class="px-4 py-4 text-sm">Robert Johnson</td>
                    <td class="px-4 py-4 text-sm">ECG</td>
                    <td class="px-4 py-4 text-sm">Cardiology</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Approved</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Brown</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View Report
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">4</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00126</td>
                    <td class="px-4 py-4 text-sm">Sarah Wilson</td>
                    <td class="px-4 py-4 text-sm">X-Ray Chest</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm">2023-12-15</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Rejected</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Lee</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View Details
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">5</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00127</td>
                    <td class="px-4 py-4 text-sm">Michael Brown</td>
                    <td class="px-4 py-4 text-sm">Thyroid Profile</td>
                    <td class="px-4 py-4 text-sm">Endocrinology</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Approved</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Wilson</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View Report
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">6</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00128</td>
                    <td class="px-4 py-4 text-sm">Emily Davis</td>
                    <td class="px-4 py-4 text-sm">Ultrasound Abdomen</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm">2023-12-14</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending Review</span>
                    </td>
                    <td class="px-4 py-4 text-sm">-</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            Review
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">7</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00129</td>
                    <td class="px-4 py-4 text-sm">David Miller</td>
                    <td class="px-4 py-4 text-sm">CT Scan Head</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Approved</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Miller</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View Report
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">8</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00130</td>
                    <td class="px-4 py-4 text-sm">Jennifer Lopez</td>
                    <td class="px-4 py-4 text-sm">Mammography</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm">2023-12-13</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Rejected</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Garcia</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View Details
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">9</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00131</td>
                    <td class="px-4 py-4 text-sm">Christopher Lee</td>
                    <td class="px-4 py-4 text-sm">MRI Brain</td>
                    <td class="px-4 py-4 text-sm">Radiology</td>
                    <td class="px-4 py-4 text-sm">2023-12-11</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Approved</span>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Patel</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            View Report
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">10</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">BKG-00132</td>
                    <td class="px-4 py-4 text-sm">Amanda Taylor</td>
                    <td class="px-4 py-4 text-sm">Pap Smear</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                    <td class="px-4 py-4 text-sm">2023-12-11</td>
                    <td class="px-4 py-4 text-sm">2023-12-12</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending Review</span>
                    </td>
                    <td class="px-4 py-4 text-sm">-</td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            Review
                        </button>
                    </td>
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
        const department = document.querySelectorAll('select')[0].value;
        const bookingId = document.querySelector('input[placeholder="Enter booking ID"]').value;
        
        // In a real application, you would filter the table based on these criteria
        console.log('Search criteria:', { fromDate, toDate, department, bookingId });
        alert('Search functionality would filter results based on your criteria');
    });
    
    resetBtn.addEventListener('click', function() {
        // Reset date inputs
        const dateInputs = document.querySelectorAll('input[type="date"]');
        if (dateInputs.length >= 2) {
            dateInputs[0].value = formatDate(sevenDaysAgo);
            dateInputs[1].value = formatDate(today);
        }
        
        // Reset other inputs
        document.querySelector('input[placeholder="Enter booking ID"]').value = '';
        
        // Reset selects
        document.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        
        alert('Filters have been reset');
    });
    
    // Action button functionality
    const actionButtons = document.querySelectorAll('button.text-blue-600');
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.closest('tr').cells[1].textContent;
            const patientName = this.closest('tr').cells[2].textContent;
            const testName = this.closest('tr').cells[3].textContent;
            const action = this.textContent.trim();
            
            alert(`${action} for:\nBooking ID: ${bookingId}\nPatient: ${patientName}\nTest: ${testName}`);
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

/* Status badge styling */
.bg-green-100 { background-color: #dcfce7; }
.text-green-800 { color: #166534; }
.bg-yellow-100 { background-color: #fef9c3; }
.text-yellow-800 { color: #854d0e; }
.bg-red-100 { background-color: #fee2e2; }
.text-red-800 { color: #991b1b; }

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
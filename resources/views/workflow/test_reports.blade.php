@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test Report</h2>
    
    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Row 1 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter patient name">
            </div>
            
            <!-- Row 2 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter contact number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">MR/Ref No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter MR/Ref number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter panel name">
            </div>
            
            <!-- Row 3 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Departments</option>
                    <option value="pathology">Pathology</option>
                    <option value="radiology">Radiology</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter booking ID">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Tests</option>
                    <option value="cbc">Complete Blood Count</option>
                    <option value="lft">Liver Function Test</option>
                    <option value="kft">Kidney Function Test</option>
                    <option value="urine">Urine C/S</option>
                </select>
            </div>
            
            <!-- Row 4 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Branches</option>
                    <option value="main">Main Branch</option>
                    <option value="north">North Branch</option>
                    <option value="south">South Branch</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panel Lab No</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter panel lab no">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient ID</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter patient ID">
            </div>
            
            <!-- Row 5 -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Referred Dr</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter referred doctor">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Coordinator</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Enter coordinator">
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-4">
            <button class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">Reset</button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Test Report Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        <input type="checkbox" class="rounded border-gray-300">
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Report Date/Time</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Branch Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">MR/Ref No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Lab No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Referred Dr</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Panel Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Published</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Preview</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Preview with Header Footer</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Generated By</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">More</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Print</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data row -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm text-center">
                        <input type="checkbox" class="rounded border-gray-300">
                    </td>
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm">28-08-25 07:30 PM</td>
                    <td class="px-4 py-4 text-sm">Main Branch</td>
                    <td class="px-4 py-4 text-sm font-medium text-blue-600">15340</td>
                    <td class="px-4 py-4 text-sm">MR-12345</td>
                    <td class="px-4 py-4 text-sm">NATIONAL 1306</td>
                    <td class="px-4 py-4 text-sm">PID-001</td>
                    <td class="px-4 py-4 text-sm font-medium">Mr. Abdullah</td>
                    <td class="px-4 py-4 text-sm">SELF</td>
                    <td class="px-4 py-4 text-sm">USMAN</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                    <td class="px-4 py-4 text-sm">URINE C/S</td>
                    <td class="px-4 py-4 text-sm">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Yes</span>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            Preview
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 text-xs">
                            Preview HF
                        </button>
                    </td>
                    <td class="px-4 py-4 text-sm">Dr. Smith</td>
                    <td class="px-4 py-4 text-sm">
                        <div class="relative">
                            <button class="text-gray-600 hover:text-gray-900 more-btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                </svg>
                            </button>
                            <div class="absolute right-0 mt-1 w-32 bg-white rounded-md shadow-lg py-1 hidden more-menu">
                                <button class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left edit-btn">Edit</button>
                                <button class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">Delete</button>
                                <button class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">WhatsApp</button>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-green-600 hover:text-green-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m4 4h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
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
            Showing 1 to 1 of 10 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-2 border rounded-md bg-blue-600 text-white">1</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">2</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">3</button>
            <button class="px-3 py-2 border rounded-md hover:bg-gray-100">→</button>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Edit Test Report</h3>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Patient Details Container -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="text-lg font-medium text-gray-800 mb-4">Patient Detail</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Patient Name:</span>
                            <span class="text-sm">Mr. Abdullah</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Booking ID:</span>
                            <span class="text-sm">15340</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Panel Lab No:</span>
                            <span class="text-sm">NATIONAL 1306</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">R.Book No:</span>
                            <span class="text-sm">--------------</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Company:</span>
                            <span class="text-sm">USMAN</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">MR.NO:</span>
                            <span class="text-sm">--------------</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Date Time:</span>
                            <span class="text-sm">28-08-25 on 07:30 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Patient Age:</span>
                            <span class="text-sm">20 Year(s)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Gender:</span>
                            <span class="text-sm">Male</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Referred DR:</span>
                            <span class="text-sm">SELF</span>
                        </div>
                    </div>
                </div>

                <!-- Result Details Container -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="text-lg font-medium text-gray-800 mb-4">Result Detail (URINE C/S)</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase">Test Name</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase">Result</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-3 py-2 text-sm">Color</td>
                                    <td class="px-3 py-2">
                                        <input type="text" class="w-full px-2 py-1 border rounded-md" value="Yellow">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 text-sm">Appearance</td>
                                    <td class="px-3 py-2">
                                        <input type="text" class="w-full px-2 py-1 border rounded-md" value="Clear">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 text-sm">Specific Gravity</td>
                                    <td class="px-3 py-2">
                                        <input type="text" class="w-full px-2 py-1 border rounded-md" value="1.010">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 text-sm">pH</td>
                                    <td class="px-3 py-2">
                                        <input type="text" class="w-full px-2 py-1 border rounded-md" value="6.5">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 text-sm">Protein</td>
                                    <td class="px-3 py-2">
                                        <input type="text" class="w-full px-2 py-1 border rounded-md" value="Negative">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 text-sm">Glucose</td>
                                    <td class="px-3 py-2">
                                        <input type="text" class="w-full px-2 py-1 border rounded-md" value="Negative">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 text-sm">Ketones</td>
                                    <td class="px-3 py-2">
                                        <input type="text" class="w-full px-2 py-1 border rounded-md" value="Negative">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Remarks Section -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Enter Remarks</label>
                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md" rows="3" placeholder="Enter any remarks"></textarea>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50" onclick="closeModal()">Close</button>
                <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Submit</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default dates
    const today = new Date();
    const sevenDaysAgo = new Date();
    sevenDaysAgo.setDate(today.getDate() - 7);
    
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

    // More menu functionality
    const moreButtons = document.querySelectorAll('.more-btn');
    moreButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = this.nextElementSibling;
            document.querySelectorAll('.more-menu').forEach(m => {
                if (m !== menu) m.classList.add('hidden');
            });
            menu.classList.toggle('hidden');
        });
    });

    // Close menus when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.more-menu').forEach(menu => {
            menu.classList.add('hidden');
        });
    });

    // Edit button functionality
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('editModal').classList.remove('hidden');
        });
    });

    // Close modal
    window.closeModal = function() {
        document.getElementById('editModal').classList.add('hidden');
    };

    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Select all checkbox
    const selectAll = document.querySelector('thead input[type="checkbox"]');
    const rowCheckboxes = document.querySelectorAll('tbody input[type="checkbox"]');
    
    selectAll.addEventListener('change', function() {
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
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

.more-menu {
    z-index: 10;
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

/* Modal scrollbar */
.max-h-\[90vh\] {
    max-height: 90vh;
}
</style>
@stop
@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Package Registration</h2>
    
    <form class="space-y-6">
        <!-- Package Name Input -->
        <div>
            <label for="packageName" class="block text-sm font-medium text-gray-700 mb-1">Package Name</label>
            <input type="text" id="packageName" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                placeholder="Enter package name">
        </div>
        
        <!-- Elegant Divider -->
        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-white px-4 text-gray-500 text-sm">Add Test Packages</span>
            </div>
        </div>

        <!-- Test Selection Section -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 mb-8">
            <label for="testSelect" class="block text-sm font-semibold text-gray-700 mb-2">
                Select Test Name
            </label>
            <div class="flex flex-col sm:flex-row items-center gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <select id="testSelect" class="w-full bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all duration-200 appearance-none cursor-pointer">
                            <option value="" disabled selected>Select a test</option>
                            <option value="blood_test" data-charges="25.00" data-id="1">Blood Test</option>
                            <option value="urine_test" data-charges="15.50" data-id="2">Urine Analysis</option>
                            <option value="xray" data-charges="45.75" data-id="3">X-Ray Scan</option>
                            <option value="mri" data-charges="250.00" data-id="4">MRI Scan</option>
                            <option value="ct_scan" data-charges="195.25" data-id="5">CT Scan</option>
                            <option value="ecg" data-charges="35.00" data-id="6">ECG</option>
                            <option value="ultrasound" data-charges="85.50" data-id="7">Ultrasound</option>
                            <option value="cholesterol" data-charges="28.75" data-id="8">Cholesterol Test</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="flex-shrink-0">
                    <button id="addTestBtn" type="button" class="group bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl hover:from-green-600 hover:to-emerald-700 transform hover:scale-105 transition-all duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Test
                    </button>
                </div>
            </div>
        </div>

        <!-- Tests Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Selected Tests
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table id="testTable" class="w-full">
                    <thead>
                        <tr class="bg-blue-600 text-white">
                            <th class="px-6 py-4 text-left font-semibold">Test Name</th>
                            <th class="px-6 py-4 text-left font-semibold">Charges</th>
                            <th class="px-6 py-4 text-center font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Empty state -->
                        <tr id="emptyState">
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-3">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-600">No tests added yet</p>
                                        <p class="text-sm text-gray-400">Add your first test using the form above</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot id="tableFooter" class="hidden">
                        <tr class="bg-gray-50 font-semibold text-gray-800">
                            <td class="px-6 py-4">No Of Tests: <span id="totalTests">0</span></td>
                            <td class="px-6 py-4">Total Amount: <span id="totalAmount">0.00</span></td>
                            <td class="px-6 py-4 text-center"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Laboratory Dropdown with Search -->
        <div class="mt-8">
            <label for="laboratoryDropdown" class="block text-sm font-medium text-gray-700 mb-2">Laboratory Name</label>
            <div class="relative">
                <div class="flex items-center border border-gray-300 rounded-md overflow-hidden focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                    <input type="text" id="labSearch" placeholder="Search laboratory..." class="flex-1 px-4 py-2 outline-none">
                    <div class="h-6 border-l border-gray-300"></div>
                    <button type="button" id="dropdownToggle" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 transition-colors">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="labDropdown" class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg hidden max-h-60 overflow-y-auto">
                    <div class="py-1">
                        <div class="px-4 py-2 text-sm text-gray-500">Select a laboratory</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="main_lab">Main Laboratory</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="microbiology">Microbiology Lab</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="hematology">Hematology Lab</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="biochemistry">Biochemistry Lab</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="pathology">Pathology Lab</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="radiology">Radiology Department</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="cardiac">Cardiac Lab</div>
                        <div class="lab-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="molecular">Molecular Diagnostics</div>
                    </div>
                </div>
                <input type="hidden" id="selectedLab" name="selectedLab">
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-6">
            <button type="submit" 
                class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Register Package
            </button>
        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
    let testCounter = 0;
    let totalAmount = 0;
    let selectedTests = [];
    
    // Add test functionality
    document.getElementById('addTestBtn').addEventListener('click', function() {
        const select = document.getElementById('testSelect');
        const selectedOption = select.options[select.selectedIndex];
        
        if (!selectedOption.value) return;
        
        const testId = selectedOption.value;
        const testName = selectedOption.text;
        const testCharges = parseFloat(selectedOption.getAttribute('data-charges'));
        const testdataid = selectedOption.getAttribute('data-id');
        
        // Check if test already added
        if (selectedTests.includes(testId)) {
            alert('This test has already been added to the package.');
            return;
        }
        
        const tableBody = document.getElementById('tableBody');
        const emptyState = document.getElementById('emptyState');
        const tableFooter = document.getElementById('tableFooter');
        
        // Hide empty state and show footer
        if (emptyState) {
            emptyState.style.display = 'none';
        }
        tableFooter.classList.remove('hidden');
        
        // Create new row
        const newRow = document.createElement('tr');
        newRow.className = 'border-b border-gray-100 hover:bg-blue-50 transition-colors duration-150';
        newRow.dataset.testId = testId;
        newRow.dataset.charges = testCharges;
        newRow.dataset.dataid = testdataid;
        
        newRow.innerHTML = `
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 font-semibold text-sm">${++testCounter}</span>
                    </div>
                    <span class="font-medium text-gray-800">${testName}</span>
                </div>
            </td>
            <td class="px-6 py-4 text-gray-700">
                <input type="number" value="${testCharges.toFixed(2)}" step="0.01" min="0" 
                    class="charge-input w-full px-2 py-1 border border-gray-300 rounded-md" 
                    data-testid="${testId}" 
                    onkeyup="updateCharge(this)" 
                    onchange="updateCharge(this)">
            </td>
            <td class="px-6 py-4 text-center">
                <button type="button" onclick="removeTest(this)" class="group bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 transform hover:scale-105 flex items-center gap-2 mx-auto">
                    <svg class="w-4 h-4 group-hover:rotate-12 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Remove
                </button>
            </td>
        `;
        
        tableBody.appendChild(newRow);
        
        // Add to selected tests and update total
        selectedTests.push(testId);
        totalAmount += testCharges;
        updateTotals();
        
        // Add success animation
        newRow.style.opacity = '0';
        newRow.style.transform = 'translateY(20px)';
        setTimeout(() => {
            newRow.style.transition = 'all 0.3s ease';
            newRow.style.opacity = '1';
            newRow.style.transform = 'translateY(0)';
        }, 10);
        
        // Reset select
        select.selectedIndex = 0;
    });
    
    // Update charge when input changes
    function updateCharge(input) {
        const testId = input.getAttribute('data-testid');
        const newCharge = parseFloat(input.value) || 0;
        
        // Find the row and update its data attribute
        const row = input.closest('tr');
        const oldCharge = parseFloat(row.dataset.charges);
        row.dataset.charges = newCharge;
        
        // Update total amount
        totalAmount = totalAmount - oldCharge + newCharge;
        updateTotals();
    }
    
    // Remove test functionality
    function removeTest(button) {
        const row = button.closest('tr');
        const testId = row.dataset.testId;
        const testCharges = parseFloat(row.dataset.charges);
        const tableBody = document.getElementById('tableBody');
        
        // Remove from selected tests and update total
        selectedTests = selectedTests.filter(id => id !== testId);
        totalAmount -= testCharges;
        updateTotals();
        
        // Add remove animation
        row.style.transition = 'all 0.3s ease';
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            row.remove();
            testCounter--;
            
            // Update numbering of remaining tests
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach((row, index) => {
                const numberCell = row.querySelector('span');
                if (numberCell && !row.id) { // Skip empty state row
                    numberCell.textContent = index + 1;
                }
            });
            
            // Show empty state if no rows left
            if (tableBody.querySelectorAll('tr:not(#emptyState)').length === 0) {
                const emptyState = document.getElementById('emptyState');
                if (emptyState) {
                    emptyState.style.display = 'table-row';
                }
                document.getElementById('tableFooter').classList.add('hidden');
            }
        }, 300);
    }
    
    // Update totals display
    function updateTotals() {
        document.getElementById('totalTests').textContent = selectedTests.length;
        document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
    }
    
    // Laboratory dropdown functionality
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownToggle = document.getElementById('dropdownToggle');
        const labDropdown = document.getElementById('labDropdown');
        const labSearch = document.getElementById('labSearch');
        const labOptions = document.querySelectorAll('.lab-option');
        const selectedLab = document.getElementById('selectedLab');
        
        // Toggle dropdown
        dropdownToggle.addEventListener('click', function() {
            labDropdown.classList.toggle('hidden');
        });
        
        // Search functionality
        labSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            labOptions.forEach(option => {
                const text = option.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
        });
        
        // Select laboratory option
        labOptions.forEach(option => {
            option.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                const text = this.textContent;
                
                labSearch.value = text;
                selectedLab.value = value;
                labDropdown.classList.add('hidden');
            });
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('#labDropdown') && 
                !event.target.closest('#dropdownToggle') &&
                !event.target.closest('#labSearch')) {
                labDropdown.classList.add('hidden');
            }
        });
    });
</script>
@stop
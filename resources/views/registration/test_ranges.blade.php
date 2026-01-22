@extends('layout.master')

@section('content')
<div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test Ranges</h2>
    
    <form class="space-y-6">
        <!-- Test Selection Section -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 mb-8">
            <label for="testSelect" class="block text-sm font-semibold text-gray-700 mb-2">
                Test Name
            </label>
            <div class="flex flex-col sm:flex-row items-center gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <select id="testSelect" class="w-full bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all duration-200 appearance-none cursor-pointer">
                            <option value="" disabled selected>Select a test</option>
                            <option value="blood_test">Blood Test</option>
                            <option value="urine_test">Urine Analysis</option>
                            <option value="xray">X-Ray Scan</option>
                            <option value="mri">MRI Scan</option>
                            <option value="ct_scan">CT Scan</option>
                            <option value="ecg">ECG</option>
                            <option value="ultrasound">Ultrasound</option>
                            <option value="cholesterol">Cholesterol Test</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="flex-shrink-0">
                    <button id="addRangeBtn" type="button" class="group bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl hover:from-green-600 hover:to-emerald-700 transform hover:scale-105 transition-all duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Range
                    </button>
                </div>
            </div>
        </div>

        <!-- Range Form Section (Initially Hidden) -->
        <div id="rangeFormSection" class="hidden bg-white rounded-xl shadow-lg p-6 border border-gray-200">
            <h3 id="formHeading" class="text-xl font-bold text-gray-800 mb-6">Ranges Of <span id="selectedTestName" class="text-blue-600"></span></h3>
            
            <!-- Simple Form (Initially Visible) -->
            <div id="simpleForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="rangeToShow" class="block text-sm font-medium text-gray-700 mb-1">Range To Show on Report</label>
                        <input type="text" id="rangeToShow" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="unit" class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                        <input type="text" id="unit" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" id="moreBtn" class="bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center gap-2">
                        More
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                     
                </div>
            </div>
            
            <!-- Detailed Form (Initially Hidden) -->
            <div id="detailedForm" class="hidden space-y-4 mt-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                        <select id="gender" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="both">Both</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">From-Age</label>
                        <div class="flex gap-2">
                            <input type="number" id="fromAgeValue" min="0" class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Age">
                            <select id="fromAgeUnit" class="w-28 px-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="days">Days</option>
                                <option value="weeks">Weeks</option>
                                <option value="months">Months</option>
                                <option value="years" selected>Years</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">To-Age</label>
                        <div class="flex gap-2">
                            <input type="number" id="toAgeValue" min="0" class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Age">
                            <select id="toAgeUnit" class="w-28 px-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="days">Days</option>
                                <option value="weeks">Weeks</option>
                                <option value="months">Months</option>
                                <option value="years" selected>Years</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label for="minValue" class="block text-sm font-medium text-gray-700 mb-1">Min Value</label>
                        <input type="number" id="minValue" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="maxValue" class="block text-sm font-medium text-gray-700 mb-1">Max Value</label>
                        <input type="number" id="maxValue" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="fromRange" class="block text-sm font-medium text-gray-700 mb-1">From Range</label>
                        <input type="number" id="fromRange" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="toRange" class="block text-sm font-medium text-gray-700 mb-1">To Range</label>
                        <input type="number" id="toRange" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="rangeOperator" class="block text-sm font-medium text-gray-700 mb-1">Range Operator</label>
                        <select id="rangeOperator" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="equals">Equals</option>
                            <option value="greater">Greater Than</option>
                            <option value="less">Less Than</option>
                            <option value="between">Between</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="detailedRangeToShow" class="block text-sm font-medium text-gray-700 mb-1">Range To Show on Report</label>
                        <input type="text" id="detailedRangeToShow" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="detailedUnit" class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                        <input type="text" id="detailedUnit" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="result" class="block text-sm font-medium text-gray-700 mb-1">Result</label>
                        <input type="text" id="result" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="patientStatus" class="block text-sm font-medium text-gray-700 mb-1">Patient Status</label>
                        <select id="patientStatus" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="normal">Normal</option>
                            <option value="abnormal">Abnormal</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end gap-4 pt-4">
                    <button type="button" id="lessBtn" class="bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center gap-2">
                        Less
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class='w-full flex justify-end gap-3 pt-5'>
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                    Submit
                </button>
                <button type="reset" class="bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-200 font-medium">
                    Reset
                </button>
            </div>
        </div>
       

        <!-- Data Table Section -->
        <div class="mt-8 bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin-roun d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Test Ranges Data
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-blue-600 text-white">
                            <th class="px-4 py-3 text-left font-semibold text-sm">S.No</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Gender</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">From-Age</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">To-Age</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Min Value</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Max Value</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">From Range</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">To Range</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Range Operator</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Range To Show</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Unit</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Result</th>
                            <th class="px-4 py-3 text-left font-semibold text-sm">Patient Status</th>
                            <th class="px-4 py-3 text-center font-semibold text-sm">Edit</th>
                            <th class="px-4 py-3 text-center font-semibold text-sm">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Sample data row (to be replaced with dynamic data from DB) -->
                        <tr class="border-b border-gray-100 hover:bg-blue-50">
                            <td class="px-4 py-3 text-sm">1</td>
                            <td class="px-4 py-3 text-sm">Male</td>
                            <td class="px-4 py-3 text-sm">18 Years</td>
                            <td class="px-4 py-3 text-sm">60 Years</td>
                            <td class="px-4 py-3 text-sm">3.5</td>
                            <td class="px-4 py-3 text-sm">5.5</td>
                            <td class="px-4 py-3 text-sm">-</td>
                            <td class="px-4 py-3 text-sm">-</td>
                            <td class="px-4 py-3 text-sm">Between</td>
                            <td class="px-4 py-3 text-sm">3.5-5.5</td>
                            <td class="px-4 py-3 text-sm">mmol/L</td>
                            <td class="px-4 py-3 text-sm">Normal</td>
                            <td class="px-4 py-3 text-sm">Normal</td>
                            <td class="px-4 py-3 text-center">
                                <button class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button class="text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Empty state for when no data exists -->
                        <tr id="noDataRow" class="hidden">
                            <td colspan="15" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-3">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-600">No test ranges added yet</p>
                                        <p class="text-sm text-gray-400">Add your first test range using the form above</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addRangeBtn = document.getElementById('addRangeBtn');
        const testSelect = document.getElementById('testSelect');
        const rangeFormSection = document.getElementById('rangeFormSection');
        const selectedTestName = document.getElementById('selectedTestName');
        const simpleForm = document.getElementById('simpleForm');
        const detailedForm = document.getElementById('detailedForm');
        const moreBtn = document.getElementById('moreBtn');
        const lessBtn = document.getElementById('lessBtn');
        const formHeading = document.getElementById('formHeading');
        
        // Show form when Add Range button is clicked
        addRangeBtn.addEventListener('click', function() {
            if (!testSelect.value) {
                alert('Please select a test first');
                return;
            }
            
            const selectedOption = testSelect.options[testSelect.selectedIndex];
            selectedTestName.textContent = selectedOption.text;
            
            rangeFormSection.classList.remove('hidden');
            
            // Scroll to form
            rangeFormSection.scrollIntoView({ behavior: 'smooth' });
        });
        
        // Toggle between simple and detailed form
        moreBtn.addEventListener('click', function() {
            simpleForm.classList.add('hidden');
            detailedForm.classList.remove('hidden');
        });
        
        lessBtn.addEventListener('click', function() {
            detailedForm.classList.add('hidden');
            simpleForm.classList.remove('hidden');
        });
        
        // Copy values from simple form to detailed form when expanding
        moreBtn.addEventListener('click', function() {
            document.getElementById('detailedRangeToShow').value = document.getElementById('rangeToShow').value;
            document.getElementById('detailedUnit').value = document.getElementById('unit').value;
        });
        
        // Copy values from detailed form to simple form when collapsing
        lessBtn.addEventListener('click', function() {
            document.getElementById('rangeToShow').value = document.getElementById('detailedRangeToShow').value;
            document.getElementById('unit').value = document.getElementById('detailedUnit').value;
        });
    });
</script>
@stop
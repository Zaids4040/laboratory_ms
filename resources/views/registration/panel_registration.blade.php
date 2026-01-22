@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Panel/Company Registration</h2>
    
    <form class="space-y-6">
        <!-- Basic Information Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Basic Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="panelName" class="block text-sm font-medium text-gray-700 mb-1">Panel/Company Name</label>
                    <input type="text" id="panelName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter panel/company name">
                </div>
                
                <div>
                    <label for="coordinatorName" class="block text-sm font-medium text-gray-700 mb-1">Coordinator Name</label>
                    <input type="text" id="coordinatorName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter coordinator name">
                </div>
                
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select id="category" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="" disabled selected>Select category</option>
                        <option value="corporate">Corporate</option>
                        <option value="insurance">Insurance</option>
                        <option value="government">Government</option>
                        <option value="ngo">NGO</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div>
                    <label for="paymentMode" class="block text-sm font-medium text-gray-700 mb-1">Payment Mode</label>
                    <select id="paymentMode" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="" disabled selected>Select payment mode</option>
                        <option value="cash">Cash</option>
                        <option value="credit">Credit</option>
                        <option value="prepaid">Prepaid</option>
                        <option value="postpaid">Postpaid</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea id="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter full address"></textarea>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="contactNo" class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                    <input type="text" id="contactNo" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter contact number">
                </div>
                
                <div>
                    <label for="rateProfile" class="block text-sm font-medium text-gray-700 mb-1">Rate Profile</label>
                    <select id="rateProfile" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="" disabled selected>Select rate profile</option>
                        <option value="standard">Standard Rates</option>
                        <option value="premium">Premium Rates</option>
                        <option value="corporate">Corporate Rates</option>
                        <option value="custom">Custom Rates</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Discount Settings Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Discount Settings</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center">
                    <div class="flex items-center">
                        <label for="discountAllowed" class="flex items-center cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" id="discountAllowed" class="sr-only">
                                <div class="w-10 h-4 bg-gray-400 rounded-full shadow-inner"></div>
                                <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                            </div>
                            <div class="ml-3 text-sm font-medium text-gray-700">Discount Allowed</div>
                        </label>
                    </div>
                </div>
                
                <div id="discountPercentageContainer" class="hidden">
                    <label for="discountPercentage" class="block text-sm font-medium text-gray-700 mb-1">Discount Percentage</label>
                    <div class="flex items-center">
                        <input type="number" id="discountPercentage" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter percentage">
                        <span class="ml-2 text-gray-500">%</span>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center">
                <label for="isDiscountCardPanel" class="flex items-center cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" id="isDiscountCardPanel" class="sr-only">
                        <div class="w-10 h-4 bg-gray-400 rounded-full shadow-inner"></div>
                        <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                    </div>
                    <div class="ml-3 text-sm font-medium text-gray-700">Is Discount Card Panel</div>
                </label>
            </div>
        </div>
        
        <!-- Notification Settings Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Notification Settings</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center">
                    <label for="reportsOnline" class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" id="reportsOnline" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full shadow-inner"></div>
                            <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition transform translate-x-6"></div>
                        </div>
                        <div class="ml-3 text-sm font-medium text-gray-700">Reports Online</div>
                    </label>
                </div>
                
                <div class="flex items-center">
                    <label for="sendSmsOnBooking" class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" id="sendSmsOnBooking" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full shadow-inner"></div>
                            <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition transform translate-x-6"></div>
                        </div>
                        <div class="ml-3 text-sm font-medium text-gray-700">Send SMS on Booking</div>
                    </label>
                </div>
                
                <div class="flex items-center">
                    <label for="sendSmsOnReport" class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" id="sendSmsOnReport" class="sr-only" checked>
                            <div class="w-10 h-4 bg-blue-600 rounded-full shadow-inner"></div>
                            <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition transform translate-x-6"></div>
                        </div>
                        <div class="ml-3 text-sm font-medium text-gray-700">Send SMS on Report</div>
                    </label>
                </div>
                
                <div class="flex items-center">
                    <label for="showOnlineReportCredentials" class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" id="showOnlineReportCredentials" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full shadow-inner"></div>
                            <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                        </div>
                        <div class="ml-3 text-sm font-medium text-gray-700">Show Online Report Credentials on Slip</div>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Rate Display Settings Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Rate Display Settings</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center">
                    <label for="dontShowRatesAtBooking" class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" id="dontShowRatesAtBooking" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full shadow-inner"></div>
                            <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                        </div>
                        <div class="ml-3 text-sm font-medium text-gray-700">Don't Show Rates at the time of Booking</div>
                    </label>
                </div>
                
                <div class="flex items-center">
                    <label for="dontShowRatesOnPatientSlip" class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" id="dontShowRatesOnPatientSlip" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full shadow-inner"></div>
                            <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                        </div>
                        <div class="ml-3 text-sm font-medium text-gray-700">Don't Show Rates on Patient Slip</div>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Panel Logo Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Panel Logo</h3>
            
            <div class="flex items-center space-x-4">
                <div class="flex items-center justify-center w-32 h-32 border-2 border-dashed border-gray-300 rounded-md bg-gray-50">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="mt-1 text-sm text-gray-600">
                            <label for="panelLogo" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                <span>Upload logo</span>
                                <input id="panelLogo" name="panelLogo" type="file" class="sr-only">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                    </div>
                </div>
                
                <div class="text-sm text-gray-500">
                    <p>Recommended size: 200x200 pixels</p>
                    <p>Max file size: 2MB</p>
                </div>
            </div>
        </div>
        
        <!-- Branch Selection Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Branch Selection</h3>
            
            <div class="flex flex-col sm:flex-row items-start gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <select id="branchSelect" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="" disabled selected>Select branch</option>
                            <option value="main">Main Branch</option>
                            <option value="north">North Branch</option>
                            <option value="south">South Branch</option>
                            <option value="east">East Branch</option>
                            <option value="west">West Branch</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="flex-shrink-0">
                    <button type="button" id="addBranchBtn" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Branch
                    </button>
                </div>
            </div>
            
            <!-- Selected Branches Tabs -->
            <div id="branchesContainer" class="mt-4 hidden">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Selected Branches</h4>
                    <div id="selectedBranches" class="flex flex-wrap gap-2">
                        <!-- Branches will be added here dynamically -->
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Register Button -->
        <div class="flex justify-end pt-6">
            <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Register Panel
            </button>
        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle switch functionality
        const toggleSwitches = document.querySelectorAll('input[type="checkbox"]');
        
        toggleSwitches.forEach(switchEl => {
            switchEl.addEventListener('change', function() {
                const dot = this.parentElement.querySelector('.dot');
                if (this.checked) {
                    this.parentElement.classList.add('bg-blue-600');
                    this.parentElement.classList.remove('bg-gray-400');
                    dot.classList.add('transform');
                    dot.classList.add('translate-x-6');
                } else {
                    this.parentElement.classList.remove('bg-blue-600');
                    this.parentElement.classList.add('bg-gray-400');
                    dot.classList.remove('transform');
                    dot.classList.remove('translate-x-6');
                }
                
                // Show/hide discount percentage field
                if (this.id === 'discountAllowed') {
                    const discountPercentageContainer = document.getElementById('discountPercentageContainer');
                    if (this.checked) {
                        discountPercentageContainer.classList.remove('hidden');
                    } else {
                        discountPercentageContainer.classList.add('hidden');
                    }
                }
            });
            
            // Initialize toggle states
            if (switchEl.checked) {
                const dot = switchEl.parentElement.querySelector('.dot');
                switchEl.parentElement.classList.add('bg-blue-600');
                switchEl.parentElement.classList.remove('bg-gray-400');
                dot.classList.add('transform');
                dot.classList.add('translate-x-6');
            }
        });
        
        // Branch selection functionality
        const addBranchBtn = document.getElementById('addBranchBtn');
        const branchSelect = document.getElementById('branchSelect');
        const branchesContainer = document.getElementById('branchesContainer');
        const selectedBranches = document.getElementById('selectedBranches');
        const addedBranches = new Set();
        
        addBranchBtn.addEventListener('click', function() {
            if (!branchSelect.value) {
                alert('Please select a branch first');
                return;
            }
            
            const selectedOption = branchSelect.options[branchSelect.selectedIndex];
            const branchId = selectedOption.value;
            const branchName = selectedOption.text;
            
            // Check if branch already added
            if (addedBranches.has(branchId)) {
                alert('This branch has already been added');
                return;
            }
            
            // Add to set
            addedBranches.add(branchId);
            
            // Create branch badge
            const branchBadge = document.createElement('div');
            branchBadge.className = 'flex items-center bg-blue-100 text-blue-800 rounded-full px-3 py-1 text-sm font-medium';
            branchBadge.innerHTML = `
                ${branchName}
                <button type="button" class="ml-1 text-blue-600 hover:text-blue-800" data-branch-id="${branchId}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            `;
            
            // Add remove functionality
            const removeBtn = branchBadge.querySelector('button');
            removeBtn.addEventListener('click', function() {
                const branchId = this.getAttribute('data-branch-id');
                addedBranches.delete(branchId);
                branchBadge.remove();
                
                // Hide container if no branches left
                if (addedBranches.size === 0) {
                    branchesContainer.classList.add('hidden');
                }
            });
            
            // Add to container
            selectedBranches.appendChild(branchBadge);
            
            // Show container
            branchesContainer.classList.remove('hidden');
            
            // Reset select
            branchSelect.selectedIndex = 0;
        });
        
        // File upload preview (simplified)
        const panelLogo = document.getElementById('panelLogo');
        panelLogo.addEventListener('change', function(e) {
            // In a real application, you would handle file upload and preview here
            console.log('File selected:', e.target.files[0]);
        });
    });
</script>
@stop

@section('styles')
<style>
    /* Toggle switch styling */
    .relative input:checked ~ .dot {
        transform: translateX(100%);
    }
    
    /* Branch badge styling */
    .bg-blue-100 {
        background-color: #dbeafe;
    }
    
    /* File upload area styling */
    .border-dashed {
        border-style: dashed;
    }
</style>
@stop
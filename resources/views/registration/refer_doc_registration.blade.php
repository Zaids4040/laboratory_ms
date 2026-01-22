@extends('layout.master')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Referred Doctor Registration</h2>
    
    <form class="space-y-6">
        <!-- Category and Branch Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                <select id="category" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="" disabled selected>Select category</option>
                    <option value="general">General Physician</option>
                    <option value="specialist">Specialist</option>
                    <option value="surgeon">Surgeon</option>
                    <option value="dentist">Dentist</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div>
                <label for="branchName" class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <select id="branchName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="" disabled selected>Select branch</option>
                    <option value="main">Main Branch</option>
                    <option value="north">North Branch</option>
                    <option value="south">South Branch</option>
                    <option value="east">East Branch</option>
                    <option value="west">West Branch</option>
                </select>
            </div>
        </div>
        
        <!-- Doctor Information Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Doctor Information</h3>
            
            <div>
                <label for="doctorName" class="block text-sm font-medium text-gray-700 mb-1">Doctor Name <span class="text-red-500">*</span></label>
                <input type="text" id="doctorName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter doctor's full name" required>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="contactNo" class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                    <input type="text" id="contactNo" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter contact number">
                </div>
                
                <div>
                    <label for="specialty" class="block text-sm font-medium text-gray-700 mb-1">Specialty</label>
                    <input type="text" id="specialty" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter specialty">
                </div>
            </div>
            
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input type="text" id="location" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter clinic/hospital location">
            </div>
        </div>
        
        <!-- Share Settings Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Share Settings</h3>
            
            <div class="flex items-center">
                <label for="giveShare" class="flex items-center cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" id="giveShare" class="sr-only">
                        <div class="w-10 h-4 bg-gray-400 rounded-full shadow-inner"></div>
                        <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                    </div>
                    <div class="ml-3 text-sm font-medium text-gray-700">Give Share To Dr</div>
                </label>
            </div>
            
            <div id="sharePercentageSection" class="hidden grid grid-cols-2 md:grid-cols-3 gap-4">
                <div>
                    <label for="routinePercent" class="block text-sm font-medium text-gray-700 mb-1">Routine %</label>
                    <input type="number" id="routinePercent" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                </div>
                
                <div>
                    <label for="specialPercent" class="block text-sm font-medium text-gray-700 mb-1">Special %</label>
                    <input type="number" id="specialPercent" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                </div>
                
                <div>
                    <label for="xrayPercent" class="block text-sm font-medium text-gray-700 mb-1">X-Ray %</label>
                    <input type="number" id="xrayPercent" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                </div>
                
                <div>
                    <label for="ultrasoundPercent" class="block text-sm font-medium text-gray-700 mb-1">Ultrasound %</label>
                    <input type="number" id="ultrasoundPercent" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                </div>
                
                <div>
                    <label for="ecgPercent" class="block text-sm font-medium text-gray-700 mb-1">ECG %</label>
                    <input type="number" id="ecgPercent" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                </div>
                
                <div>
                    <label for="opgPercent" class="block text-sm font-medium text-gray-700 mb-1">OPG %</label>
                    <input type="number" id="opgPercent" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                </div>
            </div>
        </div>
        
        <!-- Discount Settings Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Discount Settings</h3>
            
            <div class="flex items-center">
                <label for="giveDiscount" class="flex items-center cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" id="giveDiscount" class="sr-only">
                        <div class="w-10 h-4 bg-gray-400 rounded-full shadow-inner"></div>
                        <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition"></div>
                    </div>
                    <div class="ml-3 text-sm font-medium text-gray-700">Give Discount To Patient</div>
                </label>
            </div>
            
            <div id="discountPercentageSection" class="hidden">
                <label for="patientDiscountPercent" class="block text-sm font-medium text-gray-700 mb-1">Patient Discount %</label>
                <input type="number" id="patientDiscountPercent" min="0" max="100" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
            </div>
        </div>
        
        <!-- Notification Settings Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Notification Settings</h3>
            
            <div class="flex items-center">
                <label for="sendSms" class="flex items-center cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" id="sendSms" class="sr-only" checked>
                        <div class="w-10 h-4 bg-blue-600 rounded-full shadow-inner"></div>
                        <div class="dot absolute w-6 h-6 bg-white rounded-full shadow -left-1 -top-1 transition transform translate-x-6"></div>
                    </div>
                    <div class="ml-3 text-sm font-medium text-gray-700">Send SMS on their patient's booking</div>
                </label>
            </div>
        </div>
        
        <!-- Register Button -->
        <div class="flex justify-end pt-6">
            <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Register Doctor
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
                
                // Show/hide share percentage fields
                if (this.id === 'giveShare') {
                    const sharePercentageSection = document.getElementById('sharePercentageSection');
                    if (this.checked) {
                        sharePercentageSection.classList.remove('hidden');
                    } else {
                        sharePercentageSection.classList.add('hidden');
                    }
                }
                
                // Show/hide discount percentage field
                if (this.id === 'giveDiscount') {
                    const discountPercentageSection = document.getElementById('discountPercentageSection');
                    if (this.checked) {
                        discountPercentageSection.classList.remove('hidden');
                    } else {
                        discountPercentageSection.classList.add('hidden');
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
                
                // Show sections for pre-checked toggles
                if (switchEl.id === 'giveShare') {
                    document.getElementById('sharePercentageSection').classList.remove('hidden');
                }
                if (switchEl.id === 'giveDiscount') {
                    document.getElementById('discountPercentageSection').classList.remove('hidden');
                }
            }
        });
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const category = document.getElementById('category').value;
            const doctorName = document.getElementById('doctorName').value;
            
            if (!category) {
                alert('Please select a category');
                return;
            }
            
            if (!doctorName) {
                alert('Please enter doctor name');
                return;
            }
            
            // In a real application, you would submit the form data to your server here
            console.log('Form submitted successfully');
            alert('Doctor registered successfully!');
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
    
    /* Required field asterisk */
    .text-red-500 {
        color: #ef4444;
    }
</style>
@stop
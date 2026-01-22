@extends('layout.master')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Laboratory Registration</h2>
    
    <form class="space-y-6">
        <!-- Laboratory Name Input -->
        <div>
            <label for="laboratoryName" class="block text-sm font-medium text-gray-700 mb-1">Laboratory Name</label>
            <input type="text" id="laboratoryName" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                placeholder="Enter laboratory name" required>
        </div>
        
        <!-- Rate Profile Dropdown with Search -->
        <div>
            <label for="rateProfileSearch" class="block text-sm font-medium text-gray-700 mb-1">Rate Profile</label>
            <div class="relative">
                <div class="flex items-center border border-gray-300 rounded-md overflow-hidden focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                    <input type="text" id="rateProfileSearch" placeholder="Search rate profiles..." class="flex-1 px-4 py-2 outline-none">
                    <div class="h-6 border-l border-gray-300"></div>
                    <button type="button" id="dropdownToggle" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 transition-colors">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="rateProfileDropdown" class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg hidden max-h-60 overflow-y-auto">
                    <div class="py-1">
                        <div class="px-4 py-2 text-sm text-gray-500">Select a rate profile</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="standard">Standard Rates</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="premium">Premium Rates</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="corporate">Corporate Rates</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="economy">Economy Rates</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="gold">Gold Package</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="silver">Silver Package</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="bronze">Bronze Package</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="custom1">Custom Profile 1</div>
                        <div class="rate-option px-4 py-2 hover:bg-blue-100 cursor-pointer" data-value="custom2">Custom Profile 2</div>
                    </div>
                </div>
                <input type="hidden" id="selectedRateProfile" name="selectedRateProfile">
            </div>
        </div>

        <!-- Register Button -->
        <div class="flex justify-end pt-4">
            <button type="submit" 
                class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Register Laboratory
            </button>
        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownToggle = document.getElementById('dropdownToggle');
        const rateProfileDropdown = document.getElementById('rateProfileDropdown');
        const rateProfileSearch = document.getElementById('rateProfileSearch');
        const rateOptions = document.querySelectorAll('.rate-option');
        const selectedRateProfile = document.getElementById('selectedRateProfile');
        
        // Toggle dropdown
        dropdownToggle.addEventListener('click', function() {
            rateProfileDropdown.classList.toggle('hidden');
            if (!rateProfileDropdown.classList.contains('hidden')) {
                rateProfileSearch.focus();
            }
        });
        
        // Search functionality
        rateProfileSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            rateOptions.forEach(option => {
                const text = option.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
        });
        
        // Select rate profile option
        rateOptions.forEach(option => {
            option.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                const text = this.textContent;
                
                rateProfileSearch.value = text;
                selectedRateProfile.value = value;
                rateProfileDropdown.classList.add('hidden');
            });
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('#rateProfileDropdown') && 
                !event.target.closest('#dropdownToggle') &&
                !event.target.closest('#rateProfileSearch')) {
                rateProfileDropdown.classList.add('hidden');
            }
        });
        
        // Form submission
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const labName = document.getElementById('laboratoryName').value;
            const rateProfile = document.getElementById('selectedRateProfile').value;
            
            if (!labName) {
                alert('Please enter a laboratory name');
                return;
            }
            
            if (!rateProfile) {
                alert('Please select a rate profile');
                return;
            }
            
            // In a real application, you would submit the form data to your server here
            console.log('Laboratory Name:', labName);
            console.log('Rate Profile:', rateProfile);
            
            alert('Laboratory registered successfully!');
            form.reset();
            rateProfileSearch.value = '';
            selectedRateProfile.value = '';
        });
    });
</script>
@stop

@section('styles')
<style>
    #rateProfileDropdown {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e0 #f7fafc;
    }
    
    #rateProfileDropdown::-webkit-scrollbar {
        width: 8px;
    }
    
    #rateProfileDropdown::-webkit-scrollbar-track {
        background: #f7fafc;
        border-radius: 0 4px 4px 0;
    }
    
    #rateProfileDropdown::-webkit-scrollbar-thumb {
        background-color: #cbd5e0;
        border-radius: 4px;
    }
    
    .rate-option {
        transition: background-color 0.2s ease;
    }
</style>
@stop
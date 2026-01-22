@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Word Sheet Category Wise</h2>
    
    <form class="space-y-6">
        <!-- Form Fields -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- From Booking ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Booking ID</label>
                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter starting booking ID">
            </div>

            <!-- To Booking ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Booking ID</label>
                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter ending booking ID">
            </div>

            <!-- Category Dropdown (Required) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">Select Category</option>
                    <option value="routine">Routine Tests</option>
                    <option value="special">Special Tests</option>
                    <option value="radiology">Radiology</option>
                    <option value="pathology">Pathology</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                    <option value="package">Test Packages</option>
                    <option value="emergency">Emergency Tests</option>
                </select>
            </div>

            <!-- Include Dropdown (Required) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Include <span class="text-red-500">*</span></label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">Select Inclusion</option>
                    <option value="all">All Tests</option>
                    <option value="completed">Completed Tests Only</option>
                    <option value="pending">Pending Tests Only</option>
                    <option value="approved">Approved Tests Only</option>
                    <option value="rejected">Rejected Tests Only</option>
                </select>
            </div>

            <!-- Branch Name Dropdown -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Branch Name</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Branches</option>
                    <option value="main">Main Branch</option>
                    <option value="north">North Branch</option>
                    <option value="south">South Branch</option>
                    <option value="east">East Branch</option>
                    <option value="west">West Branch</option>
                    <option value="central">Central Branch</option>
                </select>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-center gap-4 pt-4">
            <button type="reset" class="bg-gray-500 text-white py-2 px-6 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-200 font-medium">
                Reset
            </button>
            <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Search
            </button>
        </div>
    </form>

    <!-- Results Section (Initially Hidden) -->
    <div id="resultsSection" class="mt-8 hidden">
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Search Results</h3>
            <div class="text-center text-gray-500">
                <p>Your search results will appear here after clicking the Search button.</p>
                <p class="text-sm mt-2">This would typically display a word sheet report categorized as per your selection.</p>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const resultsSection = document.getElementById('resultsSection');
    const resetBtn = document.querySelector('button[type="reset"]');
    const searchBtn = document.querySelector('button[type="submit"]');

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const fromBookingId = document.querySelector('input[placeholder="Enter starting booking ID"]').value;
        const toBookingId = document.querySelector('input[placeholder="Enter ending booking ID"]').value;
        const category = document.querySelector('select[required]').value;
        const include = document.querySelectorAll('select[required]')[1].value;
        const branchName = document.querySelector('select:last-child').value;
        
        // Validate required fields
        if (!category || !include) {
            alert('Please fill in all required fields (marked with *)');
            return;
        }
        
        // Show results section
        resultsSection.classList.remove('hidden');
        
        // In a real application, you would fetch and display data here
        console.log('Search parameters:', {
            fromBookingId,
            toBookingId,
            category,
            include,
            branchName
        });
        
        // Simulate loading
        setTimeout(() => {
            alert('Search completed! The word sheet report would be generated based on your criteria.');
        }, 500);
    });

    // Reset functionality
    resetBtn.addEventListener('click', function() {
        // Hide results section
        resultsSection.classList.add('hidden');
        
        // Clear all fields
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.value = '';
        });
        
        const selects = document.querySelectorAll('select');
        selects.forEach(select => {
            select.selectedIndex = 0;
        });
        
        // Remove validation styling
        const elements = document.querySelectorAll('input, select');
        elements.forEach(element => {
            element.classList.remove('border-red-500', 'border-green-500');
        });
    });

    // Real-time validation
    const requiredFields = document.querySelectorAll('select[required]');
    requiredFields.forEach(field => {
        field.addEventListener('change', function() {
            if (this.value) {
                this.classList.remove('border-red-500');
                this.classList.add('border-green-500');
            } else {
                this.classList.remove('border-green-500');
                this.classList.add('border-red-500');
            }
        });
    });

    // Input validation for booking IDs
    const bookingInputs = document.querySelectorAll('input[type="text"]');
    bookingInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value) {
                this.classList.remove('border-red-500');
                this.classList.add('border-green-500');
            } else {
                this.classList.remove('border-green-500');
            }
        });
    });
});
</script>
@stop

@section('styles')
<style>
/* Smooth transitions for border colors */
input, select {
    transition: border-color 0.3s ease;
}

/* Custom styling for required fields */
select[required]:invalid {
    border-color: #e53e3e;
}

select[required]:valid {
    border-color: #38a169;
}

/* Focus styles */
input:focus, select:focus {
    outline: none;
    ring: 2px;
    ring-color: #3b82f6;
}
</style>
@stop
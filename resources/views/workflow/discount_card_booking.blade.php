@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Discount Card Booking</h2>
    
    <form class="space-y-6">
        <!-- Panel/Company Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Panel/Company Name</label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Select Panel/Company</option>
                <option value="corporate">Corporate Panel</option>
                <option value="insurance">Insurance Panel</option>
                <option value="government">Government Panel</option>
                <option value="abc">ABC Corporation</option>
                <option value="xyz">XYZ Industries</option>
                <option value="healthcare">Healthcare Solutions Ltd.</option>
                <option value="medicare">Medicare Providers</option>
            </select>
        </div>

        <!-- Patient Name with Title Dropdown -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name <span class="text-red-500">*</span></label>
            <div class="flex gap-2">
                <select class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option>Mr.</option>
                    <option>Mrs.</option>
                    <option>Miss</option>
                    <option>Dr.</option>
                    <option>Prof.</option>
                </select>
                <input type="text" class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter patient name" required>
            </div>
        </div>

        <!-- Gender -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>

        <!-- Age with Unit Dropdown -->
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

        <!-- Card Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Card No <span class="text-red-500">*</span></label>
            <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter card number" required>
        </div>

        <!-- Referred Doctor -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Referred Dr <span class="text-red-500">*</span></label>
            <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                <option value="">Select Referred Doctor</option>
                <option value="dr1">Dr. John Smith (Cardiology)</option>
                <option value="dr2">Dr. Sarah Johnson (Neurology)</option>
                <option value="dr3">Dr. Michael Brown (Orthopedics)</option>
                <option value="dr4">Dr. Emily Davis (Pediatrics)</option>
                <option value="dr5">Dr. Robert Wilson (Dermatology)</option>
                <option value="dr6">Dr. Jennifer Lee (Gynecology)</option>
                <option value="dr7">Dr. David Miller (General Medicine)</option>
            </select>
        </div>

        <!-- Remarks -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
            <textarea class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="3" placeholder="Enter any remarks"></textarea>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                Save Booking
            </button>
        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        const patientName = document.querySelector('input[placeholder="Enter patient name"]').value.trim();
        const gender = document.querySelector('select[required]').value;
        const cardNo = document.querySelector('input[placeholder="Enter card number"]').value.trim();
        const referredDr = document.querySelector('select[required]').value;
        
        let isValid = true;
        
        if (!patientName) {
            highlightError('input[placeholder="Enter patient name"]');
            isValid = false;
        }
        
        if (!gender) {
            highlightError('select[required]');
            isValid = false;
        }
        
        if (!cardNo) {
            highlightError('input[placeholder="Enter card number"]');
            isValid = false;
        }
        
        if (!referredDr) {
            highlightError('select[required]:nth-of-type(2)');
            isValid = false;
        }
        
        if (!isValid) {
            alert('Please fill in all required fields');
            return;
        }
        
        // In a real application, you would submit the form data to your server here
        console.log('Form submitted successfully');
        alert('Discount card booking saved successfully!');
        
        // Reset form
        form.reset();
    });
    
    // Function to highlight error fields
    function highlightError(selector) {
        const field = document.querySelector(selector);
        field.classList.add('border-red-500', 'animate-pulse');
        
        setTimeout(() => {
            field.classList.remove('animate-pulse');
        }, 1000);
        
        field.focus();
    }
    
    // Remove error highlighting when user starts typing
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('border-red-500');
            this.classList.add('border-green-500');
        });
    });
});
</script>
@stop

@section('styles')
<style>
.animate-pulse {
    animation: pulse 1s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

/* Smooth transitions for border colors */
input, select, textarea {
    transition: border-color 0.3s ease;
}
</style>
@stop
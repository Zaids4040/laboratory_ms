@extends('layout.master')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Add Micro Antibiotic</h2>
    
    <form class="space-y-6">
        <!-- Antibiotic Input -->
        <div>
            <label for="antibiotic" class="block text-sm font-medium text-gray-700 mb-1">Antibiotic</label>
            <input type="text" id="antibiotic" 
                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                placeholder="Enter antibiotic name" required>
        </div>

        <!-- Section No Dropdown -->
        <div>
            <label for="sectionNo" class="block text-sm font-medium text-gray-700 mb-1">Section No</label>
            <select id="sectionNo" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                <option value="" disabled selected>Select section number</option>
                <option value="1">Section 1</option>
                <option value="2">Section 2</option>
                <option value="3">Section 3</option>
                <option value="4">Section 4</option>
                <option value="5">Section 5</option>
                <option value="6">Section 6</option>
                <option value="7">Section 7</option>
                <option value="8">Section 8</option>
                <option value="9">Section 9</option>
                <option value="10">Section 10</option>
            </select>
        </div>

        <!-- Sequence No Input -->
        <div>
            <label for="sequenceNo" class="block text-sm font-medium text-gray-700 mb-1">Sequence No</label>
            <input type="number" id="sequenceNo" min="1" step="1"
                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                placeholder="Enter sequence number" required>
        </div>

        <!-- Status Dropdown -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select id="status" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                <option value="" disabled selected>Select status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
            </select>
        </div>

        <!-- Register Button -->
        <div class="flex justify-center pt-4">
            <button type="submit" 
                class="bg-blue-600 text-white py-3 px-8 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Register Antibiotic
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
            
            const antibiotic = document.getElementById('antibiotic').value.trim();
            const sectionNo = document.getElementById('sectionNo').value;
            const sequenceNo = document.getElementById('sequenceNo').value;
            const status = document.getElementById('status').value;
            
            // Validation
            let isValid = true;
            
            if (!antibiotic) {
                highlightError('antibiotic');
                isValid = false;
            }
            
            if (!sectionNo) {
                highlightError('sectionNo');
                isValid = false;
            }
            
            if (!sequenceNo || sequenceNo < 1) {
                highlightError('sequenceNo');
                isValid = false;
            }
            
            if (!status) {
                highlightError('status');
                isValid = false;
            }
            
            if (!isValid) {
                return;
            }
            
            // In a real application, you would submit the form data to your server here
            console.log('Antibiotic:', antibiotic);
            console.log('Section No:', sectionNo);
            console.log('Sequence No:', sequenceNo);
            console.log('Status:', status);
            
            // Show success message
            alert('Antibiotic "' + antibiotic + '" registered successfully!');
            
            // Reset form
            form.reset();
        });
        
        // Function to highlight error fields
        function highlightError(fieldId) {
            const field = document.getElementById(fieldId);
            field.classList.add('animate-shake', 'border-red-500');
            
            setTimeout(() => {
                field.classList.remove('animate-shake');
            }, 500);
            
            field.focus();
        }
        
        // Add input validation styling
        const inputs = document.querySelectorAll('input, select');
        
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.value) {
                    this.classList.remove('border-red-500');
                    this.classList.add('border-green-500');
                } else {
                    this.classList.remove('border-green-500');
                    this.classList.add('border-gray-300');
                }
            });
            
            input.addEventListener('change', function() {
                if (this.value) {
                    this.classList.remove('border-red-500');
                    this.classList.add('border-green-500');
                }
            });
        });
    });
</script>
@stop

@section('styles')
<style>
    .animate-shake {
        animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
    }
    
    @keyframes shake {
        10%, 90% { transform: translateX(-1px); }
        20%, 80% { transform: translateX(2px); }
        30%, 50%, 70% { transform: translateX(-4px); }
        40%, 60% { transform: translateX(4px); }
    }
</style>
@stop
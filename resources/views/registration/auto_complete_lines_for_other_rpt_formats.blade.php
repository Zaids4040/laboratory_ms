@extends('layout.master')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Auto Complete Lines For Other Report Formats</h2>
    
    <form class="space-y-6">
        <!-- Short Key Input -->
        <div>
            <label for="shortKey" class="block text-sm font-medium text-gray-700 mb-1">Short Key</label>
            <input type="text" id="shortKey" 
                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                placeholder="Enter short key (e.g., normal, abnormal, etc.)" required>
            <p class="text-xs text-gray-500 mt-1">This will be used as the auto-complete trigger</p>
        </div>

        <!-- Line Text Input -->
        <div>
            <label for="lineText" class="block text-sm font-medium text-gray-700 mb-1">Line Text</label>
            <textarea id="lineText" rows="4"
                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                placeholder="Enter the full text that should appear when the short key is used" required></textarea>
            <p class="text-xs text-gray-500 mt-1">This text will auto-complete when the short key is typed</p>
        </div>

        <!-- Register Button -->
        <div class="flex justify-center pt-4">
            <button type="submit" 
                class="bg-blue-600 text-white py-3 px-8 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Register Auto Complete Line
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
            
            const shortKey = document.getElementById('shortKey').value.trim();
            const lineText = document.getElementById('lineText').value.trim();
            
            // Validation
            let isValid = true;
            
            if (!shortKey) {
                highlightError('shortKey');
                isValid = false;
            }
            
            if (!lineText) {
                highlightError('lineText');
                isValid = false;
            }
            
            if (!isValid) {
                return;
            }
            
            // In a real application, you would submit the form data to your server here
            console.log('Short Key:', shortKey);
            console.log('Line Text:', lineText);
            
            // Show success message
            alert('Auto complete line registered successfully!\n\nShort Key: ' + shortKey + '\nWill trigger: ' + lineText);
            
            // Reset form
            form.reset();
            
            // Remove green borders after reset
            document.getElementById('shortKey').classList.remove('border-green-500');
            document.getElementById('lineText').classList.remove('border-green-500');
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
        const inputs = document.querySelectorAll('input, textarea');
        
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
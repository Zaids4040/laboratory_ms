@extends('layout.master')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Expense Head Registration</h2>
    
    <form class="space-y-6">
        <!-- Expense Head Input -->
        <div>
            <label for="expenseHead" class="block text-sm font-medium text-gray-700 mb-1">Expense Head</label>
            <input type="text" id="expenseHead" 
                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                placeholder="Enter expense head" required>
        </div>

        <!-- Register Button -->
        <div class="flex justify-center pt-4">
            <button type="submit" 
                class="bg-blue-600 text-white py-3 px-8 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Register Expense Head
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
            
            const expenseHead = document.getElementById('expenseHead').value.trim();
            
            if (!expenseHead) {
                // Add shake animation for empty field
                const input = document.getElementById('expenseHead');
                input.classList.add('animate-shake');
                input.focus();
                
                setTimeout(() => {
                    input.classList.remove('animate-shake');
                }, 500);
                
                return;
            }
            
            // In a real application, you would submit the form data to your server here
            console.log('Expense Head:', expenseHead);
            
            // Show success message
            alert('Expense Head "' + expenseHead + '" registered successfully!');
            
            // Reset form
            form.reset();
        });
        
        // Add input validation styling
        const expenseHeadInput = document.getElementById('expenseHead');
        
        expenseHeadInput.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('border-gray-300');
                this.classList.add('border-green-500');
            } else {
                this.classList.remove('border-green-500');
                this.classList.add('border-gray-300');
            }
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
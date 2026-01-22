@extends('layout.master')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Remarks Registration</h2>
    
    <form class="space-y-6">
        <!-- Remarks Input -->
        <div>
            <label for="remarks" class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
            <textarea id="remarks" rows="3"
                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                placeholder="Enter remarks" required></textarea>
        </div>

        <!-- Morphology Input -->
        <div>
            <label for="morphology" class="block text-sm font-medium text-gray-700 mb-1">Morphology</label>
            <input type="text" id="morphology" 
                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200" 
                placeholder="Enter morphology">
        </div>

        <!-- Department Name Dropdown -->
        <div>
            <label for="departmentName" class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
            <select id="departmentName" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                <option value="" disabled selected>Select department</option>
                <option value="pathology">Pathology</option>
                <option value="radiology">Radiology</option>
                <option value="cardiology">Cardiology</option>
                <option value="neurology">Neurology</option>
                <option value="microbiology">Microbiology</option>
                <option value="hematology">Hematology</option>
                <option value="biochemistry">Biochemistry</option>
                <option value="serology">Serology</option>
                <option value="histopathology">Histopathology</option>
                <option value="cytology">Cytology</option>
            </select>
        </div>

        <!-- Register Button -->
        <div class="flex justify-center pt-4">
            <button type="submit" 
                class="bg-blue-600 text-white py-3 px-8 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Register Remarks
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
            
            const remarks = document.getElementById('remarks').value.trim();
            const morphology = document.getElementById('morphology').value.trim();
            const departmentName = document.getElementById('departmentName').value;
            
            // Validation
            let isValid = true;
            
            if (!remarks) {
                highlightError('remarks');
                isValid = false;
            }
            
            if (!departmentName) {
                highlightError('departmentName');
                isValid = false;
            }
            
            if (!isValid) {
                return;
            }
            
            // In a real application, you would submit the form data to your server here
            console.log('Remarks:', remarks);
            console.log('Morphology:', morphology);
            console.log('Department Name:', departmentName);
            
            // Show success message
            alert('Remarks registered successfully!');
            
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
        const inputs = document.querySelectorAll('input, select, textarea');
        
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
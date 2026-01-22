@extends('layout.master')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Group Registration</h2>
    
    <form class="space-y-4">
        <div class='grid grid-cols-1 md:grid-cols-2 gap-6 text-sm'>
            <!-- Group Test Name Input -->
            <div>
                <label for="groupTestName" class="block text-sm font-medium text-gray-700 mb-1">Group Test Name</label>
                <input type="text" id="groupTestName" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter group test name">
            </div>
            
            <!-- Department Name Dropdown -->
            <div>
                <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
                <select id="department" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="" disabled selected>Select department</option>
                    <option value="pathology">Pathology</option>
                    <option value="radiology">Radiology</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                </select>
            </div>
            
            <!-- Laboratory Name Dropdown -->
            <div>
                <label for="laboratory" class="block text-sm font-medium text-gray-700 mb-1">Laboratory Name</label>
                <select id="laboratory" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="" disabled selected>Select laboratory</option>
                    <option value="main-lab">Main Laboratory</option>
                    <option value="microbiology">Microbiology Lab</option>
                    <option value="hematology">Hematology Lab</option>
                    <option value="biochemistry">Biochemistry Lab</option>
                </select>
            </div>
            
            <!-- Category Dropdown -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select id="category" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="" disabled selected>Select category</option>
                    <option value="routine">Routine Tests</option>
                    <option value="special">Special Tests</option>
                    <option value="emergency">Emergency Tests</option>
                    <option value="package">Test Packages</option>
                </select>
            </div>
            
            <!-- Test Sample Collection Input -->
            <div>
                <label for="sampleCollection" class="block text-sm font-medium text-gray-700 mb-1">Test Sample Collection</label>
                <input type="text" id="sampleCollection" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter sample collection details">
            </div>
            
            <!-- Required Days Input -->
            <div>
                <label for="requiredDays" class="block text-sm font-medium text-gray-700 mb-1">Required Days</label>
                <input type="number" id="requiredDays" min="0" step="1"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter number of days required">
            </div>
            
            <!-- Charges Input -->
            <div>
                <label for="charges" class="block text-sm font-medium text-gray-700 mb-1">Charges</label>
                <input type="number" id="charges" min="0" step="0.01"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter charges">
            </div>
            
            <!-- Sequence No Input -->
            <div>
                <label for="sequenceNo" class="block text-sm font-medium text-gray-700 mb-1">Sequence No</label>
                <input type="number" id="sequenceNo" min="1" step="1"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter sequence number">
            </div>
        </div>
        
        <!-- Description Textarea -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea id="description" rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                placeholder="Enter description"></textarea>
        </div>
        
        <!-- Register Button -->
        <div class="flex justify-end space-x-4 pt-2">
            <button type="submit" 
                class="text-sm bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                Register Group
            </button>
        </div>
    </form>
</div>
<div class="mt-6">
  <!-- Elegant Divider -->
  <div class="relative mb-8">
    <div class="absolute inset-0 flex items-center">
      <div class="w-full border-t border-gray-300"></div>
    </div>
    <div class="relative flex justify-center">
      <span class="bg-white px-4 text-gray-500 text-sm">Add Test Parameters</span>
    </div>
  </div>

  <!-- Form Section -->
  <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 mb-8 text-sm">
    <label for="testSelect" class="block text-sm font-semibold text-gray-700 mb-2">
        Select Test Name
    </label>
    <div class="flex flex-col sm:flex-row items-center gap-4">
      <div class="flex-1">
        <div class="relative">
          <select id="testSelect" class="w-full bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all duration-200 appearance-none cursor-pointer">
            <option value="Math">📊 Mathematics</option>
            <option value="Science">🧪 Science</option>
            <option value="English">📚 English Literature</option>
            <option value="History">🏛️ History</option>
            <option value="Physics">⚛️ Physics</option>
            <option value="Chemistry">🧬 Chemistry</option>
            <option value="Biology">🌱 Biology</option>
          </select>
          <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </div>
        </div>
      </div>
      
      <div class="flex-shrink-0">
        <button id="addBtn" class="group bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl hover:from-green-600 hover:to-emerald-700 transform hover:scale-105 transition-all duration-200 flex items-center gap-2">
          <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          Add Test
        </button>
      </div>
    </div>
  </div>

  <!-- Table Section -->
  <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
      <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        Test Name
      </h3>
    </div>
    
    <div class="overflow-x-auto">
      <table id="testTable" class="w-full">
        <thead>
          <tr class="bg-blue-600 text-white">
            <th class="px-6 py-4 text-left font-semibold">Test Name</th>
            <th class="px-6 py-4 text-center font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <!-- Empty state -->
          <tr id="emptyState">
            <td colspan="2" class="px-6 py-12 text-center text-gray-500">
              <div class="flex flex-col items-center gap-3">
                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <div>
                  <p class="font-medium text-gray-600">No tests added yet</p>
                  <p class="text-sm text-gray-400">Add your first test using the form above</p>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

 
</div>

@stop

@section('scripts')
 <script>
    let testCounter = 0;
    
    document.getElementById('addBtn').addEventListener('click', function() {
      const select = document.getElementById('testSelect');
      const selectedValue = select.value;
      const selectedText = select.options[select.selectedIndex].text;
      const tableBody = document.getElementById('tableBody');
      const emptyState = document.getElementById('emptyState');
      
      // Hide empty state
      if (emptyState) {
        emptyState.style.display = 'none';
      }
      
      // Create new row
      const newRow = document.createElement('tr');
      newRow.className = 'border-b border-gray-100 hover:bg-blue-50 transition-colors duration-150';
      testCounter++;
      
      newRow.innerHTML = `
        <td class="px-6 py-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center">
              <span class="text-blue-600 font-semibold text-sm">${testCounter}</span>
            </div>
            <span class="font-medium text-gray-800">${selectedText}</span>
          </div>
        </td>
        <td class="px-6 py-4 text-center">
          <button onclick="removeRow(this)" class="group bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 transform hover:scale-105 flex items-center gap-2 mx-auto">
            <svg class="w-4 h-4 group-hover:rotate-12 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            Remove
          </button>
        </td>
      `;
      
      tableBody.appendChild(newRow);
      
      // Add success animation
      newRow.style.opacity = '0';
      newRow.style.transform = 'translateY(20px)';
      setTimeout(() => {
        newRow.style.transition = 'all 0.3s ease';
        newRow.style.opacity = '1';
        newRow.style.transform = 'translateY(0)';
      }, 10);
    });
    
    function removeRow(button) {
      const row = button.closest('tr');
      const tableBody = document.getElementById('tableBody');
      
      // Add remove animation
      row.style.transition = 'all 0.3s ease';
      row.style.opacity = '0';
      row.style.transform = 'translateX(-20px)';
      
      setTimeout(() => {
        row.remove();
        
        // Show empty state if no rows left
        const remainingRows = tableBody.querySelectorAll('tr:not(#emptyState)');
        if (remainingRows.length === 0) {
          const emptyState = document.getElementById('emptyState');
          if (emptyState) {
            emptyState.style.display = 'table-row';
          }
        }
      }, 300);
    }
  </script>
@stop
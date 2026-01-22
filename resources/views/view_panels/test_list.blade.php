@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Test List</h2>
    
    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div class="flex gap-3">
            <button class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Upload Bulk Tests
            </button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download Sample Format
            </button>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Search Filters</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Name</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Search test name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sample Collection</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Search sample collection">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Required Days</label>
                <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Days required">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Laboratory Name</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Laboratories</option>
                    <option value="main">Main Laboratory</option>
                    <option value="branch1">Branch Laboratory 1</option>
                    <option value="branch2">Branch Laboratory 2</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Departments</option>
                    <option value="pathology">Pathology</option>
                    <option value="radiology">Radiology</option>
                    <option value="cardiology">Cardiology</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seq No</label>
                <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Sequence number">
            </div>
        </div>
        <div class="flex justify-end mt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
        </div>
    </div>

    <!-- Test Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">S.No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Laboratory</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sample Collection</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Charges</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Required Days</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Seq No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reference Ranges</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Test Result Values</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Edit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <!-- Sample data rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm font-medium">Complete Blood Count</td>
                    <td class="px-4 py-4 text-sm">Main Lab</td>
                    <td class="px-4 py-4 text-sm">Blood</td>
                    <td class="px-4 py-4 text-sm">Pathology</td>
                    <td class="px-4 py-4 text-sm">Routine</td>
                    <td class="px-4 py-4 text-sm">$25.00</td>
                    <td class="px-4 py-4 text-sm">1</td>
                    <td class="px-4 py-4 text-sm">10</td>
                    <td class="px-4 py-4 text-sm">Complete blood count test</td>
                    <td class="px-4 py-4 text-sm">Yes</td>
                    <td class="px-4 py-4 text-sm"><span class="text-green-600">✓</span></td>
                    <td class="px-4 py-4 text-sm"><span class="text-green-600">✓</span></td>
                    <td class="px-4 py-4 text-sm">
                        <button class="text-blue-600 hover:text-blue-900 edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <!-- More sample rows would go here -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
        <div class="text-sm text-gray-700">
            Showing 1 to 10 of 50 results
        </div>
        <div class="flex gap-1">
            <button class="px-3 py-1 border rounded-md">1</button>
            <button class="px-3 py-1 border rounded-md">2</button>
            <button class="px-3 py-1 border rounded-md">3</button>
            <button class="px-3 py-1 border rounded-md">4</button>
            <button class="px-3 py-1 border rounded-md">→</button>
        </div>
    </div>
</div>

<!-- Edit Test Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <h3 class="text-xl font-semibold mb-4">Edit Test</h3>
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Test Name <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Laboratory Name <span class="text-red-500">*</span></label>
                        <select class="w-full px-3 py-2 border rounded-md" required>
                            <option>Main Laboratory</option>
                            <option>Branch Laboratory</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Test Sample Collection <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-3 py-2 border rounded-md" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Department Name <span class="text-red-500">*</span></label>
                        <select class="w-full px-3 py-2 border rounded-md" required>
                            <option>Pathology</option>
                            <option>Radiology</option>
                            <option>Cardiology</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                        <select class="w-full px-3 py-2 border rounded-md" required>
                            <option>Routine</option>
                            <option>Special</option>
                            <option>Emergency</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Test Type <span class="text-red-500">*</span></label>
                        <select class="w-full px-3 py-2 border rounded-md" required>
                            <option>Single Test</option>
                            <option>Package</option>
                            <option>Profile</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Charges <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" class="w-full px-3 py-2 border rounded-md" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Required Days</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sequence No</label>
                        <input type="number" class="w-full px-3 py-2 border rounded-md">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4">
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Dynamic Amount</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Dynamic Quantity</div>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only">
                            <div class="w-10 h-4 bg-gray-400 rounded-full"></div>
                            <div class="ml-3 text-sm">Smart Reporting</div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Result Interpretation</label>
                    <div class="border rounded-md p-2">
                        <!-- Rich text editor toolbar -->
                        <div class="flex flex-wrap gap-1 mb-2">
                            <button class="p-1 border rounded">B</button>
                            <button class="p-1 border rounded">I</button>
                            <button class="p-1 border rounded">U</button>
                            <select class="p-1 border rounded"><option>Font</option></select>
                            <select class="p-1 border rounded"><option>Size</option></select>
                            <input type="color" class="w-6 h-6 p-0 border-0">
                            <button class="p-1 border rounded">📷</button>
                            <button class="p-1 border rounded">🔗</button>
                            <button class="p-1 border rounded">🎬</button>
                            <button class="p-1 border rounded">左</button>
                            <button class="p-1 border rounded">中</button>
                            <button class="p-1 border rounded">右</button>
                        </div>
                        <textarea class="w-full h-32 border rounded-md p-2" placeholder="Enter result interpretation"></textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea class="w-full h-20 border rounded-md p-2" placeholder="Enter description"></textarea>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only" checked>
                        <div class="w-10 h-4 bg-blue-600 rounded-full"></div>
                        <div class="ml-3 text-sm">Is Active</div>
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" class="px-4 py-2 border rounded-md" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
function openModal() {
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to all edit buttons
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', openModal);
    });

    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
});
</script>
@stop

@section('styles')
<style>
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}
</style>
@stop
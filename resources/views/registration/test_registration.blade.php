@extends('layout.master')

@section('title', 'Test Registration')

@section('head')
    <!-- Additional CSS or meta tags for this specific page -->
    <meta name="description" content="Test Registration">
@stop

@section('content')
        <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Test Registration Form</h1>
        
        <form class="space-y-6" action="{{ route('test.register') }}" method='POST'>
            <!-- Required Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Test Name <span class="text-red-500">*</span></label>
                    <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for='labdd' class="block text-sm font-medium text-gray-700 mb-1">
                        Laboratory Name <span class="text-red-500">*</span>
                    </label>

                    <select id="labdd" name='labdd' required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Laboratory</option>
                    <option value="biochemistry">Biochemistry</option>
                    <option value="haematology">Haematology</option>
                    <option value="microbiology">Microbiology</option>
                    <option value="histopathology">Histopathology</option>
                    <option value="serology">Serology</option>
                    <option value="hormones">Hormones</option>
                    <option value="parasitology">Parasitology</option>
                    <option value="infectious-immunology">Infectious Immunology</option>
                    <option value="special">Special</option>
                    <option value="coagulation">Coagulation</option>
                    <option value="others">Others</option>
                    <option value="xray">X-Ray</option>
                    <option value="urine-analysis">Urine Analysis</option>
                    <option value="blood-group-serology">Blood Group Serology</option>
                    <option value="ultrasound">Ultrasound</option>
                    <option value="ecg">ECG</option>
                    <option value="screening">Screening</option>
                    <option value="cytology">Cytology</option>
                    <option value="molecular-pathology">Molecular Pathology</option>
                    <option value="blood-bank">Blood Bank</option>
                    <option value="packages">Packages</option>
                    </select>
                </div>
                
                <div>
                    <label for='samplecollectiontxt' class="block text-sm font-medium text-gray-700 mb-1">Test Sample Collection <span class="text-red-500">*</span></label>
                    <input type="text" name='samplecollectiontxt' id='samplecollectiontxt' required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for='deptdd' class="block text-sm font-medium text-gray-700 mb-1">Department Name <span class="text-red-500">*</span></label>
                    <select id="deptdd" name='deptdd' required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="-1">Select Laboratory</option>
                    @foreach($departents as $department)
                    <option value="{{$department->id}}">{{$department->name}}</option>
                    @endforeach
                    </select>
                </div>
                
                <div>
                    <label for='catdd' class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select required name='catdd' id='catdd' class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Category</option>
                        <option value="hematology">Hematology</option>
                        <option value="biochemistry">Biochemistry</option>
                        <option value="microbiology">Microbiology</option>
                        <option value="pathology">Pathology</option>
                        <option value="radiology">Radiology</option>
                    </select>
                </div>
                
                <div>
                    <label for='chargestxt' class="block text-sm font-medium text-gray-700 mb-1">Charges <span class="text-red-500">*</span></label>
                    <input id='chargestxt' name='chargestxt' type="number" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for='requiredaystxt' class="block text-sm font-medium text-gray-700 mb-1">Required Days <span class="text-red-500">*</span></label>
                    <input id='requiredaystxt' name='requiredaystxt' type="number" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for='sequencetxt' class="block text-sm font-medium text-gray-700 mb-1">Sequence No <span class="text-red-500">*</span></label>
                    <input name='sequencetxt' id='sequencetxt' type="number" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                
            </div>
            
            <!-- Optional Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Default Value</label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Default Index</label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Default Cut Off</label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            
            <!-- Toggle Fields -->
            <div class="space-y-4 pt-4">
                <!-- Dynamic Amount Toggle -->
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dynamic Amount</label>
                        <p class="text-xs text-gray-500">Toggle to enable/disable dynamic amount calculation</p>
                    </div>
                    <div class="relative inline-block w-12 mr-2 align-middle select-none">
                        <input type="checkbox" name="dynamic_amount" id="dynamic_amount" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer">
                        <label for="dynamic_amount" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                    </div>
                </div>
                
                <!-- Dynamic Quantity Toggle -->
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dynamic Quantity</label>
                        <p class="text-xs text-gray-500">Toggle to enable/disable dynamic quantity calculation</p>
                    </div>
                    <div class="relative inline-block w-12 mr-2 align-middle select-none">
                        <input type="checkbox" name="dynamic_quantity" id="dynamic_quantity" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer">
                        <label for="dynamic_quantity" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                    </div>
                </div>
                
                <!-- Smart Reporting Toggle -->
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Smart Reporting</label>
                        <p class="text-xs text-gray-500">Toggle to enable/disable smart reporting features</p>
                    </div>
                    <div class="relative inline-block w-12 mr-2 align-middle select-none">
                        <input type="checkbox" name="smart_reporting" id="smart_reporting" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer">
                        <label for="smart_reporting" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                    </div>
                </div>
            </div>
            
            <!-- Result Interpretation -->
        
            

            <div class="pt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Result Interpretation</label>
                
                <!-- Rich Text Editor -->
                <textarea id="rich-editor"></textarea>
            </div>

            
            <div>
                <label for='descriptiontxt' class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id='descriptiontxt' name='descriptiontxt' type="number" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            
            <!-- Form Actions -->
            <div class="flex justify-end space-x-4 pt-6">
                <button type="reset" class="px-5 py-2.5 bg-gray-200 text-gray-800 rounded-lg font-medium hover:bg-gray-300 transition-colors">Reset</button>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">Register Test</button>
            </div>
        </form>
    </div>
@stop

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#rich-editor').summernote({
            placeholder: 'Write something...',
            tabsize: 2,
            height: 300,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['table', 'link', 'picture', 'video']],
                ['view', ['codeview', 'fullscreen']]
            ]
            });
        });

      
    </script>
@stop
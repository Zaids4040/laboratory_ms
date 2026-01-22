@extends('layout.master')

@section('content')
<div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Report Formats</h2>
    
    <form class="space-y-6">
        <!-- Test Selection Section -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 mb-8">
            <label for="testSelect" class="block text-sm font-semibold text-gray-700 mb-2">
                Test Name
            </label>
            <div class="flex flex-col sm:flex-row items-center gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <select id="testSelect" class="w-full bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none transition-all duration-200 appearance-none cursor-pointer">
                            <option value="" disabled selected>Select a test</option>
                            <option value="blood_test">Blood Test</option>
                            <option value="urine_test">Urine Analysis</option>
                            <option value="xray">X-Ray Scan</option>
                            <option value="mri">MRI Scan</option>
                            <option value="ct_scan">CT Scan</option>
                            <option value="ecg">ECG</option>
                            <option value="ultrasound">Ultrasound</option>
                            <option value="cholesterol">Cholesterol Test</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="flex-shrink-0">
                    <button id="addFormatBtn" type="button" class="group bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl hover:from-green-600 hover:to-emerald-700 transform hover:scale-105 transition-all duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Format
                    </button>
                </div>
            </div>
        </div>

        <!-- Formats Section (Initially Hidden) -->
        <div id="formatsSection" class="hidden bg-white rounded-xl shadow-lg p-6 border border-gray-200">
            <h3 id="formHeading" class="text-xl font-bold text-gray-800 mb-6">Formats Of <span id="selectedTestName" class="text-blue-600"></span></h3>
            
            <!-- Formats Table -->
            <div class="mb-8 bg-white rounded-lg overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-blue-600 text-white">
                                <th class="px-4 py-3 text-left font-semibold text-sm">S.No</th>
                                <th class="px-4 py-3 text-left font-semibold text-sm">Test Name</th>
                                <th class="px-4 py-3 text-left font-semibold text-sm">Format Name</th>
                                <th class="px-4 py-3 text-center font-semibold text-sm">Edit</th>
                                <th class="px-4 py-3 text-center font-semibold text-sm">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Sample data row (to be replaced with dynamic data from DB) -->
                            <tr class="border-b border-gray-100 hover:bg-blue-50">
                                <td class="px-4 py-3 text-sm">1</td>
                                <td class="px-4 py-3 text-sm">Blood Test</td>
                                <td class="px-4 py-3 text-sm">Standard Format</td>
                                <td class="px-4 py-3 text-center">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Empty state for when no data exists -->
                            <tr id="noFormatDataRow">
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center gap-3">
                                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <div>
                                            <p class="font-medium text-gray-600">No report formats added yet</p>
                                            <p class="text-sm text-gray-400">Add your first report format using the form below</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Add Report Format Section -->
            <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Add Report Format</h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="formatName" class="block text-sm font-medium text-gray-700 mb-1">Format Name</label>
                        <input type="text" id="formatName" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter format name">
                    </div>
                    
                    <div>
                        <label for="reportContent" class="block text-sm font-medium text-gray-700 mb-1">Report Content</label>
                        
                        <!-- Rich Text Editor Toolbar -->
                        <div id="editorToolbar" class="flex flex-wrap items-center gap-1 p-2 border border-gray-300 rounded-t-md bg-gray-100">
                            <!-- Font Style Dropdown -->
                            <select id="fontName" class="text-xs p-1 border rounded-md bg-white">
                                <option value="Arial">Arial</option>
                                <option value="Helvetica">Helvetica</option>
                                <option value="Times New Roman">Times New Roman</option>
                                <option value="Courier New">Courier New</option>
                                <option value="Verdana">Verdana</option>
                                <option value="Georgia">Georgia</option>
                            </select>
                            
                            <!-- Font Size Dropdown -->
                            <select id="fontSize" class="text-xs p-1 border rounded-md bg-white">
                                <option value="1">8pt</option>
                                <option value="2">10pt</option>
                                <option value="3">12pt</option>
                                <option value="4">14pt</option>
                                <option value="5">18pt</option>
                                <option value="6">24pt</option>
                                <option value="7">36pt</option>
                            </select>
                            
                            <!-- Format Buttons -->
                            <button type="button" class="editor-btn bold p-1 rounded-md hover:bg-gray-200" title="Bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h16M7 12h10m-7 6h4"></path>
                                </svg>
                            </button>
                            
                            <button type="button" class="editor-btn underline p-1 rounded-md hover:bg-gray-200" title="Underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19V5m14 14V5m-7 14V5"></path>
                                </svg>
                            </button>
                            
                            <button type="button" class="editor-btn removeFormat p-1 rounded-md hover:bg-gray-200" title="Remove Format">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414 6.414a2 2 0 001.414.586H19a2 2 0 002-2V7a2 2 0 00-2-2h-8.172a2 2 0 00-1.414.586L3 12z"></path>
                                </svg>
                            </button>
                            
                            <!-- Font Color -->
                            <input type="color" id="fontColor" class="w-6 h-6 p-0 border-0 cursor-pointer" title="Font Color">
                            
                            <!-- List Buttons -->
                            <button type="button" class="editor-btn insertUnorderedList p-1 rounded-md hover:bg-gray-200" title="Bullet List">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </button>
                            
                            <button type="button" class="editor-btn insertOrderedList p-1 rounded-md hover:bg-gray-200" title="Numbered List">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                            
                            <!-- Alignment Buttons -->
                            <button type="button" class="editor-btn justifyLeft p-1 rounded-md hover:bg-gray-200" title="Align Left">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M3 6h18M3 18h18"></path>
                                </svg>
                            </button>
                            
                            <button type="button" class="editor-btn justifyCenter p-1 rounded-md hover:bg-gray-200" title="Align Center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                            
                            <button type="button" class="editor-btn justifyRight p-1 rounded-md hover:bg-gray-200" title="Align Right">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M3 6h18M3 18h18"></path>
                                </svg>
                            </button>
                            
                            <!-- Media Buttons -->
                            <button type="button" class="editor-btn createLink p-1 rounded-md hover:bg-gray-200" title="Insert Link">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                </svg>
                            </button>
                            
                            <button type="button" class="editor-btn insertImage p-1 rounded-md hover:bg-gray-200" title="Insert Image">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </button>
                            
                            <button type="button" class="editor-btn insertTable p-1 rounded-md hover:bg-gray-200" title="Insert Table">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M3 6h18M3 18h18"></path>
                                </svg>
                            </button>
                            
                            <!-- Code View Button -->
                            <button type="button" id="codeViewBtn" class="p-1 rounded-md hover:bg-gray-200 ml-auto" title="Code View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Rich Text Editor Content Area -->
                        <div id="editorContainer" class="border border-gray-300 border-t-0 rounded-b-md resize-y min-h-48 overflow-auto">
                            <div id="reportContent" contenteditable="true" class="p-4 min-h-40 focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end gap-4 pt-4">
                        <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                            Save Format
                        </button>
                        <button type="reset" class="bg-red-600 text-white py-2 px-6 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-200 font-medium">
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addFormatBtn = document.getElementById('addFormatBtn');
        const testSelect = document.getElementById('testSelect');
        const formatsSection = document.getElementById('formatsSection');
        const selectedTestName = document.getElementById('selectedTestName');
        const editorContainer = document.getElementById('editorContainer');
        const codeViewBtn = document.getElementById('codeViewBtn');
        const reportContent = document.getElementById('reportContent');
        const editorToolbar = document.getElementById('editorToolbar');
        const editorButtons = document.querySelectorAll('.editor-btn');
        
        // Show form when Add Format button is clicked
        addFormatBtn.addEventListener('click', function() {
            if (!testSelect.value) {
                alert('Please select a test first');
                return;
            }
            
            const selectedOption = testSelect.options[testSelect.selectedIndex];
            selectedTestName.textContent = selectedOption.text;
            
            formatsSection.classList.remove('hidden');
            
            // Scroll to form
            formatsSection.scrollIntoView({ behavior: 'smooth' });
        });
        
        // Make editor container resizable
        let isResizing = false;
        
        editorContainer.addEventListener('mousedown', function(e) {
            if (e.offsetY > editorContainer.offsetHeight - 10) {
                isResizing = true;
                editorContainer.style.cursor = 'ns-resize';
                e.preventDefault();
            }
        });
        
        document.addEventListener('mousemove', function(e) {
            if (isResizing) {
                const height = e.clientY - editorContainer.getBoundingClientRect().top;
                if (height > 100) { // Minimum height
                    editorContainer.style.height = height + 'px';
                }
            }
        });
        
        document.addEventListener('mouseup', function() {
            isResizing = false;
            editorContainer.style.cursor = 'default';
        });
        
        // Code view toggle
        let isCodeView = false;
        
        codeViewBtn.addEventListener('click', function() {
            isCodeView = !isCodeView;
            
            if (isCodeView) {
                // Show HTML code
                const htmlContent = reportContent.innerHTML;
                reportContent.textContent = htmlContent;
                reportContent.classList.add('font-mono', 'text-sm', 'whitespace-pre');
                codeViewBtn.classList.add('bg-blue-200');
            } else {
                // Return to rich text mode
                reportContent.innerHTML = reportContent.textContent;
                reportContent.classList.remove('font-mono', 'text-sm', 'whitespace-pre');
                codeViewBtn.classList.remove('bg-blue-200');
            }
        });
        
        // Rich text editor functionality
        editorButtons.forEach(button => {
            button.addEventListener('click', function() {
                const command = this.classList[1];
                document.execCommand(command, false, null);
                reportContent.focus();
            });
        });
        
        // Font family change
        document.getElementById('fontName').addEventListener('change', function() {
            document.execCommand('fontName', false, this.value);
            reportContent.focus();
        });
        
        // Font size change
        document.getElementById('fontSize').addEventListener('change', function() {
            document.execCommand('fontSize', false, this.value);
            reportContent.focus();
        });
        
        // Font color change
        document.getElementById('fontColor').addEventListener('change', function() {
            document.execCommand('foreColor', false, this.value);
            reportContent.focus();
        });
        
        // Insert table
        document.querySelector('.insertTable').addEventListener('click', function() {
            const rows = prompt('Enter number of rows:', '2');
            const cols = prompt('Enter number of columns:', '2');
            
            if (rows && cols) {
                let tableHTML = '<table border="1" style="border-collapse: collapse; width: 100%;">';
                
                for (let i = 0; i < rows; i++) {
                    tableHTML += '<tr>';
                    for (let j = 0; j < cols; j++) {
                        tableHTML += '<td style="padding: 4px;">&nbsp;</td>';
                    }
                    tableHTML += '</tr>';
                }
                
                tableHTML += '</table>';
                document.execCommand('insertHTML', false, tableHTML);
                reportContent.focus();
            }
        });
        
        // Insert image
        document.querySelector('.insertImage').addEventListener('click', function() {
            const url = prompt('Enter image URL:', 'https://');
            if (url) {
                document.execCommand('insertImage', false, url);
                reportContent.focus();
            }
        });
        
        // Insert link
        document.querySelector('.createLink').addEventListener('click', function() {
            const url = prompt('Enter URL:', 'https://');
            if (url) {
                document.execCommand('createLink', false, url);
                reportContent.focus();
            }
        });
    });
</script>
@stop

@section('styles')
<style>
    #editorContainer {
        min-height: 12rem;
        max-height: 40rem;
    }
    
    #editorContainer:focus-within {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    }
    
    #reportContent:focus {
        outline: none;
    }
    
    .editor-btn.active {
        background-color: #dbeafe;
    }
    
    /* Make the editor container resizable */
    #editorContainer {
        resize: vertical;
        overflow: auto;
    }
</style>
@stop
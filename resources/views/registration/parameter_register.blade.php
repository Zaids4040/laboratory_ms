@extends('layout.master')
@section('content')
<div class="max-w-lg mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Parameter Registration</h2>
        
        <form class="space-y-4">
            <!-- Parameter Input -->
            <div>
                <label for="parameter" class="block text-sm font-medium text-gray-700 mb-1">Parameter</label>
                <input type="text" id="parameter" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter parameter">
            </div>
            
            <!-- Is Differential Count Parameter Dropdown -->
            <div>
                <label for="differential" class="block text-sm font-medium text-gray-700 mb-1">Is Differential Count Parameter</label>
                <select id="differential" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="" disabled selected>Select option</option>
                    <option value="YES">YES</option>
                    <option value="NO">NO</option>
                </select>
            </div>
            
            <!-- Default Value Input -->
            <div>
                <label for="defaultValue" class="block text-sm font-medium text-gray-700 mb-1">Default Value</label>
                <input type="text" id="defaultValue" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter default value">
            </div>
            
            <!-- Default Index Input -->
            <div>
                <label for="defaultIndex" class="block text-sm font-medium text-gray-700 mb-1">Default Index</label>
                <input type="text" id="defaultIndex" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter default index">
            </div>
            
            <!-- Default Cut Off Input -->
            <div>
                <label for="defaultCutOff" class="block text-sm font-medium text-gray-700 mb-1">Default Cut Off</label>
                <input type="text" id="defaultCutOff" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Enter default cut off">
            </div>
            
            <!-- Register Button -->
            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                    Register
                </button>
            </div>
        </form>
    </div>
    @stop
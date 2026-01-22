<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LabSoft - Modern Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Summernote CSS/JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8'
                        },
                        secondary: {
                            800: '#1f2937',
                            900: '#111827'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-in': 'slideIn 0.3s ease-out',
                        'bounce-subtle': 'bounceSubtle 2s infinite'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideIn: {
                            '0%': { transform: 'translateX(-100%)' },
                            '100%': { transform: 'translateX(0)' }
                        },
                        bounceSubtle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .sidebar-item {
            transition: all 0.2s ease;
            position: relative;
        }
        
        .sidebar-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #3b82f6, #1d4ed8);
            transition: width 0.3s ease;
        }
        
        .sidebar-item:hover::before {
            width: 4px;
        }
        
        .notification-pulse {
            animation: pulse 2s infinite;
        }
        
        .metric-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .metric-grid {
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }
            
            .main-grid {
                grid-template-columns: 1fr;
            }
            
            .sidebar-full {
                width: 100%;
            }
        }
        
        @media (min-width: 769px) and (max-width: 1024px) {
            .metric-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .card-hover {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .table-row-hover:hover {
            background-color: #f9fafb;
        }
        canvas {
            height: 300px !important; /* Ensure the canvas has a height */
        }
   
        
        @media (max-width: 768px) {
            .metric-grid {
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }
            
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (min-width: 769px) and (max-width: 1024px) {
            .metric-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        /* Force list markers to show in Summernote editor */
        .note-editor .note-editable ul {
            list-style-type: disc !important;
            list-style-position: outside !important;
            margin-left: 1.5rem !important;
            padding-left: 0 !important;
        }

        .note-editor .note-editable ol {
            list-style-type: decimal !important;
            list-style-position: outside !important;
            margin-left: 1.5rem !important;
            padding-left: 0 !important;
        }

        .note-editor .note-editable li {
            margin: 0.25rem 0;
        }

    </style>
    @yield('head')
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50 font-sans">
    <div x-data="{ sidebarOpen: false, userDropdownOpen: false }" class="flex h-screen overflow-hidden">
        <!-- Mobile sidebar overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gray-600 bg-opacity-75 z-30 lg:hidden"
             @click="sidebarOpen = false">
        </div>

        <!-- Sidebar -->
        <div class="fixed inset-y-0 left-0 z-40 w-72 bg-white shadow-xl transform transition-transform duration-300 ease-in-out lg:relative lg:translate-x-0 overflow-y-auto sidebar-full"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- Sidebar header -->
            <div class="gradient-bg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-white bg-opacity-20 rounded-lg">
                            <i class="fas fa-microscope text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold">LabSoft Pro</h1>
                            <p class="text-sm opacity-80">Lab Management System</p>
                        </div>
                    </div>
                    <button @click="sidebarOpen = false" class="lg:hidden">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 overflow-y-auto">
                <div class="space-y-2">
                    <!-- Dashboard -->
                    <div class="sidebar-item">
                        <a href="#" class="flex items-center p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="p-2 bg-blue-100 text-blue-600 rounded-lg group-hover:bg-blue-200 transition-colors">
                                <i class="fas fa-chart-pie text-sm"></i>
                            </div>
                            <span class="ml-3 font-medium">Dashboard</span>
                        </a>
                    </div>

                    <!-- Registration -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-green-100 text-green-600 rounded-lg group-hover:bg-green-200 transition-colors">
                                    <i class="fas fa-user-plus text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">Registration</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <a href="/test_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Registration</a>
                            <a href="parameter_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Parameter Registration</a>
                            <a href="group_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Group Registration</a>
                            <a href="package_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Package Registration</a>
                            <a href="test_ranges" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Ranges Registration</a>
                            <a href="test_result" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Result Values Registration</a>
                            <a href="report_format" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Add Report Format</a>
                            <a href="panel_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Panel/Company Registration</a>
                            <a href="lab_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Outsource Laboratory Registration</a>
                            <a href="refer_doctor_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Referred Dr Registration</a>
                            <a href="clinic_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Clinic Registration</a>
                            <a href="expense_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Expense Head Registration</a>
                            <a href="antibiotic_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Add Micro Antibiotics</a>
                            <a href="remarks_registration" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Remarks Registration</a>
                            <a href="auto_complete_lines_for_other_rpt_formats" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Auto Complete Lines Registration</a>
                        </div>
                    </div>

                    <!-- View -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-purple-100 text-purple-600 rounded-lg group-hover:bg-purple-200 transition-colors">
                                    <i class="fas fa-vial text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">View</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <a href="/view/department" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Department List</a>
                            <a href="/view/test_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test List</a>
                            <a href="/view/test_info" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Info</a>
                            <a href="/view/parameter_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Parameter List</a>
                            <a href="/view/package_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Package List</a>
                            <a href="/view/branch_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Branch List</a>
                            <a href="/view/panel_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Panel List</a>
                            <a href="/view/order_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Panel Order List</a>
                            <a href="/view/out_source_lab_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Outsource Laboratory List</a>
                            <a href="/view/refer_dr_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Referred Dr List</a>
                            <a href="/view/clinic_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Clinic List</a>
                            <a href="/view/admin_patient_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Admitted Patient List</a>
                            <a href="/view/micro_antibiotics" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Micro Antibiotics</a>
                            <a href="/view/discount_card_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Discount Card List</a>
                            <a href="/view/remarks_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">View Remarks</a>
                            <a href="/view/expence_head_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Expense Heads List</a>
                            <a href="/view/auto_complete_lines_for_other_report_formats_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Auto Complete Lines List</a>

                        </div>
                    </div>

                    <!-- Workflow -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-orange-100 text-orange-600 rounded-lg group-hover:bg-orange-200 transition-colors">
                                    <i class="fas fa-project-diagram text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">Workflow</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <a href="/workflow/discount_card_booking" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Discount Card Booking</a>
                            <a href="/workflow/test_booking" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking</a>
                            <a href="/workflow/sample_collection" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Collection</a>
                            <a href="/workflow/sample_management" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Management</a>
                            <a href="/workflow/sample_receiving_sheet" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Receiving Sheet</a>
                            <a href="/workflow/sample_out_source" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Outsourcing</a>
                            <a href="/workflow/pending_test" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Pending Test</a>
                            <a href="/workflow/worksheet" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Worksheet</a>
                            <a href="/workflow/word_sheet_category_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Worksheet Category Wise</a>
                            <a href="/workflow/result_sheet" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Result Sheet</a>
                            <a href="/workflow/result" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Enter Results</a>
                            <a href="/workflow/report_review" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Report Review</a>
                            <a href="/workflow/test_reports" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Reports</a>

                        </div>
                    </div>

                    <!-- History -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-indigo-100 text-indigo-600 rounded-lg group-hover:bg-indigo-200 transition-colors">
                                    <i class="fas fa-chart-bar text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">History</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <a href="/history/test_booking" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking History</a>
                            <a href="/history/payment_rec" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Payment Rec History</a>
                            <a href="/history/due_voucher" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Due Voucher History</a>
                            <a href="/history/rider_history" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Rider Sheet History</a>
                            <a href="/history/worksheet" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Worksheet History</a>
                            <a href="/history/sample_outsource_history" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Outsource Sheet History</a>
                            <a href="/history/test_booking_edit_delete" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking Edit/Delete History</a>
                            <a href="/history/expence_edit_delete" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Expenses Edit/Delete History</a>
                            <a href="/history/sample_management_log" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Management Log</a>
                            <a href="/history/sample_management_sheet" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Management Sheet History</a>

                        </div>
                    </div>

                    <!-- Reports -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-green-100 text-green-600 rounded-lg transition-colors">
                                    <i class="fas fa-chart-line text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">Reports</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>

                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <!-- Main Reports -->
                            <a href="/reports/cash" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Cash Report</a>
                            <a href="/reports/revinue" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Revenue Report</a>
                            <a href="/reports/discount_cases" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Discount Cases Report</a>
                            <a href="/reports/test_booking_report" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking (Panel Wise)</a>
                            <a href="/reports/test_booking_report_dr_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking (Referred Dr Wise)</a>
                            <a href="/reports/test_booking_report_test_details" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking (Test Detail)</a>
                            <a href="/reports/test_booking_report_patient_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking (Patient Wise)</a>
                            <a href="/reports/test_booking_report_test_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking (Test Only)</a>
                            <a href="/reports/outgoing_test_booking_report" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Outgoing Test Booking Report</a>
                            <a href="/reports/sample_outsource_report" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Sample Outsource Report</a>
                            <a href="/reports/refer_dr_share_list" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Referred Dr Share Report</a>
                            <a href="/reports/test_booking_delete_report" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking Delete Report</a>
                            <a href="/reports/lab_status" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Status Co-Ordinator Wise</a>
                            <a href="/reports/lab_status_panel_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Status Panel Wise</a>

                            <!-- Management Reports -->
                            <div x-data="{ open: false }" class="ml-4">
                                <button @click="open = !open" class="w-full flex items-center justify-between p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">
                                    <span>Management Report</span>
                                    <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                                </button>
                                <div x-show="open" x-transition class="mt-1 ml-6 space-y-1">
                                    <a href="/reports/management_monthly" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Management Monthly</a>
                                    <a href="/reports/management_yearly" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Management Yearly</a>
                                    <a href="/reports/test_booking_report_yearly" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Test Booking Report Yearly (Panel Wise)</a>
                                </div>
                            </div>

                            <!-- Profit / Loss Reports -->
                            <div x-data="{ open: false }" class="ml-4">
                                <button @click="open = !open" class="w-full flex items-center justify-between p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">
                                    <span>Profit / Loss Reports</span>
                                    <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                                </button>
                                <div x-show="open" x-transition class="mt-1 ml-6 space-y-1">
                                    <a href="/reports/profit_loss_monthly" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Profit / Loss Monthly</a>
                                    <a href="/reports/profit_loss_yearly" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Profit / Loss Yearly</a>
                                </div>
                            </div>

                            <!-- Due Reports -->
                            <div x-data="{ open: false }" class="ml-4">
                                <button @click="open = !open" class="w-full flex items-center justify-between p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">
                                    <span>Due</span>
                                    <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                                </button>
                                <div x-show="open" x-transition class="mt-1 ml-6 space-y-1">
                                    <a href="/reports/due_report" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Due Report</a>
                                    <a href="/reports/due_rec_report" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Due Rec Report</a>
                                </div>
                            </div>

                            <!-- Workload Reports -->
                            <div x-data="{ open: false }" class="ml-4">
                                <button @click="open = !open" class="w-full flex items-center justify-between p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">
                                    <span>Workload</span>
                                    <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                                </button>
                                <div x-show="open" x-transition class="mt-1 ml-6 space-y-1">
                                    <a href="/reports/lab_workload" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Workload</a>
                                    <a href="/reports/lab_work_load_yearly" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Workload Yearly</a>
                                    <a href="/reports/lab_workload_yearly_panel_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Workload Yearly (Panel Wise)</a>
                                    <a href="/reports/lab_workload_yearly_department_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Workload Yearly (Department Wise)</a>
                                    <a href="/reports/lab_workload_yearly_ref_dr_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Workload Yearly (Referred Dr Wise)</a>
                                    <a href="/reports/lab_workload_yearly_coordinator_wise" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Lab Workload Yearly (Coordinator Wise)</a>
                                    <a href="/reports/outgoing_workload" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Outgoing Work Load</a>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Bill -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-blue-100 text-blue-600 rounded-lg transition-colors">
                                    <i class="fas fa-file-invoice text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">Bill</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>

                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <!-- Main Reports -->
                            <a href="/bill/new_bill" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">New Bill</a>
                            <a href="/bill/new_bill" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">New Bill I.P.D</a>
                            <a href="/bill/bill_rec" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Bill Rec</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Bill History</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Bill Rec History</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Pending Bills</a>
                        </div>
                    </div>


                    <!-- Advance Option -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-green-100 text-green-600 rounded-lg transition-colors">
                                    <i class="fas fa-bars text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">Advance Option</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>

                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <!-- Main Reports -->
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Expenses</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Payment Rec Voucher</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Due Rec Voucher</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Rider Sheet</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Edit Patient Info</a>

                        </div>
                    </div>

                    <!-- Settings -->
                    <div x-data="{ open: false }" class="sidebar-item">
                        <button @click="open = !open" class="w-full flex items-center justify-between p-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 group">
                            <div class="flex items-center">
                                <div class="p-2 bg-gray-200 text-gray-600 rounded-lg transition-colors">
                                    <i class="fas fa-cog text-sm"></i>
                                </div>
                                <span class="ml-3 font-medium">Settings</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>

                        <div x-show="open" x-transition class="mt-2 ml-12 space-y-1">
                            <!-- Main Reports -->
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">User Registration</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">User List</a>
                            <a href="#" class="block p-2 text-sm text-gray-600 rounded hover:bg-gray-50 hover:text-gray-800">Preferences</a>
                        </div>
                    </div>

                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden lg:ml-0">
            <!-- Top Navigation -->
            <header class="glass-effect shadow-sm border-b border-white/20">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center space-x-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div class="hidden md:block">
                            <h2 class="text-xl font-semibold text-gray-800">Dashboard Overview</h2>
                            <p class="text-sm text-gray-600">Welcome back! Here's what's happening in your lab today.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Search -->
                        <div class="hidden md:block relative">
                            <input type="text" placeholder="Search patients, tests..." 
                                   class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center notification-pulse">5</span>
                        </button>
                        
                        <!-- Quick Actions -->
                        <button class="hidden md:block p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-plus text-xl"></i>
                        </button>
                        
                        <!-- User Menu -->
                        <div class="relative" x-data="{ userDropdownOpen: false }">
                            <button @click="userDropdownOpen = !userDropdownOpen" 
                                    class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    D
                                </div>
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-medium text-gray-800">Daniyal</p>
                                    <p class="text-xs text-gray-600">Lab Administrator</p>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-600"></i>
                            </button>
                            
                            <div x-show="userDropdownOpen" 
                                 @click.away="userDropdownOpen = false"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-200 py-2 z-50">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="font-medium text-gray-800">Daniyal</p>
                                    <p class="text-sm text-gray-600">admin@labsoft.com</p>
                                </div>
                                <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-user-cog mr-3 text-gray-400"></i>
                                    Profile Settings
                                </a>
                                <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-key mr-3 text-gray-400"></i>
                                    Change Password
                                </a>
                                <hr class="my-2 border-gray-100">
                                <a href="#" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-3"></i>
                                    Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Dashboard Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
                
                <!-- Default content if no yield content provided -->
                @hasSection('content')
                @else
                 <!-- 8 Cards Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 metric-grid">
                    <!-- Patients Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Patients</h3>
                                <p class="text-3xl font-bold text-blue-600 mt-2">1,248</p>
                                <p class="text-sm text-gray-600 mt-1">+12% from last month</p>
                            </div>
                            <div class="p-3 bg-blue-100 text-blue-600 rounded-lg">
                                <i class="fas fa-user-injured text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-blue-50 text-blue-600 rounded-lg font-medium hover:bg-blue-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    
                    <!-- Sales Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Sales</h3>
                                <p class="text-3xl font-bold text-green-600 mt-2">42,580</p>
                                <p class="text-sm text-gray-600 mt-1">+8% from last month</p>
                            </div>
                            <div class="p-3 bg-green-100 text-green-600 rounded-lg">
                                <i class="fas fa-dollar-sign text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-green-50 text-green-600 rounded-lg font-medium hover:bg-green-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    
                    <!-- Cash Received Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Cash Received</h3>
                                <p class="text-3xl font-bold text-purple-600 mt-2">38,420</p>
                                <p class="text-sm text-gray-600 mt-1">+10% from last month</p>
                            </div>
                            <div class="p-3 bg-purple-100 text-purple-600 rounded-lg">
                                <i class="fas fa-money-bill-wave text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-purple-50 text-purple-600 rounded-lg font-medium hover:bg-purple-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    
                    <!-- Expenses Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Expenses</h3>
                                <p class="text-3xl font-bold text-red-600 mt-2">12,340</p>
                                <p class="text-sm text-gray-600 mt-1">+5% from last month</p>
                            </div>
                            <div class="p-3 bg-red-100 text-red-600 rounded-lg">
                                <i class="fas fa-file-invoice-dollar text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-red-50 text-red-600 rounded-lg font-medium hover:bg-red-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    
                    <!-- Tests Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Tests</h3>
                                <p class="text-3xl font-bold text-indigo-600 mt-2">3,472</p>
                                <p class="text-sm text-gray-600 mt-1">+15% from last month</p>
                            </div>
                            <div class="p-3 bg-indigo-100 text-indigo-600 rounded-lg">
                                <i class="fas fa-vial text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-indigo-50 text-indigo-600 rounded-lg font-medium hover:bg-indigo-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    
                    <!-- Reports Typed Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Reports Typed</h3>
                                <p class="text-3xl font-bold text-cyan-600 mt-2">2,986</p>
                                <p class="text-sm text-gray-600 mt-1">+9% from last month</p>
                            </div>
                            <div class="p-3 bg-cyan-100 text-cyan-600 rounded-lg">
                                <i class="fas fa-file-medical text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-cyan-50 text-cyan-600 rounded-lg font-medium hover:bg-cyan-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    
                    <!-- Reports Online Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Reports Online</h3>
                                <p class="text-3xl font-bold text-teal-600 mt-2">2,745</p>
                                <p class="text-sm text-gray-600 mt-1">+18% from last month</p>
                            </div>
                            <div class="p-3 bg-teal-100 text-teal-600 rounded-lg">
                                <i class="fas fa-file-pdf text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-teal-50 text-teal-600 rounded-lg font-medium hover:bg-teal-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                    
                    <!-- Results Pending Card -->
                    <div class="bg-white rounded-xl p-6 card-hover border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Results Pending</h3>
                                <p class="text-3xl font-bold text-amber-600 mt-2">184</p>
                                <p class="text-sm text-gray-600 mt-1">-5% from last month</p>
                            </div>
                            <div class="p-3 bg-amber-100 text-amber-600 rounded-lg">
                                <i class="fas fa-hourglass-half text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="w-full py-2 bg-amber-50 text-amber-600 rounded-lg font-medium hover:bg-amber-100 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Branch Wise Breakup Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-6">Branch Wise Breakup</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S.No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Branch Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patients</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gross Sale</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Discount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Sale</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cash Received</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dues Received</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dues</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expenses</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Department Wise Breakup Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-6">Department Wise Breakup</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S.No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sale</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                              
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 chart-grid">
                    <!-- Branch Wise Breakup (No Of Patient) Chart -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-6">Branch Wise Breakup (No Of Patient)</h3>
                        <canvas id="patientChart" height="300"></canvas>
                    </div>

                    <!-- Branch Wise Breakup (SALE) Chart -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-6">Branch Wise Breakup (SALE)</h3>
                        <canvas id="saleChart" height="300"></canvas>
                    </div>
                </div>
                @endif
            </main>
            
            <!-- Additional scripts section -->
            @yield('scripts')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        // Initialize charts after the page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Patient Chart
            const patientCtx = document.getElementById('patientChart').getContext('2d');
            const patientChart = new Chart(patientCtx, {
                type: 'bar',
                data: {
                    labels: ['Downtown', 'Uptown', 'Westside', 'Eastside'],
                    datasets: [{
                        label: 'Number of Patients',
                        data: [542, 387, 219, 100],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(255, 159, 64, 0.7)',
                            'rgba(153, 102, 255, 0.7)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Patients'
                            }
                        }
                    }
                }
            });

            // Sale Chart
            const saleCtx = document.getElementById('saleChart').getContext('2d');
            const saleChart = new Chart(saleCtx, {
                type: 'pie',
                data: {
                    labels: ['Downtown', 'Uptown', 'Westside', 'Eastside'],
                    datasets: [{
                        label: 'Sales ($)',
                        data: [18450, 14320, 9870, 4320],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(255, 159, 64, 0.7)',
                            'rgba(153, 102, 255, 0.7)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': $' + context.raw.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
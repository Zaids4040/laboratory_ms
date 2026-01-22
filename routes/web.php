<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\CrudeController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test_registration',[MainController::class, 'test_registration']);
Route::get('/parameter_registration',[MainController::class, 'paramere_register']);
Route::get('/group_registration',[MainController::class, 'group_registration']);
Route::get('/package_registration',[MainController::class, 'package_registration']);
Route::get('/test_ranges',[MainController::class, 'test_ranges']);
Route::get('/test_result',[MainController::class, 'test_result']);
Route::get('/report_format',[MainController::class, 'report_format']);
Route::get('/panel_registration',[MainController::class, 'panel_registration']);
Route::get('/lab_registration',[MainController::class, 'lab_registration']);
Route::get('/refer_doctor_registration',[MainController::class, 'refer_doctor_registration']);
Route::get('/clinic_registration',[MainController::class, 'clinic_registration']);
Route::get('/expense_registration',[MainController::class, 'expense_registration']);
Route::get('/antibiotic_registration',[MainController::class, 'antibiotic_registration']);
Route::get('/remarks_registration',[MainController::class, 'remarks_registration']);
Route::get('/auto_complete_lines_for_other_rpt_formats',[MainController::class, 'auto_complete_lines_for_other_rpt_formats']);
//View Panel
Route::get('view/department',[MainController::class, 'view_department']);
Route::get('view/test_list',[MainController::class, 'test_list']);
Route::get('view/test_info',[MainController::class, 'test_info']);
Route::get('view/parameter_list',[MainController::class, 'parameter_list']);
Route::get('view/package_list',[MainController::class, 'package_list']);
Route::get('view/branch_list',[MainController::class, 'branch_list']);
Route::get('view/panel_list',[MainController::class, 'panel_list']);
Route::get('view/order_list',[MainController::class, 'order_list']);
Route::get('view/out_source_lab_list',[MainController::class, 'out_source_lab_list']);
Route::get('view/refer_dr_list',[MainController::class, 'refer_dr_list']);
Route::get('view/clinic_list',[MainController::class, 'clinic_list']);
Route::get('view/admin_patient_list',[MainController::class, 'admin_patient_list']);
Route::get('view/micro_antibiotics',[MainController::class, 'micro_antibiotics']);
Route::get('view/discount_card_list',[MainController::class, 'discount_card_list']);
Route::get('view/remarks_list',[MainController::class, 'remarks_list']);
Route::get('view/expence_head_list',[MainController::class, 'expence_head_list']);
Route::get('view/auto_complete_lines_for_other_report_formats_list',[MainController::class, 'auto_complete_lines_for_other_report_formats_list']);


//workflow
Route::get('workflow/discount_card_booking',[MainController::class, 'discount_card_booking']);
Route::get('workflow/test_booking',[MainController::class, 'testbooking']);
Route::get('workflow/sample_collection',[MainController::class, 'sample_collection']);
Route::get('workflow/sample_management',[MainController::class, 'sample_management']);
Route::get('workflow/sample_receiving_sheet',[MainController::class, 'sample_receiving_sheet']);
Route::get('workflow/sample_out_source',[MainController::class, 'sample_out_source']);
Route::get('workflow/pending_test',[MainController::class, 'pending_test']);
Route::get('workflow/worksheet',[MainController::class, 'worksheet']);
Route::get('workflow/word_sheet_category_wise',[MainController::class, 'word_sheet_category_wise']);
Route::get('workflow/result_sheet',[MainController::class, 'result_sheet']);
Route::get('workflow/result',[MainController::class, 'result']);
Route::get('workflow/report_review',[MainController::class, 'report_review']);
Route::get('workflow/test_reports',[MainController::class, 'test_reports']);


//History
Route::get('history/test_booking',[MainController::class, 'test_booking_history']);
Route::get('history/payment_rec',[MainController::class, 'payment_rec']);
Route::get('history/due_voucher',[MainController::class, 'due_voucher']);
Route::get('history/rider_history',[MainController::class, 'rider_history']);
Route::get('history/worksheet',[MainController::class, 'worksheet']);
Route::get('history/sample_outsource_history',[MainController::class, 'sample_outsource_history']);
Route::get('history/test_booking_edit_delete',[MainController::class, 'test_booking_edit_delete']);
Route::get('history/expence_edit_delete',[MainController::class, 'expence_edit_delete']);
Route::get('history/sample_management_log',[MainController::class, 'sample_management_log']);
Route::get('history/sample_management_sheet',[MainController::class, 'sample_management_sheet']);

//Reports Routes
Route::get('reports/cash',[MainController::class, 'cash_report']);
Route::get('reports/revinue',[MainController::class, 'revinue_report']);
Route::get('reports/discount_cases',[MainController::class, 'discount_case_report']);
Route::get('reports/test_booking_report',[MainController::class, 'test_booking_report_panel_wise']);
Route::get('reports/test_booking_report_dr_wise',[MainController::class, 'test_booking_report_dr_wise']);
Route::get('reports/test_booking_report_test_details',[MainController::class, 'test_booking_report_test_details']);
Route::get('reports/test_booking_report_patient_wise',[MainController::class, 'test_booking_report_patient_wise']);
Route::get('reports/test_booking_report_test_wise',[MainController::class, 'test_booking_report_test_wise']);
Route::get('reports/outgoing_test_booking_report',[MainController::class, 'outgoing_test_booking_report']);
Route::get('reports/sample_outsource_report',[MainController::class, 'sample_outsource_report']);
Route::get('reports/refer_dr_share_list',[MainController::class, 'refer_dr_share_list']);
Route::get('reports/test_booking_delete_report',[MainController::class, 'test_booking_delete_report']);
Route::get('reports/lab_status',[MainController::class, 'lab_status']);
Route::get('reports/lab_status_panel_wise',[MainController::class, 'lab_status_panel_wise']);
Route::get('reports/management_monthly',[MainController::class, 'management_monthly']);
Route::get('reports/management_yearly',[MainController::class, 'management_yearly']);
Route::get('reports/test_booking_report_yearly',[MainController::class, 'test_booking_report_yearly']);
Route::get('reports/profit_loss_monthly',[MainController::class, 'profit_loss_monthly']);
Route::get('reports/profit_loss_yearly',[MainController::class, 'profit_loss_yearly']);
Route::get('reports/due_report',[MainController::class, 'due_report']);
Route::get('reports/due_rec_report',[MainController::class, 'due_rec_report']);
Route::get('reports/lab_workload',[MainController::class, 'lab_workload']);
Route::get('reports/lab_work_load_yearly',[MainController::class, 'lab_work_load_yearly']);
Route::get('reports/outgoing_workload',[MainController::class, 'outgoing_workload']);
Route::get('reports/lab_workload_yearly_panel_wise',[MainController::class, 'lab_workload_yearly_panel_wise']);
Route::get('reports/lab_workload_yearly_department_wise',[MainController::class, 'lab_workload_yearly_department_wise']);
Route::get('reports/lab_workload_yearly_ref_dr_wise',[MainController::class, 'lab_workload_yearly_ref_dr_wise']);
Route::get('reports/lab_workload_yearly_coordinator_wise',[MainController::class, 'lab_workload_yearly_coordinator_wise']);



//Bill Routes
Route::get('bill/new_bill',[MainController::class, 'new_bill']);
Route::get('bill/bill_rec',[MainController::class, 'bill_rec']);





//POST Routes
Route::post('test_registration',[CrudeController::class, 'test_registration'])->name('test.register');

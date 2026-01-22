<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class mainController extends Controller
{
    function test_registration()
    {
        $departents = Department::all();
        return view('registration/test_registration',compact('departents'));
    }
    function paramere_register()
    {
        return view('registration/parameter_register');
    }
    function group_registration()
    {
        return view('registration/group_registration');
    }
    function package_registration()
    {
        return view('registration/package_registration');
    }
    function test_ranges()
    {
        return view('registration/test_ranges');
    }
    function test_result()
    {
        return view('registration/test_result');
    }
    function report_format()
    {
        return view('registration/report_format');
    }
    function panel_registration()
    {
        return view('registration/panel_registration');
    }
    function lab_registration()
    {
        return view('registration/lab_registration');
    }
    function refer_doctor_registration()
    {
        return view('registration/refer_doc_registration');
    }
    function clinic_registration()
    {
        return view('registration/clinic_registration');
    }
    function expense_registration()
    {
        return view('registration/expense_registration');
    }
    function antibiotic_registration()
    {
        return view('registration/antibiotic_registration');
    }    
    function remarks_registration()
    {
        return view('registration/remarks_registration');
    }    
    function auto_complete_lines_for_other_rpt_formats()
    {
        return view('registration/auto_complete_lines_for_other_rpt_formats');
    }    
    //View Panel
    function view_department()
    {
        return view('view_panels/department');
    }
    function test_list()
    {
        return view('view_panels/test_list');
    }
    function test_info()
    {
        return view('view_panels/test_info');
    }
    function parameter_list()
    {
        return view('view_panels/parameter_list');
    }
    function package_list()
    {
        return view('view_panels/package_list');
    }
    function branch_list()
    {
        return view('view_panels/branch_list');
    }
    function panel_list()
    {
        return view('view_panels/panel_list');
    }
    function order_list()
    {
        return view('view_panels/order_list');
    }
    function out_source_lab_list()
    {
        return view('view_panels/out_source_lab_list');
    }
    function refer_dr_list()
    {
        return view('view_panels/refer_dr_list');
    }
    function clinic_list()
    {
        return view('view_panels/clinic_list');
    }
    function admin_patient_list()
    {
        return view('view_panels/admin_patient_list');
    }
    function micro_antibiotics()
    {
        return view('view_panels/micro_antibiotics');
    }
    function discount_card_list()
    {
        return view('view_panels/discount_card_list');
    }
    function remarks_list()
    {
        return view('view_panels/remarks_list');
    }
    function expence_head_list()
    {
        return view('view_panels/expence_head_list');
    }
    function auto_complete_lines_for_other_report_formats_list()
    {
        return view('view_panels/auto_complete_lines_for_other_report_formats_list');
    }

    //Workflow Code here
    function discount_card_booking()
    {
        return view('workflow/discount_card_booking');
    }
    function testbooking()
    {
        return view('workflow/test_booking');
    }
    function sample_collection()
    {
        return view('workflow/sample_collection');
    }
    function sample_management()
    {
        return view('workflow/sample_management');
    }
    function sample_receiving_sheet()
    {
        return view('workflow/sample_receiving_sheet');
    }
    function sample_out_source()
    {
        return view('workflow/sample_out_source');
    }
    function pending_test()
    {
        return view('workflow/pending_test');
    }
    function worksheet()
    {
        return view('workflow/worksheet');
    }
    function word_sheet_category_wise()
    {
        return view('workflow/word_sheet_category_wise');
    }
    function result_sheet()
    {
        return view('workflow/result_sheet');
    }
    function result()
    {
        return view('workflow/result');
    }
    function report_review()
    {
        return view('workflow/report_review');
    }
    function test_reports()
    {
        return view('workflow/test_reports');
    }

    //Test BOOking Functions
    function test_booking_history()
    {
        return view('history/test_booking');
    }
    function payment_rec()
    {
        return view('history/payment_rec');
    }
    function due_voucher()
    {
        return view('history/due_voucher');
    }
    function rider_history()
    {
        return view('history/rider_history');
    }
    function worksheet_history()
    {
        return view('history/worksheet');
    }
    function sample_outsource_history()
    {
        return view('history/sample_outsource_history');
    }
    function test_booking_edit_delete()
    {
        return view('history/test_booking_edit_delete');
    }
    function expence_edit_delete()
    {
        return view('history/expence_edit_delete');
    }
    function sample_management_log()
    {
        return view('history/sample_management_log');
    }
    function sample_management_sheet()
    {
        return view('history/sample_management_sheet');
    }
    //Reports Functions
    function cash_report()
    {
        return view('reports/cash');
    }
    function revinue_report()
    {
        return view('reports/review');
    }
    function discount_case_report()
    {
        return view('reports/discount_cases');
    }
    function test_booking_report_panel_wise()
    {
        return view('reports/test_booking');
    }
    function test_booking_report_dr_wise()
    {
        return view('reports/test_report_refer');
    }
    function test_booking_report_test_details()
    {
        return view('reports/test_booking_report_test_details');
    }
    function test_booking_report_patient_wise()
    {
        return view('reports/test_booking_report_patient_wise');
    }
    function test_booking_report_test_wise()
    {
        return view('reports/test_booking_report_test_wise');
    }
    function outgoing_test_booking_report()
    {
        return view('reports/outgoing_test_booking_report');
    }
    function sample_outsource_report()
    {
        return view('reports/sample_outsource_report');
    }
    function refer_dr_share_list()
    {
        return view('reports/refer_dr_share_list');
    }
    function test_booking_delete_report()
    {
        return view('reports/test_booking_delete_report');
    }
    function lab_status()
    {
        return view('reports/lab_status');
    }
    function lab_status_panel_wise()
    {
        return view('reports/lab_status_panel_wise');
    }
    function management_monthly()
    {
        return view('reports/management/management_monthly');
    }
    function management_yearly()
    {
        return view('reports/management/management_yearly');
    }
    function test_booking_report_yearly()
    {
        return view('reports/management/test_booking_report_yearly');
    }
    function profit_loss_monthly()
    {
        return view('reports/profit_loss/profit_loss_monthly');
    }
    function profit_loss_yearly()
    {
        return view('reports/profit_loss/profit_loss_yearly');
    }
    function due_report()
    {
        return view('reports/due/due_report');
    }
    function due_rec_report()
    {
        return view('reports/due/due_rec_report');
    }
    function lab_workload()
    {
        return view('reports/workload/lab_workload');
    }
    function lab_work_load_yearly()
    {
        return view('reports/workload/lab_work_load_yearly');
    }
    function outgoing_workload()
    {
        return view('reports/workload/outgoing_workload');
    }
    function lab_workload_yearly_panel_wise()
    {
        return view('reports/workload/lab_workload_yearly_panel_wise');
    }
    function lab_workload_yearly_department_wise()
    {
        return view('reports/workload/lab_workload_yearly_department_wise');
    }
    function lab_workload_yearly_ref_dr_wise()
    {
        return view('reports/workload/lab_workload_yearly_ref_dr_wise');
    }
    function lab_workload_yearly_coordinator_wise()
    {
        return view('reports/workload/lab_workload_yearly_coordinator_wise');
    }

    //Bill Functions
    function new_bill()
    {
        return view('bill/new_bill');
    }
    function bill_rec()
    {
        return view('bill/bill_rec');
    }
    
    

    
}

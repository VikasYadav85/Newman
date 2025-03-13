<?php

namespace App\Http\Controllers;

use App\Models\project_task_overview;
use Illuminate\Http\Request;
use App\Models\ProjectTaskModel;
use App\Models\ProjectMaster;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Session;
use PDF;    

class ProjectSummeryReportController extends Controller
{
    
    public function index()
     {
        $project_type = DB::table('tbl_project_masters')
          ->select('tbl_project_masters.*')->get();
  
        $project_phase = DB::table('tbl_project_task_header')
          ->leftjoin('tbl_project_masters','tbl_project_task_header.project_id','=','tbl_project_masters.id')
          ->leftjoin('tbl_project_masters_details','tbl_project_masters.id','=','tbl_project_masters_details.header_id')
          ->select('tbl_project_masters_details.phases_title','tbl_project_masters.project_no')->first(); 
    
        $details=DB::table('tbl_project_task_details')
          ->leftjoin('tbl_project_employees','tbl_project_task_details.assign_id','=','tbl_project_employees.id')
          ->select('tbl_project_task_details.*','tbl_project_employees.emp_code','tbl_project_employees.emp_name')->get();
   

        return view('Project_Master.project_summery_report',compact('project_type','project_phase','details'));

    }

    public function get_project_summery_report($project)
    {
           
             $result = DB::table('tbl_project_masters')
                 ->leftjoin('tbl_user', 'tbl_project_masters.created_user', '=', 'tbl_user.id')
                 ->select('tbl_project_masters.*','tbl_user.first_name','tbl_user.last_name')
                 ->where('tbl_project_masters.id',$project)->get()->first();
            
             if ($result)
              {
                 
                  $response = [
                      'result' => $result,
                      
                  ];
               
                  return response()->json($response);
              }
             else
              {
                  $response = [
                      'result' => '',
                      
                  ];
                  return response()->json($response);
              }
    }


     
    public function get_summery_report_supplier_payment($project)
    {
             $project_phase = DB::table('vendor_payment_header')
                 ->leftjoin('vendor_payment_details', 'vendor_payment_header.id', '=', 'vendor_payment_details.header_id')
                 ->leftjoin('tbl_supplier', 'vendor_payment_header.supplier_id', '=', 'tbl_supplier.id')
                 ->leftjoin('tbl_project_masters', 'vendor_payment_details.project_master', '=', 'tbl_project_masters.id')
                 ->select('tbl_supplier.supplier_name','vendor_payment_details.header_id',DB::raw('sum(vendor_payment_details.paid_amount) as paid_amount'))
                 ->where('vendor_payment_details.project_master', $project)
                 ->groupBy('vendor_payment_header.supplier_id')
                 ->get();
              
                 $value=0;
               $table = '<table class="table table-bordered">';
               $table .= '<thead >';
               $table .= '<tr >';
               $table .= '<th>Supplier Name</th>
                          <th>Amount</th>';
               
               $table .= '</tr>';
               $table .= '</thead>';
               $table .= '<tbody>';

              foreach ($project_phase as $key => $project_phase_data) 
                {
                   
                   $table .= '<tr>';
                   $table .= '<td>' . $project_phase_data->supplier_name . '</td>
                              <td class="text-right">' . number_format($project_phase_data->paid_amount,2) . '</td>';
                   $table .= '</tr>';
                    
                   $value +=$project_phase_data->paid_amount;
                  }
                    
                  $table .= '<tr>';
                  $table .= '<td colspan="1" class="text-right">Total</td>
                             <td class="text-right">'.number_format($value,2).' </td>';
                  $table .= '</tr>';
                  
                  $table .= '</tbody>';
                  $table .= '</table>';
            
               return response($table);

         }
 
          public function get_supplier_payment_overdue($project)
          {
            
            $get_data =DB::table('tbl_purchase_outstanding')				
                ->leftJoin('tbl_supplier', 'tbl_purchase_outstanding.supplier_id', '=', 'tbl_supplier.id')
                ->leftJoin('tbl_good_receipt_note_header', 'tbl_purchase_outstanding.grn_id', '=', 'tbl_good_receipt_note_header.id')
                ->leftjoin('tbl_project_masters', 'tbl_good_receipt_note_header.project_master', '=', 'tbl_project_masters.id')
                ->select(DB::raw('sum(tbl_purchase_outstanding.amount_outstanding) as amount_outstanding'),'tbl_supplier.supplier_name')
                ->where('tbl_good_receipt_note_header.project_master', '=',$project)
                ->groupBy('tbl_purchase_outstanding.supplier_id')
                ->get();
		           
                $value=0;
                $table = '<table class="table table-bordered">';
                $table .= '<thead >';
                $table .= '<tr>';
                $table .= ' 
                           <th>Supplier Name</th>
                           <th>Amount</th>
                           ';
                
                $table .= '</tr>';
                $table .= '</thead>';
                $table .= '<tbody>';
 
               foreach ($get_data as $key => $grn_data) 
                 {
                     
                    $table .= '<tr>';
                    $table .= '<td>'.  $grn_data->supplier_name . ' </td>
                               <td class="text-right"> '. number_format($grn_data->amount_outstanding,2) . '</td>';
                    $table .= '</tr>';
                     
                    $value +=$grn_data->amount_outstanding;
                  }
                    
                  $table .= '<tr>';
                  $table .= '<td colspan="1" class="text-right">Total</td>
                             <td class="text-right">'.number_format($value,2).' </td>';
                  $table .= '</tr>';
                  
                  $table .= '</tbody>';
                  $table .= '</table>';
             
                return response($table);
          }
 
        public function get_expense_summery_report($project)
         {
               
            $get_data=DB::table('tbl_project_expenses') 
                 ->leftJoin('tbl_expense_type','tbl_project_expenses.project_type_id', '=', 'tbl_expense_type.id')
                 ->select('tbl_project_expenses.id',DB::raw('sum(tbl_project_expenses.expense_amount) as expense_amount'),'tbl_expense_type.expense_name','tbl_project_expenses.project_type_id')
                 ->where('tbl_project_expenses.supplier_id', '=',$project)
                 ->GroupBy('tbl_project_expenses.project_type_id')
                 ->get();  
            
                 $value=0;
                $table = '<table class="table table-bordered">';
                $table .= '<thead >';
                $table .= '<tr >';
                $table .= '<th>Expense Type</th>
                           <th>Expense Amount</th>
                           ';
                
                $table .= '</tr>';
                $table .= '</thead>';
                $table .= '<tbody>';
 
               foreach ($get_data as $key => $expense_data) 
                 {
                     
                    $table .= '<tr>';
                    $table .= '<td>'.$expense_data->expense_name.' </td>
                               <td style="text-align:right;"> '.number_format($expense_data->expense_amount,2).'</td>
                              '
                               ;
                    $table .= '</tr>';
                     
                    $value +=$expense_data->expense_amount;
                }
                  
                $table .= '<tr>';
                $table .= '<td colspan="1" class="text-right">Total</td>
                           <td class="text-right">'.number_format($value,2).' </td>';
                $table .= '</tr>';
                
                $table .= '</tbody>';
                $table .= '</table>';
             
                return response($table);

                 
         }
 
         public function get_project_cost_overview($project)
         {
               
                $get_data = DB::table('tbl_project_masters')
                  ->select('tbl_project_masters.total_phase_cost')
                  ->where('tbl_project_masters.id',$project)
                  ->get();
                
                $get_expense=DB::table('tbl_project_expenses') 
                  ->select(DB::raw('sum(tbl_project_expenses.expense_amount) as expense_amount') )
                  ->where('tbl_project_expenses.supplier_id', '=',$project)
                  ->groupBy('tbl_project_expenses.supplier_id')
                  ->get();

                $project_phase = DB::table('vendor_payment_header')
                  ->leftjoin('vendor_payment_details', 'vendor_payment_header.id', '=', 'vendor_payment_details.header_id')
                  ->leftjoin('tbl_project_masters', 'vendor_payment_details.project_master', '=', 'tbl_project_masters.id')
                  ->select(DB::raw('sum(vendor_payment_details.paid_amount) as paid_amount'))
                  ->where('vendor_payment_details.project_master', $project)
                  ->groupBy('vendor_payment_header.supplier_id')
                  ->get();

                $get_over =DB::table('tbl_purchase_outstanding')				
                  ->leftJoin('tbl_good_receipt_note_header', 'tbl_purchase_outstanding.grn_id', '=', 'tbl_good_receipt_note_header.id')
                  ->leftjoin('tbl_project_masters', 'tbl_good_receipt_note_header.project_master', '=', 'tbl_project_masters.id')
                  ->select(DB::raw('sum(tbl_purchase_outstanding.amount_outstanding) as amount_outstanding'))
                  ->where('tbl_good_receipt_note_header.project_master', '=',$project)
                  ->groupBy('tbl_purchase_outstanding.supplier_id')
                  ->get();

                $value1=0;
                $expense_amount=0;
                $paid_amount=0;
                $amount_outstanding=0;
                
                $table = '<table class="table table-bordered">';
                $table .= '<thead >';
                $table .= '<tr >';
                $table .= ' <th>Particular </th>
                            <th>Amount</th>';
                $table .= '</tr>';
                $table .= '</thead>';
                $table .= '<tbody>';
                if(count($get_data) > 0){
               foreach ($get_data as $key => $payment_data) 
                 {
                     
                    $table .= '<tr>';
                    $table .= '<td>Project Cost</td>
                               <td style="text-align:right;"> '.number_format($payment_data->total_phase_cost,2).'</td>';
                    $table .= '</tr>';
                    $value1 +=$payment_data->total_phase_cost;
                 }
                }
                else{
                 
                    $table .= '<tr>';
                    $table .= '<td>Project Cost</td>
                               <td style="text-align:right;"> 0.00</td>';
                    $table .= '</tr>';
                    $value1 =0;
                }

              if(count($get_expense) > 0){
               foreach ($get_expense as $key => $payment_expense) 
                 {
                     
                    $table .= '<tr>';
                    $table .= '<td>Total Expense</td>
                               <td style="text-align:right;"> '.number_format($payment_expense->expense_amount,2).'</td>';
                    $table .= '</tr>';
                   $expense_amount +=$payment_expense->expense_amount;
                 }
                }
                else{
                 
                  $table .= '<tr>';
                  $table .= '<td>Total Expense</td>
                             <td style="text-align:right;">0.00</td>';
                  $table .= '</tr>';
                  $expense_amount =0;
                }

              if(count($project_phase) > 0){
               foreach ($project_phase as $key => $payment_phase) 
                 {
                     
                      $table .= '<tr>';
                      $table .= '<td>Total Purchase </td>
                                <td style="text-align:right;"> '.number_format($payment_phase->paid_amount,2).'</td>';
                      $table .= '</tr>';
                      $paid_amount +=$payment_phase->paid_amount;
                 }
                }
                else{
                 
                  $table .= '<tr>';
                  $table .= '<td>Total Purchase </td>
                            <td style="text-align:right;">0.00</td>';
                  $table .= '</tr>';
                  $paid_amount =0;
                }

                if(count($get_over) > 0){

               foreach ($get_over as $key => $payment_over) 
                {
                     
                      $table .= '<tr>';
                      $table .= '<td>Total Liability </td>
                                <td style="text-align:right;"> '.number_format($payment_over->amount_outstanding,2).'</td>';
                      $table .= '</tr>';
                      $amount_outstanding +=$payment_over->amount_outstanding;
                }
              }
              else{
               
                $table .= '<tr>';
                $table .= '<td>Total Liability </td>
                          <td style="text-align:right;">0.00</td>';
                $table .= '</tr>';
                $amount_outstanding  =0;
              }

                  $total=0;
                  $total =($value1 - $expense_amount - $paid_amount - $amount_outstanding);
                  $table .= '<tr>';
                  $table .= '<td colspan="1" class="text-right">Total</td>
                             <td class="text-right">'.$total.' </td>';
                  $table .= '</tr>';

                $table .= '</tbody>';
                $table .= '</table>';
             
                return response($table);

         }
  
      public function project_summery_report_pdf($project)
       {
            $get_data = DB::table('tbl_project_masters')
              ->leftjoin('tbl_company', 'tbl_project_masters.company_id', '=', 'tbl_company.id')
              ->leftjoin('tbl_user', 'tbl_project_masters.created_user', '=', 'tbl_user.id')
              ->select('tbl_project_masters.*','tbl_user.first_name','tbl_user.last_name','tbl_company.company_name','tbl_company.address as c_address','tbl_company.email_id','tbl_company.company_logo','tbl_company.company_tin_no','tbl_company.contact_no as c_contact_no')
              ->where('tbl_project_masters.id',$project)->get()->first();

            $get_expense=DB::table('tbl_project_expenses') 
                 ->leftJoin('tbl_expense_type','tbl_project_expenses.project_type_id', '=', 'tbl_expense_type.id')
                 ->select('tbl_project_expenses.id',DB::raw('sum(tbl_project_expenses.expense_amount) as expense_amount'),'tbl_expense_type.expense_name','tbl_project_expenses.project_type_id')
                 ->where('tbl_project_expenses.supplier_id', '=',$project)
                 ->GroupBy('tbl_project_expenses.project_type_id')
                 ->get(); 

            $project_phase = DB::table('vendor_payment_header')
                 ->leftjoin('vendor_payment_details', 'vendor_payment_header.id', '=', 'vendor_payment_details.header_id')
                 ->leftjoin('tbl_supplier', 'vendor_payment_header.supplier_id', '=', 'tbl_supplier.id')
                 ->leftjoin('tbl_project_masters', 'vendor_payment_details.project_master', '=', 'tbl_project_masters.id')
                 ->select('tbl_supplier.supplier_name','vendor_payment_details.header_id',DB::raw('sum(vendor_payment_details.paid_amount) as paid_amount'))
                 ->where('vendor_payment_details.project_master', $project)
                 ->groupBy('vendor_payment_header.supplier_id')
                 ->get();

            $get_overdue =DB::table('tbl_purchase_outstanding')				
                 ->leftJoin('tbl_supplier', 'tbl_purchase_outstanding.supplier_id', '=', 'tbl_supplier.id')
                 ->leftJoin('tbl_good_receipt_note_header', 'tbl_purchase_outstanding.grn_id', '=', 'tbl_good_receipt_note_header.id')
                 ->leftjoin('tbl_project_masters', 'tbl_good_receipt_note_header.project_master', '=', 'tbl_project_masters.id')
                 ->select(DB::raw('sum(tbl_purchase_outstanding.amount_outstanding) as amount_outstanding'),'tbl_supplier.supplier_name')
                 ->where('tbl_good_receipt_note_header.project_master', '=',$project)
                 ->groupBy('tbl_purchase_outstanding.supplier_id')
                 ->get();
              
                 
                 $get_pdf_data = DB::table('tbl_project_masters')
                  ->select('tbl_project_masters.total_phase_cost')
                  ->where('tbl_project_masters.id',$project)
                  ->get();
                
                $get_pdf_expense=DB::table('tbl_project_expenses') 
                  ->select(DB::raw('sum(tbl_project_expenses.expense_amount) as expense_amount') )
                  ->where('tbl_project_expenses.supplier_id', '=',$project)
                  ->groupBy('tbl_project_expenses.supplier_id')
                  ->get();

                $project_pdf_phase = DB::table('vendor_payment_header')
                  ->leftjoin('vendor_payment_details', 'vendor_payment_header.id', '=', 'vendor_payment_details.header_id')
                  ->leftjoin('tbl_project_masters', 'vendor_payment_details.project_master', '=', 'tbl_project_masters.id')
                  ->select(DB::raw('sum(vendor_payment_details.paid_amount) as paid_amount'))
                  ->where('vendor_payment_details.project_master', $project)
                  ->groupBy('vendor_payment_header.supplier_id')
                  ->get();

                $get_pdf_over =DB::table('tbl_purchase_outstanding')				
                  ->leftJoin('tbl_good_receipt_note_header', 'tbl_purchase_outstanding.grn_id', '=', 'tbl_good_receipt_note_header.id')
                  ->leftjoin('tbl_project_masters', 'tbl_good_receipt_note_header.project_master', '=', 'tbl_project_masters.id')
                  ->select(DB::raw('sum(tbl_purchase_outstanding.amount_outstanding) as amount_outstanding'))
                  ->where('tbl_good_receipt_note_header.project_master', '=',$project)
                  ->groupBy('tbl_purchase_outstanding.supplier_id')
                  ->get();

              $pdf=PDF::loadView('export.pdf.project_summery_report_pdf',compact('get_data','get_expense','project_phase','get_overdue','get_pdf_data','get_pdf_expense','project_pdf_phase','get_pdf_over'));
            
              return  $pdf->download('project_summery_report_pdf.pdf'); 
       }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
use App\Models\GLMasterModel;
use App\Models\LoginDetailsModels;
use App\Models\JournalEntryHeaderModel;
use App\Models\JournalEntryDetailsModel;
 
use App\Exports\PurchaseInvoiceVerificationExport;
use App\Exports\FinanceCustomerStatementExportPdf;
use Yajra\Datatables\Datatables;
use Maatwebsite\Excel\Facades\Excel;
use PDF; 
use Session;
  
class FinanceCustomerStatementController extends Controller
{
    public function view()
    {
      $role=login_role_info();
       
      if($role->is_route_access==1)
      {
        $glmaster = DB::select("SELECT  gl_customer.id,tbl_customer.customer_name,
          tbl_customer.customer_code 
          
          FROM `tbl_gl_master` as gl_customer 
          JOIN tbl_customer on gl_customer.customer_gl = tbl_customer.id
          WHERE gl_customer.id AND tbl_customer.id in(".$role->route_id.")");
          
      }
      else{
        $glmaster = DB::select("SELECT  gl_customer.id,tbl_customer.customer_name,
          tbl_customer.customer_code 
          
          FROM `tbl_gl_master` as gl_customer 
          JOIN tbl_customer on gl_customer.customer_gl = tbl_customer.id
          WHERE gl_customer.id ");
      }
     
    //dd($glmaster);
		return view('Finace_Transaction.Account_Receivable.finance_customer_statement',compact('glmaster'));

    }
    public function get_finance_customer_statement($type,$fromdate,$todate)
    {
        //dd($type,$fromdate,$todate);
        $final_data = array();
        $final_total_d = 0;
        $final_total_c = 0;
  
        $journal_details = DB::table('tbl_journal_entry_details')
        ->Join('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
        ->select('tbl_journal_entry_details.id as cus_id',
        'tbl_journal_entry_header.journal_code as refrence_code',
        'tbl_journal_entry_header.journal_date as date',
        'tbl_journal_entry_details.post_reference as description',
        'tbl_journal_entry_details.debit as debit',
        'tbl_journal_entry_details.credit as credit', 
        'tbl_journal_entry_header.transaction_source as reference_type',
        'tbl_journal_entry_header.transaction_code as transaction_code',
        'tbl_journal_entry_header.transaction_id as transaction_id')
       ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
       ->where('tbl_journal_entry_details.gl_id',$type) 
       ->where('tbl_journal_entry_header.status','approved'); 
      // ->get(); 
      $credit_customer_details = DB::table('tbl_credit_note_customer_details')
      ->Join('tbl_credit_note_customer_header', 'tbl_credit_note_customer_details.header_id', '=', 'tbl_credit_note_customer_header.id') 
      ->select('tbl_credit_note_customer_details.id as cus_id',
      'tbl_credit_note_customer_header.cnc_code as refrence_code',
      'tbl_credit_note_customer_header.cnc_date as date',
      'tbl_credit_note_customer_header.remark as description',
      'tbl_credit_note_customer_details.debit as debit',
      'tbl_credit_note_customer_details.credit as credit',
      'tbl_credit_note_customer_header.transaction_source as reference_type',
      'tbl_credit_note_customer_header.transaction_code as transaction_code',
      'tbl_credit_note_customer_header.transaction_id as transaction_id')
     ->whereBetween(DB::raw("(STR_TO_DATE(tbl_credit_note_customer_details.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
     ->where('tbl_credit_note_customer_details.gl_id',$type)
     ->where('tbl_credit_note_customer_header.status','approved');

     $debit_customer_details = DB::table('tbl_debit_not_customer_details')
     ->Join('tbl_debit_not_customer_header', 'tbl_debit_not_customer_details.header_id', '=', 'tbl_debit_not_customer_header.id') 
     ->select('tbl_debit_not_customer_details.id as cus_id',
     'tbl_debit_not_customer_header.dnc_code as refrence_code',
     'tbl_debit_not_customer_header.dnc_date as date',
     'tbl_debit_not_customer_header.remark as description',
     'tbl_debit_not_customer_details.debit as debit',
     'tbl_debit_not_customer_details.credit as credit',
     'tbl_debit_not_customer_header.transaction_source as reference_type',
     'tbl_debit_not_customer_header.transaction_code as transaction_code',
     'tbl_debit_not_customer_header.transaction_id as transaction_id')
    ->whereBetween(DB::raw("(STR_TO_DATE(tbl_debit_not_customer_details.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
    ->where('tbl_debit_not_customer_details.gl_id',$type)
    ->where('tbl_debit_not_customer_header.status','approved');

     $credit_cus_vender_details = DB::table('tbl_reversal_journal_entry_details')
     ->Join('tbl_reversal_journal_entries', 'tbl_reversal_journal_entry_details.header_id', '=', 'tbl_reversal_journal_entries.id')
     ->leftJoin('tbl_journal_entry_header','tbl_reversal_journal_entries.jv_entry', '=', 'tbl_journal_entry_header.id')
     ->select('tbl_reversal_journal_entry_details.id as cus_id',
     'tbl_reversal_journal_entries.reversal_jv_code as refrence_code',
     'tbl_reversal_journal_entries.reversal_jv_date as date',
     'tbl_reversal_journal_entries.remark as description',
     'tbl_reversal_journal_entry_details.debit as debit',
     'tbl_reversal_journal_entry_details.credit as credit', 
      'tbl_journal_entry_header.transaction_source as reference_type',
      'tbl_journal_entry_header.transaction_code as transaction_code',
      'tbl_journal_entry_header.transaction_id as transaction_id')
    ->whereBetween(DB::raw("(STR_TO_DATE(tbl_reversal_journal_entry_details.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
    ->where('tbl_reversal_journal_entry_details.gl_id',$type)
    ->where('tbl_reversal_journal_entries.status','approved')
        
      ->unionAll($journal_details) 
      ->unionAll($credit_customer_details) 
      ->unionAll($debit_customer_details)    
      ->orderBy('date', 'asc')
      ->get();
      //  dd($credit_cus_vender_details);
        /*  foreach($credit_cus_vender_details as $key => $final_statement){
            //dd($credit_cus_vender_details); 
            $final_data['cus_id'][$key] = $final_statement->cus_id;
            $final_data['refrence_code'][$key]  = $final_statement->refrence_code;
            $final_data['date'][$key]  = $final_statement->date;
            $final_data['description'][$key]  = $final_statement->description;
            $final_data['debit'][$key]  = $final_statement->debit;
            $final_data['credit'][$key]  = $final_statement->credit;
            $final_total_d += $final_statement->debit;	
            $final_total_c += $final_statement->credit;	
           
         } */

          //dd($final_total_c);

         $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
         <thead class='bg-secondary text-white'> 	
         <tr style=' color: white; background-color: #00000f;'>
         <th style='min-width: 150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Transaction No</th>
         <th style='min-width: 150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Transaction Date </th>
         <th style='min-width: 150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'> Reference</th>
         <th style='min-width: 150px; text-align:right;' class='text-justify tfont-weight-bold  text-left'>Debit</th>
         <th style='min-width: 150px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Credit</th>
         <th style='min-width: 150px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Balance</th>
         <th style='min-width: 70px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Balance Type</th> 
          </tr>
          </thead>
         ";
         
         
                $total_credit=0;
                $total_debit=0;

                $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')
                                                 ->where('status','active')
                                                 ->whereDate('created_at',$fromdate)
                                                 ->where('gl_id',$type)->first();
               
               if($opening_balance1!=''){
                  $opening_balance=$opening_balance1->nu_open_amount;
                  $accounttype=$opening_balance1->ch_open_type;
                }else{
                    $opening_balance=0;
                    $accounttype='Cr';
                }
                
                $html .="<tr>
                <td class='font-weight-bold  text-left ' > </td> 
                <td class='font-weight-bold  text-left ' > </td> 
                <td class='font-weight-bold  text-left ' >Opening Balance</td> 
                <td class='font-weight-bold  text-right ' ></td> 
                <td class='font-weight-bold  text-right ' ></td> 
                <td class='font-weight-bold  text-right ' >".number_format($opening_balance,2)."</td> 
                <td class='font-weight-bold  text-left ' >".$accounttype."</td> 
                </tr>
                
                ";
                
               foreach($credit_cus_vender_details as $cs_details){
                 if($cs_details->debit){
                     if($accounttype=='Cr'){
                        $clb = $opening_balance-$cs_details->debit;
                        $accounttype=($clb>0 ? 'Cr':'Dr');
                     }else{
                        $clb = $opening_balance+$cs_details->debit;
                        
                     }
                 }
                 else{
                       if($accounttype=='Cr'){
                         $clb = $opening_balance+$cs_details->credit;
                        
                    }else{
                          $clb = $opening_balance-$cs_details->credit;
                          $accounttype=($clb>0 ? 'Dr':'Cr');

                       }

                 }
 
                 $total_credit+=$cs_details->credit;
                 $total_debit+=$cs_details->debit;
                 $opening_balance=abs($clb);
                 $html .="<tr>  ";
                 $html .="
                 <td class='font-weight-bold  text-left ' >".($cs_details->transaction_code ? $cs_details->transaction_code : ($cs_details->refrence_code))."</td> 
                      <td class='font-weight-bold  text-left ' >".(date("d-m-Y",strtotime($cs_details->date)))."</td> 
                 <td class='font-weight-bold  text-left ' >".$cs_details->description."</td> 
                 <td class='font-weight-bold  text-right ' >".number_format($cs_details->debit,2)."</td> 
                 <td class='font-weight-bold  text-right ' >".number_format($cs_details->credit,2)."</td> 
                 <td class='font-weight-bold  text-right ' >".number_format(abs($clb),2)."</td> 
                 <td class='font-weight-bold  text-left ' >".$accounttype."</td> 
                 </tr>
                 
                 ";
                  
               }
           
               $html .="<tr> 
                          <th colspan='3' class='font-weight-bold  text-right '><b>Total</b></th>
                          <th class='font-weight-bold  text-right ' ><b>".number_format($total_debit,2)."</b></th>
                          <th class='font-weight-bold  text-right ' ><b>".number_format($total_credit,2)."</b></th>
                          <th class='font-weight-bold  text-right ' ><b>".number_format($opening_balance,2)."</b></th>
                          <th class='font-weight-bold  text-left ' ><b>".$accounttype."</b></th>
                        
                        </tr>";
                        
               $html .="</tbody>
               </table>";
             $return['html'] = $html;
             echo json_encode($return);die;
       
       }
  
    
       public function finance_customer_statement_pdf(Request $request)
       {
        // dd($request);
        $final_data = array();
        $final_total_d = 0;
        $final_total_c = 0; 
        $final_data_cust = array();

        $get_customer_details = DB::table('tbl_gl_master')
        ->leftJoin('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
        ->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
        ->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id') 
        ->leftJoin('tbl_company', 'tbl_customer.company_id', '=', 'tbl_company.id') 
        ->leftJoin('tbl_city as city', 'tbl_company.city_id', '=', 'city.id')
        ->leftJoin('tbl_country as country', 'tbl_company.country_id', '=', 'country.id') 
        ->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.customer_name','tbl_customer.address','tbl_customer.contact_no as customer_contact_no','tbl_customer.email',
                  'tbl_city.city_name','tbl_country.country_name','tbl_customer.company_id','tbl_company.company_name',
                  'tbl_company.address as company_add','tbl_company.email_id','tbl_company.contact_no','tbl_company.company_tin_no','tbl_company.pincode',
                  'city.city_name as ci_name','country.country_name as cou_name')
        ->where('tbl_gl_master.id', $request->report_type1)
        ->get();
 
        //   $get_customer_details = DB::table('tbl_gl_master')
        //   ->Join('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
        //   ->Join('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
        //   ->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id') 
        // ->leftJoin('tbl_company', 'tbl_customer.company_id', '=', 'tbl_company.id') 
        // ->leftJoin('tbl_city as city', 'tbl_company.city_id', '=', 'city.id')
        // ->leftJoin('tbl_country as country', 'tbl_company.country_id', '=', 'country.id') 
        //   ->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.customer_name','tbl_customer.address',
        //   'tbl_city.city_name','tbl_country.country_name','tbl_customer.company_id','tbl_company.company_name',
        //   'tbl_company.address as company_add','tbl_company.email_id','tbl_company.contact_no','tbl_company.company_tin_no','tbl_company.pincode',
        //   'city.city_name as ci_name','country.country_name as cou_name')
        //    ->where('tbl_gl_master.id',$request->report_type1)
        //  ->get();
        // dd($get_customer_details);
       
        /* $journal_details = DB::table('tbl_journal_entry_details')
        ->Join('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
        ->select('tbl_journal_entry_details.id as cus_id',
        'tbl_journal_entry_header.journal_code as refrence_code',
        'tbl_journal_entry_header.journal_date as date',
        'tbl_journal_entry_header.remark as description',
        'tbl_journal_entry_details.debit as debit',
        'tbl_journal_entry_details.credit as credit',  
        'tbl_journal_entry_header.transaction_source as reference_type',
        'tbl_journal_entry_header.transaction_code as transaction_code',
        'tbl_journal_entry_header.transaction_id as transaction_id')
        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1]) 
        ->where('tbl_journal_entry_details.gl_id',$request->report_type1)
       ->where('tbl_journal_entry_header.status','approved'); 
        
      $credit_customer_details = DB::table('tbl_credit_note_customer_details')
      ->Join('tbl_credit_note_customer_header', 'tbl_credit_note_customer_details.header_id', '=', 'tbl_credit_note_customer_header.id') 
      ->select('tbl_credit_note_customer_details.id as cus_id',
      'tbl_credit_note_customer_header.cnc_code as refrence_code',
      'tbl_credit_note_customer_header.cnc_date as date',
      'tbl_credit_note_customer_header.remark as description',
      'tbl_credit_note_customer_details.debit as debit',
      'tbl_credit_note_customer_details.credit as credit',
      'tbl_credit_note_customer_header.transaction_source as reference_type',
      'tbl_credit_note_customer_header.transaction_code as transaction_code',
      'tbl_credit_note_customer_header.transaction_id as transaction_id')
     ->whereBetween(DB::raw("(STR_TO_DATE(tbl_credit_note_customer_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1])
     ->where('tbl_credit_note_customer_details.gl_id',$request->report_type1)
     ->where('tbl_credit_note_customer_header.status','approved');

     $debit_customer_details = DB::table('tbl_debit_not_customer_details')
     ->Join('tbl_debit_not_customer_header', 'tbl_debit_not_customer_details.header_id', '=', 'tbl_debit_not_customer_header.id') 
     ->select('tbl_debit_not_customer_details.id as cus_id',
     'tbl_debit_not_customer_header.dnc_code as refrence_code',
     'tbl_debit_not_customer_header.dnc_date as date',
     'tbl_debit_not_customer_header.remark as description',
     'tbl_debit_not_customer_details.debit as debit',
     'tbl_debit_not_customer_details.credit as credit',
     'tbl_debit_not_customer_header.transaction_source as reference_type',
     'tbl_debit_not_customer_header.transaction_code as transaction_code',
     'tbl_debit_not_customer_header.transaction_id as transaction_id')
    ->whereBetween(DB::raw("(STR_TO_DATE(tbl_debit_not_customer_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1])
    ->where('tbl_debit_not_customer_details.gl_id',$request->report_type1)
    ->where('tbl_debit_not_customer_header.status','approved');

     $credit_cus_vender_details = DB::table('tbl_reversal_journal_entry_details')
     ->Join('tbl_reversal_journal_entries', 'tbl_reversal_journal_entry_details.header_id', '=', 'tbl_reversal_journal_entries.id')
     ->leftJoin('tbl_journal_entry_header','tbl_reversal_journal_entries.jv_entry', '=', 'tbl_journal_entry_header.id') 
     ->select('tbl_reversal_journal_entry_details.id as cus_id',
     'tbl_reversal_journal_entries.reversal_jv_code as refrence_code',
     'tbl_reversal_journal_entries.reversal_jv_date as date',
     'tbl_reversal_journal_entries.remark as description',
     'tbl_reversal_journal_entry_details.debit as debit',
     'tbl_reversal_journal_entry_details.credit as credit',
     'tbl_journal_entry_header.transaction_source as reference_type',
     'tbl_journal_entry_header.transaction_code as transaction_code',
     'tbl_journal_entry_header.transaction_id as transaction_id')
      ->whereBetween(DB::raw("(STR_TO_DATE(tbl_reversal_journal_entry_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1])
     ->where('tbl_reversal_journal_entry_details.gl_id',$request->report_type1)
     ->where('tbl_reversal_journal_entries.status','approved')  
      ->unionAll($journal_details) 
      ->unionAll($credit_customer_details) 
      ->unionAll($debit_customer_details)   
      ->orderBy('date', 'asc')
      ->get(); */

      $journal_details = DB::table('tbl_journal_entry_details')
      ->Join('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
      ->select('tbl_journal_entry_details.id as cus_id',
      'tbl_journal_entry_header.journal_code as refrence_code',
      'tbl_journal_entry_header.journal_date as date',
      'tbl_journal_entry_header.remark as description',
      'tbl_journal_entry_details.debit as debit',
      'tbl_journal_entry_details.credit as credit', 
      'tbl_journal_entry_header.transaction_source as reference_type',
      'tbl_journal_entry_header.transaction_code as transaction_code',
      'tbl_journal_entry_header.transaction_id as transaction_id')
     ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1])
     ->where('tbl_journal_entry_details.gl_id',$request->report_type1) 
     ->where('tbl_journal_entry_header.status','approved'); 
    // ->get(); 
    $credit_customer_details = DB::table('tbl_credit_note_customer_details')
    ->Join('tbl_credit_note_customer_header', 'tbl_credit_note_customer_details.header_id', '=', 'tbl_credit_note_customer_header.id') 
    ->select('tbl_credit_note_customer_details.id as cus_id',
    'tbl_credit_note_customer_header.cnc_code as refrence_code',
    'tbl_credit_note_customer_header.cnc_date as date',
    'tbl_credit_note_customer_header.remark as description',
    'tbl_credit_note_customer_details.debit as debit',
    'tbl_credit_note_customer_details.credit as credit',
    'tbl_credit_note_customer_header.transaction_source as reference_type',
    'tbl_credit_note_customer_header.transaction_code as transaction_code',
    'tbl_credit_note_customer_header.transaction_id as transaction_id')
   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_credit_note_customer_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1])
   ->where('tbl_credit_note_customer_details.gl_id',$request->report_type1)
   ->where('tbl_credit_note_customer_header.status','approved');

   $debit_customer_details = DB::table('tbl_debit_not_customer_details')
   ->Join('tbl_debit_not_customer_header', 'tbl_debit_not_customer_details.header_id', '=', 'tbl_debit_not_customer_header.id') 
   ->select('tbl_debit_not_customer_details.id as cus_id',
   'tbl_debit_not_customer_header.dnc_code as refrence_code',
   'tbl_debit_not_customer_header.dnc_date as date',
   'tbl_debit_not_customer_header.remark as description',
   'tbl_debit_not_customer_details.debit as debit',
   'tbl_debit_not_customer_details.credit as credit',
   'tbl_debit_not_customer_header.transaction_source as reference_type',
   'tbl_debit_not_customer_header.transaction_code as transaction_code',
   'tbl_debit_not_customer_header.transaction_id as transaction_id')
  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_debit_not_customer_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1])
  ->where('tbl_debit_not_customer_details.gl_id',$request->report_type1)
  ->where('tbl_debit_not_customer_header.status','approved');

   $credit_cus_vender_details = DB::table('tbl_reversal_journal_entry_details')
   ->Join('tbl_reversal_journal_entries', 'tbl_reversal_journal_entry_details.header_id', '=', 'tbl_reversal_journal_entries.id')
   ->leftJoin('tbl_journal_entry_header','tbl_reversal_journal_entries.jv_entry', '=', 'tbl_journal_entry_header.id')
   ->select('tbl_reversal_journal_entry_details.id as cus_id',
   'tbl_reversal_journal_entries.reversal_jv_code as refrence_code',
   'tbl_reversal_journal_entries.reversal_jv_date as date',
   'tbl_reversal_journal_entries.remark as description',
   'tbl_reversal_journal_entry_details.debit as debit',
   'tbl_reversal_journal_entry_details.credit as credit', 
    'tbl_journal_entry_header.transaction_source as reference_type',
    'tbl_journal_entry_header.transaction_code as transaction_code',
    'tbl_journal_entry_header.transaction_id as transaction_id')
  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_reversal_journal_entry_details.created_at,'%Y-%m-%d'))"),[$request->fromdate1,$request->todate1])
  ->where('tbl_reversal_journal_entry_details.gl_id',$request->report_type1)
  ->where('tbl_reversal_journal_entries.status','approved')
      
    ->unionAll($journal_details) 
    ->unionAll($credit_customer_details) 
    ->unionAll($debit_customer_details)    
    ->orderBy('date', 'asc')
    ->get();

   
       $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')
      ->where('status','active')
      ->whereDate('created_at',$request->fromdate1)
      ->where('gl_id',$request->report_type1)->first();
     
         foreach($credit_cus_vender_details as $key => $final_statement){
           
          $final_data['cus_id'][$key] = $final_statement->cus_id;
          $final_data['refrence_code'][$key]  = $final_statement->refrence_code;
          $final_data['date'][$key]  = $final_statement->date;
          $final_data['description'][$key]  = $final_statement->description;
          $final_data['debit'][$key]  = $final_statement->debit;
          $final_data['credit'][$key]  = $final_statement->credit;
          $final_data['formdate']  = $request->fromdate1;
          $final_data['todate']  = $request->todate1;
          $final_total_d += $final_statement->debit;	
          $final_total_c += $final_statement->credit;	
         
       }  
     
       // dd($final_data); 
       foreach($get_customer_details as $cust_details){
           
         // $final_data_cust['id'] = $cust_details->id; 
          $final_data_cust['cus'] = $cust_details->customer_name;
          $final_data_cust['address']  = $cust_details->address;
          $final_data_cust['city']  = $cust_details->city_name;
          $final_data_cust['country']  = $cust_details->country_name;
           
       }   
       //dd($final_data_cust); 
            $pdf=PDF::loadView('export.pdf.finance_customer_statement_export_pdf',compact('opening_balance1','final_data_cust','final_total_c','final_total_d','final_data','get_customer_details','credit_cus_vender_details'));
         
            return $pdf->download('customer_statement.pdf');
          
            
       }
      
}

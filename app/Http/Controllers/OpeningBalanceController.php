<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;    
use App\Models\GLMasterModel;   
use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
use Yajra\Datatables\Datatables;
use DateTime;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;

class OpeningBalanceController extends Controller
{
    public function list()
    {
        $gl= GLMasterModel::where('status','active')->get();
 
        $first_date = date('Y-m-d',strtotime(date('Y-01-01')));
        
        $last_date = date('Y-m-d',strtotime(date('Y-12-31')));

		return view('System_Configuration.opening_balance_list', compact('gl', 'first_date', 'last_date'));
		
    }

    public function ajax_list(Request $request)
	{ 
        if ($request->ajax()) {

        $get_data1 = DB::table('tbl_opening_balance_f_y as ob')
        ->leftJoin('tbl_company as c','ob.company_code','=','c.id')
        ->leftJoin('tbl_user as upuser','ob.update_by','=','upuser.id')
        ->leftJoin('tbl_user as creuser','ob.created_by','=','creuser.id')
        ->select(
            'c.company_name',
            'ob.id',
            'ob.fin_start_date',
            'ob.fin_end_date',
            'upuser.first_name as updated_user',
            'creuser.first_name as created_user'
        );
        if($request->fin_start_date){
        $get_data1->whereDate('ob.fin_start_date', $request->fin_start_date);
        }
        if($request->fin_end_date){
        $get_data1->whereDate('ob.fin_end_date', $request->fin_end_date);
        }
        
       
        $datas = $get_data1->groupBy('ob.fin_start_date','ob.fin_end_date')->get()->all();

        $record=array();

        foreach($datas as $key=>$data){

        $record[$key]['start_date']	        =	date('d-m-Y',strtotime($data->fin_start_date));
        $record[$key]['end_date']		    = 	date('d-m-Y',strtotime($data->fin_end_date));
        $record[$key]['company_code']   	=	$data->company_name;
        $record[$key]['updated_user'] 		=	$data->updated_user;
        $record[$key]['created_user'] 	    =	$data->created_user;
        $record[$key]['id'] 	            =	$data->id;
       

       }
       

       return Datatables::of($record)
       ->addColumn('action', function ($record) {
        $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="javascript:"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>';

        return $edit_button;

        })
        ->rawColumns(['action'])
        ->make(true);
    

    }
    
    }
    public function add()
    { 	
        $gl= GLMasterModel::where('status','active')->get();
        $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active');
		return view('System_Configuration.opening_balance', compact('gl','financial_year'));
    }  

    public function edit($id)
    { 	
        $data = OpeningBalanceFYModel::find($id);
      
        $get_data=DB::table('tbl_opening_balance_f_y')
        ->leftjoin('tbl_gl_master','tbl_opening_balance_f_y.gl_id','tbl_gl_master.id')
        ->leftJoin('tbl_company as c','tbl_opening_balance_f_y.company_code','=','c.id')
        ->leftJoin('tbl_user as upuser','tbl_opening_balance_f_y.update_by','=','upuser.id')
        ->leftJoin('tbl_user as creuser','tbl_opening_balance_f_y.created_by','=','creuser.id')
		->select('tbl_opening_balance_f_y.*','tbl_gl_master.gl_name','tbl_gl_master.gl_code','c.company_name','upuser.first_name as updated_user',
        'creuser.first_name as created_user')
		->whereDate('tbl_opening_balance_f_y.fin_start_date',$data->fin_start_date) 
        ->whereDate('tbl_opening_balance_f_y.fin_end_date', $data->fin_end_date)
		->where('tbl_opening_balance_f_y.status', '=', 'active')
		->get();
       
		return view('System_Configuration.opening_balance_view', compact('data','get_data'));
    }  


    public function store(Request $request)
    {	
       
        $financial_date=explode(" / ",$request->financial_year);
        if($request->filter_gl==1)
            {			
                $updateOrInsert = OpeningBalanceFYModel::select('id')->whereDate('fin_start_date',$financial_date[0]) 
                ->whereDate('fin_end_date', $financial_date[1]) 
                ->whereDate('gl_id',$request->gl_id)->first();
                if($updateOrInsert !='') {
                    $updateOrInsert->delete(); 
                  }

                $journal_details = DB::table('tbl_journal_entry_details')
                ->select('debit','credit','id','gl_id')
                ->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]])
                ->where('tbl_journal_entry_details.gl_id',$request->gl_id);
              
                $reversal_details = DB::table('tbl_reversal_journal_entry_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$request->gl_id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
    
                $debit_vendor_details = DB::table('tbl_debit_note_vendor_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$request->gl_id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
    
                $credit_note_vendors_details = DB::table('tbl_debit_not_customer_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$request->gl_id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
    
                $debit_customer_details = DB::table('tbl_credit_note_detail')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$request->gl_id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
    
                $credit_note_debit_details = DB::table('tbl_credit_note_customer_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$request->gl_id)
                ->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]])
                ->unionAll($journal_details)
                ->unionAll($reversal_details)
                ->unionAll($debit_vendor_details)
                ->unionAll($credit_note_vendors_details)
                ->unionAll($debit_customer_details)
                ->get(); 
    
                $total_credit=0;
                $total_debit=0;
    
                $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->whereDate('fin_start_date',$financial_date[0] ) 
                ->whereDate('fin_end_date', $financial_date[1]) 
                ->whereDate('gl_id',$request->gl_id)->first();
    
               if($opening_balance1!=''){
                  $opening_balance=$opening_balance1->nu_open_amount;
                  $accounttype=$opening_balance1->ch_open_type;
                }else{
                    $opening_balance=0;
                    $accounttype='Cr';
                }
                foreach($credit_note_debit_details as $jv_details){
                    if($jv_details->debit){
                        if($accounttype=='Cr'){
                           $clb = $opening_balance-$jv_details->debit;
                           $accounttype=($clb>0 ? 'Cr':'Dr');
                        }else{
                           $clb = $opening_balance+$jv_details->debit;
                           
                        }
                    }
                    else{
                          if($accounttype=='Cr'){
                            $clb = $opening_balance+$jv_details->credit;
                           
                       }else{
                             $clb = $opening_balance-$jv_details->credit;
                             $accounttype=($clb>0 ? 'Dr':'Cr');
    
                          }
    
                    }
                    
                    $total_credit+=$jv_details->credit;
                    $total_debit+=$jv_details->debit;
                    $opening_balance=abs($clb);
                }

               if($updateOrInsert !='') {

                          $data = OpeningBalanceFYModel::find($updateOrInsert->id);	
                          $data->company_code = Session::get('company_id');
                          $data->updated = Session::get('user_id');
                          $data->fin_start_date = $financial_date[0];
                          $data->fin_end_date = $financial_date[1];
                          $data->gl_id = $request->gl_id;
                          $data->created_by = $updateOrInsert->created_by;
                          $data->nu_open_amount = $opening_balance;
                          $data->ch_open_type = $accounttype;
                          $data->save();

               } else {

                          $data = new OpeningBalanceFYModel;	
                          $data->company_code = Session::get('company_id');
                          $data->fin_start_date = $financial_date[0];
                          $data->fin_end_date = $financial_date[1];
                          $data->gl_id = $request->gl_id;
                          $data->nu_open_amount = $opening_balance;
                          $data->created_by = Session::get('user_id');
                          $data->ch_open_type = $accounttype;
                          $data->save();

                     }
                return redirect(route('opening_balance_list'))->with('successMessage','Opening Balance Added Successfully');
            } 
        else{ 
            $gl= GLMasterModel::where('status','active')->get();
            $user_log='';
            foreach($gl as $gl_details){
                  $updateOrInsert = OpeningBalanceFYModel::select('tbl_opening_balance_f_y.id','tbl_opening_balance_f_y.created_by')->where('fin_start_date',$financial_date[0]) 
                  ->whereDate('fin_end_date', $financial_date[1]) 
                  ->where('gl_id',$gl_details->id)->first();
                 
                  if($updateOrInsert !='') {
                    $updateOrInsert->delete(); 
                  }
                 
                  $journal_details = DB::table('tbl_journal_entry_details')
                  ->select('debit','credit','id','gl_id')
                  ->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]])
                  ->where('tbl_journal_entry_details.gl_id',$gl_details->id);
                
                  $reversal_details = DB::table('tbl_reversal_journal_entry_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$gl_details->id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
      
                  $debit_vendor_details = DB::table('tbl_debit_note_vendor_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$gl_details->id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
      
                  $credit_note_vendors_details = DB::table('tbl_debit_not_customer_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$gl_details->id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
      
                  $debit_customer_details = DB::table('tbl_credit_note_detail')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$gl_details->id)->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]]);
      
                  $credit_note_debit_details = DB::table('tbl_credit_note_customer_details')->select(DB::raw('SUM(credit) AS credit'),DB::raw('SUM(debit) AS debit'),'id','gl_id')->where('gl_id',$gl_details->id)
                  ->whereBetween(DB::raw("(STR_TO_DATE(created_at,'%Y-%m-%d'))"), [$financial_date[0],$financial_date[1]])
                  ->unionAll($journal_details)
                  ->unionAll($reversal_details)
                  ->unionAll($debit_vendor_details)
                  ->unionAll($credit_note_vendors_details)
                  ->unionAll($debit_customer_details)
                  ->get(); 
      
                  $total_credit=0;
                  $total_debit=0;
      
                  $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->whereDate('fin_start_date',$financial_date[0] ) 
                  ->whereDate('fin_end_date', $financial_date[1]) 
                  ->where('gl_id',$gl_details->id)->first();
      
                 if($opening_balance1!=''){
                    $opening_balance=$opening_balance1->nu_open_amount;
                    $accounttype=$opening_balance1->ch_open_type;
                  }else{
                      $opening_balance=0;
                      $accounttype='Cr';
                  }
      
                  foreach($credit_note_debit_details as $jv_details){
                      if($jv_details->debit){
                          if($accounttype=='Cr'){
                             $clb = $opening_balance-$jv_details->debit;
                             $accounttype=($clb>0 ? 'Cr':'Dr');
                          }else{
                             $clb = $opening_balance+$jv_details->debit;
                             
                          }
                      }
                      else{
                            if($accounttype=='Cr'){
                              $clb = $opening_balance+$jv_details->credit;
                             
                         }else{
                               $clb = $opening_balance-$jv_details->credit;
                               $accounttype=($clb>0 ? 'Dr':'Cr');
      
                            }
      
                      }
                      
                      $total_credit+=$jv_details->credit;
                      $total_debit+=$jv_details->debit;
                      $opening_balance=abs($clb);
                  }
                 if($updateOrInsert !='') {

                            $data = new OpeningBalanceFYModel;		
                            $data->company_code = Session::get('company_id');
                            $data->fin_start_date = $financial_date[0];
                            $data->fin_end_date = $financial_date[1];
                            $data->gl_id = $gl_details->id;
                            $data->update_by = Session::get('user_id');
                            $data->created_by = $updateOrInsert->created_by;
                            $data->nu_open_amount = $opening_balance;
                            $data->ch_open_type = $accounttype;
                            $data->save();

                 } else {
                            $data = new OpeningBalanceFYModel;	
                            $data->company_code = Session::get('company_id');
                            $data->fin_start_date = $financial_date[0];
                            $data->fin_end_date = $financial_date[1];
                            $data->gl_id = $gl_details->id;
                            $data->created_by = Session::get('user_id');
                            $data->nu_open_amount = $opening_balance;
                            $data->ch_open_type = $accounttype;
                            $data->save();

                       }
               }
        
            return redirect(route('opening_balance_list'))->with('successMessage','Opening Balance Added Successfully');
        
        }	
        
    }


}

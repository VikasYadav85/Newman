<?php

namespace App\Http\Controllers;

    use App\Models\FinanceAdvancePayment;
    use Illuminate\Http\Request;
    use App\Models\ManageCodeModel;
    use App\Models\SalesmanModel;
    use App\Models\CostCenterModel;
    use App\Models\ExpenseTypeModel;
    use App\Models\RouteModel;
    use App\Models\CustomerModel;
    use App\Models\SupplierModel;
    use App\Models\CustomerTypeModel;
    use App\Models\PurchaseOutstandingModel; 
    use Illuminate\Support\Facades\DB;
    use Session;
    use Carbon\Carbon;
    use Yajra\Datatables\Datatables;
    use Illuminate\Http\Response;

class FinanceAdvancePaymentController extends Controller
{
    
       public function list(Request $request)
       {
        
            $vender =SupplierModel ::all()->sortByDesc('id')->where('status', '=', 'active');
 
          return view('Finace_Transaction.Account_Payable.finance_advance_payment_list',compact('vender'));
    }
        public function finance_advance_payment_list_ajax(Request $request)
         { 
            	
          if($request->ajax()) { 
            $current_date=date("Y-m-d");	
            $where="";		
            if(count($request->all()) < 1)
                {
                    $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
                }	  
            if($request->fromdate!='')
                {
                    $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
                }
             
            if($request->supplier_id!='')
                {
                    $where .= "AND warehouse.id = '".$request->supplier_id."'";
                }
    
               
                   
                $get_data = DB::select("SELECT riheader.*, 
                sup.supplier_name,glmasters.gl_name,currency.currency_notation
                FROM tbl_finance_advance_payment as riheader
                LEFT JOIN tbl_supplier as sup on riheader.supplier_id=sup.id
                LEFT JOIN tbl_gl_master as glmasters on riheader.adv_bank_gl=glmasters.id
                LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
                WHERE riheader.id ".$where." ORDER BY id DESC ");
                
                 $stock_requests=array();
                     foreach($get_data as $key=>$get_filters){
                      $stock_requests[$key]['fin_advance_paym_code']=$get_filters->fin_advance_paym_code;
                     $stock_requests[$key]['adv_date']= date("d M Y", strtotime($get_filters->adv_date));
                     $stock_requests[$key]['supplier_name']=$get_filters->supplier_name;
                      $stock_requests[$key]['gl_name']=$get_filters->gl_name;
                     $stock_requests[$key]['adv_amount']    =$get_filters->currency_notation .' '. number_format($get_filters->adv_amount,2);
                     $stock_requests[$key]['status']    =ucfirst($get_filters->status);
                      $stock_requests[$key]['id']    =$get_filters->id;
                      
                     }
                     
                  return Datatables::of($stock_requests)
                  ->addColumn('action', function ($stock_requests) {
                    $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                    <i class="fas fa-ellipsis-v"></i></button>
                    <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
                    <a class="dropdown-item" href="finance_advance_payment_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
                    </i> </a>'; 
                    if($stock_requests['status']=='Pending'){
                      $edit_button .='<a class="dropdown-item" href="finance_advance_payment/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
                      </i> </a>';
                    }
                    $edit_button .=' </ul>  </div>';
                       return $edit_button;
                  })
                  ->rawColumns(['action'])
                  ->make(true);
           }
         
        }
         
       public function add()
        {
            $role=login_role_info();
             
          $result =FinanceAdvancePayment::get()->sortByDesc('id')->first();
          if($result=='')
            {
                $getcode = ManageCodeModel::where('id', 1)->first();
                $last_code = $getcode->fin_advance_paym_code;
            }
          else
            {
                 $getcode = $result->fin_advance_paym_code; 
                 $last_code = ++$getcode;
            } 
           // dd($result);
           $vender =SupplierModel ::all()->sortByDesc('id')->where('status', '=', 'active');
           $glmaster  = DB::table('tbl_gl_master')
           ->select('tbl_gl_master.id','tbl_gl_master.bank_gl','tbl_gl_master.gl_name','tbl_gl_master.gl_code')
           ->where('tbl_gl_master.bank_gl','>', 0) 
           ->where('status', '=', 'active')
           ->orwhere('tbl_gl_master.id','=', 43)
           ->wherein('tbl_gl_master.account_group',  [1,2,4]) 
           ->orderBy('tbl_gl_master.id','desc')
           ->get()->all(); 
            
           $cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');
          return view('Finace_Transaction.Account_Payable.finance_advance_payment',compact('last_code','vender','glmaster','cost_center'));
            
         }
        
        public function edit($id)
         { 
            $vender =SupplierModel ::all()->sortByDesc('id')->where('status', '=', 'active'); 
            $glmaster  = DB::table('tbl_gl_master')
            ->select('tbl_gl_master.id','tbl_gl_master.bank_gl','tbl_gl_master.gl_name','tbl_gl_master.gl_code')
            ->where('tbl_gl_master.bank_gl','>', 0) 
            ->where('status', '=', 'active')
            ->orwhere('tbl_gl_master.id','=', 43)
            ->wherein('tbl_gl_master.account_group',  [1,2,4]) 
            ->orderBy('id','desc')
            ->get()->all(); 
            $get_data = DB::table('tbl_finance_advance_payment') 
            ->select('tbl_finance_advance_payment.*')				
            ->where('tbl_finance_advance_payment.id', '=', $id)				
            ->first();		
            if (!is_object($get_data)) {
                return redirect(route('finance_advance_payment_list'))->with('successMessage', "No Record Found");
                  } 	
            $last_code = $get_data->fin_advance_paym_code;
            $cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
            return view('Finace_Transaction.Account_Payable.finance_advance_payment',compact('get_data','vender','last_code','glmaster','cost_center'));
        
         }
        
        public function view($id)
         {
              
            $get_data = DB::table('tbl_finance_advance_payment')				
            ->leftJoin('tbl_supplier', 'tbl_finance_advance_payment.supplier_id', '=', 'tbl_supplier.id')
            ->leftJoin('tbl_gl_master', 'tbl_finance_advance_payment.adv_bank_gl', '=', 'tbl_gl_master.id')
            ->leftJoin('tbl_cost_center', 'tbl_finance_advance_payment.cost_center_id', '=', 'tbl_cost_center.id')
            ->leftJoin('tbl_user', 'tbl_finance_advance_payment.approved_by', '=', 'tbl_user.id')
            ->leftJoin('tbl_user as user', 'tbl_finance_advance_payment.cancel_by', '=', 'user.id')
            ->leftJoin('tbl_user as u', 'tbl_finance_advance_payment.created_user', '=', 'u.id')
            ->select('tbl_finance_advance_payment.*', 'tbl_supplier.supplier_code','tbl_supplier.supplier_name',
            'tbl_gl_master.gl_code','tbl_gl_master.gl_name','tbl_cost_center.cost_center_code','tbl_cost_center.cost_center_name','tbl_user.first_name','user.first_name as user_name','u.first_name as u_name')				
            ->where('tbl_finance_advance_payment.id', '=', $id)				
            ->first();			
    
             if (!is_object($get_data)) {
                return redirect(route('finance_advance_payment_list'))->with('successMessage', "No Record Found");
                  } 
            return view('Finace_Transaction.Account_Payable.finance_advance_payment_view',compact('get_data'));
            
        }
        
       public function save(Request $request)
        {
              
            $data=new FinanceAdvancePayment; 
            $user_id=Session::get('user_id');        		
            $login_user = DB::table('tbl_user')
            ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
            ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
            ->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation')
            ->where('tbl_user.id', '=', $user_id)
            ->get()->first();		 
    
           if($request->updated_id)
             { 
                $data = FinanceAdvancePayment::find($request->updated_id);			
                $data->fin_advance_paym_code=$request->fin_advance_paym_code;
                $data->supplier_id=$request->supplier_id;
                $data->adv_bank_gl=$request->adv_bank_gl;
                $data->adv_date=$request->adv_date;
                $data->adv_amount=$request->adv_amount;
                $data->comment=$request->comment;
                $data->cost_center_id=$request->cost_center_id; 
                $data->status = 'pending';  
                $data->updated_user=$user_id;  
                $data->company_id=$login_user->company_id;
                $data->currency=$login_user->currency_id;
                 
                                
                $data->save();
               
               return redirect(route('finance_advance_payment_list'))->with('successMessage',$request->fin_advance_paym_code.' '.'Advance Payment Updated Successfully');
        
             } 
           else
             {    
                DB::beginTransaction();
		      try{

                $data->currency = $login_user->currency_id;
                $data->fin_advance_paym_code=$request->fin_advance_paym_code;
                $data->supplier_id=$request->supplier_id;
                $data->adv_bank_gl=$request->adv_bank_gl;
                $data->adv_date=$request->adv_date;
                $data->adv_amount=$request->adv_amount;
                $data->cost_center_id=$request->cost_center_id; 
                $data->comment=$request->comment;
                $data->status = 'pending';
                $data->created_user=$user_id;  
                $data->company_id=$login_user->company_id; 
                $data->currency=$login_user->currency_id;

                $data->save();
               
                  DB::commit();
                  return redirect(route('finance_advance_payment_list'))->with('successMessage',$request->fin_advance_paym_code.' '.'Advance Payment Save Successfully');         
                            
                }

                catch (\Exception $exception) {
                    
                    DB::rollback();

                    if ($exception->getCode() == 23000) {
                        return redirect(route('finance_advance_payment_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
                    }else{
                        return redirect(route('finance_advance_payment_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                    }
                
                    
                } catch (\Throwable $exception) {
                    
                    DB::rollback();
                
                    return redirect(route('finance_advance_payment_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                }
            
             }   
         }
             
       
         public function approval($id)
                {
                    $currents = Carbon::now()->format('Y-m-d H:i:s'); 
                $current = Carbon::now();
                $user_id=Session::get('user_id');
                $login_user = DB::table('tbl_user')
                ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
                ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
                ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
                'tbl_company.menu_id','tbl_user.company_id')
                ->where('tbl_user.id', '=', $user_id)
                ->get()->first();

        DB::beginTransaction();
                try{
                   
            $get_data = DB::table('tbl_finance_advance_payment')
            ->where('tbl_finance_advance_payment.id', '=', $id)
            ->update(['status' => 'approved',
            'approved_date'  => $currents,
            'approved_by'    => $user_id ]); 
                            
            //finance data store in explode  Company_wise_menu() 
            $finace = explode(',', $login_user->menu_id);  
    
            //finance junral entry data store 
            if(in_array("22", $finace)){ 
    
            $j_e_date=date("Y-m-d");  
            $date=date_create($j_e_date); 
            
             $company_exp_gl = DB::table('tbl_finance_advance_payment')
            ->leftJoin('tbl_gl_master','tbl_finance_advance_payment.supplier_id','=', 'tbl_gl_master.supplier_gl')
            ->Join('tbl_supplier','tbl_gl_master.supplier_gl','=', 'tbl_supplier.id') 
            ->select('tbl_finance_advance_payment.id', 'tbl_finance_advance_payment.adv_amount',
            'tbl_gl_master.id as gl_id','tbl_finance_advance_payment.fin_advance_paym_code','tbl_supplier.id as supp_id',
            'tbl_supplier.supplier_type_id','tbl_finance_advance_payment.comment','tbl_finance_advance_payment.adv_bank_gl',
            'tbl_finance_advance_payment.supplier_id') 
             ->where('tbl_finance_advance_payment.id', '=', $id) 
            ->first(); 
            // dd($company_exp_gl->supplier_type_id);
             //gl master customer id get in data insert 
            if($company_exp_gl->gl_id>0 &&  $company_exp_gl->adv_bank_gl>0){ 
                
                $result = DB::table('tbl_journal_entry_header')
                ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
    
                if($result=='')
                {
                    $getcode = ManageCodeModel::where('id', 1)->first();
                    $last_codess = $getcode->journal_code;
                }
                else  
                {
                    $getcode = $result->journal_code; 
                    $last_codess = ++$getcode;
                }
                      
                $total_debit 	= 0;
                $total_credit 	= 0;
    
                //finance tbl j entery insert   
                    $data6=array(
                    'journal_code'      	=>	$last_codess,
                    'journal_date'      	=>  $j_e_date,
                    'remark'				=>	$company_exp_gl->comment,
                    'currency'          	=> 	$login_user->currency_id,
                    'company_id'        	=>  $login_user->company_id, 
                    'total_dr'       		=>  $company_exp_gl->adv_amount, 
                    'total_cr'          	=>  $company_exp_gl->adv_amount,
                    'created_at'        	=> 	$current,
                    'entered_by'        	=> 	$user_id,
                    'status'		    	=>	'approved',
                    'transaction_code'   	=> 	$company_exp_gl->fin_advance_paym_code,
                    'transaction_id'			=>	$company_exp_gl->id,
                    'transaction_source' 	=>	'Advance Payment', 
                   // $data->created_user=$user_id;  
               // $data->company_id=$login_user->company_id;
                    ); 
                //dd($data6); 
                    $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
                if($company_exp_gl->supplier_id==2){
                    $order_by_manu_others = 1;
                }else{
                    $order_by_manu_others = 2;
                }
                    //updated in credit tbl 
                    DB::table('tbl_finance_advance_payment')
                    ->where('id',$company_exp_gl->id)  
                    ->update(['jv_id'          => $header, 
                    'order_type'               => $order_by_manu_others,
                    'journal_entry_code'       => $last_codess,
                    'journal_entry_date'       => $j_e_date]); 
    
                    if($company_exp_gl->gl_id>0){ 
                    $data7=array(
                    'header_id'    		=>  $header, 
                    'gl_id'		 		=>  $company_exp_gl->gl_id,
                    'debit' 		 	=>  $company_exp_gl->adv_amount,
                    'created_at'     	=>  $current, 
                    'is_approve' 	=> 	'1',
                    'post_reference' 	=> 	$company_exp_gl->fin_advance_paym_code .'/'. $j_e_date,
                    );  
                    DB::table('tbl_journal_entry_details')->insert($data7);
                    $total_debit += $company_exp_gl->adv_amount; 
                }
                 
                if($company_exp_gl->adv_amount>0){ 
                    $data8=array(
                        'header_id'    	=>  $header, 
                        'gl_id'		 	=>  $company_exp_gl->adv_bank_gl,
                        'credit'         	=>  $company_exp_gl->adv_amount , 
                        'debit' 		 	=>  null,
                        'created_at'     	=>  $current,  
                        'is_approve' 	=> 	'1',
                        'post_reference' 	=> $company_exp_gl->fin_advance_paym_code .'/'. $j_e_date,
                    );  
                    DB::table('tbl_journal_entry_details')->insert($data8);
                     $total_credit += $company_exp_gl->adv_amount; 
    
                    }
                 
               if($total_debit != $total_credit){
                DB::rollback();
                return redirect(route('finance_advance_payment_list'))->with('alertMessage','Advance Payment not save because Debit and Credit value is not same!');
                
            }else{
                DB::commit();
                return redirect(route('finance_advance_payment_list'))->with('successMessage','Advance Payment Approved Save Successfully');
    
            }
                 
            }else{
                DB::rollback();
                return redirect(route('finance_advance_payment_list'))->with('alertMessage','Advance Payment not save because Debit GL and Credit GL Id not issue!');
    
            }
     
            }else{
            DB::commit();
                return redirect(route('finance_advance_payment_list'))->with('successMessage','Advance Payment Approved Save Successfully');
    
            }
     
            }catch (\Exception $exception) {
            DB::rollback();
             return redirect(route('finance_advance_payment_list'))->with('alertMessage', "Oops!!!, Supplier not add in gl master, please add  and try again." );
    
            }catch (\Throwable $exception) {
            DB::rollback();
            return redirect(route('finance_advance_payment_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
            }   
        }
            
        public function cancel_finance_advance_payment(Request $request)
        {
          $current = Carbon::now()->format('Y-m-d H:i:s'); 
          $user_id=Session::get('user_id');	
          DB::table('tbl_finance_advance_payment')
           ->where('id', $request->adv_id)
           ->update([
                     'status'        => 'rejected',
                     'cancel_by'     => $user_id,
                     'cancel_date'   => $current,
                     'rejected_reason'         => $request->reason_name
                   ]);
            return redirect(route('finance_advance_payment_list'))->with('successMessage','Status 
            Rejected Successfully');
            
        }
     }
    


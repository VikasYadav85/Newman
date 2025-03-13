<?php

namespace App\Http\Controllers;

use App\Models\CashDeposit;
use Illuminate\Http\Request;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\SalesmanLoadModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;
use App\Models\WarehouseModel; 
use Yajra\Datatables\Datatables;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
 

class CashDepositController extends Controller
{ 
 
 public function list()
    {
         
		return view('Cash_Deposit.cash_deposit_list');
    }
	
  
  public function list_cash_deposit_ajax(Request $request)
      { 

	  if ($request->ajax()) {

		$role = login_role_info();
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
		
		if($request->warehouse_id!='')
			{
				$where .= "AND warehouse.id = '".$request->warehouse_id."'";
			}
		  
		$get_data = DB::select("SELECT riheader.*,currency.currency_notation,tbl_bank.bank_name,tbl_bank.branch,salesman.salesman_name  
		FROM tbl_cash_deposit as riheader
		LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
		LEFT JOIN tbl_bank  on riheader.deposit_bank_name=tbl_bank.id 
		LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
		WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC"); 
	 

	         $stock_requests=array();
			 	foreach($get_data as $key=>$get_filters){ 
                    $deposit_type='';
					 
					 if($get_filters->deposit_type==0)
					 {
						 $deposit_type='Bank Deposit'; 
					 }
					 else if($get_filters->deposit_type==1)
					 {
						 $deposit_type='Mobile Money ';
					 }
                     else if($get_filters->deposit_type==2)
					 {
						 $deposit_type='Bank Agent';
					 }

           if ($get_filters->latitude && $get_filters->longitude) {
						// $class = '<span data-lat="' . $get_filters->latitude . '" data-lng="' . $get_filters->longitude . '"><i class="fa fa-map-marker" style="font-size:48px;color:red"></i></span>';
						$class='<i class="fa fa-map-marker" style="font-size:48px;color:red"></i>';
						 
					} else {
						$class = "";
						 
					}
                 
                 $stock_requests[$key]['deposit_type']=$deposit_type;
                 $stock_requests[$key]['deposite_code']=$get_filters->deposit_code;
                 $stock_requests[$key]['deposit_date']= date("d M Y g:i A", strtotime($get_filters->created_at));
                 $stock_requests[$key]['deposit_amount']=number_format($get_filters->deposit_amount,2);
                 $stock_requests[$key]['bank_name']    =ucfirst($get_filters->bank_name);
                 $stock_requests[$key]['branch']    =ucfirst($get_filters->branch);
                 $stock_requests[$key]['salesman_name']    =ucfirst($get_filters->salesman_name);
                 
                 $stock_requests[$key]['status']    =ucfirst($get_filters->status);
                //  if($get_filters->status){
                  $stock_requests[$key]['latitude']             = $get_filters->latitude;
                  $stock_requests[$key]['longitude']            = $get_filters->longitude;
                  //  }
                 $stock_requests[$key]['id']    =$get_filters->id; 
                 }
				  
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
           
			  ->addColumn('action', function ($stock_requests) {

          if($stock_requests['status']=='Pending'){

              $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
            <i class="fas fa-ellipsis-v"></i></button>
            <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
          <button value="' .$stock_requests['id']. '"  id="popup_id" style=" display: inline-block; cursor: pointer;" class="dropdown-item get_edit_id"  data-toggle="modal" data-target="#myModal_sales"> <i class="fas fa-eye" aria-hidden="true"> View</i> </button>
          
          <button value="' .$stock_requests['id']. '" id=""   class="dropdown-item text-black get_edit_ids"  data-toggle="modals" data-target="#myModal_saless"><i class="fas fa-eye" aria-hidden="true"> Approved</i></button>
          <button value="' .$stock_requests['id']. '"  id=""  class="dropdown-item text-red get_cancel"  data-toggle="modal" data-target="#myModal_cancel">  <i class="fas fa-eye" aria-hidden="true"> Rejected</i> </button>
                  </ul>  </div>'; 
                
           
            }else{

              $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
              <i class="fas fa-ellipsis-v"></i></button>
              <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
            <button value="' .$stock_requests['id']. '"  id="popup_id" style=" display: inline-block; cursor: pointer;" class="dropdown-item get_edit_id"  data-toggle="modal" data-target="#myModal_sales"> <i class="fas fa-eye" aria-hidden="true"> View</i> </button>
                    </ul>  </div>'; 
            }

         
          
		


				  return $edit_button; 
			  })
			  ->rawColumns(['approval','action'])
			  ->make(true);
	   } 
    } 

    public function myModal_cash($id)   
    {   
       // dd($id);  myModal_cancel
          $user_id=Session::get('user_id');
          $get_data =DB::table('tbl_cash_deposit')
           ->select('tbl_cash_deposit.*','tbl_salesman.salesman_name','tbl_route.route_name','tbl_bank.bank_name','tbl_bank.branch','tbl_bank.address','tbl_user.first_name','use.first_name as unamess')
           ->leftJoin('tbl_salesman', 'tbl_cash_deposit.salesman_id', '=', 'tbl_salesman.id')
           ->leftJoin('tbl_bank', 'tbl_cash_deposit.deposit_bank_name', '=', 'tbl_bank.id')
           ->leftJoin('tbl_user', 'tbl_cash_deposit.approved_by', '=', 'tbl_user.id')
           ->leftJoin('tbl_user as use', 'tbl_cash_deposit.cancel_by', '=', 'use.id')
           ->leftJoin('tbl_route', 'tbl_cash_deposit.route_id', '=', 'tbl_route.id')
           ->where('tbl_cash_deposit.id', '=',$id)
           ->get()->first();

      //  dd($get_data);
         $login_user = DB::table('tbl_user')
        ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
        ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
        ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
        ->where('tbl_user.id', '=', $user_id)
        ->get()->first();	 
        //dd($login_user);
        $date=date("d M Y g:i A", strtotime($get_data->created_at));
        $approved_date=date("d M Y g:i A", strtotime($get_data->approved_date));
        $cancel_date=date("d M Y g:i A", strtotime($get_data->cancel_date));
       // dd($date);
       //$return = array(); 
       $html = '';
       $html .="<div class='form-group row'> ";
       $payment_type = '' ;
       if($get_data->deposit_type==0){
       
            $payment_type='Bank Deposit'; 
        }
        else if($get_data->deposit_type==1)
        {
            $payment_type='Mobile Money ';
        }
        else if($get_data->deposit_type==2)
        {
            $payment_type='Bank Agent';
        }
        $html .="
	   <div class='col-md-4'>
		<div class='position-relative form-group'> 
		  <label for='' class='ml-2 font-weight-bold'>Payment Type </label>
		   <input maxlength='10' name='route_name' id='route_name' placeholder='' type='text' value=' $payment_type ' readonly='readonly' class='form-control' >
		 	</div>		     									
	   </div>	";     									
       if($get_data->deposit_type==0){  
        $html .="                                    	 
	   <div class='col-md-4'>
		 <div class='position-relative form-group'>  
		   <label for='' class='ml-2 font-weight-bold'>Bank Name </label>
		   <input value='$get_data->bank_name ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
	     </div>		      									
	   </div>	
       
       <div class='col-md-4'>
       <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Branch </label>
             <input value='$get_data->branch ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
       </div>		      									
     </div>	

        <div class='col-md-4'>
         <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Address </label>
               <input value='$get_data->address ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
         </div>		      									
       </div>	";
       } 

       if($get_data->deposit_type==1){  
        $html .="                                    	 
	   <div class='col-md-4'>
		 <div class='position-relative form-group'>  
		   <label for='' class='ml-2 font-weight-bold'>Mobile Line </label>
		   <input value='$get_data->mobile_line ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
	     </div>		      									
	   </div>	
       
       <div class='col-md-4'>
       <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Mobile Number </label>
             <input value='$get_data->mobile_number ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
       </div>		      									
     </div>	

        <div class='col-md-4'>
         <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Registered Name </label>
               <input value='$get_data->mobile_registered_name ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
         </div>		      									
       </div>	";
       }

       if($get_data->deposit_type==2){  
        $html .="                                    	 
	   <div class='col-md-4'>
		 <div class='position-relative form-group'>  
		   <label for='' class='ml-2 font-weight-bold'>Bank Name </label>
		   <input value='$get_data->bank_name ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
	     </div>		      									
	   </div>	
       
       <div class='col-md-4'>
       <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Agent Name </label>
             <input value='$get_data->agent_name ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
       </div>		      									
     </div>	

        <div class='col-md-4'>
         <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Agent Number </label>
               <input value='$get_data->agent_number ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
         </div>		      									
       </div>	";
       }
 
       $html .="
        <div class='col-md-4'>
        <div class='position-relative form-group'>  
            <label for='' class='ml-2 font-weight-bold'>Deposit Date </label>
                     <input value='$get_data->deposit_date ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
        </div>		      									
        </div>	

        <div class='col-md-4'>
        <div class='position-relative form-group'>  
        <label for='' class='ml-2 font-weight-bold'>Deposit Amount </label>
             <input value='$get_data->deposit_amount.00' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
        </div>		      									
        </div>	

        <div class='col-md-4'>
        <div class='position-relative form-group'>  
        <label for='' class='ml-2 font-weight-bold'>Deposited By </label>
             <input value='$get_data->salesman_name ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
        </div>		      									
        </div>

        <div class='col-md-4'>
        <div class='position-relative form-group'>  
        <label for='' class='ml-2 font-weight-bold'>Route </label>
             <input value='$get_data->route_name ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
        </div>		      									
        </div>

        <div class='col-md-4'>
        <div class='position-relative form-group'>  
        <label for='' class='ml-2 font-weight-bold'>Remark </label>
             <input value='$get_data->deposit_remark ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
        </div>		      									
        </div>
        	    ";

         if($get_data->upload_receipt!=''){
          $img_path=asset('public/images/deposit/'.($get_data->upload_receipt));
            $html .="
        <div class='col-md-4'>
         <div class='position-relative form-group'>
          <label class= 'font-weight-bold ml-2' for='upload_receipt' class='font-weight-bold mb-2'>Upload Receipt</label>
          <a href='$img_path'  data-lightbox='mygallery'>
           <img src='$img_path' alt='' height='80px' width='70px' class='ml-4'></a>
         </div>  
        </div> ";
         }else{   
         $html .="   
      <div class='col-md-4'>
        <div class='position-relative form-group'>
         <br>
          <br>
           <label class='font-weight-bold mb-2' for='upload_receipt' class='font-weight-bold mb-2'>Upload Receipt is not uploaded</label>
          </div>  
        </div>
        ";
         }

         if($get_data->status=="Approved"){  
          $html .="                                    	 
       <div class='col-md-4'>
       <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Approved By </label>
         <input value='$get_data->first_name ' id='approved_by' type='text' readonly name='approved_by' class='form-control ' autocomplete='off'>
         </div>		      									
       </div>	
         
         <div class='col-md-4'>
         <div class='position-relative form-group'>  
           <label for='' class='ml-2 font-weight-bold'>Approved Date </label>
               <input value='$approved_date' id='approved_date' type='text' readonly name='approved_date' class='form-control ' autocomplete='off'>
         </div>		      									
       </div>	
  
          ";
         }
  
         if($get_data->cancel_by > 0){  
          $html .="                                    	 
       <div class='col-md-4'>
       <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Rejected Reason </label>
         <input value='$get_data->rejected_reason ' id='approved_by' type='text' readonly name='approved_by' class='form-control ' autocomplete='off'>
         </div>		      									
       </div>	
         
         <div class='col-md-4'>
         <div class='position-relative form-group'>  
           <label for='' class='ml-2 font-weight-bold'>Cancel By</label>
               <input value='$get_data->unamess ' id='approved_date' type='text' readonly name='approved_date' class='form-control ' autocomplete='off'>
         </div>		      									
       </div>	     
       <div class='col-md-4'>
       <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Cancel Date</label>
             <input value='$cancel_date' id='approved_date' type='text' readonly name='approved_date' class='form-control ' autocomplete='off'>
       </div>		      									
     </div>
  
          ";
         }
         
         $html .="
         <div class='col-md-4'>
         <div class='position-relative form-group'>  
         <label for='' class='ml-2 font-weight-bold'>Status </label>
              <input value='$get_data->status ' id='warehouse_id' type='text' readonly name='warehaouse_id' class='form-control ' autocomplete='off'>
         </div>		      									
         </div>	
         
       </div>		      
                                 ";
                   
          $html.='</tbody></table>';
          $return['html'] = $html;
          
    echo json_encode($return);die;
  
    }
 
   public function modal_cash_approval($id)
	{

    DB::beginTransaction();
    try{   
		      $get_data =DB::table('tbl_cash_deposit')
              ->select('tbl_cash_deposit.*','tbl_salesman.salesman_name','tbl_route.route_name','tbl_bank.bank_name','tbl_bank.branch','tbl_bank.address','tbl_user.first_name','use.first_name as unamess')
              ->leftJoin('tbl_salesman', 'tbl_cash_deposit.salesman_id', '=', 'tbl_salesman.id')
              ->leftJoin('tbl_bank', 'tbl_cash_deposit.deposit_bank_name', '=', 'tbl_bank.id')
              ->leftJoin('tbl_user', 'tbl_cash_deposit.approved_by', '=', 'tbl_user.id')
              ->leftJoin('tbl_user as use', 'tbl_cash_deposit.cancel_by', '=', 'use.id')
              ->leftJoin('tbl_route', 'tbl_cash_deposit.route_id', '=', 'tbl_route.id')
              ->where('tbl_cash_deposit.id', '=',$id)
              ->get()->first();
              
                $user_id=Session::get('user_id');
                $login_user = DB::table('tbl_user')
                ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
                ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
                ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
                'tbl_company.menu_id','tbl_user.company_id')
                ->where('tbl_user.id', '=', $user_id)
                ->get()->first(); 
              
                $current = Carbon::now()->format('Y-m-d H:i:s'); 
             

                $current_now=Carbon::now();
                $financial_year = financial_year();
                 
                $financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
                 
                  if($financial_dates){
                $finace = explode(',', $login_user->menu_id);  
  
                //finance junral entry data store 
                if(in_array("22", $finace)){ 
              
                $gl_salesman = DB::table('tbl_gl_master')
                ->leftJoin('tbl_salesman','tbl_gl_master.salesman_gl','=', 'tbl_salesman.id')
                ->select('tbl_gl_master.id as salesman_gl_id') 
                ->where('tbl_salesman.id','=', $get_data->salesman_id)
                ->first();

                $gl_bank = DB::table('tbl_gl_master')
                ->leftJoin('tbl_bank','tbl_gl_master.bank_gl','=', 'tbl_bank.id')
                ->select('tbl_gl_master.id as bank_gl_id') 
                ->where('tbl_bank.id','=', $get_data->deposit_bank_name)
                ->first();
          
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
                      
                  $j_e_date=date("Y-m-d");  
                  $date=date_create($j_e_date); 
                  $total_debit 	= 0;
                  $total_credit 	= 0;
          
                
                  //finance tbl j entery insert  
                    $data6=array(
                    'journal_code'      	=>	$last_codess,
                    'journal_date'      	=>  $j_e_date,
                    'remark'				      =>	$get_data->deposit_remark,
                    'currency'          	=> 	$login_user->currency_id,
                    'company_id'        	=>  $login_user->company_id, 
                    'total_dr'       	   	=>  $get_data->deposit_amount, 
                    'total_cr'          	=>  $get_data->deposit_amount,
                    'created_at'        	=> 	$current,
                    'entered_by'        	=> 	$user_id,
                    'approved_by'     	  =>  $user_id, 
                    'approved_date'			  =>  $j_e_date,
                    'status'		          =>	'approved',
                    'transaction_code'   	=> 	$get_data->deposit_code,
                    'transaction_id'			=>	$get_data->id,
                    'transaction_source' 	=>	'Cash Deposit', 
                    'created_user'        => $user_id,
                    ); 
                  
                    $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
                  
                      $data7=array(
                      'header_id'    	 	=>  $header, 
                      'gl_id'		 		    =>  $gl_salesman->salesman_gl_id,
                      'credit' 		 	  	=>  $get_data->deposit_amount,
                      'created_at'     	=>  $current, 
                      'cost_center_id'	=> 	null,
                      'is_approve'  	  => 	'1',
                      'post_reference' 	=> 	$get_data->deposit_code .'/'. $j_e_date .'/'. 'Cash Deposit',
                      );  

                      DB::table('tbl_journal_entry_details')->insert($data7);
                     
                  
          
                    $data8=array(
                      'header_id'    	 	=>  $header, 
                      'gl_id'		 		    =>  $get_data->deposit_type==1 ?  '2':$gl_bank->bank_gl_id,
                      'debit' 		 	  	=>  $get_data->deposit_amount,
                      'created_at'     	=>  $current, 
                      'cost_center_id'	=> 	null,
                      'is_approve'  	  => 	'1',
                      'post_reference' 	=> 	$get_data->deposit_code .'/'. $j_e_date .'/'. 'Cash Deposit',
                      );  
                       
                    DB::table('tbl_journal_entry_details')->insert($data8);
                  
                    DB::table('tbl_cash_deposit')
                    ->where('id', $id)
                    ->update(['status' => 'Approved',
                    'system_admin'     => $login_user->id ,
                    'company_id'       => $login_user->company_id,
                    'approved_date'    => $current, 
                    'approved_by'      => $user_id
                    ]); 
               
          
                DB::commit();
        
                return ajax_response(true, [],[], "Status Approved Successfully", $this->success);
                }else{
                  DB::commit();
                  
                  return ajax_response(true, [],[], "Status Approved Successfully", $this->success);
                } 
              }
              else
              {
                DB::rollback();
                return ajax_response(false, [],'', "The current date is NOT within the financial year", $this->unauthorized );
          
              }
              }catch (\Exception $exception) {
                DB::rollback();
                //dd($exception);
               
                return ajax_response(true, [],[], "something went wrong, please try again", $exception);
                }catch (\Throwable $exception) {
                DB::rollback();   
            
                return ajax_response(true, [],[], "something went wrong, please try again", $exception);
           } 
	  // return redirect(route('cash_deposit_list'))->with('successMessage','Status Approved Successfully');	

	}
	
   public function myModal_cancel($id)
	{ 
		  /*  DB::table('tbl_cash_deposit')
		   ->where('id', $id)
		   ->update([
					'status' => 'rejected' 
				   ]);   */
			return redirect(route('cash_deposit_list'))->with('successMessage','Status Rejected Successfully');
			//echo json_encode($return);die;
		
    }  

	public function myModal_cancels(Request $request)
	{ 
	  //	dd($request);
    $current = Carbon::now()->format('Y-m-d H:i:s'); 
    $user_id=Session::get('user_id');
    $login_user = DB::table('tbl_user')
    ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
    ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
    ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation', 'tbl_user.company_id')
    ->where('tbl_user.id', '=', $user_id)
    ->get()->first();	 
  //  dd( $login_user->id);
		DB::table('tbl_cash_deposit')
		->where('id', $request->deposit_id)
		->update([
				 'status' => 'Rejected',
         'system_admin'  => $login_user->id ,
				 'rejected_reason'  => $request->deposit_name,
         'company_id' => $login_user->company_id,
         'cancel_by'         => $user_id,
				 'cancel_date'       => $current,
				]);
	 return redirect(route('cash_deposit_list'))->with('successMessage','Status Rejected Successfully');
 	}
	  
   public function get_route_filter($id,$url_route)
    {
	  $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);

	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($route as $routename)   
		{ 
			?>
			<option <?php if($routename->id==$url_route) { echo "selected";} ?> value="<?php echo $routename->id ?>"  ><?php echo $routename->route_code.' - '.ucfirst($routename->route_name) ?></option>	
			<?php		
		}
				 
    }
	 
 }

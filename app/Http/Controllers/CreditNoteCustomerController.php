<?php
namespace App\Http\Controllers;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\FinancialYearModel;
use App\Models\GLMasterModel;
use App\Models\CostCenterModel;
use App\Models\SalesmanLoadModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;
use App\Models\WarehouseModel;
use App\Models\ExpenseTypeModel; 
use App\Exports\SalesManLoadListExport; 
use PDF; 
use Yajra\Datatables\Datatables;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CreditNoteCustomerController extends Controller
 {
	 
   public function list(Request $request)
    {
		 $cost_center =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $gl=WarehouseModel::all()->sortByDesc('id')->where('warehouse_type','=','1')->where('status', '=', 'active');
		 $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		return view('Finace_Transaction.Account_Receivable.credit_note_customer_list',compact('cost_center','gl'));
    }
	
   public function view($id)
	{ 
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_credit_note_customer_header')
		->leftJoin('tbl_user', 'tbl_credit_note_customer_header.entered_by', '=', 'tbl_user.id')
		->leftJoin('tbl_user as appr_user', 'tbl_credit_note_customer_header.approved_by', '=', 'appr_user.id')
		->leftJoin('tbl_user as cancel_user', 'tbl_credit_note_customer_header.cancel_by', '=', 'cancel_user.id')
		->leftJoin('tbl_currency_type', 'tbl_credit_note_customer_header.currency', '=', 'tbl_currency_type.id')
		->select('tbl_credit_note_customer_header.*','tbl_user.first_name','tbl_currency_type.currency_notation','appr_user.first_name as approve_user','cancel_user.first_name as canceled_user')
		->where('tbl_credit_note_customer_header.id', '=', $id)->get()->first();

	if (!is_object($get_data)) {
		return redirect(route('finance_credit_note_customer_list'))->with('successMessage', "No Record Found");
		  } 
		$get_data_details =DB::table('tbl_credit_note_customer_details')
           ->leftJoin('tbl_gl_master', 'tbl_credit_note_customer_details.gl_id', '=', 'tbl_gl_master.id')
		   ->leftJoin('tbl_cost_center', 'tbl_credit_note_customer_details.cost_center_id', '=', 'tbl_cost_center.id')
           ->select('tbl_credit_note_customer_details.*','tbl_gl_master.gl_name','tbl_gl_master.gl_code','tbl_cost_center.cost_center_name')->where('tbl_credit_note_customer_details.header_id', '=', $id)->get()->all();	 
		   
		
		return view('Finace_Transaction.Account_Receivable.credit_note_customer_view',compact('get_data','get_data_details'));
	 }

	 public function edit($id)
	 { 
		 $user_id=Session::get('user_id');
		 $get_data =DB::table('tbl_credit_note_customer_header')
		 ->leftJoin('tbl_user', 'tbl_credit_note_customer_header.entered_by', '=', 'tbl_user.id')
		 ->leftJoin('tbl_user as appr_user', 'tbl_credit_note_customer_header.approved_by', '=', 'appr_user.id')
		 ->leftJoin('tbl_currency_type', 'tbl_credit_note_customer_header.currency', '=', 'tbl_currency_type.id')
		 ->select('tbl_credit_note_customer_header.*','tbl_user.first_name','tbl_currency_type.currency_notation','appr_user.first_name as approve_user')
		 ->where('tbl_credit_note_customer_header.id', '=', $id)->get()->first();
		 if (!is_object($get_data)) {
			return redirect(route('finance_credit_note_customer_list'))->with('successMessage', "No Record Found");
			  } 
		 $get_data_details =DB::table('tbl_credit_note_customer_details')
			->leftJoin('tbl_gl_master', 'tbl_credit_note_customer_details.gl_id', '=', 'tbl_gl_master.id')
			->leftJoin('tbl_cost_center', 'tbl_credit_note_customer_details.cost_center_id', '=', 'tbl_cost_center.id')
			->select('tbl_credit_note_customer_details.*','tbl_gl_master.gl_name','tbl_gl_master.gl_code','tbl_cost_center.cost_center_name')->where('tbl_credit_note_customer_details.header_id', '=', $id)->get()->all();
			//$glmaster =GLMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
			//$glmaster =GLMasterModel::where('status', '=', 'active')->Where(function($query) { $query->where('bank_gl', '>', '0')->orWhere('customer_gl', '>', '0')->orWhere('expense_type_gl', '>', '0');})->get();
			$glmaster = DB::table('tbl_gl_master')
			->select('tbl_gl_master.id','tbl_gl_master.gl_name','tbl_gl_master.gl_code') 
			->Where(function($query) { $query
			->where('bank_gl', '>', '0')
			->orWhere('customer_gl', '>', '0')
			->orWhere('expense_type_gl', '>', '0')
			->orWhere('general_ledger', '>', '0')
			->orWhere('material_type_gl', '>', '0');})
				->where('tbl_gl_master.status', '=', 'active') 
				->orderBy('id','desc')
				 ->get();
			$cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');	  
			$financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();
			
		 return view('Finace_Transaction.Account_Receivable.credit_note_customer_edit',compact('get_data','get_data_details','glmaster','cost_center','financial_year','user_id'));
	  }

	 
   public function add()
	{	
	   $user_id=Session::get('user_id');
	   $user_name=Session::get('user_name');
 
	   $result = DB::table('tbl_credit_note_customer_header')
	   ->select('tbl_credit_note_customer_header.cnc_code','tbl_credit_note_customer_header.id')->get()->sortByDesc('id')->first();
			 
	   if($result=='')
		 {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->cnc_code;
		 }
	   else
		 {
			$getcode = $result->cnc_code; 
			$last_code = ++$getcode;
		 }
		 //gl_code  $glmaster =GLMasterModel::where('status', '=', 'active')->Where(function($query) { $query->where('bank_gl', '>', '0')->orWhere('customer_gl', '>', '0')->orWhere('expense_type_gl', '>', '0');})->get();
		// $glmaster =GLMasterModel::where('status', '=', 'active')->Where(function($query) { $query->where('bank_gl', '>', '0')->orWhere('customer_gl', '>', '0')->orWhere('expense_type_gl', '>', '0');})->get();
		  
		$glmaster = DB::table('tbl_gl_master')
		->select('tbl_gl_master.id','tbl_gl_master.gl_name','tbl_gl_master.gl_code') 
		->Where(function($query) { $query
		->where('bank_gl', '>', '0')
		->orWhere('customer_gl', '>', '0')
		->orWhere('expense_type_gl', '>', '0')
		->orWhere('general_ledger', '>', '0')
		->orWhere('material_type_gl', '>', '0');})
			->where('tbl_gl_master.status', '=', 'active')
			 
			->orderBy('id','desc')
			 ->get();
			//dd($glmaster);
		 // $glmaster =GLMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();

		 $login_user = DB::table('tbl_user')
		 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_user.id','tbl_user.first_name', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();


      return view('Finace_Transaction.Account_Receivable.credit_note_customer',compact('glmaster','cost_center','user_id','last_code','financial_year','login_user'));
    }

	

	public function get_gl_division_customer_credt($ac_divisions)
	{
		 
		 
		$glmaster = DB::table('tbl_gl_master')
		->select('tbl_gl_master.id','tbl_gl_master.gl_name','tbl_gl_master.gl_code') 
		->Where(function($query) { $query
		->where('bank_gl', '>', '0')
		->orWhere('customer_gl', '>', '0')
		->orWhere('expense_type_gl', '>', '0')
		->orWhere('general_ledger', '>', '0')
		->orWhere('material_type_gl', '>', '0');})
			->where('tbl_gl_master.status', '=', 'active')
			->where('tbl_gl_master.account_division',$ac_divisions)
			->orderBy('id','desc')
			 ->get();
	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($glmaster as $glmaster)
		{
			?>
			<option value="<?php echo $glmaster->id ?>"  gl_name="<?php echo $glmaster->gl_name ?>"  gl_name="<?php $glmaster->gl_name ?>" > <?php echo $glmaster->gl_code.' - '.$glmaster->gl_name ?> </option>					

			 <?php		
		}
    }
 

	public function get_gl($ac_division,$gl_code_credit)
	{
		 
		$gl_exploade = explode(',', $gl_code_credit); 
		$glmaster = DB::table('tbl_gl_master')
		->select('tbl_gl_master.id','tbl_gl_master.gl_name','tbl_gl_master.gl_code') 
		->Where(function($query) { $query
		->where('bank_gl', '>', '0')
		->orWhere('customer_gl', '>', '0')
		->orWhere('expense_type_gl', '>', '0')
		->orWhere('general_ledger', '>', '0')
		->orWhere('material_type_gl', '>', '0');})
			->where('tbl_gl_master.status', '=', 'active')
			->whereNotIn('tbl_gl_master.id',$gl_exploade)
			->where('tbl_gl_master.account_division',$ac_division)

			->orderBy('id','desc')
			 ->get();
	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($glmaster as $glmaster)
		{
			?>
			<option value="<?php echo $glmaster->id ?>"  gl_name="<?php echo $glmaster->gl_name ?>"  gl_name="<?php $glmaster->gl_name ?>" > <?php echo $glmaster->gl_code.' - '.$glmaster->gl_name ?> </option>					

			 <?php		
		}
    }
 
	
	public function get_cost_center()
	{
	   $cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  ?>
		<option  value=""> </option>
		<?php
		foreach($cost_center as $cost_center)
	      {
			?>
			<option value="<?php echo $cost_center->id ?>"> <?php echo $cost_center->cost_center_name ?></option>	
			<?php		
		  }
		
	}

   public function save(Request $request)
	{
		
		ini_set('memory_limit', '-1');
	  $company_id=Session::get('company_id');	
	  $user_id=Session::get('user_id');
	  $login_user = DB::table('tbl_user')
	   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
	   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
	   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
	   ->where('tbl_user.id', '=', $user_id)
	   ->get()->first();
	  $current = Carbon::now();

	if($request->updated_id){

		DB::beginTransaction();
		try{

       $data3=array
		(	
			'cnc_date'           =>  $request->cnc_date,
			'remark'             =>  $request->remark,
			'account_division'    =>  $request->account_division,
			'total_dr'           =>  $request->debit_totali,
			'total_cr'           =>  $request->credit_totali,
			'updated_at'         =>  $current,
		);
		//dd($data3);
	DB::table('tbl_credit_note_customer_header')->where('id', $request->updated_id)->update($data3);	
	DB::table('tbl_credit_note_customer_details')->where('header_id', $request->updated_id)->delete();	

	if(count($request->gl_name)>0)
		{
		  foreach($request['gl_name'] as $key => $n)
			{
				$data2=array
						(				 
							'header_id'       => $request->updated_id,
							'gl_id'           => $request->gl_name[$key ],
							'post_reference'  => $request->post_reference[$key ],
							'cost_center_id'  => $request->cost_center[$key ],
							'debit'           => $request->debit[$key ],
							'credit'          => $request->credit[$key ],
							'created_at'      => $current,
						);
						DB::table('tbl_credit_note_customer_details')->insert($data2);
			
			}
	   }

	      DB::commit();
	     return redirect(route('finance_credit_note_customer_list'))->with('successMessage','Credit Note Customer Update Successfully');	

		}

		catch (\Exception $exception)
		{
			
			DB::rollback();
			return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			
		}
		catch (\Throwable $exception)
		{
				
			DB::rollback();
			return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
		}

      }else{

		DB::beginTransaction();
		try{

			$data3=array
			(				 
				'currency'           =>  $login_user->currency_id,
				'cnc_code'           =>  $request->cnc_code,
				'cnc_date'           =>  $request->cnc_date,
				'account_division'    =>  $request->account_division,
				'entered_by'         =>  $request->entered_by,
				'remark'             =>  $request->remark,
				'company_id'         =>  $company_id,
				'total_dr'           =>  $request->debit_totali,
				'total_cr'           =>  $request->credit_totali,
				'approved_by'        =>  $request->approved_by,
				'reson'			     =>  $request->reson,
				'status'		     =>	 'pending',
				'created_at'         =>  $current,
			);
			//dd($data3);
		$header_id =DB::table('tbl_credit_note_customer_header')->insertGetId($data3);	

		if(count($request->gl_name)>0)
			{
			foreach($request['gl_name'] as $key => $n)
				{
					$data2=array
							(				 
								'header_id'       => $header_id,
								'gl_id'           => $request->gl_name[$key ],
								'post_reference'  => $request->post_reference[$key ],
								'cost_center_id'  => $request->cost_center[$key ],
								'debit'           => $request->debit[$key ],
								'credit'          => $request->credit[$key ],
								'created_at'      => $current,
							);
							DB::table('tbl_credit_note_customer_details')->insert($data2);
				
				}
		   }

               DB::commit();
			   return redirect(route('finance_credit_note_customer_list'))->with('successMessage','Credit Note Customer Save Successfully');	
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
	}
	 
  
    }
	
	
   public function get_approved($id)
	{
		DB::beginTransaction();
		try{ 
			
		  $check_approval_id =DB::table('tbl_credit_note_customer_header')
		  ->leftJoin('tbl_user', 'tbl_credit_note_customer_header.approved_by', '=', 'tbl_user.id')
		  ->select('tbl_credit_note_customer_header.id','tbl_credit_note_customer_header.status','tbl_user.first_name')
		  ->where('tbl_credit_note_customer_header.id', $id)
		  ->where('tbl_credit_note_customer_header.status','!=','pending')
		  ->get()->first();
		   
		  if(is_object($check_approval_id)){
			   
			  if($check_approval_id->status=='approved'){
				  DB::rollback();
				  return redirect(route('finance_credit_note_customer_list'))->with('alertMessage','Credit Note Already Approved  By  '.$check_approval_id->first_name); 
			  }
			  if($check_approval_id->status=='rejected'){
				  DB::rollback();
				 return redirect(route('finance_credit_note_customer_list'))->with('alertMessage','Credit Note Already Rejected'); 
			  }
		  }

		$user_id=Session::get('user_id');
		$current = Carbon::now()->format('Y-m-d H:i:s'); 

		DB::table('tbl_credit_note_customer_header')
		->where('id', $id)
		->update([
			       'status'     => 'approved',
			       'approved_by'     => $user_id,
			       'approved_date' => $current
		        ]); 
				DB::table('tbl_credit_note_customer_details')
				->where('header_id', $id)
				->update([ 'is_approve'     => '1'  ]); 

			$get_reversal =DB::table('tbl_credit_note_customer_header')
			->select('tbl_credit_note_customer_header.*')
			->where('id', $id)->get()->first();
					 //	dd($get_reversal);
			$get_reversal_detials =DB::table('tbl_credit_note_customer_details')
				->select('tbl_credit_note_customer_details.*')
				->where('tbl_credit_note_customer_details.header_id', $id)->get();
					
			 //finance jounral entry data store Start Reversal Entry
				$company_id=Session::get('company_id');	
				$user_id=Session::get('user_id');
				 $result = DB::table('tbl_journal_entry_header')
				 ->select('tbl_journal_entry_header.journal_code','tbl_journal_entry_header.id')->get()->sortByDesc('id')->first();
				 
				 if($result=='')
					 {
					 $getcode = ManageCodeModel::where('id', 1)->first();
					 $last_code_jv = $getcode->journal_code;
					 }
				 else 
					 {
					 $getcode = $result->journal_code; 
					 $last_code_jv = ++$getcode;
					 }


					 $data33=array
					 (				 
					 'currency'               	=>  $get_reversal->currency,
					 'journal_code'       		=>  $last_code_jv,
					 'journal_date'       		=>  $current,
					 'entered_by'         		=>  $user_id,
					 'remark'             		=>  $get_reversal->remark,
					 'company_id'         		=>  $company_id,
					 'total_dr'           		=>  $get_reversal->total_dr,
					 'total_cr'          		=>  $get_reversal->total_cr,
					 'approved_by'        		=>  $user_id,	    
					 'status'		        	=>	'approved',
					 'approved_date'            =>  $current,
					 'transcation_type_flag'    => '2',
					 'transcation_type_id'  	=> $get_reversal->id,
					 'created_at'         		=>  $current,
					 'transaction_source'		=>	'Credti Note (Customer)', 
					 );
					   // dd($data33);
				 $header_id =DB::table('tbl_journal_entry_header')->insertGetId($data33);	

			  
					 foreach($get_reversal_detials as $keys => $details)
						 {
							 //dd($details);
							 $data23=array
									 (				 
										 'header_id'       => $header_id,
										 'gl_id'           => $details->gl_id,
										 'post_reference'  => $details->post_reference,
										 'cost_center_id'  => $details->cost_center_id,
										 'debit'           => $details->debit,
										 'credit'          => $details->credit,
										 'is_approve'      => '1',
										 'created_at'      => $current,
									 );
									 DB::table('tbl_journal_entry_details')->insert($data23);			   
						 } 

	            //finance jounral entry data store end Reversal entry

		  DB::commit();			
	      return redirect(route('finance_credit_note_customer_list'))->with('successMessage','Status Approved Successfully');	
       }catch (\Exception $exception) {
		  DB::rollback();
		 // dd($exception);
		  return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', "Something Went Wrong, Please Try Again." . $exception);
  
		}catch (\Throwable $exception) {
		  DB::rollback();   
		  return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
		}  
	}
	
   public function cancel_credit_note_customer(Request $request)
	{

		DB::beginTransaction();
		try{ 
			
		  $check_approval_id =DB::table('tbl_credit_note_customer_header')
		  ->leftJoin('tbl_user', 'tbl_credit_note_customer_header.cancel_by', '=', 'tbl_user.id')
		  ->select('tbl_credit_note_customer_header.id','tbl_credit_note_customer_header.status','tbl_user.first_name')
		  ->where('tbl_credit_note_customer_header.id', $request->journal_id)
		  ->where('tbl_credit_note_customer_header.status','!=','pending')
		  ->get()->first();
		   
		  if(is_object($check_approval_id)){
			   
			  if($check_approval_id->status=='approved'){
				  DB::rollback();
				  return redirect(route('finance_credit_note_customer_list'))->with('alertMessage','Credit Note Already Approved'); 
			  }
			  if($check_approval_id->status=='rejected'){
				  DB::rollback();
				 return redirect(route('finance_credit_note_customer_list'))->with('alertMessage','Credit Note Already Rejected  By  '.$check_approval_id->first_name); 
			  }
		  }

		$current = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');	
		DB::table('tbl_credit_note_customer_header')
		->where('id', $request->journal_id)
		->update([
					'status'        => 'rejected',
					'cancel_by'     => $user_id,
					'cancel_date'   => $current,
					'reson'         => $request->reason_name
				]);

		  DB::commit();
		  return redirect(route('finance_credit_note_customer_list'))->with('successMessage','Status Rejected Successfully');
	    }catch (\Exception $exception) {
		  DB::rollback();
		  return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', "Something Went Wrong, Please Try Again." . $exception);
  
		}catch (\Throwable $exception) {
		  DB::rollback();   
		  return redirect(route('finance_credit_note_customer_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
		} 
    }


	public function salesmanloadexcelexport($id)  
	{
		 
      return Excel::download(new SalesManLoadListExport($id), 'salesmanloadexcelexport.xlsx'); 
         
	}
	
	
	public function salesmanloadpdfexport($id)  
	{
		 
       $get_data =DB::table('tbl_route_salesmanload_header')
		->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_salesman', 'tbl_route_salesmanload_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_route_salesmanload_header.currency', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_warehouse', 'tbl_route_salesmanload_header.warehouse_id', '=', 'tbl_warehouse.id')
	  
		->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_salesman.contact_number','tbl_currency_type.currency_notation','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')->where('tbl_route_salesmanload_header.id', '=', $id)->get()->first();

		$get_data_details =DB::table('tbl_route_salesmanload_details')
 
		->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id')

		->select('tbl_route_salesmanload_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_salesmanload_details.header_id', '=', $id)->get()->all();	
		 
		 $pdf=PDF::loadView('export.pdf.stock_request_pdf',compact('get_data','get_data_details'));
		 
		 
      return  $pdf->download('salesmanloadexcelexport.pdf'); 
	  
         
	}
	
	public function list_ajax(Request $request)
    {
		ini_set('memory_limit',-1);
		$current_date=date("Y-m-d");	
		if ($request->ajax()) {

		   $get_data = DB::table('tbl_credit_note_customer_header as jn')
		     ->leftJoin('tbl_user', 'jn.entered_by', '=', 'tbl_user.id')
			 ->leftJoin('tbl_user as appr_user', 'jn.approved_by', '=', 'appr_user.id')
	         ->select('jn.cnc_code','jn.cnc_date',
			   'tbl_user.first_name',
			   'jn.total_dr',
			   'jn.total_cr',
			   'jn.approved_by',
			   'jn.status','jn.id','appr_user.first_name as approve_user') 
			   ->orderBy('jn.id', 'DESC');

			   if(count($request->all()) < 1)
			   {
				 $get_data->whereBetween(DB::raw("(STR_TO_DATE(jn.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdates') != ''){
			       $get_data->whereBetween(DB::raw("(STR_TO_DATE(jn.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
		    	}
				    
				 
			   $get_filtered_datas=$get_data->get()->all();
			 
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
                 $stock_requests[$key]['cnc_code']=$get_filters->cnc_code;
                 $stock_requests[$key]['cnc_date']= date("d-m-Y", strtotime($get_filters->cnc_date));
                 $stock_requests[$key]['entered_by']=$get_filters->first_name;
                 $stock_requests[$key]['total_dr']=number_format($get_filters->total_dr,2);
                 $stock_requests[$key]['total_cr']=number_format($get_filters->total_dr,2);
                 $stock_requests[$key]['approved_by']=$get_filters->approve_user;
                 $stock_requests[$key]['status']    =ucfirst($get_filters->status);
                 $stock_requests[$key]['id']    =$get_filters->id;
                // $stock_requests[$key]['id']    =$get_filters->id;
                 }
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				  <i class="fas fa-ellipsis-v"></i></button>
				  <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="finance_credit_note_customer_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
				  </i> </a>'; 
				  if($stock_requests['status']=='Pending'){
					$edit_button .='<a class="dropdown-item" href="finance_credit_note_customer_edit/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
					</i> </a>';
				  }
				  $edit_button .=' </ul>  </div>';
				  
                   return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	
	 
	
 }

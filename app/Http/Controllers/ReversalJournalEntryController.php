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
use App\Models\JournalEntryHeaderModel;
use App\Models\WarehouseModel;
use App\Exports\SalesManLoadListExport; 
use PDF; 
use Yajra\Datatables\Datatables;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReversalJournalEntryController extends Controller
 {
	 
   public function list(Request $request)
    {
	
		 /* $cost_center =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $gl=WarehouseModel::all()->sortByDesc('id')->where('warehouse_type','=','1')->where('status', '=', 'active'); */
		return view('Finace_Transaction.Journal_Transaction.reversal_journal_entry_list');
    }
	
   public function view($id)
	{ 
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_reversal_journal_entries')
			->leftJoin('tbl_user', 'tbl_reversal_journal_entries.reverse_by', '=', 'tbl_user.id')
			->leftJoin('tbl_journal_entry_header', 'tbl_reversal_journal_entries.jv_entry', '=', 'tbl_journal_entry_header.id')
			->leftJoin('tbl_user as appr_user', 'tbl_reversal_journal_entries.approved_by', '=', 'appr_user.id')
			->leftJoin('tbl_user as cancel_user', 'tbl_reversal_journal_entries.cancel_by', '=', 'cancel_user.id')
			->leftJoin('tbl_currency_type', 'tbl_reversal_journal_entries.currency', '=', 'tbl_currency_type.id')
			->select('tbl_reversal_journal_entries.*','tbl_user.first_name','tbl_currency_type.currency_notation','appr_user.first_name as approve_user','cancel_user.first_name as canceled_user','tbl_journal_entry_header.journal_code')
			->where('tbl_reversal_journal_entries.id', '=', $id)->get()->first();

	  if (!is_object($get_data))
	   {
		    return redirect(route('finance_reversal_entry_list'))->with('successMessage', "No Record Found");
	   } 
		$get_data_details =DB::table('tbl_reversal_journal_entry_details')
           ->leftJoin('tbl_gl_master', 'tbl_reversal_journal_entry_details.gl_id', '=', 'tbl_gl_master.id')
		   ->leftJoin('tbl_cost_center', 'tbl_reversal_journal_entry_details.cost_center_id', '=', 'tbl_cost_center.id')
           ->select('tbl_reversal_journal_entry_details.*','tbl_gl_master.gl_name','tbl_gl_master.gl_code','tbl_cost_center.cost_center_name')->where('tbl_reversal_journal_entry_details.header_id', '=', $id)->get()->all();	 
		     /* dd($get_data,$get_data_details);  */  
		
		return view('Finace_Transaction.Journal_Transaction.reversal_entry_view',compact('get_data','get_data_details'));
	 }

	 

	 
   public function add()
	{	
	   $user_id=Session::get('user_id');
	   $user_name=Session::get('user_name');
 
	   $result = DB::table('tbl_reversal_journal_entries')
	   ->select('tbl_reversal_journal_entries.reversal_jv_code','tbl_reversal_journal_entries.id')->get()->sortByDesc('id')->first();
			 
	   if($result=='')
		 {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->reverse_jv_code;
		 }
	   else
		 {
			$getcode = $result->reversal_jv_code; 
			$last_code = ++$getcode;
		 }
		
		 //$jv_no =JournalEntryHeaderModel::all()->sortByDesc('id')->where('status', '=', 'approved')->where('reversal_status', '=', 'pending');

		 $jv_no = DB::table('tbl_journal_entry_header')
		->select('tbl_journal_entry_header.journal_code','tbl_journal_entry_header.journal_date','tbl_journal_entry_header.id')
		->where('status', '=', 'approved')
		->where('reversal_status', '=', 'pending')
		->where('transcation_type_flag', '=', '0')
		->orderBy('tbl_journal_entry_header.id','Desc')
		->get();

		$login_user = DB::table('tbl_user')
		 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_user.id','tbl_user.first_name', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();

		 $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();
		 // dd($jv_no);
      return view('Finace_Transaction.Journal_Transaction.reversal_journal_entry',compact('jv_no','user_id','last_code','login_user','financial_year'));
    }

	public function get_gl()
	{
	  $glmaster =GLMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');		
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
	
   public function get_jv_entry($jv_id,$reversal_date)
    {
		$result = DB::table('tbl_reversal_journal_entries')
		->select('tbl_reversal_journal_entries.reversal_jv_code','tbl_reversal_journal_entries.id')->get()->sortByDesc('id')->first();
			  
		if($result=='')
		  {
			 $getcode = ManageCodeModel::where('id', 1)->first();
			 $last_code = $getcode->reverse_jv_code;
		  }
		else
		  {
			 $getcode = $result->reversal_jv_code; 
			 $last_code = ++$getcode;
		  }

		$user_id=Session::get('user_id');
	    $user_name=Session::get('user_name');
		//$jv_no =JournalEntryHeaderModel::all()->sortByDesc('id')->where('status', '=', 'approved');

		$jv_no = DB::table('tbl_journal_entry_header')
		->select('tbl_journal_entry_header.journal_code','tbl_journal_entry_header.journal_date','tbl_journal_entry_header.id')
		->where('status', '=', 'approved')
		->where('reversal_status', '=', 'pending')
		->where('transcation_type_flag', '=', '0')
		->orderBy('tbl_journal_entry_header.id','Desc')
		->get();
		$get_data =DB::table('tbl_journal_entry_header')
		->leftJoin('tbl_user', 'tbl_journal_entry_header.entered_by', '=', 'tbl_user.id')
		->leftJoin('tbl_user as appr_user', 'tbl_journal_entry_header.approved_by', '=', 'appr_user.id')
		->leftJoin('tbl_currency_type', 'tbl_journal_entry_header.currency', '=', 'tbl_currency_type.id')
		->select('tbl_journal_entry_header.*','tbl_user.first_name','tbl_currency_type.currency_notation','appr_user.first_name as approve_user')
		->where('tbl_journal_entry_header.id', '=', $jv_id)->get()->first();
	
		$get_data_details =DB::table('tbl_journal_entry_details')
		   ->leftJoin('tbl_gl_master', 'tbl_journal_entry_details.gl_id', '=', 'tbl_gl_master.id')
		   ->leftJoin('tbl_cost_center', 'tbl_journal_entry_details.cost_center_id', '=', 'tbl_cost_center.id')
		   ->select('tbl_journal_entry_details.*','tbl_gl_master.gl_name','tbl_gl_master.id as gl_id','tbl_gl_master.gl_code','tbl_cost_center.cost_center_name','tbl_cost_center.id as cost_center_id')->where('tbl_journal_entry_details.header_id', '=', $jv_id)->get()->all();
/* dd($get_data,$get_data_details); */
     $login_user = DB::table('tbl_user')
		 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_user.id','tbl_user.first_name', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();

		 $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();
       
		 $glmaster =GLMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');	
		return view('Finace_Transaction.Journal_Transaction.reversal_journal_entry',compact('get_data','user_id','last_code','login_user','jv_no','get_data_details','glmaster','cost_center','reversal_date','financial_year'));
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
	  DB::beginTransaction();
		try{
  
	  $data3=array
			(				 
			'currency'               =>  $login_user->currency_id,
			'reversal_jv_code'       =>  $request->revers_journal_code, 
			'journal_code'           =>  $request->journal_code,
			'reversal_jv_date'       =>  $request->return_jv_date,
			'jv_entry'               =>  $request->jv_no, 
			'journal_date'           =>  $request->journal_date, 
			'reverse_by'             =>  $request->reverse_by,
			'remark'                 =>  $request->remark,
			'total_dr'               =>  $request->debit_totali,
			'total_cr'               =>  $request->credit_totali,
			'approved_by'            =>  $request->approved_by,
			'status'		         =>	'pending',
			'created_at'             =>  $current,
			);
			 
		$header_ids =DB::table('tbl_reversal_journal_entries')->insertGetId($data3);	

		if(count($request->gl_id)>0)
			{				
			foreach($request['gl_id'] as $key => $n)
				{
					$data2=array
							(				 
								'header_id'       => $header_ids,
								'gl_id'           => $request->gl_id[$key],
								'post_reference'  => $request->post_reference[$key],
								'cost_center_id'  => $request->cost_center_id[$key],
								'debit'           => $request->debit[$key],
								'credit'          => $request->credit[$key],
								'created_at'      => $current,
							);							
							DB::table('tbl_reversal_journal_entry_details')->insert($data2);				
				}
		   }

	  

		   DB::table('tbl_journal_entry_header')
	   ->where('id', $request->jv_no)
	   ->update([
				'reversal_status' => 'reversed'
		       ]);
                DB::commit();
				return redirect(route('finance_reversal_entry_list'))->with('successMessage','Reversal Journal Entry Save Successfully');			
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback(); 

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('finance_reversal_entry_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('finance_reversal_entry_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('finance_reversal_entry_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

    }
	
	
   public function get_approved($id)
	{
		$user_id=Session::get('user_id');
		$current = Carbon::now()->format('Y-m-d H:i:s'); 

		
		DB::beginTransaction();
		try{
			 
		$check_approval_id =DB::table('tbl_reversal_journal_entries')
		->leftJoin('tbl_user', 'tbl_reversal_journal_entries.approved_by', '=', 'tbl_user.id')
		->select('tbl_reversal_journal_entries.id','tbl_reversal_journal_entries.status','tbl_user.first_name')
		->where('tbl_reversal_journal_entries.id', $id)
		->where('tbl_reversal_journal_entries.status','!=','pending')
		->get()->first();
		 
		if(is_object($check_approval_id)){
			 
			if($check_approval_id->status=='approved'){
				DB::rollback();
				return redirect(route('finance_reversal_entry_list'))->with('alertMessage','Reversal Jv Entry Already Approved  By  '.$check_approval_id->first_name); 
			}
			if($check_approval_id->status=='rejected'){
				DB::rollback();
			   return redirect(route('finance_reversal_entry_list'))->with('alertMessage','Reversal Jv Entry Already Rejected  By  '.$check_approval_id->first_name); 
			}
           }

				DB::table('tbl_reversal_journal_entries')
				->where('id', $id)
				->update([
						'status'     => 'approved',
						'approved_by'     => $user_id,
						'approved_date' => $current
						]); 
				DB::table('tbl_reversal_journal_entry_details')
				->where('header_id', $id)
				->update([ 'is_approve'     => '1'  ]); 

    		     $get_reversal =DB::table('tbl_reversal_journal_entries')
				   ->select('tbl_reversal_journal_entries.id','tbl_reversal_journal_entries.currency','tbl_reversal_journal_entries.remark','tbl_reversal_journal_entries.total_dr','tbl_reversal_journal_entries.total_cr','tbl_reversal_journal_entries.jv_entry')
				   ->where('id', $id)->get()->first();
						//	dd($get_reversal);
				 $get_reversal_detials =DB::table('tbl_reversal_journal_entry_details')
				    ->select('tbl_reversal_journal_entry_details.*')
					  ->where('tbl_reversal_journal_entry_details.header_id', $id)->get();
						 
				//finance jounral entry data store Start Reversal Entry
				   $company_id=Session::get('company_id');	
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
						'approved_date'             =>  $current,
						'transcation_type_flag'     => '1',
						'transcation_type_id'  		=> $get_reversal->jv_entry,
						'created_at'         		=>  $current,
						'transaction_source'			=>	'Reversal Journal Entry', 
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
	          return redirect(route('finance_reversal_entry_list'))->with('successMessage','Status Approved Successfully');	
              }catch (\Exception $exception) {
				DB::rollback();
			   
				return redirect(route('finance_reversal_entry_list'))->with('alertMessage', "Something Went Wrong, Please Try Again." . $exception->getMessage());
		
				}catch (\Throwable $exception) {
				DB::rollback();   
				return redirect(route('finance_reversal_entry_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
				}
	}
	
   public function cancel_reversal(Request $request)
	{
                
				$current = Carbon::now()->format('Y-m-d H:i:s'); 
				$user_id=Session::get('user_id');	

				DB::beginTransaction();
				try{
					 
				$check_approval_id =DB::table('tbl_reversal_journal_entries')
					->leftJoin('tbl_user', 'tbl_reversal_journal_entries.approved_by', '=', 'tbl_user.id')
					->select('tbl_reversal_journal_entries.id','tbl_reversal_journal_entries.status','tbl_user.first_name')
					->where('tbl_reversal_journal_entries.id', $request->reversal_id)
					->where('tbl_reversal_journal_entries.status','!=','pending')
					->get()->first();
		           
				if(is_object($check_approval_id)){
					
					if($check_approval_id->status=='approved')
					 {
						DB::rollback();
						return redirect(route('finance_reversal_entry_list'))->with('alertMessage','Reversal Jv Entry Already Approved  By  '.$check_approval_id->first_name); 
					 }
					if($check_approval_id->status=='rejected')
					 {
						DB::rollback();
					    return redirect(route('finance_reversal_entry_list'))->with('alertMessage','Reversal Jv Entry Already Rejected  By  '.$check_approval_id->first_name); 
					 }
				}

				DB::table('tbl_reversal_journal_entries')
				->where('id', $request->reversal_id)
				->update([
							'status'        => 'rejected',
							'cancel_by'     => $user_id,
							'cancel_date'   => $current,
							'reson'         => $request->reason_name
						]);

						$get_reversal =DB::table('tbl_journal_entry_header')
						    ->select('tbl_journal_entry_header.id')
							->where('tbl_journal_entry_header.transcation_type_id', $request->journal_id)
							->where('tbl_journal_entry_header.transcation_type_flag', '1')->get()->first();
					 
						DB::table('tbl_journal_entry_header')
							->where('tbl_journal_entry_header.transcation_type_id', $get_reversal->id)
							->where('tbl_journal_entry_header.transcation_type_flag', '1')							 
							->update([
									'status'        => 'rejected',
									'cancel_by'     => $user_id,
									'cancel_date'   => $current,
									'reson'         => $request->reason_name
									]);

			    DB::commit();
                return redirect(route('finance_reversal_entry_list'))->with('successMessage','Status Cancel Successfully');
		       }
			   catch (\Exception $exception) {
				   
				 DB::rollback();
			   
				return redirect(route('finance_reversal_entry_list'))->with('alertMessage', "Something Went Wrong, Please Try Again." . $exception->getMessage());
		
				}catch (\Throwable $exception) {
				DB::rollback();   
				return redirect(route('finance_reversal_entry_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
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

		   $get_data = DB::table('tbl_reversal_journal_entries as jn')
		     ->leftJoin('tbl_user', 'jn.reverse_by', '=', 'tbl_user.id')
		     ->leftJoin('tbl_journal_entry_header', 'jn.jv_entry', '=', 'tbl_journal_entry_header.id')
			 ->leftJoin('tbl_user as appr_user', 'jn.approved_by', '=', 'appr_user.id')
	         ->select('jn.reversal_jv_code',
			   'jn.reversal_jv_date',
			   'jn.journal_date',
			   'tbl_user.first_name',
			   'tbl_journal_entry_header.journal_code',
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
                 $stock_requests[$key]['reversal_jv_code']=$get_filters->reversal_jv_code;
                 $stock_requests[$key]['journal_code']=$get_filters->journal_code;
                 $stock_requests[$key]['reversal_jv_date']= date("d-m-Y", strtotime($get_filters->reversal_jv_date));
                 $stock_requests[$key]['journal_date']= date("d-m-Y", strtotime($get_filters->journal_date));
                 $stock_requests[$key]['reverse_by']=$get_filters->first_name;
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
				  <a class="dropdown-item" href="reversal_entery_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
				  </i> </a></ul>  </div>';
				  
                   return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	
	 
	
 }

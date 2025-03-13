<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Models\BudgetAllocationModel;
use App\Models\ManageCodeModel;
use App\Models\BudgetAllocationDetailModel;
use DB;
use Illuminate\Http\Response;
use Carbon\Carbon;
use Yajra\Datatables\Datatables; 

class BudgetAllocationController extends Controller
{
     
	public function list()
     {   
		return view('Account_Setup.budget_allocation_list'); 
     }  
	public function add()
	 {    
		$result =BudgetAllocationModel::get()->sortByDesc('id')->first();
		if($result=='')
		 {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->budget_allocation_code;
		 }
		else
		 {
				$getcode = $result->budget_code; 
				$last_code = ++$getcode;
		 }

	      $costcenter =  DB::table('tbl_cost_center')
			->select('tbl_cost_center.*')->where('status', '=', 'active') 
			->orderBy('id','desc')
			->get()->all(); 

		  $financial_year =  DB::table('tbl_financial_year')
			->select('tbl_financial_year.*')->where('status', '=', 'active') 
			->get()->all(); 
 
		  $gl =  DB::table('tbl_gl_master as gl')
			->select('gl.id','gl.gl_code','gl.gl_name')->where('status', '=', 'active') 
			->orderBy('id','desc')
			->get()->all(); 
 
		  return view('Account_Setup.budget_allocation',compact('costcenter','last_code','financial_year','gl')); 
     } 
	public function save(Request $request)
	 {   
    	 
	    $user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			
	 	$data=new BudgetAllocationModel;
		if($request->updated_id) 
			{
				
				
				//ggfgfd
				if($request->status =='active'){
				$current_show = Carbon::now();
				$current = Carbon::now();
				$year = $current_show->year;
				$monthName = strtolower($current_show->monthName);
				$month = $current_show->month;
				$check_budget_order = DB::table('tbl_budget_check_purchase_order')
				->select('tbl_budget_check_purchase_order.*')
				->where('tbl_budget_check_purchase_order.cost_center_id', '=', $request->cost_center_id)
				->where('tbl_budget_check_purchase_order.month', '=', $monthName)
				->where('tbl_budget_check_purchase_order.year', '=', $year)
				->first();
				//dd($check_budget_order,$request->$monthName,$request->$monthName);
				if ($check_budget_order !== null) { 					 
						$avilable_budget =($request->$monthName) - ($check_budget_order->consumed_budget);
						$total_budget =($request->$monthName);
						$data3=array( 							 
							'available_budget'         =>  $avilable_budget,
							'total_budget'             =>  $total_budget,							 
							'updated_at'                =>  $current,										 
						   );  
						  // dd($data3);
					  DB::table('tbl_budget_check_purchase_order')->where('id',$check_budget_order->id)->update($data3);					 
					  
					}
				}
					//ggfgfd

					//dd($request);
			 $data3 = BudgetAllocationModel::find($request->updated_id); 
			 $data3 = array(
					'budget_amount' 		=> $request->budget_amount,   
					'status' 				=> $request->status, 
					
			  );
			  $header_id =DB::table('tbl_budget_allocation')->where('id',$request->updated_id)->update($data3);
			 
			  $data2=array(
					 'january' 			=> $request->january ,
					 'february' 		=> $request->february ,
					 'march'   			=> $request->march ,
					 'april'   			=> $request->april ,
					 'may'           	=> $request->may ,
					 'june'         	=> $request->june , 
					 'july'      		=> $request->july ,
					 'august'    		=> $request->august , 
					 'september'   		=> $request->september , 
					 'october'    		=> $request->october , 
					 'november'    		=> $request->november , 
					 'december'    		=> $request->december  
					 );
					 DB::table('tbl_budget_allocation_detail')->where('header_id',$request->updated_id)->update($data2);   
			   		$temp=array(
					 'january' 			=> $request->january ,
					 'header_id' 		=> $request->updated_id,
					 'february' 		=> $request->february ,
					 'march'   			=> $request->march ,
					 'april'   			=> $request->april ,
					 'may'           	=> $request->may ,
					 'june'         	=> $request->june , 
					 'july'      		=> $request->july ,
					 'august'    		=> $request->august , 
					 'september'   		=> $request->september , 
					 'october'    		=> $request->october , 
					 'november'    		=> $request->november , 
					 'december'    		=> $request->december  ,
					 'updated_user'     => $user_id,
			         'company_id'		=> $login_user->company_id
					 );
			   
			   DB::table('tbl_budget_allocation_detail_temp')->insert($temp);  

			return redirect(route('budget_allocation_list'))->with('successMessage','Budget Allocation Updated Successfully'); 
			}
		else
		{
			DB::beginTransaction();
			try{
				$data3 = array(
					'budget_code'		 	=> $request->budget_code, 
					'financial_year_id'		=> $request->year_from,  
					'cost_center_id' 		=> $request->cost_center, 
					'gl_id' 				=> $request->gl, 
					'budget_amount' 		=> $request->budget_amount, 
					'status' 				=> $request->status, 
					'created_user'          => $user_id,
					'company_id'			=> $login_user->company_id,
				  );
			  $header_id =DB::table('tbl_budget_allocation')->insertGetId($data3);
			  
			   $data2=array(
					 'january' 			=> $request->january ,
					 'header_id' 		=> $header_id,
					 'february' 		=> $request->february ,
					 'march'   			=> $request->march ,
					 'april'   			=> $request->april ,
					 'may'           	=> $request->may ,
					 'june'         	=> $request->june , 
					 'july'      		=> $request->july ,
					 'august'    		=> $request->august , 
					 'september'   		=> $request->september , 
					 'october'    		=> $request->october , 
					 'november'    		=> $request->november , 
					 'december'    		=> $request->december  
					 );
					 DB::table('tbl_budget_allocation_detail')->insert($data2);
					 
					 $temp=array(
					 'january' 			=> $request->january ,
					 'header_id' 		=> $header_id,
					 'february' 		=> $request->february ,
					 'march'   			=> $request->march ,
					 'april'   			=> $request->april ,
					 'may'           	=> $request->may ,
					 'june'         	=> $request->june , 
					 'july'      		=> $request->july ,
					 'august'    		=> $request->august , 
					 'september'   		=> $request->september , 
					 'october'    		=> $request->october , 
					 'november'    		=> $request->november , 
					 'december'    		=> $request->december  ,
					 'created_user'     => $user_id,
			         'company_id'		=> $login_user->company_id
					 );
			   
			   DB::table('tbl_budget_allocation_detail_temp')->insert($temp);

		DB::commit();
		return redirect(route('budget_allocation_list'))->with('successMessage','Budget Allocation Save Successfully');
        		
	}

	catch (\Exception $exception)
	 {
		
		DB::rollback();

		if ($exception->getCode() == 23000)
		 {
			return redirect(route('budget_allocation_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
		 }
		else
		 {
			return redirect(route('budget_allocation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
		 }
		
	 }
	catch (\Throwable $exception)
	 {
			
		 DB::rollback();
		 return redirect(route('budget_allocation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
	 }
     }
	} 
	  public function edit($id)   
	 {
	    $get_data = DB::table('tbl_budget_allocation')
		->leftjoin('tbl_cost_center','tbl_budget_allocation.cost_center_id','=','tbl_cost_center.id')
		->leftjoin('tbl_financial_year','tbl_budget_allocation.financial_year_id','=','tbl_financial_year.id')
		->leftjoin('tbl_gl_master','tbl_budget_allocation.gl_id','=','tbl_gl_master.id')
		->select(
			'tbl_budget_allocation.*',
			'tbl_cost_center.cost_center_name',
			'tbl_financial_year.start_date',
			'tbl_financial_year.end_date',
			'tbl_gl_master.gl_code',
			'tbl_gl_master.gl_name'
			)
		->where('tbl_budget_allocation.id', '=', $id)
		->first();
		if (!is_object($get_data)) {
			return redirect(route('budget_allocation_list'))->with('successMessage', "No Record Found");
			  } 
		   $get_data_detail_edit = DB::table('tbl_budget_allocation_detail')
		->select('tbl_budget_allocation_detail.*')
		->where('tbl_budget_allocation_detail.header_id','=', $id)
		->first();
		
		      
		return view('Account_Setup.budget_allocation',compact('get_data', 'get_data_detail_edit')); 
	} 
	 
	 public function view($id){
		 
		$get_data_header = DB::table('tbl_budget_allocation')
		->leftjoin('tbl_cost_center','tbl_budget_allocation.cost_center_id','=','tbl_cost_center.id')
		->leftjoin('tbl_financial_year','tbl_budget_allocation.financial_year_id','=','tbl_financial_year.id')
		->leftjoin('tbl_gl_master','tbl_budget_allocation.gl_id','=','tbl_gl_master.id')
		->select(
			'tbl_budget_allocation.*',
			'tbl_cost_center.cost_center_name',
			'tbl_financial_year.start_date',
			'tbl_financial_year.end_date',
			'tbl_gl_master.gl_code',
			'tbl_gl_master.gl_name'
			)
		->where('tbl_budget_allocation.id','=', $id)->first(); 
	
		if (!is_object($get_data_header)) {
			return redirect(route('budget_allocation_list'))->with('successMessage', "No Record Found");
			  } 
		$get_data_detail = DB::table('tbl_budget_allocation_detail')
		->select('tbl_budget_allocation_detail.*')
		->where('tbl_budget_allocation_detail.header_id','=', $id)
		->first();
		
		return view('Account_Setup.budget_allocation_view',compact('get_data_header', 'get_data_detail' ));
	 }
	 
	 
	 public function budget_allocation_list_ajax(Request $request)
	 { 
			ini_set('memory_limit',-1);
			
			if ($request->ajax())
			 {   
				
				$get_data = DB::table('tbl_budget_allocation as riheader')
					->leftJoin('tbl_cost_center as cost_center', 'riheader.cost_center_id', '=', 'cost_center.id')
					->leftJoin('tbl_financial_year as finan', 'riheader.financial_year_id', '=', 'finan.id')
					->select('riheader.*', 'finan.start_date', 'finan.end_date', 'cost_center.cost_center_name')
					->whereNotNull('riheader.id')
					->orderBy('riheader.id', 'DESC')
					->get();
                
			 $warehouse_stock=array();
			 foreach($get_data as $key=>$get_filter)
			  {
				   
				   $warehouse_stock[$key]['year_from']        = date('Y',strtotime($get_filter->start_date));
				   $warehouse_stock[$key]['cost_center_name'] = $get_filter->cost_center_name;
				   $warehouse_stock[$key]['budget_amount']    = number_format($get_filter->budget_amount,2);
				   $warehouse_stock[$key]['status']           = $get_filter->status;
				   $warehouse_stock[$key]['id']               = $get_filter->id;
   
			 }  
		   return Datatables::of($warehouse_stock)
			   ->addColumn('action', function ($warehouse_stock) {
				   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="budget_allocation/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="budget_allocation_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
				   
				   return $edit_button;  
			   })
		   ->rawColumns(['action'])
		   ->make(true);
		   }	
     }
	
	public function check_data($budget_year,$cost_center) 
	{
		 
		$check_tbl=DB::table('tbl_budget_allocation')
		->select('tbl_budget_allocation.id')
		->where('tbl_budget_allocation.year_from','=', $budget_year)
		->where('tbl_budget_allocation.cost_center_id', '=' , $cost_center)
		->get();
		
		$count=count($check_tbl);
		if($count > 0){
			echo 1;
		}else{
			echo 0;
		}
		   
	}  
	 
	 
	  
}

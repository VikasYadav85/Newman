<?php

namespace App\Http\Controllers;
use App\Models\RouteModel;
use App\Models\StockReservationModels;
use App\Models\AssetDepartmentModel;
use App\Models\CostCenterModel;
use App\Models\IssueReservationModels;
use App\Models\SalesmanLoadModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;
use App\Models\WarehouseModel;
use App\Exports\SalesManLoadListExport; 
use Yajra\Datatables\Datatables;
use PDF; 
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class IssueReservationController extends Controller
 {
	 
   public function list(Request $request)
    {		
		 $get_data = DB::table('tbl_issue_reservation_header')
	               ->select('tbl_issue_reservation_header.*')->get();
		 
		return view('Stock_Management.issue_reservation_list',compact('get_data'));
    }
	
   public function view($id)
	{ 
	 
		$get_data =DB::table('tbl_issue_reservation_header')
			->leftJoin('tbl_asset_department', 'tbl_issue_reservation_header.department', '=', 'tbl_asset_department.id')
			->leftJoin('tbl_stock_reservation_header', 'tbl_issue_reservation_header.reservation_no', '=', 'tbl_stock_reservation_header.id')
			->leftJoin('tbl_user', 'tbl_issue_reservation_header.entered_by', '=', 'tbl_user.id')
			->leftJoin('tbl_production_order_header', 'tbl_stock_reservation_header.production_id', '=', 'tbl_production_order_header.id')
			->leftJoin('tbl_material_master', 'tbl_production_order_header.product', '=', 'tbl_material_master.id')
			->select('tbl_issue_reservation_header.*','tbl_asset_department.department_code','tbl_asset_department.name','tbl_user.first_name','tbl_stock_reservation_header.reservation_no as stock_r_no','tbl_production_order_header.production_order','tbl_material_master.material_name','tbl_material_master.material_code')
			->where('tbl_issue_reservation_header.id', '=', $id)
			->first();
		    
		$get_data_details =DB::table('tbl_issue_reservation_details') 
			->leftJoin('tbl_material_master', 'tbl_issue_reservation_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_issue_reservation_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_issue_reservation_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')
			->where('tbl_issue_reservation_details.header_id', '=', $id)
			->get();	  
	 
		if (!is_object($get_data))
		 {
			return redirect(route('issue_reservation_list'))->with('successMessage', "No Record Found");
		 } 
		 
		    return view('Stock_Management.issue_reservation_view',compact('get_data','get_data_details'));
	 
    }
   public function add()
	{ 
	    $get_data=DB::table('tbl_issue_reservation_header')->select('tbl_issue_reservation_header.*')->get()->first();
		 
	    $result = DB::table('tbl_issue_reservation_header')
	           ->select('tbl_issue_reservation_header.*')->get()->sortByDesc('id')->first();
	  if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_codes = $getcode->issue_no;
			
		  }
		else
		  {
			 $getcode = $result->issue_no; 
			 $last_codes = ++$getcode;  
		  }
		   
		 $get_material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $departments =AssetDepartmentModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $cost_centers =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');

		 $stock_resrvation = DB::table('tbl_stock_reservation_header as srh')
			->select('srh.id','srh.reservation_no')
			->where('srh.is_stock_res','2')
			->orderBy('id', 'DESC')->get()->all();


		 $user_id=Session::get('user_id'); 
		 $login_user = DB::table('tbl_user') 
			->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();   
		 
		return view('Stock_Management.issue_reservation',compact('get_material','departments','cost_centers','user_id','login_user','last_codes','stock_resrvation','get_data'));
    }
	
	public function get_stock_reservation($id){
	 
		$result = DB::table('tbl_issue_reservation_header')
	   	      ->select('tbl_issue_reservation_header.issue_no','tbl_issue_reservation_header.id')->get()->sortByDesc('id')->first();
			 
	  	if($result=='')
		 {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_codes = $getcode->issue_no;
			
		 }
		else
		 {
			$getcode = $result->issue_no; 
			$last_codes = ++$getcode;  
		 }

		$stock_resrvation = DB::table('tbl_stock_reservation_header as srh')
			->select('srh.id','srh.reservation_no')
			->where('srh.is_stock_res','2')
			->orderBy('id', 'DESC')->get()->all();

		$get_material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$departments =AssetDepartmentModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$cost_centers =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');


		$user_id=Session::get('user_id'); 
		$login_user = DB::table('tbl_user') 
			->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
			->where('tbl_user.id', '=', $user_id)
			->get()->first(); 

		$get_data  =DB::table('tbl_stock_reservation_header')
			->leftJoin('tbl_asset_department', 'tbl_stock_reservation_header.department', '=', 'tbl_asset_department.id')
			->leftJoin('tbl_cost_center', 'tbl_stock_reservation_header.cost_center', '=', 'tbl_cost_center.id')
			->leftJoin('tbl_user', 'tbl_stock_reservation_header.entered_by', '=', 'tbl_user.id')
			->select('tbl_stock_reservation_header.*','tbl_user.first_name','tbl_asset_department.name','tbl_asset_department.department_code','tbl_cost_center.cost_center_name')
			->where('tbl_stock_reservation_header.id', '=',$id)
			->where('tbl_stock_reservation_header.is_stock_res', '=', '2')
			->get()->first();
      
	 
		$get_data_details =DB::table('tbl_stock_reservation_details') 
			->leftJoin('tbl_material_master', 'tbl_stock_reservation_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_stock_reservation_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_stock_reservation_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation') 
			->where('tbl_stock_reservation_details.header_id','=', $id)
			->where('tbl_stock_reservation_details.is_stock_reservation', '=', '0')
			->get()->all();
			   
		return view('Stock_Management.issue_reservation',compact('get_data','get_data_details','login_user','get_material','departments','cost_centers','stock_resrvation','last_codes')); 
	}
    
   	public function save(Request $request)
	 {
	 
		$current = Carbon::now();
		$user_id=Session::get('user_id');	
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_user.company_id','tbl_company.menu_id','tbl_user.first_name')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();


		DB::beginTransaction();
		try{

			$data3=array
			(		
				'reservation_remark'	=>  $request->reservation_remark,
				'requested_by'			=>  $request->requested_by,
				'cost_center'	 		=>  $request->cost_center,
				'distributor_id'        =>  $request->distributor_id,
				'warehouse_id'          =>  $request->warehouse_id,
				'material_type_id'      =>  $request->material_type_id,
				'entered_by'            =>  $user_id,
				'issue_no'         		=>  $request->issue_no,
				'issue_date'         	=>  $request->issue_date,
				'reservation_no'        =>  $request->reservation_no,
				'reservation_date' 		=>  $request->reservation_date,
				'reserve_for'      		=>  $request->reserve_for,
				'department'        	=>  $request->department,
				'production'      		=>  $request->production,
				'service_ticket_no' 	=>  $request->service_ticket_no,
				'sampling'				=>  $request->sampling,
				'charity'				=>	$request->charity,
				'others'				=>	$request->others,
				'issued_by'				=>	$request->issued_by,
				'created_at'       		=>  $current,
				'created_user'          =>  $user_id,
			    'company_id'       	    =>  $login_user->company_id,
			);

			$header_id =DB::table('tbl_issue_reservation_header')->insertGetId($data3);
			
			$pre = DB::table('tbl_stock_reservation_header as header')
				->leftJoin('tbl_stock_reservation_details as details','header.id','=','details.header_id')
				->select('details.*')
				->where('header.id',$request->reservation_no)
				->where('details.is_stock_reservation',0)
				->get();

			 $pre1 = DB::table('tbl_stock_reservation_header as header')
				->leftJoin('tbl_stock_reservation_details as details','header.id','=','details.header_id')
				->select('header.production_id')
				->where('header.id',$request->reservation_no)
				->where('details.is_stock_reservation',0)
				->get()->first();
		    //   dd($pre1->production_id);
			if(count($pre) < count($request->material_name))    
			 {
				DB::table('tbl_stock_reservation_header')
				->where('id', $request->reservation_no) 
				->update(['is_stock_res' => '2']); 
			 }  
			else if(count($pre) == count($request->material_name)) 
			 { 
				DB::table('tbl_stock_reservation_header')
				->where('id', $request->reservation_no)
				->update(['is_stock_res' => '1']); 
			 } 
				
						
			foreach($request['material_name'] as $key => $n)
			 { 
				DB::table('tbl_stock_reservation_details')
				->where('material_id',$request->material_name[$key])
				->update(['is_stock_reservation' => '1']); 
				
				
				$data2=array
				(				 
					'header_id'     	=> $header_id,
					'material_id'   	=> $request->material_name[$key ],
					'uom_id'           	=> $request->uom[$key ],
					'requested_qty'    	=> $request->quantity[$key ],
					'available_qty'    	=> $request->aquantity[$key ],
					'issue_qty'      	=> $request->issue_qty[$key ],
					'created_at'    	=> $current,
				);

				DB::table('tbl_issue_reservation_details')->insert($data2);

				$query = DB::table('tbl_warehouse_stock')
					->where('warehouse_id', $request->warehouse_id)
					->where('material_id','=',$request->material_name[$key ])
					->get()->all();
					
				$count=count($query);
				
				if($count>0)
				 {
					// incrementing main warehouse stock
					$query = DB::table('tbl_warehouse_stock')
					->where('warehouse_id', $request->warehouse_id)
					->where('material_id','=',$request->material_name[$key]); 
					$query->decrement('qty',$request->issue_qty[$key ]);
				 } 

                     if($request->reserve_for==2)
					  {
				         $stock = DB::table('tbl_warehouse_stock')
							->where('tbl_warehouse_stock.warehouse_id','=',$request->warehouse_id)
							->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
							->get()->all();
							$count=count($stock);
							if($count>0)
							{
							 if($stock[0]->qty >= $request->issue_qty[$key])
							 { 
								 
									$dataToInsert = [
										'product_stock' => $request->issue_qty[$key],  
										'material_id' => $request->material_name[$key],  
										'warehouse_id' => $request->warehouse_id,  
										'production_id' => $pre1->production_id,  
									];
							 
								  DB::table('tbl_production_stock')->insert($dataToInsert);

						     }
						    else
						     {
							 DB::rollback();
							 return redirect(route('issue_reservation_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user."); 

							// break;  

						     }   
					      }
						}
					
			} 
 
			//finance data store in explode  Company_wise_menu()
			$finace = explode(',', $login_user->menu_id);  

			//finance junral entry data store  
			if(in_array("22", $finace))
			 {   

				$total_gl_amount = 0 ; 
				foreach($request['material_name'] as $key => $n)
				{ 

					$material_gl= DB::table('tbl_material_master')
						->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
						->leftJoin('tbl_gl_master','tbl_type.gl_code','=', 'tbl_gl_master.gl_code')
						->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
						'tbl_material_master.material_types_id','tbl_type.gl_code','tbl_gl_master.id as gl_id', 'tbl_material_master.unit_price')
						->where('tbl_material_master.id','=',$n) 
						->get()->first();

					$material_gl_stock_adust= DB::table('tbl_material_master')
						->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
						->leftJoin('tbl_gl_master','tbl_type.consuption_gl','=', 'tbl_gl_master.gl_code')
						->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
						'tbl_material_master.material_types_id','tbl_gl_master.id as adjust_gl_id')
						->where('tbl_material_master.id','=',$n) 
						->get()->first();

					$total_gl_amount +=  $material_gl->unit_price * $request->issue_qty[$key ];
					
			     }  
		

			if($material_gl!='')
			 {
						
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
					'journal_code'          =>  $last_codess,
					'journal_date'          =>  $j_e_date,
					'remark'			    =>  $request->reservation_remark,
					'currency'              =>  $login_user->currency_id,
					'company_id'            =>  $login_user->company_id, 
					'total_dr'       	    =>  $total_gl_amount, 
					'total_cr'              =>  $total_gl_amount,
					'created_at'            =>  $current,
					'entered_by'            =>  $user_id,
					'status'		        =>	'pending',
					'transaction_code'      =>  $request->issue_no,
					'transaction_id'	    =>	$header_id,
					'transaction_source' 	=>	'Issue Reservation',
					'created_user'          =>  $user_id,
			        
				); 

			    $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   

				//updated in credit tbl 
				DB::table('tbl_issue_reservation_header')
				->where('id',$header_id)  
				->update(['jv_id'		  => $header,
				'journal_entry_code'       =>  $last_codess,
				'journal_entry_date'       =>   $j_e_date]); 

			if($total_gl_amount>0)
			 {

				$data7=array(

					'header_id'   	 	=>  $header, 
					'gl_id'		 	 	=>  $material_gl->gl_id,
					'credit' 		 	=>  $total_gl_amount ,
					'created_at'      	=>  $current, 
					'cost_center_id'  	=> 	$request->cost_center,
					'post_reference'  	=> 	$request->issue_no .'/'. $j_e_date, 
				);  

				DB::table('tbl_journal_entry_details')->insert($data7);

				$total_credit += $total_gl_amount;

			  }

			if($total_gl_amount>0)
			 {

					$data8=array(
						'header_id'      =>  $header, 
						'gl_id'		     =>  $material_gl_stock_adust->adjust_gl_id,
						'debit'          =>  $total_gl_amount, 
						'created_at'     =>  $current, 
						'cost_center_id' =>  $request->cost_center,
						'post_reference' =>  $request->issue_no .'/'. $j_e_date,
					); 

					DB::table('tbl_journal_entry_details')->insert($data8);

					$total_debit += $total_gl_amount;
			 }

			if($total_debit != $total_credit)
			 {
				DB::rollback();
				return redirect(route('issue_reservation_list'))->with('alertMessage','Issue Reservation not saved because Debit and Credit value is not same!');
 
			 }
			else
			 {
				DB::commit();
				return redirect(route('issue_reservation_list'))->with('successMessage','Issue Reservation Saved Successfully');

			 }

			}
			else
			{
				DB::rollback();
				return redirect(route('issue_reservation_list'))->with('alertMessage',"Oops!!!, issue doesn't have GL!");

			}

			}
			else
			{
				DB::rollback();
				return redirect(route('issue_reservation_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

			}


		}
		catch (\Exception $exception)
		 {
			 dd($exception); 
			DB::rollback();
			if ($exception->getCode() == 23000)
			{
				return redirect(route('issue_reservation_list'))->with('alertMessage',"Please Reload The Page And Try Again");

			}
		   else
			{
				return redirect(route('issue_reservation_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

			}


		 }
		catch (\Throwable $exception) 
		 {
			 
			DB::rollback();
			return redirect(route('issue_reservation_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

		 }
 
	}
	 
   public function get_material_details_stock_re($id,$row)
    {
		$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		t1.alt_uom) WHERE t1.`id`='.$id.'');				
		$get_material_price=MaterialMasterModel::find($id);				
		$alt_unit_price = explode(",",$get_material_price->alt_unit_price);
		 
	    $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);

	  foreach($material_master as $key=>$data)
		{
	
		     ?>
		       <option <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
			 <?php
	 
		}
    }

   public function get_material_stock_re()
    {		
	   $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
      	  
	   ?>
	     <option value="">     </option>
	   <?php
	  foreach($material as $material_name)
	    {
		  ?>
		    <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
		  <?php		
	    }		
	}
	 
	
    public function issue_reservation_list_ajax(Request $request)
     { 
		  

	  if($request->ajax())
	    {

		  $get_data = DB::table('tbl_issue_reservation_header')
			->leftjoin('tbl_stock_reservation_header','tbl_issue_reservation_header.reservation_no','=','tbl_stock_reservation_header.id')
			->select('tbl_issue_reservation_header.*','tbl_stock_reservation_header.reservation_no as res_no')
			->orderBy('id','DESC')
			->get();

			$array_data=array();
			foreach($get_data as $key=>$row){
				$array_data[$key]['reservation_no']      	= $row->res_no;
				$array_data[$key]['reserve_for']			= ($row->reserve_for== '1' ? 'Department':($row->reserve_for== '2' ? 'Production':($row->reserve_for== '3' ? 'Service Ticket Number':($row->reserve_for== '4' ? 'Sampling':($row->reserve_for== '5' ? 'Charity':($row->reserve_for== '6' ? 'Others': ''))))));
				$array_data[$key]['issue_date']    			= date("d M Y", strtotime($row->issue_date));
				$array_data[$key]['reservation_date']    	= date("d M Y", strtotime($row->reservation_date));
				$array_data[$key]['issue_no']  				= $row->issue_no;
				$array_data[$key]['issued_by'] 	 			= ucfirst($row->issued_by);
				$array_data[$key]['status']         		= ucfirst($row->status);
				$array_data[$key]['id']         			= $row->id;
			} 


			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="issue_reservation_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>';
			

			return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);

		}	
 
	}
	 
 }

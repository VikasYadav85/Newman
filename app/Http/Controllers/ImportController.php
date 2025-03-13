<?php

namespace App\Http\Controllers;
use Illuminate\Support\Collection;
use App\Models\MenuModel;
use App\Models\SubMenuModel;
use App\Exports\MenuSubmenuExport;
use App\Models\CustomerModel;
use App\Models\AccountSubGroupModel;
use App\Models\GLMasterModel;
use App\Models\CityTypeModel;
use App\Models\TradingCenterModel;
use App\Models\SupplierModel;
use App\Models\ExpenseTypeModel;
use App\Models\CustomerVisitPlanModel;
use App\Models\SalesmanModel;
use App\Models\ManageCodeModel; 
use App\Models\MaterialCategoryModel;
use Carbon\Carbon; 
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use DB; 
use Illuminate\Http\Request;
use Session; 
use App\Models\MaterialMasterModel;
use App\Page;

class ImportController extends Controller
 {
	public function import_data() 
   
	{
		$menu_data =MenuModel::whereIn('id', [  5, 13, 7, 15, 6, 10, 22, 11])->get(); 
		
		return view('Import_Export.import_data',compact('menu_data')); 
		
		 
		
	}
	public function get_submenu_impo($menu_id)
	{
	 
		if($menu_id == '10'){
			
			$data =SubMenuModel::whereIn('id', [180])->get(); 
			
		 }
		 
		 elseif($menu_id == '6'){
			
			$data =SubMenuModel::whereIn('id', [95,97])->get(); 
			
		 }
	 
	 
		 elseif($menu_id == '13'){
			 $data =SubMenuModel::whereIn('id', [106,109,112,115,118,121,124,127,130,133,136,139,142,145,148,151,154,157,160,163,169,172,186,200,201,202,203,279,291,296,348])->get();  
			  
		 }
		 else{
			 $data =SubMenuModel::select('sub_menu_name','id')->where('menu_id','=',$menu_id)->where('visible_menu','=',1)->take(100)->get();
			 
		 }
		 $html = '';
	   if(count($data) > 0) {

		$html .='<option value=""></option>';

		foreach($data as $submenu_name) {
			 
			$html .= '<option class="opt_v1" value="' . $submenu_name->id . '">'. $submenu_name->sub_menu_name;
			$html .= "</option>";

		}
		 
	   return response()->json($html);//then sent this data to ajax success 
	 }
	}

			public function save(Request $request)
				{ 
			      // dd($request);
				 if($request->tbl_menu_data==5 && $request->tbl_submenu_data==69)
				   {
					$upload = $request->file('upload_file')->get();
					//dd($upload);
					 $filename = storage_path('app/uploads/updatematerialid.csv');
					 $file = fopen($filename, "r");
					// dd($file);
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 { 

						// $get_mat_id  =  DB::table('tbl_material_master')
						// ->select('tbl_material_master.id')
						// ->where('material_code',$datas[0])
						// ->first();

						// $get_mat_uom  =  DB::table('tbl_material_uom')
						// ->select('tbl_material_uom.id','tbl_material_uom.packing_size')
						// ->where('uom_id', '8')
						// ->where('material_id',$get_mat_id->id)
						// ->first();
							
						// $car_price =0;
						// if($get_mat_uom !=''){
						// $car_price =round($datas[1],2) * $get_mat_uom->packing_size;
						// }
						// //dd($get_mat_uom->packing_size,$car_price,$datas[0],round($datas[1],2));
						// //dd($get_mat_id );
						// $affected  =  DB::table('tbl_material_master')
						// ->where('material_code',$datas[0])
						// ->update(['alt_unit_price' => round($datas[1],2).','.$car_price , 'unit_price' =>round($datas[1],2)  ]);


						// DB::table('tbl_material_uom')
						// ->where('uom_id', '8')
						// ->where('material_id',$get_mat_id->id)
						// ->update(['unit_price' => $car_price ]);

						// DB::table('tbl_material_uom')
						// ->where('uom_id', '1')
						// ->where('material_id',$get_mat_id->id)
						// ->update(['unit_price' => round($datas[1],2) ]);

						 
					//}  
    //End UPDATE k liye code

					$data = new MaterialMasterModel;
	   
					$data->material_code = $datas[4];
					$data->material_name = $datas[0];
					$data->uom_id = $datas[5];
					$data->unit_price = $datas[6];
					$data->material_category_id = $datas[2];
					$data->material_category_new_id = "0";
					$data->brand = $datas[3];
					
					$data->packing_size = "1";   
					$data->sample_material = "0";   
					$data->promotional_material = "no";
					$data->alt_uom = $datas[5];
					$data->alt_uom_name = $datas[7];
					$data->alt_packing_size = "1"; 
					$data->alt_unit_price = $datas[6];
					$data->material_types_id = $datas[1];
					$data->vat = "0";
					$data->company_id = "1";
					$data->status = "active"; 
					//$data->save();
				    dd($data);
					  
					$data2=array(
					'material_id' => $data->id, 
					'uom'           => $datas[7],
					'unit_price'   => $datas[6],
					'uom_id'   => $datas[5],
					'packing_size'           => "1", 
					);
				  dd($data2);
					DB::table('tbl_material_uom')->insert($data2);
	
					 
						 
				  }  
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully');
			 	}
				else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==54)  
				{
						$current=Carbon::now(); 
						$user_id=Session::get('user_id');
						$login_user = DB::table('tbl_user')
						->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
						->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
						->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
						'tbl_company.menu_id','tbl_user.company_id')
						->where('tbl_user.id', '=', $user_id)
						->get()->first();
					$upload = $request->file('upload_file')->get();
					//dd($upload);
					 $filename = storage_path('app/uploads/customeresss.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
					 
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 {  
						$get_trading = DB::table('tbl_trading_center')
						->select('tbl_trading_center.id','tbl_trading_center.trading_name')
						->where('tbl_trading_center.route_id' , $datas[6])
						->get()->first();
					
					  $data = new CustomerModel; 

					  $data->customer_type = $datas[0];
					  $data->customer_category = $datas[1];
					  $data->customer_code = $datas[10]; 
					  $data->customer_name = $datas[2];
					  $data->payment_term = '2';
					  $data->tin_no = $datas[3];
					  $data->contact_no = $datas[4];
					  $data->contact_no2 = $datas[5];
					  $data->country_id = "1";
					  $data->efris_category = '2';
					  $data->region = $datas[7];
					  $data->route_id = $datas[6];
					  $data->trading_center_id = $get_trading->id;
					  $data->sub_region = $datas[8];
					  $data->owner_name = $datas[2];
					  $data->revenu_gl = '204'; 
					  $data->company_id = "1";
					  $data->created_user = "1"; 
					  $data->status = "active"; 
					  $data->save();
					  //  dd($data);
  
					   $result = GLMasterModel::where('account_group', 1)->get()->sortByDesc('id')->first();  
							if($result=='') 
							{
								$getcode = DB::table('tbl_account_group as group')
								->select('group.group_code')->where('group.id','=',1)->get();  
								$last_code = $getcode[0]->group_code; 
								}
						else
							{
								$getcode = $result->gl_code;  
								$last_code = ++$getcode;    
								
							}  
							 
						$gldata=new GLMasterModel; 
						$gldata->gl_code=$last_code;
						$gldata->gl_name=$data->customer_name;
						$gldata->account_group=1;
						$gldata->account_division=1;
						
						$gldata->account_sub_group=26;
						$gldata->gl_type=2;
						$gldata->general_ledger=0; 
						$gldata->budget_check=0; 
						
						$gldata->created_user= Session::get('user_id');
						$gldata->company_id=$login_user->company_id; 
						$customer = new CustomerModel; 
						$customer = CustomerModel::where("id",$data->id)->update(['gl_code'=> $last_code]);
						$gldata->customer_gl=$data->id;
						  $gldata->save();
	    
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 

				  //  SUPPLIER K BASE P DATA INSRT IN OPENING AND INVOICE AND OUTSATNDING ETC START 
				//   $current=Carbon::now(); 
				// 		$user_id=Session::get('user_id');
				// 		$login_user = DB::table('tbl_user')
				// 		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				// 		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				// 		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				// 		'tbl_company.menu_id','tbl_user.company_id')
				// 		->where('tbl_user.id', '=', $user_id)
				// 		->get()->first();
					 
				// 		$dateFormatted = $current->format('Y-m-d');
					 
				// 	$upload = $request->file('upload_file')->get();
				// 	//dd($upload);
				// 	 $filename = storage_path('app/uploads/insertpurchssupplier.csv');
				// 	 $file = fopen($filename, "r");
				// 	 $all_data = array();
					 
				// 	 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
				// 	 {  
				// 		$get_SUPPLIER = DB::table('tbl_supplier')
				// 		->select('tbl_supplier.id','tbl_supplier.supplier_type_id')
				// 		->where('tbl_supplier.supplier_code' , $datas[1])
				// 		->get()->first();
						
				// 	if($datas[2] > 0){
					
				// 		$result = DB::table('tbl_invoice_verification_header as header')
				// 		->select('header.invoice_code','header.id')->get()->sortByDesc('id')->first();
						
				// 		if($result=='')
				// 		{
				// 		$getcode = ManageCodeModel::where('id', 1)->first();
				// 		$last_code = $getcode->invoice_verification_code;
				// 		}
						
				// 		else
				// 		{
				// 		$getcode = $result->invoice_code; 
				// 		$last_code = ++$getcode;
							
				// 		}
				// 		$total = 0;
				// 				$vat_total=0;
				// 				$vat_total = round(($datas[2] * 18 / 100), 2);
				// 			 	$total = $datas[2] + $vat_total;
								 
				// 				//	dd($vat_total,$datas[2],$total);
				// 				$data3=array   
				// 				(
									 
				// 					 'invoice_code'         =>  $last_code,
				// 					 'order_type'            =>  $get_SUPPLIER->supplier_type_id,
				// 					 'currency_id'            =>  '1',
				// 					 'warehouse_id'           =>  '1',
				// 					 'cost_center_id'            =>  '0',
				// 					 'delivery_date'           =>  $current,
				// 					 'supplier_id'          =>  $get_SUPPLIER->id,
				// 					 'remark'                 =>  'new man purchase',
				// 					 'distributor_id'             =>  '0',
				// 					 'grn_id'    =>  '0',  									
									
				// 					 'total_gross'            =>  $datas[2],
				// 					 'total_excise'       =>  '0',
				// 					 'total_vat'              =>  $vat_total,
				// 					 'net_total_amount'    =>  '0',
				// 					 'total_invoice_value'           =>  $total, 
									 
				// 					 'company_id'             =>  '1',
				// 					 'created_at'             =>  $current,									 
				// 			   ); 
				// 			 // dd($data3);
				// 			 $header_id= DB::table('tbl_invoice_verification_header')->insertGetId($data3);

				// 		  $data33=array   
				// 				(
									 
				// 					 'invoice_id'         		 =>   $header_id, 
				// 					 'distributor_id'          	 =>  '0',
									 
				// 					 'due_date'                  =>  $dateFormatted,
				// 					 'supplier_id'               =>  $get_SUPPLIER->id, 
				// 					 'invoice_number'            =>  $last_code,
				// 					 'order_type'                 =>  $get_SUPPLIER->supplier_type_id,
									 
				// 					 'amount_paid'               =>  '0',
				// 					 'amount_outstanding'        =>  $total,
				// 					 'invoice_amount'      		 =>  $total,
				// 					 'company_id'                =>  '1',
				// 					 'created_at'                =>  $current,									 
				// 			   ); 
				// 			   //  dd($data33);
				// 		  DB::table('tbl_purchase_outstanding')->insertGetId($data33); 

				// 	}

				// 	$get_gl = DB::table('tbl_gl_master')
				// 		->select('tbl_gl_master.id','tbl_gl_master.supplier_gl')
				// 		->where('tbl_gl_master.supplier_gl' , $get_SUPPLIER->id)
				// 		->get()->first();

				// 	$data333=array      
				//     	( 
				// 		 'fin_start_date'         		 =>  '2024-01-01', 
				// 		 'fin_end_date'          	     =>  '2024-12-31',
				// 		 'gl_id'                         =>  $get_gl->id,
				// 		 'nu_open_amount'                =>  $total,
				// 		 'ch_open_type'               	 =>  'Cr', 
				// 		 'status'                    	 =>  'active', 
				// 		 'company_code'                  =>  '1',
				// 		 'company_id'               	 =>  '1',
				// 		 'created_at'               	 =>  $current,									 
				//         );  
				// 		// dd($data333);
			    //    DB::table('tbl_opening_balance_f_y')->insertGetId($data333); 
				// 	 }
					 
		        //   return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 

				//  SUPPLIER K BASE P DATA INSRT IN OPENING AND INVOICE AND OUTSATNDING ETC END 


				//  CUTOMER K BASE P DATA INSRT IN OPENING AND INVOICE AND OUTSATNDING ETC START 
				//   $current=Carbon::now(); 
				// 		$user_id=Session::get('user_id');
				// 		$login_user = DB::table('tbl_user')
				// 		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				// 		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				// 		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				// 		'tbl_company.menu_id','tbl_user.company_id')
				// 		->where('tbl_user.id', '=', $user_id)
				// 		->get()->first();
					 
				// 		$dateFormatted = $current->format('Y-m-d');
					 
				// 	$upload = $request->file('upload_file')->get();
				// 	//dd($upload);
				// 	 $filename = storage_path('app/uploads/invoiceandoutstanding.csv');
				// 	 $file = fopen($filename, "r");
				// 	 $all_data = array();
					 
				// 	 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
				// 	 {  
				// 		$get_customer = DB::table('tbl_customer')
				// 		->select('tbl_customer.id','tbl_customer.route_id','tbl_customer.trading_center_id','tbl_customer.region','tbl_customer.sub_region','tbl_customer.payment_term')
				// 		->where('tbl_customer.customer_code' , $datas[1])
				// 		->get()->first();

				// 		$get_routes = DB::table('tbl_route')
				// 		->select('tbl_route.id','tbl_route.warehouse_id')
				// 		->where('tbl_route.id' , $get_customer->route_id)
				// 		->get()->first();
				// 	if($datas[2] > 0){
					
				// 		$result = DB::table('tbl_route_invoice_header')
				//   		  ->select('tbl_route_invoice_header.*')->where('created_by_salesman', '=', '0')->where('is_counter', '=', '0')->get()->sortByDesc('id')->first();
				// 			if($result=='')
				// 				{
				// 					$getcode = ManageCodeModel::where('id', 1)->first();
				// 					$last_code = $getcode->invoice_number_code;
				// 				}
				// 			else
				// 				{
				// 					$getcode = $result->invoice_number; 
				// 					$last_code = ++$getcode;
				// 				}

				// 				$vat_total=0;
				// 				$net_total=0;
				// 				$vat_total = round($datas[2] - $datas[2] /1.18 ,2) ;
				// 				$net_total = ($datas[2] - $vat_total); 
									
				// 				$data3=array   
				// 				(
				// 					 'trip_id' 				 =>  'NULL',
				// 					 'invoice_number'         =>  $last_code,
				// 					 'invoie_type'            =>  '1',
				// 					 'currency_id'            =>  '1',
				// 					 'warehouse_id'           =>  $get_routes->warehouse_id,
				// 					 'salesman_id'            =>  '1',
				// 					 'invoice_date'           =>  $current,
				// 					 'customer_name'          =>  $get_customer->id,
				// 					 'remark'                 =>  'new man invoice',
				// 					 'is_counter'             =>  '0',
				// 					 'created_by_salesman'    =>  '0',  									
				// 					 'region_id'              =>  $get_customer->region,
				// 					 'subregion_id'           =>  $get_customer->sub_region,
				// 					 'route_id'               =>  $get_customer->route_id,
				// 					 'trading_center_id'      =>  $get_customer->trading_center_id, 
				// 					 'total_gross'            =>  $datas[2],
				// 					 'net_total_amount'       =>  $net_total,
				// 					 'total_vat'              =>  $vat_total,
				// 					 'total_invoice_value'    =>  $datas[2],
				// 					 'footer_total'           =>  $datas[2] , 
									 
				// 					 'company_id'             =>  '1',
				// 					 'created_at'             =>  $current,									 
				// 			   ); 
				// 			// dd($data3);
				// 			 $header_id= DB::table('tbl_route_invoice_header')->insertGetId($data3);

				// 		  $data33=array   
				// 				(
									 
				// 					 'invoice_id'         		 =>   $header_id, 
				// 					 'warehouse_id'          	 =>  $get_routes->warehouse_id,
				// 					 'salesman_id'               =>  '1',
				// 					 'due_date'                  =>  $dateFormatted,
				// 					 'customer_id'               =>  $get_customer->id, 
				// 					 'region'                    =>  $get_customer->region,
				// 					 'subregion'                 =>  $get_customer->sub_region,
				// 					 'route_id'                  =>  $get_customer->route_id, 
				// 					 'amount_paid'               =>  '0',
				// 					 'amount_outsatnding'        =>  $datas[2],
				// 					 'total_invoice_amount'      =>  $datas[2],
				// 					 'company_id'                =>  '1',
				// 					 'created_at'                =>  $current,									 
				// 			   ); 
				// 			   // dd($data33);
				// 		  DB::table('tbl_outstanding_details')->insertGetId($data33);


						   

				// 	}

				// 	$get_gl = DB::table('tbl_gl_master')
				// 		->select('tbl_gl_master.id','tbl_gl_master.customer_gl')
				// 		->where('tbl_gl_master.customer_gl' , $get_customer->id)
				// 		->get()->first();

				// 	$data333=array   
				//     	( 
				// 		 'fin_start_date'         		 =>  '2024-01-01', 
				// 		 'fin_end_date'          	     =>  '2024-12-31',
				// 		 'gl_id'                         =>  $get_gl->id,
				// 		 'nu_open_amount'                =>  $datas[2],
				// 		 'ch_open_type'               	 =>  'Dr', 
				// 		 'status'                    	 =>  'active', 
				// 		 'company_code'                  =>  '1',
				// 		 'company_id'               	 =>  '1',
				// 		 'created_at'               	 =>  $current,									 
				//         );  
				// 		//dd($data333);
			    //    DB::table('tbl_opening_balance_f_y')->insertGetId($data333);
					
					 
				// 	 }
					 
		        //   return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 

				//  CUTOMER K BASE P DATA INSRT IN OPENING AND INVOICE AND OUTSATNDING ETC END 

				}

				else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==66)  
				{
						$current=Carbon::now(); 
						$user_id=Session::get('user_id');
						$login_user = DB::table('tbl_user')
						->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
						->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
						->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
						'tbl_company.menu_id','tbl_user.company_id')
						->where('tbl_user.id', '=', $user_id)
						->get()->first();
					$upload = $request->file('upload_file')->get();
					//dd($upload);
					 $filename = storage_path('app/uploads/salesman_pending.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 { 

					$data = new SalesmanModel;
					$data->salesman_type_id=$datas[2];
					//$data->salesman_code=$datas[7];
					$data->security_code=$datas[1]; 
					$data->salesman_name=$datas[0];
					$data->salesman_password=$datas[1];
					$data->contact_number=$datas[3];
					$data->delivery_route=$datas[5];
					$data->route_id=$datas[4]; 
					
					$data->warehouse_id=$datas[6]; 

					$salesman_code = $datas[7];
					$prefix = substr($salesman_code, 0, 3);
					$suffix = substr($salesman_code, -2);
					// Concatenating prefix and suffix with 'SM' to form the new salesman code
					$customer_from = $prefix . $suffix . '100001';
					$invoice_from = $prefix . $suffix . '200001';
					$order_from = $prefix . $suffix . '300001';
					$delivery_from = $prefix . $suffix . '400001';
					$collection_from = $prefix . $suffix . '500001';
					$return_order_from = $prefix . $suffix . '600001';
					$exchange_from = $prefix . $suffix . '700001';
					$load_from = $prefix . $suffix . '800001';
					$unload_from = $prefix . $suffix . '900001';
					$expense_from = $prefix . $suffix . '1000001';  

					$data->salesman_code = $salesman_code; // Assigning the new salesman code
				
					$data->customer_from=$customer_from;				 
					$data->invoice_from=$invoice_from;				 
					$data->order_from=$order_from;				 
					$data->delivery_from=$delivery_from;				 
					$data->collection_from=$collection_from;					 
					$data->return_order_from=$return_order_from;				 
					$data->exchange_from=$exchange_from;					 				
					$data->load_from=$load_from;				 
					$data->unload_from=$unload_from;
					$data->expense_from=$expense_from; 
					 
					$data->company_id = "1";
					$data->created_user = "1"; 
					$data->status = "active"; 
					//$data->save();    
					

					$result = GLMasterModel::where('account_group', 1)->get()->sortByDesc('id')->first();  
					if($result=='') 
					{
						$getcode = DB::table('tbl_account_group as group')
						->select('group.group_code')->where('group.id','=',1)->get();  
						$last_code = $getcode[0]->group_code; 
						}
				else
					{
						$getcode = $result->gl_code;  
						$last_code = ++$getcode;   
						
					}  					
					dd($last_code);
				$gldata=new GLMasterModel; 
				$gldata->gl_code=$last_code;
				$gldata->gl_name=$data->salesman_name;
				$gldata->account_group=1;
				$gldata->account_sub_group=4;
				$gldata->gl_type=2;
				$gldata->general_ledger=0; 
				$gldata->budget_check=0; 
				 
				$gldata->created_user= Session::get('user_id');
				$gldata->company_id=$login_user->company_id; 
				$customer = new SalesmanModel; 
				$customer = SalesmanModel::where("id",$data->id)->update(['gl_code'=> $last_code]);
				$gldata->salesman_gl=$data->id;
				// $gldata->save();
	    
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				}

				else if($request->tbl_menu_data==22 && $request->tbl_submenu_data==506)  
				{ 
					$upload = $request->file('upload_file')->get();
					//dd($upload);
					 $filename = storage_path('app/uploads/subgroups.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 {  
					  $data = new AccountSubGroupModel; 

					  $data->sub_code	 = $datas[0];
					  $data->sub_account_group = $datas[1];
					  $data->type = $datas[2]; 
					  $data->group_id = $datas[3];  
					  $data->company_id = "1";
					  $data->status = "active"; 
					 // $data->save();
					  dd($data); 
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				}

				else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==151) 
				{ 
					$upload = $request->file('upload_file')->get();
					//dd($upload);
					 $filename = storage_path('app/uploads/expense.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 {  
					  $data = new ExpenseTypeModel; 

					  $data->expense_code 	 = $datas[2];
					  $data->expense_name = $datas[0];
					  $data->expense_category = $datas[1];  
					  $data->company_id = "1";
					  $data->status = "active"; 
					  $data->save();
					  // dd($data); 
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				}

				else if($request->tbl_menu_data==22 && $request->tbl_submenu_data==507)  
				{
					$upload = $request->file('upload_file')->get();
					//dd($upload);
					 $filename = storage_path('app/uploads/glmaster2.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 {  
					  $data = new GLMasterModel; 
						// dd($datas);
					  $data->gl_code = $datas[5];
					  $data->gl_name = $datas[0];
					  $data->account_group = $datas[2];
					  $data->account_sub_group = $datas[4];
					  $data->gl_type = $datas[1];
					   $data->account_division = $datas[3];
					 // $data->supplier_gl = $datas[6];
					 // $data->material_type_gl = $datas[7];
					//  $data->expense_type_gl = $datas[8];
					//  $data->bank_gl = $datas[9];
					  $data->general_ledger = "1";
					  $data->created_user = "1";
					  $data->company_id = "1";
					  $data->status = "active"; 
					  $data->save();
					//   dd($$data);
					// $upload = $request->file('upload_file')->get();
					// //dd($upload);
					//  $filename = storage_path('app/uploads/glmasterss.csv');
					//  $file = fopen($filename, "r");
					//  $all_data = array();
	  
					//  while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					//  {  
					//   $data = new GLMasterModel; 
					// 	//dd($datas);
					//   $data->gl_code = $datas[5];
					//   $data->gl_name = $datas[1];
					//   $data->account_group = $datas[3];
					//   $data->account_sub_group = $datas[4];
					//   $data->gl_type = $datas[2];
					//    $data->account_division = $datas[0];
					//  // $data->supplier_gl = $datas[6];
					//  // $data->material_type_gl = $datas[7];
					// //  $data->expense_type_gl = $datas[8];
					// //  $data->bank_gl = $datas[9];
					//   $data->general_ledger = "1"; 
					//   $data->created_user = "1";
					//   $data->company_id = "1";
					//   $data->status = "active"; 
					//    $data->save();
					//  dd($data); 
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				}
				else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==145)  
				{ 
					$path = $request->file('upload_file')->getRealPath(); 
					$request_data = array_map('str_getcsv', file($path));
					//$csv_data = array_slice($request_data, 0, 2);
					$mat_id = array();  
					foreach($request_data as $key => $datas)
					{  
					if($key!=0){ 
						// $mat_id = DB::table('tbl_material_master')
						// ->select('tbl_material_master.material_code','tbl_material_master.id')->where('tbl_material_master.material_code',$datas[0])->get()->first();
						
						 
						// DB::table('tbl_route_warehouse_stock')
						//  ->where('route_id','90')  
						//  ->where('item_id',$mat_id->id)  
						//  ->update(['qty'  =>$datas[1]]);   
							 
					 $data = new MaterialCategoryModel; 
					 $data->category_code = $datas[0];
					 $data->category_name= $datas[2];
					 $data->material_type_id= $datas[1];  
					 $data->company_id= "1";
					 $data->status= "active"; 
					 $data->save();
					   // dd($mat_id);
					} 
				   }
				 return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
			   }

				else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==115)  
				{
					$upload = $request->file('upload_file')->get();
					
					 $filename = storage_path('app/uploads/city.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 {  
					  $data = new CityTypeModel; 

					  $data->city_code = $datas[0];
					  $data->city_name= $datas[1];
					  $data->country_id= "1"; 
					  $data->created_user= "1";  
					  $data->company_id= "1";
					  $data->status= "active"; 
					  $data->save();
					   //dd($data); 
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				} else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==84)
					{
						
					$upload = $request->file('upload_file')->get();
					 //  dd($upload);
					 $filename = storage_path('app/uploads/supplier.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 {  
					    $data = new SupplierModel;  
					    $data->supplier_type_id= $datas[0];
						$data->supplier_code= $datas[2];
						$data->supplier_name= $datas[1];
						//$data->tin_number=$request->tin_number;
						$data->supplier_currency_id= "1";
						$data->payment_term= "1";
						$data->country_id="1";
						$data->city_id="1";
						$data->address= $datas[3];
						//$data->email_id=$request->email_id;
						//$data->contact_number= $datas[2];
						$data->bank_account_number1= "0";
						$data->bank_account_number2="0";
						$data->bank_branch= "0";
						$data->bank_name= "0";
						$data->bank_address= "0";
						$data->bank_code= "0";
						//$data->erp_material_code=$request->erp_material_code;
						//$data->tin_no=$request->tin_no;
						$data->created_user= "1";
						$data->company_id= "1";
						$data->status= 'active';
						$data->save();

					$result = GLMasterModel::where('account_group', 1)->get()->sortByDesc('id')->first();  
						if($result=='') 
						{
						$getcode = DB::table('tbl_account_group as group')
						->select('group.group_code')->where('group.id','=',1)->get();  
						$last_code = $getcode[0]->group_code; 
						}
						else 
						{
						$getcode = $result->gl_code;  
						$last_code = ++$getcode;    
						
						}  
				
	
						$gldata=new GLMasterModel; 
						$gldata->gl_code=$last_code;
						$gldata->gl_name=$data->supplier_name;
						$gldata->account_group=1;
						$gldata->account_sub_group=26;
						$gldata->gl_type=2;
						$gldata->general_ledger=0; 
						$gldata->budget_check=0; 
						
						$gldata->created_user= "1";
						$gldata->company_id="1"; 
							$customer = new SupplierModel; 
							$customer = SupplierModel::where("id",$data->id)->update(['gl_code'=> $last_code]);
							$gldata->supplier_gl=$data->id;
						

						$gldata->save();
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				}
				else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==90)  
				{
					$upload = $request->file('upload_file')->get();
					// dd($upload);
					 $filename = storage_path('app/uploads/trading_center.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 {  
					  $data = new TradingCenterModel; 

					  $data->trading_center_code = $datas[2];
					  $data->trading_name= $datas[0];
					  $data->route_id= $datas[1];
					  $data->created_user= "1";  
					  $data->company_id= "1";
					  $data->status= "active"; 
					  $data->save();
					   //dd($data); 
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				}else if($request->tbl_menu_data==11 && $request->tbl_submenu_data==188)
			       {
				 
					$upload = $request->file('upload_file')->get();
					//dd($upload);
					 $filename = storage_path('app/uploads/ea8.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 { 
						$get_trading = DB::table('tbl_customer')
						->select('tbl_customer.id','tbl_customer.customer_code')
						->where('tbl_customer.customer_code' , $datas[6])
						->get()->first();

					// dd($get_trading->id);
					 /*  $data = new CustomerVisitPlanModel; 
					  $data->company_id = "1";
					  $data->created_user = "1"; 
					  $data->for_visit_plan = "1";
					  $data->sales_area_id = $datas[1]; 
					  $data->route_id = $datas[2]; 
					  $data->valid_from = $datas[3];
					  $data->valid_to = $datas[4]; 
					  $data->save();
					  
					   $data3=array(
						'header_id' => '2', 
						'customer_id'  => $get_trading->id,
						'mon'   => $datas[7],
						'tue'   => $datas[8],
						'wed'   => $datas[9],
						'thu'   => $datas[10],
						'fri'   => $datas[11],
						'sat'   => $datas[12],
						'sun'   => $datas[13],
						 
						); */
					  // dd($data);
					  if($datas[7]=='X'){
						$data_7 = '1';
					  }else{
						$data_7 = '0';
					  }
					  if($datas[8]=='X'){
						$data_8 = '1';
					  }else{
						$data_8 = '0';
					  }
					  if($datas[9]=='X'){
						$data_9 = '1';
					  }else{
						$data_9 = '0';
					  }
					  if($datas[10]=='X'){
						$data_10 = '1';
					  }else{
						$data_10 = '0';
					  }
					  if($datas[11]=='X'){
						$data_11 = '1';
					  }else{
						$data_11 = '0';
					  }
					/*   if($datas[12]=='X'){
						$data_12 = '1';
					  }else{
						$data_12 = '0';
					  }
					  if($datas[13]=='X'){
						$data_13 = '1';
					  }else{
						$data_13 = '0';
					  } */
					   $data3=array(
						'header_id' => $data->id,  
						'customer_id'  => $get_trading->id,
						'mon'   => $data_7,
						'tue'   => $data_8,
						'wed'   => $data_9,
						'thu'   => $data_10,
						'fri'   => $data_11,
						'sat'   => '0',
						'sun'   => '0',
						 
						);
						//dd($data3);
						DB::table('tbl_route_visit_plan_details')->insert($data3);
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 

				   }
				
				else if($request->tbl_menu_data==22 && $request->tbl_submenu_data==752)
			       {
					$upload = $request->file('upload_file')->get();
				//	dd($upload);
					 $filename = storage_path('app/uploads/decrisea.csv');
					 $file = fopen($filename, "r");
					 $all_data = array();
	  
					 while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
					 { 
						
					 
					
				$uom_ura = 0; 
                if($datas[1]=='CT-Carton'){
                    $uom_ura = 'CT' ;
                }
                if($datas[1]=='DZN'){
                    $uom_ura = 'DZN' ;
                }
                if($datas[1]=='PP-Piece'){
                    $uom_ura = "PP" ; 
                }
				 
				  $itemdetails[] = array( "commodityGoodsId" => "","goodsCode" => "$datas[0]","measureUnit" => "$uom_ura","quantity" => "$datas[2]","unitPrice" => "0","remarks" => "remark","fuelTankId" => "","lossQuantity" => "10","originalQuantity" => "110");
				  
				  // dd($itemdetails);
			 
		  $goodsUpload = array("goodsStockIn" => array("operationType" => "102","supplierTin" => "","supplierName" => "","adjustType" => "101","remarks" => "","stockInDate" => "2023-05-03","stockInType" => "","productionBatchNo" => "","productionDate" => "","branchId" => "","invoiceNo" => "","isCheckBatchNo" => "0","rollBackIfError" => "0","goodsTypeCode" => "101"),"goodsStockInItem" => $itemdetails ); 
		   //  dd($goodsUpload);
		   
		  $result = $this->make_post("T131", $goodsUpload);		 
		//  dd($result);
		   $resp = json_decode($result); 
		  // dd($resp);  
		    if($resp > 0){
				/* DB::table('tbl_stock_adjust_header')
				->where('stock_adjustment_number', $get_data->stock_adjustment_number)
				->update([
					'efris_posted'=> '1'
					]); */
		   
			   return redirect(route('import_data'))->with('successMessage','EFRIS Stock adjusment successfully');
			  }  else
			  {
				  $error_store=array
				(
				 'enterface_code'     => 'T131',
				 'error_massege'      => $result,
				 'tin_no'             => '1015520022',
				);
				   DB::table('tbl_efris_log_dashboard')->insert($error_store);     
				   return redirect(route('import_data'))->with('alertMessage', $result);
			  }   
  
	    
					 }
					 
		          return redirect(route('import_data'))->with('successMessage','Import Data Added Successfully'); 
				   }
				   else{

					return redirect(route('import_data'))->with('successMessage','Not Added data in table'); 

				}
				
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==28)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==454)
				// {
			 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==505)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==506)
				// {
			 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==507)
				// {
				
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==509)
				// {
				
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==510)
				// {
			 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==520)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==588)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==682)
				// {
			 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==686)
				// {
				 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==405)
				// {
			 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==406)
				// {
				 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==408)
				// {
				 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==409)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==51)
				// {
			 
				// } 
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==57)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==60)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==63) 
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==66)
				// {
				 
				// }
				
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==72)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==75)
				// {
				 
				// } 
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==78)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==81)   
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==84)
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==87)
				// {
					 	
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==90)   
				// {
				 
				// }
				// else if($request->tbl_menu_data==5 && $request->tbl_submenu_data==282)
				// {
				 
				// }  
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==106)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==279)
				// {
				 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==109)
				// {
					 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==112)
				// {
				 
				// } 
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==115)
				// {
				 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==118)
				// {
				 	
				// }	
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==121)
				// {
					 
				// }	
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==124)
				// {
				 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==127)
				// {
					 	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==163)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==133)
				// {
				 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==130)
				// {
				 	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==145)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==148)
				// {
				 	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==139)
				// {
					 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==136)
				// {
					 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==142)
				// {
				 	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==151)
				// {
					 	 	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==154)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==157)
				// {
				 	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==160)
				// {
			 	 	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==169)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==186)
				// {
				   	
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==203)
				// {
				  
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==291)
				// {
			  
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==296)
				// {
				 	
				// }
				// else if($request->tbl_menu_data==2 && $request->tbl_submenu_data==3)
				// {
				 	
				// }
				// else if($request->tbl_menu_data==2 && $request->tbl_submenu_data==5)
				// {
				   	
				// }
				// else if($request->tbl_menu_data==2 && $request->tbl_submenu_data==7)
				// {
					 
				// }
				// else if($request->tbl_menu_data==2 && $request->tbl_submenu_data==11)
				// {
					 	
				// } 
				// else if($request->tbl_menu_data==2 && $request->tbl_submenu_data==13)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==2 && $request->tbl_submenu_data==14)
				// {
					   
				// }
				// else if($request->tbl_menu_data==2 && $request->tbl_submenu_data==179)
				// {
				 	  	
				// }
				// else if($request->tbl_menu_data==10 && $request->tbl_submenu_data==17)
				// {
				 	  	
				// }
				// else if($request->tbl_menu_data==10 && $request->tbl_submenu_data==180)
				// {
				 	  	
				// }
				// else if($request->tbl_menu_data==10 && $request->tbl_submenu_data==185)
				// {
				 
				// }
				// else if($request->tbl_menu_data==3 && $request->tbl_submenu_data==19)
				// {
				 	
				// }
				// else if($request->tbl_menu_data==3 && $request->tbl_submenu_data==21)
				// {
				 	 	
				// }
				// else if($request->tbl_menu_data==3 && $request->tbl_submenu_data==22)    /*Route Invoice*/
				// {
				  	
				// }
				// else if($request->tbl_menu_data==3 && $request->tbl_submenu_data==24)
				// {
					 	
				// }
				// else if($request->tbl_menu_data==3 && $request->tbl_submenu_data==26)
				// {
					 	
				// }
				// else if($request->tbl_menu_data==3 && $request->tbl_submenu_data==28)
				// {
				  		
				// }
				// else if($request->tbl_menu_data==3 && $request->tbl_submenu_data==31)
				// {
					 
				// }
				// else if($request->tbl_menu_data==7 && $request->tbl_submenu_data==218)
				// {
				 		
				// }
				// else if($request->tbl_menu_data==7 && $request->tbl_submenu_data==220)
				// {
				 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==265)
				// {
				 	 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==267)
				// {
				 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==271)
				// {
					 
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==272)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==276)
				// {
					  	
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==277)
				// {
				 	 		
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==278)
				// {
					  		
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==342)
				// {
				  	 		
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==343)
				// {
				 		 	
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==35)
				// {
				  	
				// }
				// else if($request->tbl_menu_data==15 && $request->tbl_submenu_data==38)
				// {
				 	 	
				// }
				// else if($request->tbl_menu_data==6 && $request->tbl_submenu_data==95)
				// {
					  	 
				// }
				// else if($request->tbl_menu_data==6 && $request->tbl_submenu_data==97)
				// {
					 
				// }
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==348)
				// {
					 
				// } 
				// else if($request->tbl_menu_data==13 && $request->tbl_submenu_data==172)
				// { 

		        // }
		
	        }

			public function make_post($interfaceCode, $content)
			{  
				 $deviceNo = "1015520022_01";
				 $data =  $this->fetchData();
				 $aesKey =  $this->getAESKey();
		
				 $json_content = json_encode($content); //request to get
				 // dd( $json_content);
				 $isAESEncrypted = openssl_encrypt($json_content, "aes-128-ecb", $aesKey);
		
				 if ($isAESEncrypted) {
					$data['globalInfo']['interfaceCode'] = $interfaceCode;
					$data['globalInfo']['deviceNo'] = $deviceNo;
					$data['data']['content'] = $isAESEncrypted;
					$data['data']['dataDescription']['codeType'] = "1";
					$data['data']['dataDescription']['encryptCode'] = "2";
		
					$privKey = $this->getPrivKey();
					$isSigned = openssl_sign($isAESEncrypted, $signature, $privKey, OPENSSL_ALGO_SHA1);
					if ($isSigned) {
						$b4signature = base64_encode($signature);
						// var_dump($b64signature); // var_dump
						$data['data']['signature'] = $b4signature;
					}
				}
		
				$jsonresp = $this->postReq($data);
				$resp = json_decode($jsonresp);
			   // dd($resp);
				$return_status = $resp->{'returnStateInfo'};
				$data = $resp->{'data'};
				$b64enc_content = $data->{'content'};
				if ($return_status->{'returnCode'} == '00' & $b64enc_content != "") {
					// decrypt content
					$content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
					//Log::emergency($content);
					return $content;
				}
				$content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
		  
				return $return_status->{'returnMessage'};
		   
			}
		 
			private function fetchData()
			{
				date_default_timezone_set("Africa/Nairobi");
		
				return array("data" => array("content" => "", "signature" => "", "dataDescription" => array("codeType" => "0", "encryptCode" => "1", "zipCode" => "0")), "globalInfo" => array("appId" => "AP04", "version" => "1.1.20191201", "dataExchangeId" => "9230489223014123", "interfaceCode" => "T101", "requestTime" => date("Y-m-d H:i:s"), "requestCode" => "TP", "responseCode" => "TA", "userName" => "admin", "deviceMAC" => "FFFFFFFFFFFF", "deviceNo" => "", "tin" => "1015520022", "brn" => "", "taxpayerID" => "1", "longitude" => "116.397128", "latitude" => "39.916527", "extendField" => array("responseDateFormat" => "dd/MM/yyyy", "responseTimeFormat" => "dd/MM/yyyy HH:mm:ss")), "returnStateInfo" => array("returnCode" => "", "returnMessage" => ""));
		
			}
		
			private function getAESKey()
			{
				// GET AES KEY
				$data = $this->fetchData();
				$deviceNo = "1015520022_01";
				$tin = "1015520022";
				$brn = "";
				$dataExchangeId = $this->guidv4();
		
				$data['globalInfo']['interfaceCode'] = "T104";
				$data['globalInfo']['dataExchangeId'] = $dataExchangeId;
				$data['globalInfo']['deviceNo'] = $deviceNo;
				$data['globalInfo']['tin'] = $tin;
				$data['globalInfo']['brn'] = $brn;
				
				$resp = $this->postReq($data);
				$jsonresp = json_decode($resp);
		
				$b64content = $jsonresp->{'data'}->{'content'};
				$content = json_decode(base64_decode($b64content, true));
				
				$b64passowrdDes = $content->{'passowrdDes'};
				$passowrdDes = base64_decode($b64passowrdDes);
				
				// read private key
				$privKey = $this->getPrivKey();
				
				$isDecrypted = openssl_private_decrypt($passowrdDes, $aesKey, $privKey, OPENSSL_PKCS1_PADDING);
		
				 return  base64_decode($aesKey);
				
			}
		
			private function guidv4($data = null)
			{
				// Generate 16 bytes (128 bits) of random data or use the data passed into the function.
				$data = $data ?? random_bytes(16);
				assert(strlen($data) == 16);
		
				// Set version to 0100
				$data[6] = chr(ord($data[6]) & 0x0f | 0x40);
				// Set bits 6-7 to 10
				$data[8] = chr(ord($data[8]) & 0x3f | 0x80);
		
				// Output the 36 character UUID.
				return vsprintf('%s%s-%s-%s-%s-%s%s', str_split(bin2hex($data), 4));
			}
		
			private function postReq($data)
			{
				
				$url = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation';
					
				$curl = curl_init($url);
				dd($curl);
				curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'),));
		
				$rst = curl_exec($curl);
				curl_close($curl);
		
				return $rst;
			}
		
			private function fetchUrl()
			{
				return "https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation";
			}
		
			private function getPrivKey()
			{ 
				// read private key
				$pkpath= url('')."/../public/ppk_key/ssevdprivkey.p12";
			   // dd($pkpath);
				$cert_store = file_get_contents($pkpath);
				$isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
				return $cert_info['pkey'];
			}
	  
     
}
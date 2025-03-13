<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\PurchaseInfoRecord;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseModel;
use App\Models\SupplierModel;
use App\Models\RouteModel; 
use App\Models\UserModel;
use App\Models\PurchaseReturnModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\ReasonTypeModel;
use App\Models\RouteDeliveryModel;
use Carbon\Carbon;
use App\Models\PaymentTermModel; 
use App\Models\LoginDetailsModels;
use App\Models\PurchaseDebitNoteModel;
use App\Models\PurchaseOutstandingModel;
use Illuminate\Support\Facades\DB;
use App\Exports\PurchaseDebitNoteExport;
use App\Exports\PurchaseGoodReceiptNoteExportPdf;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Session;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class PurchaseInfoRecordController extends Controller
{
    public function list(Request $request)
	 {
		 
		 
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
			 
		 
	  
		    $supplier_name =SupplierModel ::all()->sortByDesc('id')->where('status', '=', 'active');
		
			$get_data = DB::select("SELECT riheader.*,riheader.id as close_id, supplier.supplier_name,supplier.supplier_code,
			currency.currency_notation
			
			FROM tbl_purchase_info_record_header as riheader
			LEFT JOIN tbl_supplier as supplier on riheader.supplier_id=supplier.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id
			WHERE riheader.id IS NOT NULL ".$where."ORDER BY ID DESC ");
		 
		  return view('Purchase_Transaction.purchase_info_record_list',compact('get_data','supplier_name'));
	  }


	  public function purchase_info_record_list_ajax(Request $request)
       {
		 
		if ($request->ajax()) {
			 
			$role = login_role_info();
			$current_date=date("Y-m-d");	
			 
               $get_data = DB::table('tbl_purchase_info_record_header as riheader')
			    ->leftJoin('tbl_supplier as supplier', 'riheader.supplier_id', '=', 'supplier.id')
			    ->leftJoin('tbl_currency_type as currency', 'riheader.currency_id', '=', 'currency.id')
			    ->leftJoin('tbl_country', 'riheader.country_id', '=', 'tbl_country.id')

			    ->select('riheader.*','riheader.id','supplier.supplier_name','supplier.supplier_code','tbl_country.country_code','tbl_country.country_name','currency.currency_notation') 
			    ->orderBy('id', 'DESC');

				if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdate') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
		    	}
               
  
		 
			   $get_filtered_data=$get_data->get()->all();
			   
			   $warehouse_stock=array();
			 	foreach($get_filtered_data as $key=>$get_filter){
				 
				 $warehouse_stock[$key]['created_at'] = date('d-m-Y',strtotime($get_filter->created_at));  
                 $warehouse_stock[$key]['supplier_name']    = $get_filter->supplier_code .' - '.$get_filter->supplier_name;
                 $warehouse_stock[$key]['currency_notation'] =   $get_filter->currency_notation;
                 $warehouse_stock[$key]['country_code']=$get_filter->country_code .' - '.$get_filter->country_name;
                 $warehouse_stock[$key]['info_record_type']=ucfirst($get_filter->info_record_type); 
				 $warehouse_stock[$key]['id'] = $get_filter->id ; 
				}
				 
			  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="purchase_info_record_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="purchase_export/' .$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="purchase_export_pdf/'.$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				   
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	 
    }
	  

   public function add()
	{ 
	 
	      $role=login_role_info();
		  
		  if($role->is_route_access==1)
				{
					$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get(); 
				}
				else{
					$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->get(); 
				}
 
	     $user_id=Session::get('user_id');	  
		 $result = DB::table('tbl_purchase_info_record_header')
		 ->select('tbl_purchase_info_record_header.*')->get()->sortByDesc('id')->first();
			 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code1 = $getcode->purchase_info_record_number;
		  }
		else
		  {
			 $getcode = $result->purchase_info_record_number; 
			 $last_code1 = ++$getcode;
		  }
		  
			 
			 $supplier_name =SupplierModel ::all()->sortByDesc('id')->where('supplier_type_id', '!=', 1)->where('status', '=', 'active');
			
			$material =MaterialMasterModel::orderBy('material_name')->where('material_types_id', 3)->where('unit_price', '>', 0)->where('status', '=', 'active')->get();
				  
			$payment_trem =  PaymentTermModel ::orderByDesc('id')->where('status', '=', 'active')->get(); 
			  $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();
				 
					 
				return view('Purchase_Transaction.purchase_info_record',compact('payment_trem','last_code1','distibutor','supplier_name','material','login_user'));
	 }
    public function save(Request $request)
	 {    
	      

		DB::beginTransaction();
		try{
			
	      $current = Carbon::now(); 
		  $user_id=Session::get('user_id');			
		  $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id','tbl_user.company_id')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();  

					if($request->flag_type=='0'){
			            $data3=array(  
							'address'            		  =>  $request->address,
							'supplier_id'                 =>  $request->supplier_id,
							'country_id'                  =>  $request->country_id,
							'currency_id'                 =>  $request->currency_id,
							'info_record_type'            =>  $request->info_record_type,
							'remark'                      =>  $request->comment, 
							'created_at'                  => $current,
							'created_user'                => $user_id,
							'company_id'   			      =>  $login_user->company_id,

							 );
					}else{
							$data3=array( 
							'address'            		  =>  $request->address1,
							'supplier_id'                 =>  $request->supplier_id,
							'country_id'                  =>  $request->country_id1,
							'currency_id'                 =>  $request->currency_id1,
							'info_record_type'            =>  $request->info_record_type1,
							'remark'                      =>  $request->comment1, 
							'created_at'                  => $current,
							'created_user'                => $user_id,
							'company_id'   			      =>  $login_user->company_id,
							);
					}
							 
			$header_id =DB::table('tbl_purchase_info_record_header')->insertGetId($data3);
		  
			if(count($request->material_name)>0)
		      {
			   
			   foreach($request['material_name'] as $key => $n)
			     {
					
				  if($request->price[$key ]!='')
			  
				    {
					 $data2=array(
					 'material_id'  						 => $request->material_name[$key ],
					 'header_id'    						 => $header_id,
					 'uom'          						 => $request->uom[$key ],
					 'currenct_specific_currency_price' 	 => $request->discount[$key ],
					 'currenct_base_price'  				 => $request->price[$key ],
					 'price_in_base_currency'     		     => $request->vat[$key ],
					 'new_price_in_transaction'        		 => $request->price_in_transction[$key ], 
					 'effective_from'            			 => $request->date[$key ],
					 'created_at'   						 => $current,
					     );
					 
					 DB::table('tbl_purchase_info_record_details')->insert($data2); 
				        } 
                   } 
	           }
		  

		   DB::commit();
		   return redirect(route('purchase_info_record_list'))->with('successMessage','Purchase Info Record Uploaded Successfully');
           
				  
	  }

	  catch (\Exception $exception) {
		 
		DB::rollback();

		if ($exception->getCode() == 23000) {
			return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
		}else{
			return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
		}
	 
		
	} catch (\Throwable $exception) {
		 
		DB::rollback();
	 
		return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
	}

     }
   public function view($id)
	  {   
	 
	     $details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 $warehouse=explode(",",$login_details['warehouse_id']);
		 $route=explode(",",$login_details['route_id']);
		 
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_purchase_info_record_header')
		  ->leftJoin('tbl_supplier as supplier', 'tbl_purchase_info_record_header.supplier_id', '=', 'supplier.id')
		  ->leftJoin('tbl_country', 'tbl_purchase_info_record_header.country_id', '=', 'tbl_country.id')
          ->leftJoin('tbl_customer as customer', 'tbl_purchase_info_record_header.distributor_id', '=', 'customer.id')
		  ->leftJoin('tbl_currency_type', 'tbl_purchase_info_record_header.currency_id', '=', 'tbl_currency_type.id')
		  ->leftJoin('tbl_payment_term', 'tbl_purchase_info_record_header.payment_term_id', '=', 'tbl_payment_term.id')
	      ->leftJoin('tbl_user as us', 'tbl_purchase_info_record_header.created_user', '=', 'us.id')
          ->select('tbl_purchase_info_record_header.*','supplier.supplier_name', 'customer.customer_name', 'customer.customer_code','tbl_payment_term.payment_code','tbl_payment_term.payment_term','supplier.supplier_code','tbl_currency_type.currency_notation','us.first_name as f_nam','tbl_country.country_code','tbl_country.country_name')->where('tbl_purchase_info_record_header.id', '=',$id)
		  ->get()->first();

	 

		if (!is_object($get_data)) {
			return redirect(route('purchase_info_record_list'))->with('successMessage', "No Record Found");
			  } 
		$get_data_details =DB::table('tbl_purchase_info_record_details')
		  ->leftJoin('tbl_material_master', 'tbl_purchase_info_record_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_info_record_details.uom', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_purchase_info_record_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
		  ->where('tbl_purchase_info_record_details.header_id', '=', $id)->get()->all();
		 
		$login_user = DB::table('tbl_user')
		   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		   ->where('tbl_user.id', '=', $user_id)
		   ->get()->first();			  
		 		
		  return view('Purchase_Transaction.purchase_info_record_view',compact('get_data','get_data_details','login_user','login_details'));
		
	 }
	 

	 public function get_material_alt_packing_size($id,$val)
	  {

	    $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        $alt_uom = explode(",",$material->alt_uom);
	    $key = array_search($id, $alt_uom);
	    $alt_alt_packing_size = explode(",",$material->alt_packing_size);
        echo $alt_alt_packing_size[$key].'-'.$material->material_category_new_id.'-'.$material->brand;
	
	  }

	public function get_material_price($id,$val,$dist_id)
	 {
	
		$p=0;
		$now = date('Y-m-d');

		$get_data_details =DB::table('tbl_pricing_plan as dheader')
				->leftJoin('tbl_new_price as details', 'dheader.id', '=', 'details.header_id')
				->select('details.*','dheader.id as pricing_id')
                ->where('dheader.price_applied_on','=',1)
				->where('details.material_id','=',$val)
				->where('details.uom_id','=',$id) 
				->whereDate('dheader.valid_from', '<=', $now ) 
				->whereDate('dheader.valid_to', '>=', $now ) 
				->whereRaw('FIND_IN_SET("'.$dist_id.'",dheader.distributor_id)')  
				->where('dheader.status','=','active') 
				->orderBy('dheader.id', 'DESC')
				->get()
				->all();
				
				if(count($get_data_details)>0){
				   return $get_data_details[0]->new_price.'-'.$get_data_details[0]->pricing_id;
				}else{
					$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
                    $alt_uom = explode(",",$material->alt_uom);
					$key = array_search($id, $alt_uom);
					$alt_unit_price = explode(",",$material->alt_unit_price);
	               return $alt_unit_price[$key].'-'.$p;

				}

          
		  
	 }
	 
	 public function get_material_detailsUom($id,$row)
      {
		  //dd($id);
			$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
			t1.alt_uom) WHERE t1.`id`='.$id.'');			
			$get_material_price=MaterialMasterModel::find($id);			
			$alt_unit_price = explode(",",$get_material_price->alt_unit_price);			
		   // dd($material_master);
			$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
		    foreach($material_master as $key=>$data)
			  {					
				 ?>
<option <?php if($data->id == $material->uom)  echo 'selected'; ?> value="<?php echo $data->id; ?>">
    <?php echo $data->unit_notation; ?></option>
<?php
				 
				}
	  }
	public function material_vat($id)
	 {
	 
				$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	
  
				echo $material_vat->vat;
		exit;
	 }
	 public function purchase_info_suppler_details($id)
	 {		
		$supplier_details = DB::table('tbl_purchase_info_record_header')
		->leftJoin('tbl_country', 'tbl_purchase_info_record_header.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_payment_term', 'tbl_purchase_info_record_header.payment_term_id', '=', 'tbl_payment_term.id')
		//  purchase_info_record_number
	   ->select('tbl_purchase_info_record_header.supplier_id','tbl_purchase_info_record_header.address','tbl_purchase_info_record_header.country_id as country_ids', 'tbl_country.country_code','tbl_country.country_name','tbl_payment_term.payment_code','tbl_payment_term.payment_term')
	   ->where('tbl_purchase_info_record_header.supplier_id', '=', $id)->first();
	   if($supplier_details!=''){
		$supplier_tin = DB::table('tbl_purchase_info_record_header')
		->leftJoin('tbl_country', 'tbl_purchase_info_record_header.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_currency_type', 'tbl_purchase_info_record_header.currency_id', '=', 'tbl_currency_type.id')
		//  
	   ->select('tbl_purchase_info_record_header.supplier_id','tbl_purchase_info_record_header.purchase_info_record_number','tbl_purchase_info_record_header.address','tbl_purchase_info_record_header.country_id as country_ids', 'tbl_country.country_code','tbl_country.country_name','tbl_currency_type.currency_notation','tbl_currency_type.currency_name','tbl_purchase_info_record_header.currency_id','tbl_purchase_info_record_header.remark','tbl_purchase_info_record_header.p_info_date','tbl_purchase_info_record_header.info_record_type')
	   ->where('tbl_purchase_info_record_header.supplier_id', '=', $id)->first();
	  // dd($supplier_tin);
	  $currncy_detils = DB::table('tbl_currency_conversion_detail') 
	 ->select('tbl_currency_conversion_detail.revised_rate_specific')
	 ->where('tbl_currency_conversion_detail.currency_id', '=', $supplier_tin->currency_id)->first();
	// dd($supplier_tin,$currncy_detils);
	  $flag ='1';
	   echo $supplier_tin->address.'-'.$supplier_tin->country_ids.'-'.$supplier_tin->country_code.'-'.$supplier_tin->country_name.'-'.$supplier_tin->supplier_id.'-'.$supplier_tin->currency_notation.'-'.$flag.'-'.$supplier_tin->remark.'-'.$supplier_tin->currency_id.'-'.$currncy_detils->revised_rate_specific.'-'.$supplier_tin->info_record_type;
		exit; 
		
	   }else{
		$supplier_tin = DB::table('tbl_supplier')
		->leftJoin('tbl_country', 'tbl_supplier.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_currency_type', 'tbl_supplier.supplier_currency_id', '=', 'tbl_currency_type.id')

	   ->select('tbl_supplier.address','tbl_supplier.country_id as country_ids', 'tbl_country.country_code','tbl_country.country_name','tbl_currency_type.currency_notation','tbl_currency_type.currency_name','tbl_supplier.supplier_currency_id')
	   ->where('tbl_supplier.id', '=', $id)->where('tbl_supplier.status', '=', 'active')->first();

	   $currncy_detils = DB::table('tbl_currency_conversion_detail') 
	   ->select('tbl_currency_conversion_detail.revised_rate_specific')
	   ->where('tbl_currency_conversion_detail.currency_id', '=', $supplier_tin->supplier_currency_id)->first();
	   //dd($supplier_tin);
	   $flag ='0';
 		 echo $supplier_tin->address.'-'.$supplier_tin->country_ids.'-'.$supplier_tin->country_code.'-'.$supplier_tin->country_name.'-'.$supplier_tin->currency_notation.'-'.$flag.'-'.$supplier_tin->supplier_currency_id.'-'.$currncy_detils->revised_rate_specific;
 		 exit; 
	   } 
	    //return response()->json($get_data);
	 } 

	 
	 public function get_material_order()
	     {
		$material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3)->get();
			
		?>
		<option  value="">     </option>
		<?php
		foreach($material as $material_name)
		  {
			?>
			<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
			<?php		
		  }
				
		 //return response()->json($get_data);
		
	 }
	 
	 public function purchase_export($id)
	 {
		 
		
		return Excel::download(new PurchaseOrderReportExport($id),'purchase_order.xlsx');
		
        //return response()->json($get_data);
	 }
	 
	 public function purchase_export_pdf($id)
	 {
		 $user_id=Session::get('user_id');

		 $company_details = DB::table('tbl_purchase_info_record_header')
		 ->leftJoin('tbl_company', 'tbl_purchase_info_record_header.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->leftJoin('tbl_company_type', 'tbl_company.company_type', '=', 'tbl_company_type.id')
		 ->leftJoin('tbl_customer', 'tbl_company.id', '=', 'tbl_customer.company_id')
		// ->leftJoin('tbl_customer', 'tbl_customer.id', '=', 'tbl_purchase_info_record_header.distributor_id')
		 ->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')		
		 ->select('tbl_company.*','tbl_purchase_info_record_header.id as purhase_id', 'tbl_country.country_name','tbl_currency_type.currency_name','tbl_company_type.company_type_name','tbl_company_type.company_type_code','tbl_city.city_name','tbl_city.city_code','tbl_currency_type.currency_code','tbl_country.country_code','tbl_customer.tin_no')->where('tbl_purchase_info_record_header.id',$id)->first();
     //  dd($company_details); 

		$get_data =DB::table('tbl_purchase_info_record_header')
		  ->leftJoin('tbl_supplier as supplier', 'tbl_purchase_info_record_header.supplier_id', '=', 'supplier.id')
		  ->leftJoin('tbl_warehouse as warehouse', 'tbl_purchase_info_record_header.warehouse_id', '=', 'warehouse.id')
		  ->leftJoin('tbl_customer as customer', 'tbl_purchase_info_record_header.distributor_id', '=', 'customer.id')
		  ->leftJoin('tbl_company', 'tbl_purchase_info_record_header.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_country', 'supplier.country_id', '=', 'tbl_country.id')
		  ->leftJoin('tbl_city', 'supplier.city_id', '=', 'tbl_city.id')
          ->leftJoin('tbl_currency_type', 'tbl_purchase_info_record_header.currency_id', '=', 'tbl_currency_type.id')
		  ->leftJoin('tbl_payment_term', 'tbl_purchase_info_record_header.payment_term_id', '=', 'tbl_payment_term.id')
		  ->leftJoin('tbl_user', 'tbl_purchase_info_record_header.created_user', '=', 'tbl_user.id')
		  ->leftJoin('tbl_user as u', 'tbl_purchase_info_record_header.approved_by', '=', 'u.id')

		  ->select('tbl_purchase_info_record_header.*','supplier.supplier_name','supplier.address as add','supplier.email_id','supplier.contact_number','warehouse.warehouse_code','warehouse.warehouse_name','customer.customer_name', 'customer.customer_code','tbl_payment_term.payment_code','tbl_payment_term.payment_term','supplier.supplier_code','tbl_currency_type.currency_notation','customer.address','customer.email','customer.contact_no','customer.tin_no','tbl_company.company_name','tbl_company.company_logo','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_user.first_name','u.first_name as user','tbl_company.company_tin_no','supplier.supplier_name','supplier.supplier_name','tbl_country.country_name','tbl_city.city_name')->where('tbl_purchase_info_record_header.id', '=',$id)->get()->first();
		
		$get_data_details =DB::table('tbl_purchase_info_record_details')
		  ->leftJoin('tbl_material_master', 'tbl_purchase_info_record_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_info_record_details.uom', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_purchase_info_record_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
		  ->where('tbl_purchase_info_record_details.header_id', '=', $id)->get()->all();
		
		  $pdf=PDF::loadView('export.pdf.purchase_order_pdf',compact('get_data','get_data_details','company_details'));
		  
		  return $pdf->download('purchase_order.pdf');
		
		
	 }
	 
	 

	public function close_pop(Request $request)
	 {
		 
		 
		      DB::table('tbl_purchase_info_record_header')
			       ->where('id', $request->close_id)
				   ->update([
					  'is_grn' => '1',
					  'reason_type' => $request->reason_type 
					  
			         ]);  
				  //dd($request);
		 $temp=DB::table('tbl_temp_grn_header')
			 ->where('purchase_order_id', $request->close_id)->get()->all();
	
		if($temp!=''){
			
		  foreach($temp as $temm)
		   {
			   
			 DB::table('tbl_temp_grn_details')->where('header_id', '=', $temm->id)->delete();  
		   }
		     
		    DB::table('tbl_temp_grn_header')
			  ->where('purchase_order_id', $request->close_id)->delete();
		  }	
		  
		  return redirect(route('purchase_info_record_list'))->with('successMessage','Your Purchased Info Record Closed ');
	 }
	 
	  public function company_get_material_excise($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['excise'])->sortByDesc('id')->first()->find($id);	
      
		echo $material_vat->excise;
			
	  }
		
	 public function company_get_material_vat($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	

		echo $material_vat->vat;

	  }

	  public function approval($id)
	  { 
		//dd($id);
	 // $current = Carbon::now();
	   $current = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');
	   $login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
	
			$get_data = DB::table('tbl_purchase_info_record_header')
			->where('tbl_purchase_info_record_header.id', '=', $id)
			->update([  'status'         => '8',
						'approved_date'  => $current,
						'approved_by'    => $user_id 
					]);  

	
		return redirect(route('purchase_info_record_list'))->with('successMessage','Status Approved Successfully');
	    
   	} 
			
	  
	 public function cancel_p_orders(Request $request)
		{
	
		   $current = Carbon::now()->format('Y-m-d H:i:s'); 
		  $user_id=Session::get('user_id');	
		  DB::table('tbl_purchase_info_record_header')
		   ->where('id', $request->route_id)
		   ->update([
					 'status'       		 => '9',
				     'cancel_by'    		 => $user_id,
				     'cancel_date'  		 => $current,
					 'rejected_reason'       => $request->reason_name
				   ]);
			return redirect(route('purchase_info_record_list'))->with('successMessage','Status 
			Rejected Successfully');
			
		}
	
}
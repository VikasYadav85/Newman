<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\SupplierTypeModel;
use App\Models\WarehouseModel;
use App\Models\SupplierModel;
use App\Models\RouteModel; 
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\ReasonTypeModel;
use App\Models\RouteDeliveryModel;
use Carbon\Carbon;
use App\Models\GoodReceiptNoteModel;
use Yajra\Datatables\Datatables;
use App\Models\LoginDetailsModels;
use App\Models\PurchaseOutstandingModel;
use Illuminate\Support\Facades\DB;
use App\Exports\PurchaseGoodReceiptNoteExport;
use App\Exports\PurchaseGoodReceiptNoteExportPdf;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Session;
use Illuminate\Http\Response;

class GoodReceiptNoteController extends Controller
{
   public function list(Request $request)
   {
	 $details = new LoginDetailsModels;
	 $login_details=$details->login_details();
	 $warehouse=explode(",",$login_details['warehouse_id']);
	 $route=explode(",",$login_details['route_id']);
	 
	  $delivery_date=date("Y-m-d");	
	  $where="";		
	  if(count($request->all()) < 1)
		{
		  $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$delivery_date."' and '".$delivery_date."'"; 
		}
  
	  if($request->order_type!='')
		{
		  $where .= "AND riheader.order_type = '".$request->order_type."'";
		}
		
		 if($login_details['role']==1)
		{
			$where .= "AND riheader.distributor_id = '".$login_details['distributor_id']."'";
		}
		
		  
	   $distibutor=SupplierModel::all()->sortByDesc('id')
	   //->where('supplier_id', '!=', 1)
	   ->where('status', '=', 'active');
	   
	   $supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			
	    //$get_data = CurrencyTypeModel::all()->sortByDesc('id');
	
			$get_datas = DB::select("SELECT riheader.*, 
			supplier.supplier_code,supplier.supplier_name,
			currency.currency_notation,header.purchase_order_number,
			distributor_id.customer_code,distributor_id.customer_name,
			warehouse_id.warehouse_code,warehouse_id.warehouse_name
			
			FROM tbl_good_receipt_note_header as riheader		
			LEFT JOIN tbl_supplier as supplier on riheader.supplier_id=supplier.id
			LEFT JOIN tbl_customer as distributor_id on riheader.distributor_id=distributor_id.id
			LEFT JOIN tbl_warehouse as warehouse_id on riheader.warehouse_id=warehouse_id.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
			LEFT JOIN tbl_purchase_order_header as header on riheader.purchase_order_id=header.id 
			WHERE riheader.id IS NOT NULL ".$where." ");
         
			return view('Purchase_Transaction.good_receipt_note_list',compact('get_datas','distibutor','supliertype'));
    }
	
	public function good_receipt_note_list_ajax(Request $request)
	{
		 
	 if ($request->ajax()) {
		$details = new LoginDetailsModels;
		$login_details=$details->login_details();
		$warehouse=explode(",",$login_details['warehouse_id']);
		$route=explode(",",$login_details['route_id']);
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
				 
			if($request->order_type!='')
			  {
				$where .= "AND riheader.order_type = '".$request->order_type."'";
				 
			  }
			  
		 /*   if($login_details['role']==1)
			 {
				$where .= "AND riheader.distributor_id = '".$login_details['distributor_id']."'";
			 } */

		 $get_data = DB::select("SELECT riheader.*, 
		  		supplier.supplier_code,supplier.supplier_name,
		  		currency.currency_notation,header.purchase_order_number,
		  		distributor_id.customer_code,distributor_id.customer_name,
		  		warehouse_id.warehouse_code,warehouse_id.warehouse_name
				 
		  		FROM tbl_good_receipt_note_header as riheader		
		  		LEFT JOIN tbl_supplier as supplier on riheader.supplier_id=supplier.id
		  		LEFT JOIN tbl_customer as distributor_id on riheader.distributor_id=distributor_id.id
		  		LEFT JOIN tbl_warehouse as warehouse_id on riheader.warehouse_id=warehouse_id.id
		 		LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
		   		LEFT JOIN tbl_purchase_order_header as header on riheader.purchase_order_id=header.id  
		  		WHERE riheader.id IS NOT NULL ".$where."  ORDER BY riheader.id DESC");
		// dd($get_data);
			$grn=array();
			  foreach($get_data as $key=>$get_filter){
				 $order_type='';
				  
				 if($get_filter->order_type==1)
				 {
					 $order_type='Manufacturer'; 
				 }
				 else if($get_filter->order_type==2)
				 {
					 $order_type='Service Provider';
				 }
				 else if($get_filter->order_type==3)
				 {
					 $order_type='Local Supplier';
				 }
				 else if($get_filter->order_type==4)
				 {
					 $order_type='Import Supplier';
				 }

			  $grn[$key]['grn_code']               =$get_filter->grn_code;
			  $grn[$key]['date']                   =date('d M Y H:i A',strtotime($get_filter->created_at));
			  $grn[$key]['order_type']             =$order_type;
			  $grn[$key]['supplier']               =$get_filter->supplier_name;
			  $grn[$key]['warehouse_name']         =$get_filter->warehouse_name;
			  $grn[$key]['total_grn_value']        =$get_filter->currency_notation .' '.  number_format($get_filter->total_grn_value,2) ;
			  $grn[$key]['purchase_order_number']  =$get_filter->purchase_order_number;
			  $grn[$key]['efris_posted']           =$get_filter->efris_posted ; 
			  $grn[$key]['id']                     =$get_filter->id ; 

			 }
			  
		   return Datatables::of($grn)
		   ->addColumn('action', function ($grn) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="good_receipt_note_view/' .$grn['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="good_receipt_note_export/' .$grn['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="good_receipt_note_export_pdf/'.$grn['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a> ';
			 
			 /*   if($grn['efris_posted']=='0'){
				$edit_button .='<a class="dropdown-item" href="stock_upload_grn_ifris_details/'.$grn['id']. '"><i class="fas fa-sync" aria-hidden="true"> Sync </i>  </a>';
			  }  */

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
			$distributor_id=DB::table('tbl_customer')
			->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
			->where('status','=','active')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))
			->orderBy('id','desc')
			->get();
			 
		}
		else{
			$distributor_id=DB::table('tbl_customer')
			->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
			->where('status','=','active')->where('customer_type','=',2)
			->orderBy('id','desc')
			->get();
		}
		
		$user_id=Session::get('user_id');	  
		$result = DB::table('tbl_good_receipt_note_header')
		->select('tbl_good_receipt_note_header.grn_code','tbl_good_receipt_note_header.id')->get()->sortByDesc('id')->first();
		$supplier =SupplierModel ::all()->sortByDesc('id')->where('supplier_type_id', '!=', 1)->where('status', '=', 'active');
 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->grn_code;
		  }
		 
		else
		  {
			$getcode = $result->grn_code; 
			$last_code = ++$getcode;
			 
		  }
		  $supplier_manufacturer =DB::table('tbl_supplier')
		  ->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
		  ->where('supplier_type_id', 1)
		  ->where('status', '=', 'active')
		  ->orderBy('id','desc')
		  ->get()->first();
    
			$material_master = DB::table('tbl_material_master')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
			->get()->all();
			
			$material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();
	
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

			$supliertype =SupplierTypeModel::get()->sortByDesc('id')->where('status', '=', 'active');
			
			return view('Purchase_Transaction.good_receipt_note',compact('supplier_manufacturer','last_code','material_master','material_category','material','login_user','supplier','distributor_id','supliertype'));
	 }
	 
  public function get_order_number($id,$flag)
       {
		
		$role=login_role_info();
	
		if($flag=='supplier'){
			
		if($role->is_route_access==1)
		{
			$get_data1 =DB::table('tbl_purchase_order_header')
			->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')
			->select('tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.id','tbl_supplier.supplier_name',
			'tbl_supplier.supplier_code')
			->where('tbl_supplier.supplier_type_id', '!=', 1)
			->where('tbl_purchase_order_header.supplier_id', '=', $id)
		
			->where('tbl_purchase_order_header.is_grn', '=', '0') 
			->where(function($query){
				$query->where('tbl_purchase_order_header.status', '=', '8')
				->orWhere('tbl_purchase_order_header.status', '=', '5');
			}) 
			->whereIn('tbl_purchase_order_header.distributor_id',explode(",",$role->distributor_id)) 
			->orderBy('id','desc')
			->get()->all();
			
		}else{
			
			$get_data1 =DB::table('tbl_purchase_order_header')
				->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')
				->select('tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.id',
				'tbl_supplier.supplier_name','tbl_supplier.supplier_code')
				->where('tbl_supplier.supplier_type_id', '!=', 1)
				->where('tbl_purchase_order_header.supplier_id', '=', $id)
				->where('tbl_purchase_order_header.is_grn', '=', '0') 
				->where(function($query){
					$query->where('tbl_purchase_order_header.status', '=', '8')
					->orWhere('tbl_purchase_order_header.status', '=', '5');
				})
				->orderBy('id','desc')
				->get();
			 
		}
		
		   ?>   
		<option  value=""> </option>
		<?php
		foreach($get_data1 as $order_name)
		  {
			?>
			<option  value="<?php echo $order_name->id ?>"  ><?php echo $order_name->purchase_order_number .' ('. $order_name->supplier_code.' - '. $order_name->supplier_name .')' ?> </option>	
			<?php	
              			
		  }
	   
		}
        else
		{
			if($role->is_route_access==1)
		    {
				$get_data1 =DB::table('tbl_purchase_order_header')
				->leftJoin('tbl_customer', 'tbl_purchase_order_header.distributor_id', '=', 'tbl_customer.id')
				->select('tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.id',
				'tbl_customer.customer_name','tbl_customer.customer_code','tbl_purchase_order_header.supplier_id','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
			/* 	->where('tbl_purchase_order_header.distributor_id', '=', $id) */
			    ->where('tbl_purchase_order_header.supplier_id', '=', $id)
                ->where('tbl_purchase_order_header.order_type', '=', 1)
			/* 	->whereIn('tbl_purchase_order_header.distributor_id',explode(",",$role->distributor_id))  */
				->where('tbl_purchase_order_header.is_grn', '=', '0') 
				->where(function($query){
					$query->where('tbl_purchase_order_header.status', '=', '8')
					->orWhere('tbl_purchase_order_header.status', '=', '5');
				})
				->orderBy('id','desc')
				->get()->all();
				
			}else{
				
				$get_data1 =DB::table('tbl_purchase_order_header')
				// ->leftJoin('tbl_customer', 'tbl_purchase_order_header.distributor_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')
				->select('tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.id','tbl_purchase_order_header.supplier_id','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
		/* 		->where('tbl_purchase_order_header.distributor_id', '=', $id) */
				->where('tbl_purchase_order_header.order_type', '=', 1)
				->where('tbl_purchase_order_header.is_grn', '=', '0') 
				->where(function($query){
					$query->where('tbl_purchase_order_header.status', '=', '8')
					->orWhere('tbl_purchase_order_header.status', '=', '5');
				})
				->where('tbl_purchase_order_header.supplier_id', '=', $id)
                ->orderBy('id','desc')
				->get()->all();
				 
			}				
				// dd($get_data1);
 
		?>   
		<option  value=""> </option>
		<?php
		foreach($get_data1 as $order_name)
		  {
			?>
			<option  value="<?php echo $order_name->id ?>"  ><?php echo $order_name->purchase_order_number .' ('. $order_name->supplier_code.' - '. $order_name->supplier_name .')' ?> </option>	
			<?php	
              			
		  }

		}			
  
	 }
	  
	public function get_order_number_details($id,$order,$flag )
	 {
		 
		$role=login_role_info();
		 
	   if($flag==1){
		 	
			if($role->is_route_access==1)
			{
			$order_name =DB::table('tbl_purchase_order_header')
				->leftJoin('tbl_customer', 'tbl_purchase_order_header.distributor_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')
				->select('tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.id','tbl_customer.customer_name',
				'tbl_customer.customer_code','tbl_purchase_order_header.supplier_id','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
				/* ->where('tbl_purchase_order_header.distributor_id', '=', $id) */
				->where('tbl_purchase_order_header.order_type', '=', 1)
                ->where('tbl_purchase_order_header.is_grn', '=', '0') 
				->where(function($query){
					$query->where('tbl_purchase_order_header.status', '=', '8')
					->orWhere('tbl_purchase_order_header.status', '=', '5');
				})
				/* ->whereIn('tbl_purchase_order_header.distributor_id',explode(",",$role->distributor_id)) */
				->orderBy('id','desc') 
				->get();
			
			}else  
				{
					$order_name =DB::table('tbl_purchase_order_header')
					->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')
					->select('tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.id','tbl_purchase_order_header.supplier_id','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
				/* 	->where('tbl_purchase_order_header.distributor_id', '=', $id) */
					->where('tbl_purchase_order_header.order_type', '=', 1)
                    ->where('tbl_purchase_order_header.is_grn', '=', '0') 
					->where(function($query){
						$query->where('tbl_purchase_order_header.status', '=', '8')
						->orWhere('tbl_purchase_order_header.status', '=', '5');
					})
					->orderBy('id','desc')
					->get();
					 
				}
		
	 }else{

       if($role->is_route_access==1)
		{
			$order_name =DB::table('tbl_purchase_order_header')
			->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')
			->select('tbl_purchase_order_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
			->where('tbl_supplier.supplier_type_id', '!=', 1)
			->where('tbl_purchase_order_header.supplier_id','=',$id)
			->where('tbl_purchase_order_header.order_type', '=', $flag)
			->whereIn('tbl_purchase_order_header.distributor_id',explode(",",$role->distributor_id)) 
			->where('tbl_purchase_order_header.is_grn','=','0')
			->where(function($query){
				$query->where('tbl_purchase_order_header.status', '=', '8')
				->orWhere('tbl_purchase_order_header.status', '=', '5');
			})
			->orderBy('id','desc')
			->get();	
			
		}else{
			
			
			$order_name =DB::table('tbl_purchase_order_header')
				->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')
				->select('tbl_purchase_order_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
				->where('tbl_supplier.supplier_type_id', '!=', 1)
				->where('tbl_purchase_order_header.supplier_id','=',$id)
				->where('tbl_purchase_order_header.order_type', '=', $flag)
				->where('tbl_purchase_order_header.is_grn','=','0')
				->where(function($query){
					$query->where('tbl_purchase_order_header.status', '=', '8')
					->orWhere('tbl_purchase_order_header.status', '=', '5');
				})
				->orderBy('id','desc')
				->get();	
			
		}

	  
	 }
	   $get_data =DB::table('tbl_temp_grn_header')		
			->select('tbl_temp_grn_header.*','tbl_temp_grn_header.net_total_amount as excise_total')
			->where('tbl_temp_grn_header.purchase_order_id', '=',$order)
			->get()->sortByDesc('id')->first();
		
		if($get_data!='')
		{
			
		 $get_data_details =DB::table('tbl_temp_grn_details')	  
			  ->leftJoin('tbl_material_master', 'tbl_temp_grn_details.material_id', '=', 'tbl_material_master.id')
			  ->leftJoin('tbl_unit_of_measurement', 'tbl_temp_grn_details.uom', '=', 'tbl_unit_of_measurement.id')
			  
			  ->select('tbl_temp_grn_details.*','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_material_master.vat as material_vat','tbl_material_master.excise as material_excise')->where('tbl_temp_grn_details.header_id','=', $get_data->id)->orderBy('tbl_material_master.material_name','asc')->get()->all();
		 }
		if($get_data=='')
		{
		 
			$get_data =DB::table('tbl_purchase_order_header')		
			->select('tbl_purchase_order_header.*')
			->where('tbl_purchase_order_header.id', '=',$order)
			->get()->sortByDesc('id')->first();
		 
			$get_data_details =DB::table('tbl_purchase_order_details')	  
			  ->leftJoin('tbl_material_master', 'tbl_purchase_order_details.material_id', '=', 'tbl_material_master.id')
			  ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_order_details.uom', '=', 'tbl_unit_of_measurement.id')
			  
			  ->select('tbl_purchase_order_details.*','tbl_purchase_order_details.excise_amount as net_amount',
			  'tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation',
			  'tbl_material_master.vat as material_vat','tbl_material_master.excise as material_excise')
			  ->where('tbl_purchase_order_details.header_id','=', $order)
			  ->orderBy('tbl_material_master.material_name','asc')
			  ->get()->all();
		
		}
		 
		  $user_id=Session::get('user_id');
	 
			$result = DB::table('tbl_good_receipt_note_header')
		     ->select('tbl_good_receipt_note_header.*')->get()->sortByDesc('id')->first();
			 
	     if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->grn_code;
		  }
		 
		else
		  {
			$getcode = $result->grn_code; 
			$last_code = ++$getcode;
			 
		  }
		    
		if($role->is_route_access==1)
		{
		$distributor_id=DB::table('tbl_customer')
			->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
			->where('status','=','active')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))
			->orderBy('id','desc')
			->get();
		}else{
			$distributor_id=DB::table('tbl_customer')
				->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
				->where('status','=','active')->where('customer_type','=',2)
				->orderBy('id','desc')
				->get();
		}
			 $material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->get();
		 
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

			$supplier_manufacturer =DB::table('tbl_supplier')
				->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
				->where('supplier_type_id', 1)
				->where('status', '=', 'active')
				->get()->first();

			$suppliername=DB::table('tbl_supplier')
				->select('tbl_supplier.supplier_code','tbl_supplier.supplier_name','tbl_supplier.id')
				->where('status','=','active')
				->where('tbl_supplier.supplier_type_id', '=', $flag)
				->orderBy('id','desc')
				->get();
				 
			$supliertype =SupplierTypeModel::get()->sortByDesc('id')->where('status', '=', 'active');

			return view('Purchase_Transaction.good_receipt_note',compact('supplier_manufacturer','last_code','material','login_user','get_data','get_data_details','order_name','suppliername','supliertype','distributor_id','result'));
			
	 }
		
	public function get_material()
	 {

		$material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();	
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
		   
	 public function get_material_detailsUom1($id,$row)
	  {
		 $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		 t1.alt_uom) WHERE t1.`id`='.$id.'');				
		 $get_material_price=MaterialMasterModel::find($id);				
		 $alt_unit_price = explode(",",$get_material_price->alt_unit_price);				
		 //dd($alt_unit_price);	
		 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
	
		 foreach($material_master as $key=>$data)
		   {				
			 ?>
			 <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
				  <?php				 
		   }
	 }
	public function get_material_price($id,$val)
	 {	 
		 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	     
		 $alt_uom = explode(",",$material->alt_uom);				   
		 $key = array_search($id, $alt_uom);				   
		 $alt_unit_price = explode(",",$material->alt_unit_price);
		 // print_r($alt_unit_price);
		 echo $alt_unit_price[$key];
	 
	 }

     public function view($id)
      { 
		 $details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 $warehouse=explode(",",$login_details['warehouse_id']);
		 $route=explode(",",$login_details['route_id']);	
			$get_data =DB::table('tbl_good_receipt_note_header')				
			->leftJoin('tbl_supplier', 'tbl_good_receipt_note_header.supplier_id', '=', 'tbl_supplier.id')
			->leftJoin('tbl_customer', 'tbl_good_receipt_note_header.distributor_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_good_receipt_note_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_good_receipt_note_header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_purchase_order_header', 'tbl_good_receipt_note_header.purchase_order_id', '=', 'tbl_purchase_order_header.id')
			->leftJoin('tbl_user as us', 'tbl_purchase_order_header.created_user', '=', 'us.id')
			->select('tbl_good_receipt_note_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_customer.customer_code','tbl_warehouse.warehouse_code','tbl_customer.customer_name','tbl_warehouse.warehouse_name',
			 'tbl_currency_type.currency_notation','tbl_purchase_order_header.purchase_order_number','us.first_name')->where('tbl_good_receipt_note_header.id', '=',$id)->get()->first();
			 $order_type='';
			 if($get_data->order_type==1)
			 {
				 $order_type='Manufacturer'; 
			 }
			 else if($get_data->order_type==2)
			 {
				 $order_type='Service Provider';
			 }
			 else if($get_data->order_type==3)
			 {
				 $order_type='Local Supplier';
			 }
			 else if($get_data->order_type==4)
			 {
				 $order_type='Import Supplier';
			 }

			   if (!is_object($get_data)) {
				return redirect(route('good_receipt_note_list'))->with('successMessage', "No Record Found");
				  } 
			 if($get_data->efris_posted==1){
                $efris="Posted";
			 }
			 else{
                $efris="Not Posted";

			 }
			$get_data_details =DB::table('tbl_good_receipt_note_details')
  
			   ->leftJoin('tbl_material_master', 'tbl_good_receipt_note_details.material_id', '=', 'tbl_material_master.id')
			   ->leftJoin('tbl_unit_of_measurement', 'tbl_good_receipt_note_details.uom', '=', 'tbl_unit_of_measurement.id')
			     
			  ->select('tbl_good_receipt_note_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')->where('tbl_good_receipt_note_details.header_id', '=', $id)
			  ->orderBy('tbl_material_master.material_name','asc')
			  ->get()->all();		  
	
	
			return view('Purchase_Transaction.good_receipt_note_view',compact('get_data','get_data_details','login_details','efris','order_type'));
	
	  }
		
    public function save(Request $request)
	{
		$company_details=Company_details();
	
		ini_set('memory_limit', '-1');
		 
		    $material_name1        =explode(",",$request->material_name1);
			$uom1                  =explode(",",$request->uom1);
			$price1                =explode(",",$request->price1);
			$opacking_size         =explode(",",$request->opacking_size);
			$obegpacking_size      =explode(",",$request->obegpacking_size);
			$discount              =explode(",",$request->discount);
			$vat                   =explode(",",$request->vat);
			$temp_vat              =explode(",",$request->temp_vat);
			$isvat                 =explode(",",$request->isvat);
			$excise_amount         =explode(",",$request->excise_amount);
			$temp_excise_amount    =explode(",",$request->temp_excise_amount);
			$isexcise              =explode(",",$request->isexcise);
			$quantity1             =explode(",",$request->quantity1);
			$hquantity1            =explode(",",$request->hquantity1);
			$total1                =explode(",",$request->total1); 
			$temp_total1           =explode(",",$request->temp_total1);
			$temp_gross1           =explode(",",$request->temp_gross1);
			$gross1                =explode(",",$request->gross1);

		$get_cust =DB::table('tbl_purchase_order_header')
			->leftJoin('tbl_purchase_order_header as purchase', 'tbl_purchase_order_header.id', '=', 'purchase.id')		
			->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')		
			->select('purchase.supplier_id','purchase.delivery_date','purchase.currency_id','purchase.purchase_order_number','purchase.cost_center_id',
			'purchase.distributor_id','purchase.warehouse_id','tbl_supplier.tin_no as tin_number','purchase.remark','purchase.project_master') 
			->where('tbl_purchase_order_header.is_grn', '=', '0')
			->where(function($query){
				$query->where('tbl_purchase_order_header.status', '=', '8')
				->orWhere('tbl_purchase_order_header.status', '=', '5');
			})
			->where('tbl_purchase_order_header.id', '=', $request->purchase_order_number)
			->first();	
         
		$current = Carbon::now();
		$user_id=Session::get('user_id');
		
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_user.company_id','tbl_company.menu_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		
		$due_date=null;   

		$final_array=array();
	DB::beginTransaction();
	try{
		 
		DB::table('tbl_purchase_order_header')
		->where('id', $request->purchase_order_number)
		->update(
		['status' => '5']);
   
			$supplier_id=$get_cust->supplier_id;
 
		$check_order_id =DB::table('tbl_good_receipt_note_header')
			->leftJoin('tbl_user', 'tbl_good_receipt_note_header.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_purchase_order_header', 'tbl_good_receipt_note_header.purchase_order_id', '=', 'tbl_purchase_order_header.id')
			->select('tbl_good_receipt_note_header.id','tbl_user.first_name')
			->where('tbl_good_receipt_note_header.purchase_order_id', $request->purchase_order_number)
			->where('tbl_purchase_order_header.grn_status','=','Fully Received')
			->first();
 
		if(is_object($check_order_id)){
			 
			 DB::rollback();
		     return ajax_response(false, [],'', 'GRN Already Created Against This Purchase Order! By  '.$check_order_id->first_name, $this->unauthorized );
		}
           
		$data3=array
		(
			'order_type'                => $request->order_type,
			'grn_code'                  => $request->grn_code,
			'currency_id'               => $login_user->currency_id,
			'purchase_order_id'         => $request->purchase_order_number,
			'project_master'            => $get_cust->project_master,
			'remark'                    => $get_cust->remark,
			'distributor_id'            => 0,
			'warehouse_id'              => $get_cust->warehouse_id,
			'delivery_date'             => $get_cust->delivery_date,
			'supplier_id'               => $supplier_id,
			'total_gross'               => $request->gross_amount_totali,
			'net_total_amount'          => $request->temp_excise_totali,
			'total_vat'                 => $request->vat_amount_totali,
			'total_discount'            => 0.00, 
			'total_grn_value'           => $request->invoice_amount_totali,
			'created_at'                => $current,
			'created_user'              => $user_id,
			'company_id'                => $user_id,
			'cost_center_id'            =>$get_cust->cost_center_id ? $get_cust->cost_center_id:null,
			 
		);
	 
		$tempdata=array
		(
			'order_type'                => $request->order_type,
			'grn_code'                  => $request->grn_code,
			'currency_id'               => $login_user->currency_id,
			'purchase_order_id'         => $request->purchase_order_number,
			'distributor_id'            => 0,
			'warehouse_id'              => $get_cust->warehouse_id,
			'delivery_date'             => $get_cust->delivery_date,
			'remark'                    => $get_cust->remark,
			'supplier_id'               => $request->supplier_id,
			'total_gross'               => $request->temp_gross_amount_totali,
			'net_total_amount'          => $request->temp_excise_totali,
			'total_vat'                 => $request->temp_vat_amount_totali,
			'total_discount'            => 0,
			'total_grn_value'           => $request->temp_invoice_amount_totali,
			'total_invoice_value'       => $request->temp_invoice_amount_totali,
			'created_at'                => $current,
			'created_user'              => $user_id,
			'company_id'                => $user_id,
		);
		 	 
		$header_id=DB::table('tbl_good_receipt_note_header')->insertGetID($data3);
		$tempheader_id=DB::table('tbl_temp_grn_header')->insertGetID($tempdata);
		 
		$pending=0;
		$is_pending=0;				
		$total_finance_value=0;				
		foreach($material_name1 as $key => $n)
		{
			$current_moving_price=0;
			$pending=$hquantity1[$key]-$quantity1[$key];
			$data2=array(
			'material_id'   => $material_name1[$key],
			'header_id'     => $header_id,
			'uom'           => $uom1[$key],
			'unite_price'   => $price1[$key],
            'gross_total'   => $gross1[$key],
			'net_amount'    => $excise_amount[$key],
			'vat'           => $vat[$key],
			'discount'      => $discount[$key],
			'order_qty'     => $hquantity1[$key],
			'pending_qty'   => $pending,
		    'total'         => $total1[$key],
			'quantity'      => $quantity1[$key],
			'base_qty'      => $opacking_size[$key],
		    'created_at'    => $current,
			);
						 
			$tempdata2=array(

			'material_id'   => $material_name1[$key],
			'header_id'     => $tempheader_id,
			'uom'           => $uom1[$key],
			'unite_price'   => $price1[$key],
			'gross_total'   => $temp_gross1[$key],
			'net_amount'    => $temp_excise_amount[$key],
			'vat'           => $temp_vat[$key],
			'discount'      => $discount[$key],
			'order_qty'     => $hquantity1[$key],
			'pending_qty'   => $pending,
			'base_qty'      => $opacking_size[$key],
			'total'         => $temp_total1[$key],
			'quantity'      => $pending,
			'created_at'    => $current,
			); 	 
			$detail_id=DB::table('tbl_good_receipt_note_details')->insertGetID($data2);
			 
			if($hquantity1[$key] > $quantity1[$key])
			{
				 
			 
					$is_pending=$is_pending+1;
					DB::table('tbl_temp_grn_details')->insert($tempdata2); 

					DB::table('tbl_purchase_order_header')
						->where('id', $request->purchase_order_number)
						->update(
							[
								'grn_status' => 'Partial Received' 
							]);
				 	 
			}

			
			$material_gl= DB::table('tbl_material_master')
			->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
			->leftJoin('tbl_gl_master','tbl_type.gl_code','=', 'tbl_gl_master.gl_code')
			->select('tbl_material_master.id','tbl_material_master.uom_id', 'tbl_material_master.material_category_id', 
			'tbl_material_master.material_types_id','tbl_type.gl_code','tbl_gl_master.id as gl_id')
			// ->where('tbl_material_master.material_types_id', 3)
			->where('tbl_material_master.id', '=', $material_name1[$key])
			->get()->first();

		   $material_gl_stock_adust= DB::table('tbl_material_master')
			->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
			->leftJoin('tbl_gl_master','tbl_type.gr_ir_gl','=', 'tbl_gl_master.gl_code')
			->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
			'tbl_material_master.material_types_id','tbl_gl_master.id as grn_gl_id')
			// ->where('tbl_material_master.material_types_id', 3) 
			->where('tbl_material_master.id','=',$material_name1[$key]) 
			->get()->first();

			// stock operation
				$stock = DB::table('tbl_warehouse_stock')
					->where('tbl_warehouse_stock.warehouse_id','=',$get_cust->warehouse_id)
					->where('tbl_warehouse_stock.material_id','=',$material_name1[$key])
					->get()->all();
				
				$count=count($stock);

				if($count>0)
				{
					// increamenting from 2nd warehouse
					$query = DB::table('tbl_warehouse_stock')
					->where('warehouse_id', $get_cust->warehouse_id)
					->where('material_id','=',$material_name1[$key]);
					$query->increment('qty',$opacking_size[$key]);

                	$moving_price = DB::table('tbl_warehouse_stock')
					->where('warehouse_id', $get_cust->warehouse_id)
					->where('material_id','=',$material_name1[$key])->get()->first();

					$prices= DB::table('tbl_material_master')
					->where('id','=',$material_name1[$key])
				   ->get()->first();  
					 
						if(!$prices){
							DB::rollback();
							return array('Result'=>[], 'API_Status' => 0, 'Message' => "material not found"); 
						}
					
                        $current_inventory=round($prices->unit_price*$opacking_size[$key],2)+$moving_price->inventory_value;
						$current_moving_price=round($current_inventory/$moving_price->qty,2);
						  
						  if($company_details->moving_average_price=='1'){

							DB::table('tbl_material_master')
							->where('tbl_material_master.id','=',$material_name1[$key])
							->update(
								[
									'moving_average_price' => $current_moving_price,
									'inventory_value' => $current_inventory,
								]);

								DB::table('tbl_good_receipt_note_details')
								->where('tbl_good_receipt_note_details.id','=',$detail_id)
								->update(
									[
										'moving_average_price' => $current_moving_price,
										'last_inventory_value' => $moving_price->inventory_value,
										'inventory_value' => $current_inventory,
									]);

								DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $get_cust->warehouse_id)
								->where('material_id','=',$material_name1[$key])
								->update(
									[
										'moving_average_price' => $current_moving_price,
										'inventory_value' => $current_inventory,
									]);
                                						
									$moving_average_prices=array(
										'source'                 => 'GRN',
										'is_opening_stock'       => '0',
										'warehouse_id'           => $get_cust->warehouse_id,
										'item_id'                => $material_name1[$key],
										'unite'                 =>  1,
										'qty'                    => $opacking_size[$key],
										'current_stock'          => $moving_price->qty,
										'operation'              => 'increament',
										'header_id'              => $header_id,
										'standard_price'         => $prices->unit_price,
										'last_moving_price'      => $moving_price->moving_average_price,
										'current_moving_price'   => $current_moving_price,
										'last_inventory_value'   => $moving_price->inventory_value,
										'current_inventory_value'=> $current_inventory,
										'date'                   => $current,
										'created_at'             => $current,
										);
		
										DB::table('tbl_moving_average_price')->insert($moving_average_prices);		

						  }
								
				}
				else
				{

					$prices= DB::table('tbl_material_master')
					->where('id','=',$material_name1[$key])
				   ->get()->first();  
					 
						if(!$prices){
							DB::rollback();
							return array('Result'=>[], 'API_Status' => 0, 'Message' => "material not found"); 
						}

					DB::table('tbl_material_master')
					->where('tbl_material_master.id','=',$material_name1[$key])
					->update(
						[
							'moving_average_price' => $prices->unit_price,
							'inventory_value' => round($prices->unit_price*$opacking_size[$key],2),
						]);

					DB::table('tbl_good_receipt_note_details')
							->where('tbl_good_receipt_note_details.id','=',$detail_id)
							->update(
								[
									'moving_average_price' => $prices->unit_price,
							        'inventory_value' => round($prices->unit_price*$opacking_size[$key],2),
								]);

					$warehouse_details = DB::table('tbl_warehouse')
						->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
						->where('tbl_warehouse.id','=',$get_cust->warehouse_id)
						->get()->first();
						
					$material_details= DB::table('tbl_material_master')
							->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
							->where('tbl_material_master.id','=',$material_name1[$key])
						->get()->first();
						
						$data4=array(
							'region'                => $warehouse_details->region,
							'subregion'             => $warehouse_details->sub_region,
							'warehouse_id'          => $get_cust->warehouse_id,
							'material_category_id'  => $material_details->material_category_id,
							'material_id'           => $material_name1[$key],
							'uom_id'                => $material_details->uom_id,
							'qty'                   => $opacking_size[$key],
							'moving_average_price' => $prices->unit_price,
							'inventory_value' => round($prices->unit_price*$opacking_size[$key],2),
							'material_type'         => $material_details->material_types_id,
							'created_at'            => $current,
							);	
															
							/* DB::rollback();
							dd($data4); */

							DB::table('tbl_warehouse_stock')->insert($data4);

							$moving_average_prices=array(
								'source'                 => 'GRN',
								'is_opening_stock'       => '1',
								'warehouse_id'           => $get_cust->warehouse_id,
								'item_id'                => $material_name1[$key],
								'unite'                  => $material_name1[$key],
								'qty'                    => $opacking_size[$key],
								'current_stock'          => $opacking_size[$key],
								'operation'              => 'increament',
								'header_id'              => $header_id,
								'standard_price'         => $prices->unit_price,
								'last_moving_price'      => null,
								'current_moving_price'   =>$prices->unit_price,
								'last_inventory_value'   => null,
								'current_inventory_value'=> round($prices->unit_price*$quantity1[$key],2),
								'date'                   => $current,
								'created_at'             => $current,
								);

								DB::table('tbl_moving_average_price')->insert($moving_average_prices);
				}

				
				if($company_details->moving_average_price=='1'){
					if($current_moving_price){
						$current_moving_price=$current_moving_price;
					}else{
						$current_moving_price=$price1[$key];
					}
				}else{
					$current_moving_price=$price1[$key];
				}

				$data6=array(

					'gl_id' 	=> $material_gl_stock_adust->grn_gl_id,
					'credit'    => $current_moving_price* $opacking_size[$key],
					'debit'     => 0,
					'mat_id'     => $n,
				); 

				$data7=array(

					'gl_id'    	=> $material_gl->gl_id,
					'debit'    	=> $current_moving_price* $opacking_size[$key], 
					'credit'   	=> 0,
					'mat_id'     => $n,
				);  
				$total_finance_value=($current_moving_price* $opacking_size[$key])+$total_finance_value;
			  array_push($final_array ,$data7,$data6); 
			 	   
		}
             
		/* IF RECIEVE ALL PURCHASE QTY THEN REMOVING LOG AND UPDATE PURCHASE ORDER	 */  
		if($is_pending==0)
		{
			 
			//dd($request->purchase_order_number);
			DB::table('tbl_purchase_order_header')
			->where('id', $request->purchase_order_number)
			->update(
				[
					'is_grn' => '1',
					'status' => '6',
					'grn_status' => 'Fully Received' 
				]); 
				$grn=DB::table('tbl_temp_grn_header')
				->where('purchase_order_id', $request->purchase_order_number)->
				get()->all();
 
				/* DELTING GRN DETAILS */
				foreach($grn as $grn)
				{
				DB::table('tbl_temp_grn_details')
				->where('header_id', $grn->id)
				->delete();
					
				}


				/* DELETING GRN HEADER */
				DB::table('tbl_temp_grn_header')
				->where('purchase_order_id', $request->purchase_order_number)
				->delete();

		}	
			
		$current_now=Carbon::now();
		$financial_year = financial_year();
		 
		$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
	   
        if($financial_dates){
		//finance data store in explode  Company_wise_menu()
		$finace = explode(',', $login_user->menu_id);  
 
		//finance junral entry data store 
	
		if(in_array("22", $finace))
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
					'remark'			    =>  $get_cust->remark,
					'currency'              =>  $login_user->currency_id,
					'company_id'            =>  $login_user->company_id, 
					'total_dr'       	    =>  $total_finance_value, 
					'total_cr'              =>  $total_finance_value,
					'created_at'            =>  $current,
					'entered_by'            =>  $user_id,
					'approved_by'           =>  $user_id, 
					'approved_date'			=>  $j_e_date,
					'status'		        =>	'approved',
					'transaction_code'      =>  $request->grn_code,
					'transaction_id'	    =>	$header_id,
					'transaction_source' 	=>	'Purchase GRN',
					'created_user'          =>  $user_id,

				);


				$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   

				
				//updated in credit tbl 
				DB::table('tbl_good_receipt_note_header')
				->where('id',$header_id)  
				->update(['jv_id'		  => $header,
				'journal_entry_code'       =>  $last_codess,
				'journal_entry_date'       =>   $j_e_date]); 

				
				foreach($final_array as $k => $final){
			 
					$data7=array( 
						'header_id'   	 	=>  $header, 
						'gl_id'		 	 	=> 	$final['gl_id'] ,
						'debit' 		 	=>  $final['debit'] ,
						'credit' 		 	=>  $final['credit'] , 
						'created_at'      	=>  $current,
						'cost_center_id'  	=> $get_cust->cost_center_id ? $get_cust->cost_center_id:null,
						'is_approve' 		=> '1',
						'post_reference'  	=> $request->grn_code .'/'. $j_e_date .'/'. 'Purchase GRN',
					);

					$total_debit	+=  $final['debit'];
					$total_credit	+=  $final['credit'];

					DB::table('tbl_journal_entry_details')->insert($data7);
				}
				
				DB::table('tbl_journal_entry_header')
				->where('id',$header)  
				->update(['total_dr'    =>  $total_debit, 
				'total_cr'          	=>  $total_credit]);  
     
					if($total_debit != $total_credit){

						DB::rollback();
						return ajax_response(false, [],'', 'GRN not saved because Debit and Credit value is not same!', $this->unauthorized );
 
					}else{ 

						DB::commit();
						return ajax_response(true, [],'', $request->grn_code.' '.'GRN Saved Successfully', $this->success);           
 
					}
					 
		

		}else{
			 
			DB::rollback();
		
			return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized );
		}
		}
		else
		{
			DB::rollback();
			return ajax_response(false, [],'', "The current date is NOT within the financial year", $this->unauthorized );

		}
	//	
	}catch (\Exception $exception) {
		 
		DB::rollback();
 
		if ($exception->getCode() == 23000) {
			return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
		}else{
			return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized );

		}

	}catch (\Throwable $exception) {
		 
		DB::rollback();
	 
		return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized );

	}
	//		    
    }


	  
	  public function get_material_alt_packing_size($id,$val)
      {
	 
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	

		$alt_uom = explode(",",$material->alt_uom);
	   
		$key = array_search($id, $alt_uom);
	   
		$alt_alt_packing_size = explode(",",$material->alt_packing_size);

		echo $alt_alt_packing_size[$key];
	
	  }
	 public function company_get_material_excise($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	

		echo $material_vat->excise;
			
	  }
		
	 public function company_get_material_vat($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	

		echo $material_vat->vat;

	  }
		
	 public function get_warehousename_filter_delivery($id,$warehouse_url)
      {
				
		$material =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distributor', '=', $id)->where('warehouse_type', '=',1);
	
		?>
		<option  value="">     </option>
		<?php
		  foreach($material as $material_name)
			{
				?>
				<option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>	
				<?php		
			}
					//return response()->json($get_data);
		  
	   }
		
	public function good_receipt_note_export($id)
	 {
		return Excel::download(new PurchaseGoodReceiptNoteExport($id),'good_receipt_note.xlsx');
		
        //return response()->json($get_data);
	 }
	 
	  public function good_receipt_note_export_pdf($id)
	 {
		  
		 $user_id=Session::get('user_id');
		$get_data =DB::table('tbl_good_receipt_note_header')
		  ->leftJoin('tbl_supplier as supplier', 'tbl_good_receipt_note_header.supplier_id', '=', 'supplier.id')
		  ->leftJoin('tbl_customer', 'tbl_good_receipt_note_header.distributor_id', '=', 'tbl_customer.id')
		  ->leftJoin('tbl_company', 'tbl_good_receipt_note_header.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_payment_term', 'supplier.payment_term', '=', 'tbl_payment_term.id')
		  ->leftJoin('tbl_country', 'supplier.country_id', '=', 'tbl_country.id')
		  ->leftJoin('tbl_city', 'supplier.city_id', '=', 'tbl_city.id')
		  ->leftJoin('tbl_user', 'tbl_good_receipt_note_header.created_user', '=', 'tbl_user.id')
		  ->leftJoin('tbl_currency_type', 'tbl_good_receipt_note_header.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_good_receipt_note_header.*','tbl_company.company_logo','supplier.supplier_name','supplier.address','supplier.email_id','supplier.contact_number','supplier.supplier_code','tbl_currency_type.currency_notation', 'tbl_customer.address', 'tbl_customer.email','tbl_customer.contact_no','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as comp_contact','tbl_customer.tin_no','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no','tbl_country.country_name','tbl_city.city_name','tbl_payment_term.payment_term','tbl_user.first_name')->where('tbl_good_receipt_note_header.id', '=',$id)->get()->first();
		// dd($get_data); 
		$get_data_details =DB::table('tbl_good_receipt_note_details')
		  ->leftJoin('tbl_material_master', 'tbl_good_receipt_note_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_good_receipt_note_details.uom', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_good_receipt_note_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
		  ->where('tbl_good_receipt_note_details.header_id', '=', $id)->get()->all();
		   
		  $pdf=PDF::loadView('export.pdf.purchase_good_receipt_note_pdf',compact('get_data','get_data_details'));
		 
		  return $pdf->download('good_receipt_note.pdf');
		
		
	 }
	 public function stock_upload_grn_ifris_details($id)
	 {  
	    
		 $current = Carbon::now()->format('Y-m-d');  
		 $get_data =DB::table('tbl_good_receipt_note_header')
		 ->leftJoin('tbl_supplier as supplier', 'tbl_good_receipt_note_header.supplier_id', '=', 'supplier.id')
		 ->leftJoin('tbl_customer', 'tbl_good_receipt_note_header.distributor_id', '=', 'tbl_customer.id')
		 ->leftJoin('tbl_company', 'tbl_good_receipt_note_header.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_payment_term', 'supplier.payment_term', '=', 'tbl_payment_term.id')
		 ->leftJoin('tbl_country', 'supplier.country_id', '=', 'tbl_country.id')
		 ->leftJoin('tbl_city', 'supplier.city_id', '=', 'tbl_city.id')
		 ->leftJoin('tbl_user', 'tbl_good_receipt_note_header.created_user', '=', 'tbl_user.id')
		 ->leftJoin('tbl_currency_type', 'tbl_good_receipt_note_header.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_good_receipt_note_header.*','supplier.supplier_name','supplier.address','supplier.email_id','supplier.contact_number','supplier.supplier_code','tbl_currency_type.currency_notation', 'tbl_customer.address', 'tbl_customer.email','tbl_customer.contact_no','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as comp_contact','tbl_customer.tin_no','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no','tbl_country.country_name','tbl_city.city_name','tbl_payment_term.payment_term','tbl_user.first_name')->where('tbl_good_receipt_note_header.id', '=',$id)->get()->first();
	   // dd($get_data); 
	   $get_data_details =DB::table('tbl_good_receipt_note_details')
		 ->leftJoin('tbl_material_master', 'tbl_good_receipt_note_details.material_id', '=', 'tbl_material_master.id')
		 ->leftJoin('tbl_unit_of_measurement', 'tbl_good_receipt_note_details.uom', '=', 'tbl_unit_of_measurement.id')
		 ->select('tbl_good_receipt_note_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')
		 ->where('tbl_good_receipt_note_details.header_id', '=', $id)->get()->all();
		  // dd($get_data, $get_data_details);
			 foreach($get_data_details as $key=> $value){ 
			   $uom_ura = 0; 
			   if($value->uom=='1'){
				   $uom_ura = "CT" ;
			   }
			   if($value->uom=='2'){
				   $uom_ura = "DZN" ;
			   }
			   if($value->uom=='3'){
				   $uom_ura = "PP" ; 
			   }
				 $itemdetails[] = array( "commodityGoodsId" => "","goodsCode" => "$value->material_code","measureUnit" => "$uom_ura","quantity" => "$value->order_qty","unitPrice" => "$value->unite_price","remarks" => "remark","fuelTankId" => "","lossQuantity" => "10","originalQuantity" => "110");
				 }  
				// dd($itemdetails);
				 $count = count($itemdetails);   
		       $goodsUpload = array("goodsStockIn" => array("operationType" => "101","supplierTin" => "","supplierName" => "$get_data->supplier_name","adjustType" => "","remarks" => "","stockInDate" => "$current","stockInType" => "102","productionBatchNo" => "","productionDate" => "","branchId" => "","invoiceNo" => "","isCheckBatchNo" => "0","rollBackIfError" => "0","goodsTypeCode" => "101"),"goodsStockInItem" => $itemdetails ); 
			  // dd($goodsUpload);
		  
		 $result = $this->make_post("T131", $goodsUpload);		 
		 // dd($result);
		  $resp = json_decode($result); 
		   // dd($resp);  
		   if($resp > 0){
			DB::table('tbl_good_receipt_note_header')
				->where('grn_code', $get_data->grn_code)
				->update([
					'efris_posted'=> '1'
					]);
				  return redirect(route('good_receipt_note_list'))->with('alertMessage','EFRIS GRN Stock success fully');
		   
			 }    else 
			   { 
				
				  $error_store=array
				  (
				   'enterface_code'     => 'T131',
				   'error_massege'      => $result,
				   'tin_no'             => '1015520022',
				  );
					 DB::table('tbl_efris_log_dashboard')->insert($error_store); 
			 
				 return redirect(route('good_receipt_note_list'))->with('alertMessage','EFRIS error ');
			 }    
 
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

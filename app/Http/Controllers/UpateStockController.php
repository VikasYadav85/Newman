<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;

class UpateStockController extends Controller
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
		 
		if($request->warehouse!='')
		  {
			$where .= "AND warehouse.id = '".$request->warehouse."'";
		  }
		 
		if($request->route!='')
		  {
			$where .= "AND route.id = '".$request->route."'";
		  }
		
			 
		 $warehouse=WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active');
			
		 $get_data = DB::select("SELECT riheader.*, 
				
		 warehouse.warehouse_code,warehouse.warehouse_name
		
		 FROM tbl_stock_adjust_header as riheader
		
		 LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse=warehouse.id
		 WHERE riheader.id IS NOT NULL ".$where." ");
		
	     /*$get_data_details =DB::table('tbl_stock_adjust_details')
	  
		  ->leftJoin('tbl_stock_adjust_header', 'tbl_stock_adjust_details.header_id', '=', 'tbl_stock_adjust_header.id')
		  ->select('tbl_stock_adjust_details.balance_qty')
		  ->get()->all();*/
				
			//dd($get_data);
	 
			return view('Stock_Management.update_stock_list',compact('warehouse','get_data'));
     }
		
    public function add()
     {   	
		$user_id=Session::get('user_id');	  
		$result = DB::table('tbl_route_invoice_header')
		 ->select('tbl_route_invoice_header.*')->get()->sortByDesc('id')->first();
	 
	    if($result=='')
	      {
		     $getcode = ManageCodeModel::where('id', 1)->first();
             $last_code = $getcode->invoice_number_code;
	      }
	    else
		  {
			 $getcode = $result->invoice_number; 
			 $last_code = ++$getcode;
		  }

		$material_master = DB::table('tbl_material_master')
		->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
		
		->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
	
		->get()->all();
		
		  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');		  
		  $customer_type =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active');		  
		  $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');					  
		  $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
		  //dd($login_user);

		  return view('Stock_Management.update_stock',compact('last_code','customer_type','material_master','material_category','warehouse','login_user','material'));
     }
	 
    public function get_material_of_warehouse($id)
     {
		  $material=DB::table('tbl_warehouse_stock')
			 ->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
			 ->select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id')
			 ->where('warehouse_id',$id)
			 ->get()->all();

		  foreach ($material as $value)
		  {

				?>
				<option value="<?php echo $value->id; ?>"><?php echo $value->material_code; ?>-<?php echo $value->material_name; ?></option>
				
			 <?php

          }
     }
		
    public function get_material_price($id,$val,$uom)
	 {
	      
		 $alt_unit_price = DB::select('SELECT sum(ws.new_stock) as stock FROM `tbl_warehouse_stock` as ws WHERE ws.warehouse_id='.$id.' AND  `material_id` ='.$val.' AND uom_id='.$uom.' group by ws.warehouse_id');
   
		 echo $alt_unit_price[0]->stock;
			  
				
	 }
		
	public function get_material_detailsUom($id,$row)
	 {
		$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_master = DB::select('SELECT t2.id, t2.uom_name FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		t1.alt_uom) WHERE t1.`id`='.$id.'');
		
		$get_material_price=MaterialMasterModel::find($id);
		
		$alt_unit_price = explode(",",$get_material_price->alt_unit_price);
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);

		foreach($material_master as $key=>$data)
		  {
		
			?>
			<option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->uom_name; ?></option>
			<?php
 
		  }
	 }
		
	public function get_material()
	 {
	
		$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
	
		?>
		<option  value="">     </option>
		<?php
		foreach($material as $material_name)
		  {
				?>
				<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
				<?php		
		  }
		 
	 }
	  
    public function save(Request $request)
	 {
				  
		$current = Carbon::now();
		$date = str_replace('/', '-', $request->adjust_date);
		$newDate = date("d-m-Y", strtotime($date));
					
		$data3=array
				 (
					 'warehouse'           =>  $request->warehouse_name,
					 'invoice_date'        =>  $newDate,
					 'adjustment_type'     =>  $request->type,
					 'remark'              =>  $request->remark,
					 'created_at'          =>  $current,
			     );
		$header_id =DB::table('tbl_stock_adjust_header')->insertGetId($data3);
				 
	    if(count($request->material_name)>0)
		  {
		    foreach($request['material_name'] as $key => $n)
			  {
				if($request->quantity[$key ]!='')
				  {
					 $data2=array(
					 'material_code'   => $request->material_name[$key ],
					 'header_id'       => $header_id,
					 'uom_id'             => $request->uom[$key ],
					 'adjustment_type' => $request->adjs_type[$key ],
					 'available_qty'   => $request->price[$key ],
					 'adjust_qty'      => $request->quantity[$key ],
					 'balance_qty'     => $request->discount[$key ],
					 'created_at'      => $current,
					 );
					 DB::table('tbl_stock_adjust_details')->insert($data2);
				   } 
			   }
		 
		   }
					
		  return redirect(route('stock_adjust_list'))->with('successMessage','Stock Uploaded Successfully');
     }
			
    public function view($id)
	 {   
		
	   $get_data =DB::table('tbl_stock_adjust_header')
		        
			->leftJoin('tbl_warehouse', 'tbl_stock_adjust_header.warehouse', '=', 'tbl_warehouse.id')
			->select('tbl_stock_adjust_header.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')->where('tbl_stock_adjust_header.id', '=',$id)->get()->first();
				 
					
		$get_data_details =DB::table('tbl_stock_adjust_details')

		  ->leftJoin('tbl_material_master', 'tbl_stock_adjust_details.material_code', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_stock_adjust_details.uom', '=', 'tbl_unit_of_measurement.id')
  
		  ->select('tbl_stock_adjust_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.uom_code')->where('tbl_stock_adjust_details.header_id', '=', $id)->get()->all();
			//dd($get_data_details);    
		
	   return view('Stock_Management.stock_adjustment_view',compact('get_data','get_data_details'));
		
     }
	  
 }

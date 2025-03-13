<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\RouteModel;
use App\Models\OutletModel;
use App\Models\WarehouseModel;
use App\Models\ReasonTypeModel;  
use Carbon\Carbon;
use Yajra\Datatables\Datatables; 
use PDF;
use App\Exports\OutletCreditNoteExport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;
 
class OutletCreditNoteController extends Controller
{
    
    public function add()
	 { 
		$role=login_role_info();
      
		if($role->is_route_access==1)
		{
		    $warehouse=WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_type', '=', 1)->whereIn('id',explode(",",$role->warehouse_id))->get();
		}
		else{
			$warehouse=WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_type', 1)->get();
		}

		$result = DB::table('tbl_outlet_credit_note_header')
		->select('tbl_outlet_credit_note_header.outlet_return_sales_no','tbl_outlet_credit_note_header.id')->get()->sortByDesc('id')->first();
	 
	   if($result=='')
		 {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->outlet_credit_note;
		 }
	   else
	     {
		    $getcode = $result->outlet_credit_note; 
		    $last_code = ++$getcode;
	     }  
 
		return view('Outlet_Transaction.outlet_credit_note',compact('warehouse','last_code'));
	}   

    public function list(Request $request)
    { 
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$warehouse=WarehouseModel::where('warehouse_type','=',1)->OrderByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
			 
		}
		else{
			$warehouse=WarehouseModel::where('warehouse_type','=',1)->OrderByDesc('id')->where('status', '=', 'active')->get();
		}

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
		 
	  if($request->outlet!='')
		{
		  $where .= "AND outlet.id = '".$request->outlet."'";
		}

			 
			$get_data = DB::select("SELECT riheader.*,riheader.id,(outlet.warehouse_name) as outlet_name,(outlet.warehouse_code) as outlet_code,
			warehouse.warehouse_code,warehouse.warehouse_name,customer.customer_code,customer.customer_name,
			currency.currency_notation
			
			FROM tbl_outlet_credit_note_header as riheader
			LEFT JOIN tbl_warehouse as outlet on riheader.outlet_id=outlet.id
			LEFT JOIN tbl_customer as customer on riheader.distibutor_id=customer.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id
			WHERE riheader.id IS NOT NULL ".$where."ORDER BY id DESC");
	 
			
	 	return view('Outlet_Transaction.outlet_credit_note_list',compact('get_data','warehouse'));
    
	} 
	
	public function ajax_list(Request $request)
    { 
		$role = login_role_info();
	if ($request->ajax()) {
 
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
		   
		if($request->outlet!='')
		  {
			$where .= "AND outlet1.id = '".$request->outlet1."'";
		  }

		  if($role->is_route_access==1)
			{
				
				$where .= "AND riheader.warehouse_id in(".$role->warehouse_id.")";
			}

		$get_data = DB::select("SELECT riheader.*,
			riheader.id,
			(outlet.warehouse_name) as outlet_name,
			(outlet.warehouse_code) as outlet_code,
			warehouse.warehouse_code,
			warehouse.warehouse_name,
			customer.customer_code,
			customer.customer_name,
			currency.currency_notation
			
			FROM tbl_outlet_credit_note_header as riheader
			LEFT JOIN tbl_warehouse as outlet on riheader.outlet_id=outlet.id
			LEFT JOIN tbl_customer as customer on riheader.distibutor_id=customer.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id
			WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC  ");
			//	 dd($get_data); 
				$stock_requests=array();
			 	foreach($get_data as $key=>$get_filters){ 
                 $stock_requests[$key]['outlet_return_sales_no']=$get_filters->outlet_return_sales_no;
                 $stock_requests[$key]['created_at']= date("d M Y g:i A", strtotime($get_filters->created_at));
                 $stock_requests[$key]['customer_name']=$get_filters->customer_name;
                 $stock_requests[$key]['warehouse_name']=$get_filters->warehouse_name;
                 $stock_requests[$key]['outlet_name']=$get_filters->outlet_name;
                 $stock_requests[$key]['total_invoice_value']    =$get_filters->currency_notation .' '. number_format($get_filters->total_invoice_value,2);
                 $stock_requests[$key]['id']    =$get_filters->id;
				   }
				 
			  return Datatables::of($stock_requests) 
			   ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="outlet_credit_note_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  
				  <a class="dropdown-item" href="outlet_credit_note_export/'.$stock_requests['id'].'"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
				  <a class="dropdown-item" href="outlet_credit_note_pdf/'.$stock_requests['id'].'"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a> </ul>  </div>'
;
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
    }
 
    public function order_number($get_ord, $dist)
    {

        $data = DB::table('tbl_outlet_return_sales_header as header')
        ->select('header.id','header.outlet_return_sales_no')
        ->where('header.distibutor_id', '=', $dist)
        ->where('header.is_credit','=','0')
		->orderBy('id','desc')
        ->get();
      
        ?>
        <option  value=""> </option>
        <?php
       foreach($data as $datas)
        {
           ?>

           <option value="<?php echo $datas->id ?>"  ><?php echo $datas->outlet_return_sales_no ?></option>	

           <?php		
        }


    }


    public function details($distib, $id)
    {  
		
		$role=login_role_info();
        $dist = $distib;
        $ord_no = $id;
        $user_id=Session::get('user_id');
	
		$get_data =DB::table('tbl_outlet_return_sales_header')
		    ->leftJoin('tbl_warehouse as outlet', 'tbl_outlet_return_sales_header.outlet_id', '=', 'outlet.id')
			->leftJoin('tbl_customer', 'tbl_outlet_return_sales_header.distibutor_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_outlet_return_sales_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_outlet_return_sales_header.currency', '=', 'tbl_currency_type.id')           
			->select('tbl_outlet_return_sales_header.*','outlet.warehouse_name as outlet_name',
			'outlet.warehouse_code as outlet_code','tbl_customer.customer_name','tbl_customer.customer_code',
			'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_currency_type.currency_notation')
			->where('tbl_outlet_return_sales_header.id', '=',$id)
			->get()->first();		
			

		$get_data_details =DB::table('tbl_outlet_return_sales_details')
          ->leftJoin('tbl_material_master', 'tbl_outlet_return_sales_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_outlet_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
		  ->leftJoin('tbl_reason_type', 'tbl_outlet_return_sales_details.resion_type', '=', 'tbl_reason_type.id')
		  ->select('tbl_outlet_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
		  'tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')
		  ->where('tbl_outlet_return_sales_details.header_id', '=', $id)
		  ->get()->all();
            
		
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();			          

		$reason =ReasonTypeModel::all()->sortByDesc('id');	
		if($role->is_route_access==1)
		{
			$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get();
			 
		 }
		else{
			$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->get();
			 
		 }
       

		$order_number = DB::table('tbl_outlet_return_sales_header as header')
        ->select('header.id','header.outlet_return_sales_no')
        ->where('header.distibutor_id', '=', $distib)
        ->where('header.is_credit','=','0')
        ->get();  	
		 
        return view('Outlet_Transaction.outlet_credit_note', compact('get_data','get_data_details','login_user','reason','distibutor','dist','ord_no','order_number'));

    }



	public function store(Request $request)
	 {
 
		DB::beginTransaction();
		try{

		 $current = Carbon::now();
		 $user_id=Session::get('user_id');			
		 $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
 
		 $get_data =DB::table('tbl_outlet_return_sales_header')
		
		 ->leftJoin('tbl_warehouse as outlet', 'tbl_outlet_return_sales_header.outlet_id', '=', 'outlet.id')
		 ->leftJoin('tbl_customer', 'tbl_outlet_return_sales_header.distibutor_id', '=', 'tbl_customer.id')
		 ->leftJoin('tbl_warehouse', 'tbl_outlet_return_sales_header.warehouse_id', '=', 'tbl_warehouse.id')
		 ->leftJoin('tbl_currency_type', 'tbl_outlet_return_sales_header.currency', '=', 'tbl_currency_type.id')           
		 ->select('tbl_outlet_return_sales_header.*','outlet.warehouse_name as outlet_name',
		 'outlet.warehouse_code as outlet_code','tbl_customer.customer_name','tbl_customer.customer_code',
		 'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_currency_type.currency_notation')
		 ->where('tbl_outlet_return_sales_header.id', '=',$request->order_number)
		 ->get()->first();		
		  
	 $get_data_details =DB::table('tbl_outlet_return_sales_details')

	   ->leftJoin('tbl_material_master', 'tbl_outlet_return_sales_details.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_outlet_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
	   ->leftJoin('tbl_reason_type', 'tbl_outlet_return_sales_details.resion_type', '=', 'tbl_reason_type.id')
	   ->select('tbl_outlet_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
	   'tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')
	   ->where('tbl_outlet_return_sales_details.header_id', '=', $request->order_number)
	   ->get()->all();
 
		 $date = str_replace('/', '-', $request->invoice_date);
		 $newDate = date("d-m-Y", strtotime($date));
  
		 $data3=array(
			'distibutor_id'            	=>  $get_data->distibutor_id,
			'warehouse_id'            	=>  $get_data->warehouse_id,
			'outlet_id'            		=>  $get_data->outlet_id,
			'outlet_return_sales_no'    =>  $get_data->outlet_return_sales_no,
			'remark'              		=>  $get_data->remark,
			'total_gross'         		=>  $get_data->total_gross,
			'currency'            		=>  $get_data->currency,
			'total_invoice_value' 		=>  $get_data->total_invoice_value,
			'net_total_amount'  		=>  $get_data->net_total_amount,
			'created_at'         		=>  $current,
			'created_user'              =>  $user_id,
			'company_id'                =>  $user_id,
		 );
					
		$header_id =DB::table('tbl_outlet_credit_note_header')->insertGetId($data3);
			
		if(count($get_data_details)>0)
		   {
		  
			  foreach($get_data_details as $key => $n)
			   {
				 if($get_data_details[$key ]->quantity!='')
				   {
					 $data2=array
					   (

						'material_id'   => $get_data_details[$key ]->material_id,
						'uom'           => $get_data_details[$key ]->uom,
						'quantity'      => $get_data_details[$key ]->quantity,
						'header_id'     => $header_id,
						'unite_price'   => $get_data_details[$key ]->unite_price,
						'gross_total'   => $get_data_details[$key ]->gross_total,
						'return_type'   => $get_data_details[$key ]->return_type,
						'resion_type'   => $get_data_details[$key ]->resion_type,
						'total'         => $get_data_details[$key ]->total,
						'base_qty'      => $get_data_details[$key ]->base_qty,
						'vat'           => $get_data_details[$key ]->vat,
						'net_amount'    => $get_data_details[$key ]->net_amount,
                        'created_at'    => $current,

					   );
					$details = DB::table('tbl_outlet_credit_note_details')->insert($data2);
 
					DB::table('tbl_outlet_return_sales_header')
					->where('id', $request->order_number)
					->update(['is_credit' => '1']);
 					 
				   } 
			   }		 
		   }

		   DB::commit();
		   return redirect(route('outlet_credit_note_list'))->with('successMessage','Credit Note Uploaded Successfully');
       			
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('outlet_credit_note_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('outlet_credit_note_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('outlet_credit_note_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

   

	}


	public function view($id)
	{   
  
	   $user_id=Session::get('user_id');

	  $get_data =DB::table('tbl_outlet_credit_note_header')
	  
		  ->leftJoin('tbl_warehouse as outlet', 'tbl_outlet_credit_note_header.outlet_id', '=', 'outlet.id')
		  ->leftJoin('tbl_customer', 'tbl_outlet_credit_note_header.distibutor_id', '=', 'tbl_customer.id')
		  ->leftJoin('tbl_warehouse', 'tbl_outlet_credit_note_header.warehouse_id', '=', 'tbl_warehouse.id')
		  ->leftJoin('tbl_currency_type', 'tbl_outlet_credit_note_header.currency', '=', 'tbl_currency_type.id')           
		  ->select('tbl_outlet_credit_note_header.*','outlet.warehouse_name as outlet_name',
		  'outlet.warehouse_code as outlet_code','tbl_customer.customer_name','tbl_customer.customer_code',
		  'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_currency_type.currency_notation')
		  ->where('tbl_outlet_credit_note_header.id', '=',$id)
		  ->get()->first();		

		  if (!is_object($get_data)) {
			return redirect(route('outlet_credit_note_list'))->with('successMessage', "No Record Found");
			  } 

	  $get_data_details =DB::table('tbl_outlet_credit_note_details')

		->leftJoin('tbl_material_master', 'tbl_outlet_credit_note_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_outlet_credit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
		->leftJoin('tbl_reason_type', 'tbl_outlet_credit_note_details.resion_type', '=', 'tbl_reason_type.id')
		->select('tbl_outlet_credit_note_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
		'tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')
		->where('tbl_outlet_credit_note_details.header_id', '=', $id)
		->get()->all();
		 
	  $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();			          

	  $reason =ReasonTypeModel::all()->sortByDesc('id');		

	  return view('Outlet_Transaction.outlet_credit_note_view',compact('get_data','get_data_details','login_user','reason'));
	  
		}	
 
		public function export($id)
		{   
			
		   return Excel::download(new OutletCreditNoteExport($id), 'credit_note.xlsx');
	  
		 }  
 
	 	public function  pdf($id)
		{   
			  $get_data =DB::table('tbl_outlet_credit_note_header')
	  
			->leftJoin('tbl_warehouse as outlet', 'tbl_outlet_credit_note_header.outlet_id', '=', 'outlet.id')
			->leftJoin('tbl_customer', 'tbl_outlet_credit_note_header.distibutor_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_outlet_credit_note_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_outlet_credit_note_header.currency', '=', 'tbl_currency_type.id')           
			->select('tbl_outlet_credit_note_header.*','outlet.warehouse_name as outlet_name','outlet.warehouse_code as outlet_code',
			'tbl_customer.customer_name','tbl_customer.customer_code','tbl_customer.address','tbl_customer.contact_no','tbl_customer.email',
			'tbl_customer.tin_no','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_currency_type.currency_notation')
			->where('tbl_outlet_credit_note_header.id', '=',$id)->get()->first();
			  
			 $get_data_details =DB::table('tbl_outlet_credit_note_details')

			->leftJoin('tbl_material_master', 'tbl_outlet_credit_note_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_outlet_credit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
			->leftJoin('tbl_reason_type', 'tbl_outlet_credit_note_details.resion_type', '=', 'tbl_reason_type.id')

			->select('tbl_outlet_credit_note_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
			'tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')
			->where('tbl_outlet_credit_note_details.header_id', '=', $id)->get()->all();
			   
			$pdf = PDF::loadView('export.pdf.outlet_credit_note_pdf', compact('get_data','get_data_details'));
			return $pdf->download('credit_note.pdf');
	  
		 }  




}

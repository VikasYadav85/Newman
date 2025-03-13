<?php

namespace App\Http\Controllers;

use App\Models\textNfss;
use App\Models\textNfssDetails;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Session;
use PDF;
use QrCode;
use App\Exports\RouteInvoiceExport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Yajra\Datatables\Datatables;
use App\Models\RouteModel;
use App\Models\WarehouseModel;

use Illuminate\Http\Response;
class Sampleproduct extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function sample_list()
    {

        $role=login_role_info();
     
       
		if($role->is_route_access==1) 
		{
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::OrderByDesc('id')->where('status', '=', 'active')->whereNotIn('warehouse_type', [0,2])->WhereIn('id', explode(",",$role->warehouse_id))->get();
		}
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type', [0,2])->where('status', '=', 'active')->get();
		}
        return view('Route_Transaction.sample_list');
    }


    
    public function sample_list_ajax(Request $request)
    { 
		ini_set('memory_limit',-1);
     
		if ($request->ajax()) {
			$role = login_role_info();
			$currentDate = now()->toDateString(); 
			 
			$query = DB::table('sampleheaders')
            ->leftJoin('tbl_customer','tbl_customer.id','=','sampleheaders.customer_id')
            ->leftJoin('tbl_salesman','tbl_salesman.id','=','sampleheaders.salesman_id')
            
            ->select('sampleheaders.*','tbl_customer.customer_name','tbl_salesman.salesman_name')
            ->orderBy('sampleheaders.id', 'desc');
			if (empty($request->all())) {
				$query->whereDate('sampleheaders.created_at', '>=', $currentDate);
				 
			}
	
			if ($request->fromdate) {
				 
				$query->whereDate('sampleheaders.created_at', '>=', $request->fromdate);
			}
			if ($request->todate) {
			 
				$query->whereDate('sampleheaders.created_at', '<=', $request->todate);
			}
	
			$getData = $query->OrderBy('sampleheaders.id','Desc')->get();
			 
			$stockRequests=array();
 
			foreach ($getData as $key => $getFilters) 
			 {
				$stockRequests[$key]['invoice_number']    = ucfirst($getFilters->invoice_number);
				$stockRequests[$key]['customer_name']     = ucfirst($getFilters->customer_name);
				$stockRequests[$key]['invoice_date']      = date('d-m-Y',strtotime($getFilters->invoice_date));
				$stockRequests[$key]['salesman_name']     = ucfirst($getFilters->salesman_name);
				$stockRequests[$key]['id']                = $getFilters->id;
			 }
				return Datatables::of($stockRequests) 

				->addColumn('action', function ($stockRequests) {
					// Your action column logic here
					$edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
					<a class="dropdown-item" href="sample_view/' .$stockRequests['id'].  '">
					<i class="fas fa-eye" aria-hidden="true"> View</i> </a>
					';
  
					
					   
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
			
	   }
	

  
    }
    public function sample_view($id)
    {

$getdata =DB::table('sampleheaders') 

->leftJoin('tbl_customer','tbl_customer.id','=','sampleheaders.customer_id')
->leftJoin('tbl_salesman','tbl_salesman.id','=','sampleheaders.salesman_id')
->leftJoin('tbl_region','tbl_region.id','=','sampleheaders.region_id')
->leftJoin('tbl_warehouse','tbl_warehouse.id','=','sampleheaders.warehouse_id')
->leftJoin('tbl_sub_region','tbl_sub_region.id','=','sampleheaders.subregion_id')

->leftJoin('tbl_route','tbl_route.id','=','sampleheaders.route_id')
->leftJoin('tbl_trading_center','tbl_trading_center.id','=','sampleheaders.trading_center_id')
->leftJoin('tbl_currency_type','tbl_currency_type.id','=','sampleheaders.currency_id')
->leftJoin('tbl_trip_code','tbl_trip_code.id','=','sampleheaders.trip_id')

->select('sampleheaders.*','tbl_customer.customer_name','tbl_salesman.salesman_name','tbl_region.region_name','tbl_region.region_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name',
'tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name',
'tbl_route.route_code','tbl_route.route_name',
'tbl_trading_center.trading_center_code','tbl_trading_center.trading_name',
'tbl_currency_type.currency_code','tbl_currency_type.currency_notation',
'tbl_trip_code.trip_code',
)
->where('sampleheaders.id',$id)->first();
// dd($getdata); 
$getdetails = DB::table('sample_details')
    ->leftJoin('tbl_unit_of_measurement', 'tbl_unit_of_measurement.id', '=', 'sample_details.uom_id')
    ->leftJoin('tbl_material_master', 'tbl_material_master.id', '=', 'sample_details.material_id')

    ->select('sample_details.*', 'tbl_unit_of_measurement.unit_notation','tbl_material_master.material_name','tbl_material_master.material_code')
    ->where('sample_details.header_id', '=', $getdata->id) 
    ->get();


    
return view('Route_Transaction.sample_view',compact('getdata','getdetails'));
    }
    

}

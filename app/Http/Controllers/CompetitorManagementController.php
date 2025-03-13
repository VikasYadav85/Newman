<?php

namespace App\Http\Controllers;
use App\Models\SalesmanModel;
use App\Models\RouteModel;
use App\Models\CompetitorManagementModel;
use App\Models\LoginDetailsModels;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;

class CompetitorManagementController extends Controller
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
			 
	  if($request->salesman!='')
	    {
		  $where .= "AND salesman.id = '".$request->salesman."'";
	    }
			 
	  if($request->route!='')
	    {
		  $where .= "AND route.id = '".$request->route."'";
	    }
		
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::where('warehouse_type','=','1')->OrderByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
			 $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 
		}
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		    $warehouse=WarehouseModel::where('warehouse_type','=','1')->OrderByDesc('id')->where('status', '=', 'active')->get();
			$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 
			 
		}
	  
			$get_data = DB::select("SELECT riheader.*, route.route_name,route.route_code,		
			-- warehouse.warehouse_code,warehouse.warehouse_name,
			salesman.salesman_name,salesman.salesman_code		
			FROM tbl_competitor as riheader
			LEFT JOIN tbl_route as route on riheader.route_id=route.id		
			-- LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
			-- LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC ");
 
			return view('Route_Transaction.competitor_management_list',compact('get_data','warehouse','route'));
	
     } 	 
	 
	  public function competitor_management_list_ajax(Request $request)
        {
		  ini_set('memory_limit',-1);

			$role=login_role_info();	
		 $current_date=date("Y-m-d");
		if ($request->ajax()) {
		 $get_data = DB::table('tbl_competitor as riheader')
		     ->leftJoin('tbl_route', 'riheader.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_salesman', 'riheader.salesman_id', '=', 'tbl_salesman.id')
			//  ->leftJoin('tbl_company', 'riheader.salesman_id', '=', 'tbl_company.id')
			
			 ->select('riheader.*','tbl_route.route_name','tbl_salesman.salesman_name') 
			    ->orderBy('id', 'DESC');
			    
             if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdate') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
		    	}
            //    if($request->get('warehouse') != ''){
            //        $get_data->where('riheader.warehouse_id' ,$request->get('warehouse'));
            //    }
              
				// if($request->get('salesman1') != ''){

                //  $get_data->where('riheader.salesman_id' ,$request->get('salesman1'));

		    	// } 
				//  if($request->get('route1') != ''){

                //  $get_data->where('riheader.route_id' ,$request->get('route1'));

		    	// } 
				 
				// if($role->is_route_access==1)
				// {
					
				// 	$get_data->whereIn('riheader.warehouse_id' ,explode(",",$role->warehouse_id));
				// }
				 
			   $get_filtered_datas=$get_data->get()->all();
			 
			//    dd( $get_filtered_datas);
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
					
                 $stock_requests[$key]['route_name']=$get_filters->route_name;
				  $stock_requests[$key]['created_at']= date("d M Y g:i A", strtotime($get_filters->created_at));
                 $stock_requests[$key]['salesman_name']=$get_filters->salesman_name;
                 $stock_requests[$key]['company_name']=$get_filters->company_name;
                 $stock_requests[$key]['brand']    =$get_filters->brand;
                 $stock_requests[$key]['item_name']    = $get_filters->item_name;
                  $stock_requests[$key]['id']    =$get_filters->id;
				  
                 }
				 
				 
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
				  <a class="dropdown-item" href="competitor_management_view/' .$stock_requests['id'].  '">
				  <i class="fas fa-eye" aria-hidden="true"> View</i> </a></div>'
;
				  
  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
 	
    public function get_salesman_filter($id,$url_salesman)
     {	
				 
		$salesman =SalesmanModel::all()->sortByDesc('id')->where('warehouse_id', '=', $id)->where('status', '=', 'active');
		  
		?>
		<option  value="">     </option>
		
		<?php
	 
	   foreach($salesman as $salesmanname)
	     {
			?>
			 <option <?php if($salesmanname->id==$url_salesman) { echo "selected";} ?> value="<?php echo $salesmanname->id ?>"  ><?php echo $salesmanname->salesman_code.' - '.$salesmanname->  salesman_name ?></option>
			<?php		
	     }		
		     //return response()->json($get_data);		
	 }	   
	public function get_routename_filter($id,$url_route)
     {		
		$route =RouteModel::all()->sortByDesc('id')->where('id', '=', $id)->where('status', '=', 'active');
			
		 ?>
		<option  value="">     </option>
		<?php
	    foreach($route as $route_name)
	      {
			?>
			<option <?php if($route_name->id==$url_route) { echo "selected";} ?> value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name ?></option>	
			<?php		
		  }		
		  //return response()->json($get_data);			
	  }

	  public function view($id)
	  {   
			$get_data = DB::table('tbl_competitor as riheader')
			->leftJoin('tbl_route as route', 'riheader.route_id', '=', 'route.id')
			->leftJoin('tbl_salesman as salesman', 'riheader.salesman_id', '=', 'salesman.id')
			->leftJoin('tbl_material_master as mate', 'riheader.item_name', '=','mate.id') 
			->leftJoin('tbl_brand_type as brand_t', 'riheader.brand', '=','brand_t.id')
			->select('riheader.*','route.route_name','route.route_code',
			'salesman.salesman_name','salesman.salesman_code',
			'brand_t.brand_name','mate.material_code','mate.material_name'	)
			->where('riheader.id',$id)   
			->first();
   
			  return view('Route_Transaction.competitor_management_view',compact('get_data'));
	  
	   } 	 
 }

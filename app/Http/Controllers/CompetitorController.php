<?php

namespace App\Http\Controllers;
use App\Models\SalesmanModel;
use App\Models\RouteModel;
use App\Models\CompetitorModel;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
class CompetitorController extends Controller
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
		  
		 if($request->salesman!='')
	     {
		   $where .= "AND salesman.id = '".$request->salesman."'";
	     }
		  
		$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		//$warehouse=WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$salesman=SalesmanModel::all()->sortByDesc('id')->where('salesman_type_id', '=', '3')->where('status', '=', 'active');
		 
        $get_data = DB::select("SELECT riheader.*, salesman.salesman_name,salesman.salesman_code
		
		FROM tbl_competitor as riheader
		 
		LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
		
		WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC ");
	
//dd($get_data);
	 
	return view('Merchandising.competitor_list',compact('get_data','route','salesman'));
		
	}
	
	public function competitor_list_ajax(Request $request)
     {
	  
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
		  
		 if($request->salesman!='')
	     {
		   $where .= "AND salesman.id = '".$request->salesman."'";
	     }
		  
		$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		//$warehouse=WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$salesman=SalesmanModel::all()->sortByDesc('id')->where('salesman_type_id', '=', '3')->where('status', '=', 'active');
		   
		 $get_data = DB::select("SELECT riheader.*, salesman.salesman_name,salesman.salesman_code
		         FROM tbl_competitor as riheader
		         LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
		         WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC");  
		 
			  $competitor=array();
			  foreach($get_data as $key=>$get_filter){
				  
			  $competitor[$key]['salesman_code']=$get_filter->salesman_code.'-'.ucfirst($get_filter->salesman_name);
			  $competitor[$key]['customer_name']=ucfirst($get_filter->company_name);
			  $competitor[$key]['brand']    = ucfirst($get_filter->brand);
			  $competitor[$key]['item_name'] = ucfirst($get_filter->item_name);
			  $competitor[$key]['created_at'] = date("d-m-Y ", strtotime($get_filter->created_at));
			  $competitor[$key]['id'] = $get_filter->id ; 
			 }
			  
		   return Datatables::of($competitor)
		   ->addColumn('action', function ($competitor) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="" data-target="#exampleModal'.$competitor['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>';
				 
			   return $edit_button;
		   })
		   ->rawColumns(['action'])
		   ->make(true);
					 
				  }
				  
				 
    }
	
	public function view($id)
		{   
 
		$get_data = DB::table('tbl_competitor')
				
				->leftJoin('tbl_salesman', 'tbl_competitor.salesman_id', '=', 'tbl_salesman.id')
				->leftJoin('tbl_route', 'tbl_competitor.route_id', '=', 'tbl_route.id')
			       ->select('tbl_competitor.*', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name', 'tbl_route.route_code', 'tbl_route.route_name')
			       ->where('tbl_competitor.id',$id)
                   ->get()->first();
			   
	   //dd($get_data);
		
       return view('Merchandising.competitor_view',compact('get_data'));  
		//dd($get_data);   
    }
	
}

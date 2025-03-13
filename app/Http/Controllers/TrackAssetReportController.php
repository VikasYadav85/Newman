<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouteModel;
use App\Models\WarehouseModel;
use DB; 

class TrackAssetReportController extends Controller
{
    public function list(Request $request)
	{
		//dd($request);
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
	    
		 if($request->route!='')
         {
			 $where .= "AND r1.id = '".$request->route."'";
			
         } 
		 if($request->asset!='')
         {
			 $where .= "AND riheader.have_asset = '".$request->asset."'";
			
         } 
		 
	     $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
	    
		 
		
		 //dd( $warehouse);
		 $get_data = DB::select("SELECT riheader.*,sales.salesman_name,sales.salesman_code,c1.customer_name,c1.customer_code,r1.route_code,r1.route_name,w1.warehouse_code,r1.warehouse_id,w1.warehouse_name
		 FROM tbl_track_asset_report as riheader
		 LEFT JOIN tbl_customer as c1 on riheader.customer_id=c1.id 
		 LEFT JOIN tbl_route as r1 on riheader.route_id=r1.id 
		 LEFT JOIN tbl_salesman as sales on riheader.salesman_id=sales.id 
		 LEFT JOIN tbl_warehouse as w1 on w1.id=r1.warehouse_id 
		WHERE riheader.id IS NOT NULL".$where." ORDER BY ID DESC");
		//dd($get_data);
		
		return view('Report.track_asset_report_list',compact('route','get_data')) ;
	}	
	 public function track_asset_report_filter($route)
      {
		$asset =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')
	
		?>
		<option  value="">     </option>
		<?php
		foreach($asset as $asset_name)
		  {
				?>
				<option <?php if($asset_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $asset_name->id ?>"  ><?php echo $asset_name->warehouse_code.' - '.$asset_name->warehouse_name ?></option>	
				<?php		
		  }
		 //return response()->json($get_data);
	
     }
	

	 
}

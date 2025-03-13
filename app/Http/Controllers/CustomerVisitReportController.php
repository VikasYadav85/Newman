<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;  
use App\Models\RouteModel;
use App\Models\CustomerModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomerVisitReportExport;
use DateTime;
use DateInterval;
use PDF;

class CustomerVisitReportController extends Controller
 {
    public function list()
	{	
		$role=login_role_info();
       
		if($role->is_route_access==1){	
	        $region =RegionTypeModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",",$role->regin_id))->get();
		}else{
			$region =RegionTypeModel::where('status', '=', 'active')->OrderByDesc('id')->where('status', '=', 'active')->get();
		}
		
        foreach($region as $key=> $reg){
            $all_region[$key] = $reg->id; 
        }
    
        $regId=implode(",",$all_region);

		return view('Report.customer_visit_report_list',compact('region','regId'));  
	}
	
		
    public function get_subregion($region)
	{
        $data = explode(',',$region);
        
        $role=login_role_info();
        
        if($role->is_route_access==1){	
            $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->sub_region_id));
        }else{
            $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
        } 
		
        if(count($sub_region)>0){
            foreach($sub_region as $subreg){
                
                $all_subregion[] = $subreg->id;
            }
            $subregId=implode(",",$all_subregion);
        }else{
            $subregId = 0;
        }

		if(count($sub_region) > 0){ ?>
			<option  value="0" data-value="<?php echo $subregId ?>">Select All</option>
		<?php } 
		foreach($sub_region as $sub_region_name)
		    {
			?>
			  <option value="<?php echo $sub_region_name->id ?>"  ><?php echo $sub_region_name->sub_region_code.' - '.$sub_region_name->sub_region_name  ?></option>	
		    <?php  	   	
		    }
	}



   /*  public function get_distributor($sub_region)
    {
      $data=explode(',',$sub_region);
	  $data9 = implode(',',$data);
	  // dd($data9);

      $role=login_role_info();
       
		if($role->is_route_access==1)
		{ 
            $customers =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->whereIn('sub_region',$data9)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id));
       	}
		else{ 
			$customers =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->whereIn('sub_region',$data9)->where('status', '=', 'active');
        	} 
			if(count($customers)>0){
				foreach($customers as $cus){
					
					$all_customer[] = $cus->id;
				}
				
				$distributorId=implode(",",$all_customer);
			}else{

				$distributorId = 0;
			} 
		?> 
		<?php if(count($customers) > 0){ ?>
		<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option>
		<?php }

		foreach($customers as $customer)
		  {
			?>
			  <option value="<?php echo $customer->id ?>"  ><?php echo $customer->customer_code.' - '.$customer->customer_name ?></option>	
		    <?php  	   	
		  } 
    }
 	 */
	public function get_warehouse($sub_region)
	    {
			 
		$data1 = explode(',',$sub_region);
		$data = implode(',',$data1);
		$type=['0','1','2','4'];
		$role=login_role_info();
     
		if($role->is_route_access==1){	
		   $warehouse = WarehouseModel::where('status', '=', 'active')->WhereIn('warehouse_type',$type)->WhereIn('id', explode(",",$role->warehouse_id))->get();
 
		}else{
			$warehouse = WarehouseModel::where('status', '=', 'active')->WhereIn('warehouse_type',$type)
				->Where(function ($query) use($data1) {
					for ($i = 0; $i < count($data1); $i++){
						$query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
					}      
				})
			->get();
		   
        } 
		if(count($warehouse)>0){
			foreach($warehouse as $subreg){
				
				$all_warehaouse[] = $subreg->id;
			}
			$allwarehaouse=implode(",",$all_warehaouse);
		}else{
			$allwarehaouse = 0;
		}
		
        if(count($warehouse) > 0){ ?>
			<option  value="0" data-value="<?php echo $allwarehaouse ?>">Select All</option>
		<?php } 
		foreach($warehouse as $warehouse_name)
        {
        ?>
            <option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name  ?></option>	
        <?php  	 	   	
        }
	}

    public function get_route($warehouse)
    {
		$data = explode(',',$warehouse);
		
		$role=login_role_info();
     
			if($role->is_route_access==1)
			{	
			   $route =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));

			}else {

				$route =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data)->where('status', '=', 'active');
			} 
		
		if(count($route)>0){
			foreach($route as $routedata){
				
				$all_route[] = $routedata->id;
			}
			$allroute=implode(",",$all_route);
		}else{

			$allroute = 0;
		}
		
		if(count($route) > 0){ ?>
			<option  value="0" data-value="<?php echo $allroute ?>">Select All</option>
		<?php } 
		foreach($route as $route_name){
			?>
			  <option value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name  ?></option>	
		   <?php 	 	   	
		}
	
	}
		
    public function customer_visit_report($fromdate,$todate,$region,$subregion,$warehouse,$route)
    {
	
		$region_explode = explode(',',$region);
		$subregion_explode = explode(',',$subregion);
		//$distributor_explode = explode(',',$distributor);
		$warehouse_explode = explode(',',$warehouse);
		$route_explode = explode(',',$route);

		$query = DB::table('tbl_daily_route_plans as drp')
		->leftJoin('tbl_route as rt','drp.route_id','=','rt.id')
		->leftJoin('tbl_salesman as smn','drp.salesman_id','=','smn.id')

		->leftJoin('tbl_customer as cstm','drp.customer_id','=','cstm.id')
		->leftJoin('tbl_region as rg','drp.region_id','=','rg.id')
		->leftJoin('tbl_sub_region as srg','drp.sub_region_id','=','srg.id')
		->select(
			'drp.created_at',
			'rt.route_code',
			'rt.route_name',
			'cstm.customer_name',
			'cstm.address',
			'cstm.latitude as customer_lat',
			'cstm.longitude as customer_lang',
			'smn.salesman_code',
			'smn.salesman_name',
			'drp.check_in_time',
			'drp.check_out_time',
			'drp.shop_open',
			'drp.lat as salesman_lat',
			'drp.long as salesman_long',
			'drp.plan_visite',
			'drp.used_pass'
		)
		->whereDate('drp.created_at','>=',$fromdate)
		->whereDate('drp.created_at','<=',$todate)
		->whereIn('rg.id',$region_explode)
		->whereIn('srg.id',$subregion_explode)
		->whereIn('rt.id',$route_explode)
		->get();

/* <th style='min-width:150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Distributor</th> */
/* <td class='font-weight-bold  text-left'>".$data->distributor_name."</td> */
     
        $html = "  
        <table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
		<thead style='color:black;' >
         	
        <tr style=' color: white; background-color: #00000f;'>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Date Time</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Salesman Name</th>
        
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Start Time</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>End Time</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Time Spent</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Distance(m)</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Visite Plan</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Visite Range</th>
        <th style='min-width:auto; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Captured Location</th>
        </tr>";

		$i=12;
        $count=count($query); 
              
        if($count<1)
        {
        $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";

		$html .=" </table>";
        $return['html'] = $html;
        echo json_encode($return);die;  

        }

		foreach($query as $data){
			$check_in = $data->check_in_time;
			$check_out = $data->check_out_time;
			$check_in_date = new DateTime($check_in);
			$check_out_date = new DateTime($check_out);
			if($check_out <= $check_in){
				$check_out_date->add(new DateInterval("P1D"));
			}
			$time_spent = ($check_out_date->diff($check_in_date))->format("%H:%I:%s");
               

			$lat1 = $data->customer_lat;
			$lon1 = $data->customer_lang;
			$lat2 = $data->salesman_lat;
			$lon2 = $data->salesman_long;
			$theta = $lon1 - $lon2;
			$dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
			$dist = acos($dist);
			$dist = rad2deg($dist);
			$miles= $dist * 60 * 1.1515;
			$unit = 'K';
			$km   = round($miles*1.609344*1000,2);

		// dd($lat1,$lon1,$lat2,$lon2,$theta,$dist,$miles,$unit,$km);
			// dd($data->customer_lat,$data->customer_lang,$data->salesman_lat,$data->salesman_long,$km);

			$html .= "<tr style='background-color: #fff;' class='text-black'>
			<td class='font-weight-bold  text-left'>".$data->created_at."</td>
			<td class='font-weight-bold  text-left'>".$data->route_name."</td>
			<td class='font-weight-bold  text-left'>".$data->customer_name."</td>
			<td class='font-weight-bold  text-left'>".$data->salesman_name."</td>
			
			<td class='font-weight-bold  text-left'>".$data->check_in_time."</td>
			<td class='font-weight-bold  text-left'>".$data->check_out_time."</td>
			<td class='font-weight-bold  text-left'>".$time_spent."</td>
			<td class='font-weight-bold  text-left'>".number_format($km,2)."</td>
			<td class='font-weight-bold  text-center'>".($data->plan_visite == 1 ? "<i class='fa fa-check' style='color: green'></i>" : ($data->plan_visite == 0 ? "<i class='fa fa-times' style='color: green'></i>" : ""))."</td>
			<td class='font-weight-bold  text-center'>".($km >=  0 && $km <= 10 ? "<i class='fa fa-circle' style='color: green'></i>" : ($km > 10 && $km <=20 ? "<i class='fa fa-circle' style='color: orange'></i>" : ($km > 20 ? "<i class='fa fa-circle' style='color: red'></i>" : "")))."</td>
			<td class='font-weight-bold  text-center '><a class='myMap' data-lat=".$data->salesman_lat." data-long=".$data->salesman_long." data-address=".$data->address."><i class='fas fa-map-marker-alt map' data-toggle='modal' data-target='#myModal' style='font-size:35px;color:green' ></i></a></td></tr>
			";
		}

        $html .=" </table>";
        $return['html'] = $html;
        echo json_encode($return);die;  
     
    } 


	  
    public function export(Request $request)
    {
    return Excel::download(new CustomerVisitReportExport($request->fromdate1,$request->todate1,$request->region1,$request->subregion1,$request->warehouse1,$request->route1), 'sales_invoice_report.xlsx');

    }	 

	   
}

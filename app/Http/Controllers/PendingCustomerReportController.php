<?php

namespace App\Http\Controllers; 
use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\PendingCustomerReportModel;
use Session;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CompanyApprovalReportExport;

class PendingCustomerReportController extends Controller
{
  public function report()
   {
	 
	$role =login_role_info();
 
	if($role->is_route_access==1)
		{	
	        $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->OrderByDesc('id')->get();
		}else{

			$region =RegionTypeModel::where('status', '=', 'active')->where('status', '=', 'active')->OrderByDesc('id')->get();
		}
	  
	  foreach($region as $key=> $reg){ 
            $all_region[$key] = $reg->id;  
	   }
     
        $regId=implode(",",$all_region); 
	  return view('Report.pending_customer_report_list',compact('region','regId'));   
	  }
	  
  public function pending_customer_report($region,$subregion,$warehouse,$fromdate,$todate,$approval_status)
    {  
		 
		$status_q = '';

		if ($approval_status == 1) {
			$status_q = 'Pending';
		} elseif ($approval_status == 2) {
			$status_q = 'Approved';
		} elseif ($approval_status == 3) {
			$status_q = 'Rejected';
		}
	   
		$query = DB::table('tbl_pending_customer as riheader')
			->select('riheader.id','riheader.customer_code','riheader.customer_name','customer_type.customer_type_code','customer_type.customer_type_name','route.route_code','route.route_name','city.city_name','city.city_code','riheader.approval_status')
			->leftJoin('tbl_route as route', 'riheader.route_id', '=', 'route.id')
			->leftJoin('tbl_region as region', 'riheader.region', '=', 'region.id')
			->leftJoin('tbl_sub_region as sub_region', 'riheader.sub_region', '=', 'sub_region.id')
			->leftJoin('tbl_customer_type as customer_type', 'riheader.customer_type', '=', 'customer_type.id')
			->leftJoin('tbl_city as city', 'riheader.city', '=', 'city.id')
			->when($status_q, function ($query, $status_q) {
				return $query->where('riheader.approval_status', $status_q);
			});
			 
			if ($fromdate && $todate){
				$query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
			}  
			if ($region){
				$query->whereIn('riheader.region', explode(",",$region));
			}
			if ($subregion){
				$query->whereIn('riheader.sub_region', explode(",",$subregion));
			}
			if ($warehouse){
				$query->whereIn('riheader.warehouse', explode(",",$warehouse));
			}
			$get_data =$query->groupBy('riheader.id')->get();
			 
		    $apr = $get_data->pluck('approval_status')->toArray();
		    $get_data_array = $get_data->toArray();
			 
			$ffApproved = array_count_values(array_column($get_data_array, 'approval_status'))['Approved'] ?? 0;
			$ffPending = array_count_values(array_column($get_data_array, 'approval_status'))['Pending'] ?? 0;
			$ffRejected = array_count_values(array_column($get_data_array, 'approval_status'))['Rejected'] ?? 0;

			$approved='Approved'; 
			$pending='Pending'; 
			$reject='Rejected'; 
			 
								?>	
							  <table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
							  <thead>
								
								  <tr>
									   <th class="text-left">Customer</th>
									   <th class="text-left">Customer Type</th>
									   <th class="text-left">Route</th>
									   <th class="text-left">City</th>
									   <th class="text-center">Approved Status</th>
								
								  </tr>
							  </thead>
		  
							  <tbody>
							   
							  <tr>
							  <?php
							  if($approval_status==0) 
								 {
									 
                                ?>
                               <?php 
							    
							   ?> 
								<?php
								   if(!empty($apr))
								 { 
								   
									if(isset(array_count_values(array_column($get_data_array, 'approval_status'))[$approved])){
										$ff=array_count_values(array_column($get_data_array, 'approval_status'))[$approved];
								   }else{ 
									   $ff=0;
								   }
									?>
                                 <td class="font-weight-bold text-justify">
								 <div class="row">
									<div class="col-8">
									<p class="text-left"> Total Approved </p>
									</div>

									<div class="col-4">
									<p class="text-right">
									 <?php echo $ff; ?>
									 </p>
									</div>
								 </div>
								</td>
								 
									<?php
								 }
								 ?>
								   <?php
								 if(!empty($apr))
								 {
                                      
									if(isset(array_count_values(array_column($get_data_array, 'approval_status'))[$reject])){
										 $ff=array_count_values(array_column($get_data_array, 'approval_status'))[$reject];
									}else{ 
										$ff=0;
									}
									?>
                                 <td class="font-weight-bold text-justify"> 
								 <div class="row">
									<div class="col-8">
									<p class="text-left"> Total Rejected </p>
								    </div>

									<div class="col-4">
									<p class="text-right"><?php echo $ff; ?>
									</p>
									</div> 
								 </div>
 
									</td>
								 
									<?php
								 }
								 ?>
								  <?php
							  if(!empty($apr))
								 {
									if(isset(array_count_values(array_column($get_data_array, 'approval_status'))[$pending])){
										$ff=array_count_values(array_column($get_data_array, 'approval_status'))[$pending];
								   }else{ 
									   $ff=0;
								   }
									?>
                                 <td class="font-weight-bold text-justify text-left"> 
								 <div class="row">
									<div class="col-8">
									<p class="text-left"> Total Pending</p>
									</div>

									<div class="col-4">
									<p class="text-right">
										 <?php echo $ff; ?>
										 </p>
									</div>
								 </div>	
										</td>
								 
									<?php
								 }
								 ?>
								 
								<?php
								?> 
								 <td class="font-weight-bold text-justify text-left">   </td>
								 <td class="font-weight-bold text-justify text-left"> </td>
								 <?php
							     }
							  		?>
								<?php
								    if($approval_status==1)
								 {
									?>
                                 <td class="font-weight-bold text-justify text-left">  Total Pending </td>
								 <td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-center"><?php echo $ffPending; ?></td>
									<?php
								 }
								 ?>
								<?php
								   if($approval_status==2)
								 {
								 ?>
                                  <td class="font-weight-bold text-justify text-left">  Total Approved</td>
								  <td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-center"><?php echo $ffApproved; ?></td>
								 <?php
								 }
								 ?>
								 <?php
								if($approval_status==3)
								 {
								 ?>
                                 <td class="font-weight-bold text-justify text-left">  Total Rejected</td>
								 <td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-right"> </td>
								<td class="font-weight-bold text-justify text-center"><?php echo $ffRejected; ?></td>
								 <?php
								 }
								 ?>
								
								</tr>
								<?php
							  foreach($get_data as $key=>$data)
								{
									 
								?> 
								    
								 <tr>
								    <td class="font-weight-bold text-justify text-left"><?php echo $data->customer_code.' - '.ucfirst($data->customer_name); ?></td>
								 
									<td class="font-weight-bold text-justify text-left"><?php echo $data->customer_type_code.' - '.ucfirst($data->customer_type_name); ?></td>
									 
									<td class="font-weight-bold text-justify text-left"><?php echo $data->route_code.' - '.ucfirst($data->route_name); ?></td>
									 
									<td class="font-weight-bold text-justify text-left"><?php echo $data->city_code.' - '.ucfirst($data->city_name); ?></td>
									 
									<td class="font-weight-bold text-justify text-center"> <?php echo ucfirst($data->approval_status); ?></td>	 
									  
								   </tr>
								 <?php 
								}
							 
								 ?>
														
							  </tbody>
		   
						   </table>							
							<?php  
		 }
		 
	
   public function get_subregion_data($region)
	{
	  	$data = explode(',',$region);
		

		$sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
		
		if(count($sub_region)>0){
			foreach($sub_region as $subreg){
				
				$all_subregion[] = $subreg->id;
			}
			$subregId=implode(",",$all_subregion);
		}else{

			$subregId = 0;
		}

		
		?>
		 
		<?php if(count($sub_region) > 0){ ?>
			<option  value="0" data-value="<?php echo $subregId ?>">Select All</option>
		<?php } 
		foreach($sub_region as $sub_region_name)
		  {
			?>
			  <option value="<?php echo $sub_region_name->id ?>"  ><?php echo $sub_region_name->sub_region_code.' - '.$sub_region_name->sub_region_name  ?></option>	
		    <?php  	   	
		  }
	 }
			
	 
		  public function get_warehouse_data($sub_region)
			{

			$data1 = explode(',',$sub_region);
			$type=['0','1','2','4'];
			 
			 $warehouse =WarehouseModel::where('status', '=', 'active')
					->Where(function ($query) use($data1) {
						for ($i = 0; $i < count($data1); $i++){
							$query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
						}      
					})
			       ->whereIn('warehouse_type',$type)->get();
			 
			
			if(count($warehouse)>0){
				foreach($warehouse as $cus){
					
					$all_warehouse[] = $cus->id;
				}
				
				$warehouseId=implode(",",$all_warehouse);
			}else{

				$warehouseId = 0;
			}
		
		?>
	 

		<?php if(count($warehouse) > 0){ ?>
		<option  value="<?php echo $warehouseId ?>" data-value="<?php echo $warehouseId ?>">Select All</option>
		<?php }
         foreach($warehouse as $warehouse_name)
		  {
			?>
			  <option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name  ?></option>	
		   <?php  	   	
		  }

    }
	
	public function get_company_approval(Request $request)
	 {
		 
		  return Excel::download(new CompanyApprovalReportExport($request->region1,$request->subregion1,$request->warehouse1,$request->fromdate1,$request->todate1,$request->approval_status1,), 'customer_approval_export.xlsx');
		 
	  }
}

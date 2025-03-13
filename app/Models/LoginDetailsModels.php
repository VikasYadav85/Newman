<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\UserModel;
use App\Models\RouteModel;
use App\Models\WarehouseModel;
use App\Models\CustomerModel;
use App\Models\SubRegionTypeModel;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class LoginDetailsModels extends Model
{
    use HasFactory;
	
	public function login_details(){
		
		$login_user_details_id =array();
		$login_user_id=Session::get('user_id');
		$login_user_details =UserModel::where('status', '=', 'active')->where('id', '=', $login_user_id)->get()->first();
	
		if($login_user_details->user_role==1)
		{
			$route_id=array();
			$warehouse_id=array();
		    $route =RouteModel::where('status', '=', 'active')->where('distibutor_id', '=', $login_user_details->distributor_id)->select('id')->get();
			foreach($route as $key=> $route)
			{
				$route_id[$key]=$route->id;
			}
			
			$warehouse =WarehouseModel::where('status', '=', 'active')->where('distributor', '=', $login_user_details->distributor_id)->where('warehouse_type', '=', 1)->select('id')->get();
			foreach($warehouse as $key=> $warehouse)
			{
				$warehouse_id[$key]=$warehouse->id;
			}
			
			$allroute=implode(",",$route_id);
			$allwarehouse=implode(",",$warehouse_id);
			
			$login_user_details_id['user_id']= $login_user_id;
			$login_user_details_id['role']= $login_user_details->user_role;
			$login_user_details_id['warehouse_id']= $allwarehouse;
			$login_user_details_id['route_id']= $allroute;
			$login_user_details_id['distributor_id']= $login_user_details->distributor_id;
			return $login_user_details_id;	
		}
		else{
			
			$login_user_details_id['user_id']= $login_user_id;
			$login_user_details_id['role']= $login_user_details->user_role;
			$login_user_details_id['warehouse_id']= null;
			$login_user_details_id['route_id']= null;
			$login_user_details_id['distributor_id']= null;
			return $login_user_details_id;
			
		}
		
		
	}

public function login_role_details()
{
       $current = Carbon::now();
		$login_user_details_id =array();
		$login_user_id=Session::get('user_id');
		$login_user_details =UserModel::where('status', '=', 'active')->where('id', '=', $login_user_id)->get()->first();

		$get_data =DB::table('tbl_login_user_role_info')->where('user_id','=',$login_user_details->id);
		if($get_data!='')   
		   {
			   
			  DB::table('tbl_login_user_role_info')->where('user_id','=',$login_user_details->id)->delete();
				
		   }
   
		if($login_user_details->is_route_access==1)
		{
			    $distributor_id=array();
				$subregion_id=array();
				$region_id=array();
				$warehouse_id=array();
				$route_id=array();	
   
			if($login_user_details->warehouse_id!='')
			 {
				$warehouse_id=explode(",",$login_user_details->warehouse_id);
				$region_id=explode(",",$login_user_details->region);

                $route =RouteModel::where('status', '=', 'active')->WhereIn('region_id', $region_id)->WhereIn('warehouse_id', $warehouse_id)->select('id')->get();
				
				foreach($route as $key=> $route)
				{
					$route_id[]=$route->id;
				}

			
				$distributor_id=$login_user_details->distributor_id;
				$subregion_id= $login_user_details->sub_region;
				$region_id= $login_user_details->region;
				$warehouse_id=$login_user_details->warehouse_id;
				$route_id=implode(",",$route_id);
				
			 }else if($login_user_details->distributor_id!=''){

				$warehouse =WarehouseModel::where('status', '=', 'active')->WhereIn('distributor', $login_user_details->distributor_id)->where('warehouse_type', '=', 1)->select('id')->get();
				foreach($warehouse as $key=> $warehouse)
				{
					$warehouse_id[]=$warehouse->id;
				}

				$route =RouteModel::where('status', '=', 'active')->WhereIn('warehouse_id', $warehouse_id)->select('id')->get();
				foreach($route as $key=> $route)
				{
					$route_id[]=$route->id;
				}
				
				
				$distributor_id=$login_user_details->distributor_id;
				$subregion_id=$login_user_details->sub_region;
				$region_id=$login_user_details->region;
				$warehouse_id=implode(",",$warehouse_id);
				$route_id=implode(",",$route_id);

				

            } else if($login_user_details->sub_region!=''){
				$subregion_id=explode(",",$login_user_details->sub_region);
				$distributor =CustomerModel::where('status', '=', 'active')->WhereIn('sub_region',$subregion_id)->where('customer_type', '=', 2)->select('id')->get();
				foreach($distributor as $key=> $distributor)
				{
					$distributor_id[]=$distributor->id;
				}

				$warehouse =WarehouseModel::where('status', '=', 'active')->WhereIn('distributor',  $distributor_id)->where('warehouse_type', '=', 1)->select('id')->get();
				foreach($warehouse as $key=> $warehouse)
				{
					$warehouse_id[]=$warehouse->id;
				}

				$route =RouteModel::where('status', '=', 'active')->WhereIn('warehouse_id', $warehouse_id)->select('id')->get();
				foreach($route as $key=> $route)
				{
					$route_id[]=$route->id;
				}
				
				
			    $distributor_id=implode(",",$distributor_id);
				$subregion_id=$login_user_details->sub_region;
				$region_id=$login_user_details->region;
				$warehouse_id=implode(",",$warehouse_id);
				$route_id=implode(",",$route_id);
				

            }
			else if($login_user_details->region!=''){

				$region_id=explode(",",$login_user_details->region);


				$subregion =SubRegionTypeModel::where('status', '=', 'active')->WhereIn('region_id', $region_id)->select('id')->get();
				foreach($subregion as $key=> $subregion)
				{
					$subregion_id[]=$subregion->id;
				}

				$distributor =CustomerModel::where('status', '=', 'active')->WhereIn('sub_region', $subregion_id)->where('customer_type', '=', 2)->select('id')->get();
				

				foreach($distributor as $key=> $distributor)
				{
					$distributor_id[]=$distributor->id;
				}

				$warehouse =WarehouseModel::where('status', '=', 'active')->WhereIn('distributor', $distributor_id)->where('warehouse_type', '=', 1)->select('id')->get();
				foreach($warehouse as $key=> $warehouse)
				{
					$warehouse_id[]=$warehouse->id;
				}

				$route =RouteModel::where('status', '=', 'active')->WhereIn('warehouse_id', $warehouse_id)->select('id')->get();
				foreach($route as $key=> $route)
				{
					$route_id[]=$route->id;
				}
				
				
				$distributor_id=implode(",",$distributor_id);
				$subregion_id=implode(",",$subregion_id);
				$region_id=$login_user_details->region;
				$warehouse_id=implode(",",$warehouse_id);
				$route_id=implode(",",$route_id);
			 }

			 $data3=array
			 (				 
				'user_id'            =>  $login_user_id,
				'user_role_id'       =>  $login_user_details->user_role,
				'regin_id'           =>  $region_id,
				'sub_region_id'      =>  $subregion_id,
				'distributor_id'     =>  $distributor_id,
				'warehouse_id'       =>  $warehouse_id,
				'is_route_access'    =>  1,
				'route_id'           =>  $route_id,
				'created_at'         =>  $current,
			 );
		  
	     	$header_id =DB::table('tbl_login_user_role_info')->insertGetId($data3);		
	 }
	else{
			
			$data3=array
			(				 
			'user_id'            =>  $login_user_id,
			'user_role_id'       =>  $login_user_details->user_role,
			'regin_id'           =>  null,
			'sub_region_id'      =>  null,
			'distributor_id'     =>  null,
			'is_administrator'   =>  1,
			'warehouse_id'       =>  null,
			'route_id'           =>  null,
			'created_at'         =>  $current,
			);
		
			$header_id =DB::table('tbl_login_user_role_info')->insertGetId($data3);	
				
			}
		
		
	}
}

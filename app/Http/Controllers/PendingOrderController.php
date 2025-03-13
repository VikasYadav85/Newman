<?php

namespace App\Http\Controllers;  

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PendingOrderReportExport;    

class PendingOrderController extends Controller     
 {
   public function list()
   
    {	   
		return view('Report.company.pending_order_report_list' );        
    }
	 
    public function get_pendig_order_warehouse($id)  
       {
			$data = explode(',',$id); 
			$type=['0','1','2','4'];
			$warehouse =WarehouseModel::whereIn('warehouse_type',$type)
					->Where(function ($query) use($data) {
						for ($i = 0; $i < count($data); $i++){
							$query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
						}      
					  }) 
			        ->where('status', '=', 'active')->get();
		   
		    if(count($warehouse)>0){
			foreach($warehouse as $wareh){
				
				$all_warehouse[] = $wareh->id;
			}
			 $warehouseId=implode(",",$all_warehouse);  
		    }else{

			 $warehouseId = 0;  
		    }

			?>
			 <option  value="">     </option>
			 <?php if(count($warehouse) > 0){ ?>
			 <option  value="0" data-value="<?php echo $warehouseId ?>">Select All</option>
		     <?php }
			  foreach($warehouse as $warehouse_name)   
				{
					?>
					  <option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name  ?></option>	
				   <?php  	   	
				}
	 }

  public function get_distributer($customer_type)  
	{
	   
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{	
	        $distributor =CustomerModel::where('customer_type', '=',2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get();
		}else{

			$distributor =CustomerModel::where('customer_type', '=',2)->where('status', '=', 'active')->get();
		}

		//storing id in data-value attribute 
			if(count($distributor)>0){
			foreach($distributor as $cust){
				
				$all_distributor[] = $cust->id;
			} 
			$distributorId=implode(",",$all_distributor);   
			}else{
	
				$distributorId = 0; 
				
			}
		//end
	   	
		?>
		<option  value="">     </option>
		<?php if(count($distributor) > 1){ ?>
			<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option> 
		<?php } 
		foreach($distributor as $distributors) 
		 {
			?>
			<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
			<?php		
		 }
	   
	   
	}



	 public function get_warehouse($id)  
	 {
		$type=['0','1','2','4'];
		$i = explode(",",$id); 
	   $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('distributor',$i)
	       ->whereIn('warehouse_type', $type);
	   // dd($warehous);
	   /*  if($flag==0)
		  {
					   $warehouse=DB::table('tbl_warehouse')
					   ->where('tbl_warehouse.warehouse_type','=',0) 
					   ->where('tbl_warehouse.status','=','active')  			
					   ->select('tbl_warehouse.id', 'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
					   ->get()->all();
		  }else{
				   
					   $warehouse=DB::table('tbl_warehouse')
					   ->WhereIn('tbl_warehouse.distributor',explode(",",$id)) 
					   ->where('tbl_warehouse.warehouse_type','=',1) 
					   ->where('tbl_warehouse.status','=','active')  			
					   ->select('tbl_warehouse.id', 'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
					   ->get()->all();
		  } */
		  ?>
			<option value=""></option> 
		  <?php
		  foreach($warehouse as $warehous)
		  {
			?>
			<option value="<?php echo $warehous->id; ?>"><?php echo  $warehous->warehouse_code.' - '.$warehous->warehouse_name; ?> </option>
		   <?php
		  } 
	  }
	
	public function get_pending_order_report($customer,$warehouse,$fromdate,$todate)   
	 { 
		$where=" ";
		if($warehouse != 's'){
			$where .= " AND riheader.warehouse_id = ".$warehouse.""; 
			}
		
		$order_header = DB::select("SELECT riheader.company_order_number,
		riheader.delevary_date,
		riheader.created_at,
		riheader.customer_id,
		riheader.warehouse_id,
		customer.customer_code,
		customer.customer_name,
		details.material_id,
		mat.material_code,
		mat.material_name,
		uom.unit_notation, 

		details.unite_price,
		details.unite_price,

		details.quantity,
		details.uom_id,
		uom.unit_notation, 
		riheader.id as order_id 

		FROM tbl_company_order_header as riheader
		LEFT JOIN tbl_company_order_detail as details on riheader.id=details.header_id
		LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
		LEFT JOIN tbl_material_master as mat on details.material_id=mat.id
		LEFT JOIN tbl_unit_of_measurement as uom on details.uom_id=uom.id
		
		WHERE date(riheader.created_at) >= '".$fromdate."' 
		AND  date(riheader.created_at) <= '".$todate."' 
		AND riheader.customer_id='".$customer."' $where AND riheader.order_type_id = '1' ");
		
		foreach($order_header as $key => $ord){

			$delivery[] = DB::table('tbl_company_delivery_header as header')
			->leftJoin('tbl_company_delivery_detail as detail','detail.header_id','=','header.id')
			->select(
				'header.order_number',
				'detail.material_id',
				'detail.header_id',
				DB::raw('sum(detail.quantity) as qty')
				)
				->groupBy('header.order_number','detail.quantity') 
				->where('header.order_number', $ord->order_id)
				->where('detail.material_id',$ord->material_id)
				->first();  
 
		}
 
      $html="<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	  <table class='table table-bordered' id='myTable' style='width:100%;'>
	   <thead>	
			  	<tr style='min-width:100px; text-align: left;' class='text-left'>
				<th style='min-width:100px; text-align: left;' class='text-left'>Order No. </th>
				<th style='min-width:115px; text-align: left;' class='text-left'>Order Date </th>
				<th style='min-width:150px; text-align: left;' class='text-left'>Customer</th>
				<th style='min-width:125px; text-align: left;' class='text-right'>Material Code</th>
				<th style='min-width:170px; text-align: left;' class='text-right'>Material Description</th>
				<th style='min-width:100px; text-align: left;' class='text-right'>Unit</th>
				<th style='min-width:100px; text-align: left;' class='text-left'>Unit Price</th>
				<th style='min-width:100px; text-align: left;' class='text-left'>Order Qty</th>
				<th style='min-width:125px; text-align: left;' class='text-left'>Delivered Qty</th>
				<th style='min-width:120px; text-align: left;' class='text-left'>Pending Qty</th>
				</tr>
				</thead>
				<tbody>
				";
	    $count=count($order_header);	
	     
	  if($count<1)
		{
		 $html .="<tr style='background-color: #fff;'><td id='no_data' colspan='10' style='color:red; padding:0px 0px 0px 531px;'>No Data Found </td></tr>";
        }
	 else
		{
		 foreach($order_header as $key=>$data)               
		   {
			$html .="<tr>";
			$row1 = date("d M Y g:i A", strtotime($data->created_at));
			$pending_qty = 0;
			$pending_qty = $data->quantity - $delivery[$key]->qty;
			$html .=" 
			 <td class='font-weight-bold text-justify text-left'>".$data->company_order_number."</td>
			 <td class='font-weight-bold text-justify text-left'>".$row1."</td>
			 <td class='font-weight-bold text-justify text-left'>".$data->customer_code.' - '.ucfirst($data->customer_name)."</td>
			 <td class='font-weight-bold text-justify text-left'>".$data->material_code."</td>
			 <td class='font-weight-bold text-justify text-left'>".$data->material_name."</td>
			 <td class='font-weight-bold text-justify text-left'>".$data->unit_notation."</td>
			 <td class='font-weight-bold text-justify text-left'>".number_format($data->unite_price,2)."</td>
			 <td class='font-weight-bold text-justify text-left'>".$data->quantity."</td>
			 <td class='font-weight-bold text-justify text-left'>".$delivery[$key]->qty."</td>
			 <td class='font-weight-bold text-justify text-left'>".($pending_qty < 0 ? '0' : $pending_qty)."</td>
			 </tr>";
           }
		}
		$html .="</tbody>
		</table>";
     $return['html'] = $html;
     echo json_encode($return);die;
  	 
  } 
			
	 
	public function get_pending_order_reportxls(Request $request)
	 {
          return Excel::download(new PendingOrderReportExport($request->fromdate1,$request->todate1,$request->customer1,$request->warehouse1), 'pending_order_report.xlsx'); 
	  }
 }

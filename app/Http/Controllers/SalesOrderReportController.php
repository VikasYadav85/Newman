<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CustomerModel;
use App\Models\WarehouseModel;
use App\Models\CustomerTypeModel;
use App\Models\RouteModel;
use App\Exports\SalesOrderReportExport;
 

class SalesOrderReportController extends Controller
  {
    public function list()
	 {	 
		$role=login_role_info();
		 
		$distribution_type =CustomerTypeModel::Where('id','!=', '1')->where('status', '=', 'active')->get();
		if($role->is_route_access==1)
		 { 
		  $warehouseIds = explode(',', $role->warehouse_id);
		  $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
		 }
		else
		 {
		  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();
		 }  
		 
		return view('Report.sales_order_report_list',compact('distribution_type','warehouse'));  
	}

	//Getting customer
	public function get_customer($order_type)
	{

       $customer =CustomerModel::whereIn('customer_type',explode(",",$order_type))->where('status', '=', 'active')->orderBy('id','DESC')->get();
	     
	     ?>
	      <option value=""></option>
	      <option value="<?php echo $customer->pluck('id')->implode(',') ?>">Select All</option>
		<?php  
	    foreach($customer as $customer_name)
		 {
		   ?>
			 <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		  <?php		
		 }
	    
	}
  
	public function get_report($order_type,$customer,$warehouse,$report_type,$fromdate,$todate)
	{ 
		 
		if($report_type == 1)
		{

			if($order_type == 3){

				$query = DB::table('tbl_company_order_header as header')
					->select(
						'header.id',
						'header.total_order_value',
						'header.status',
						'header.company_order_number',
						'header.created_at',
						'header.is_deliver',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_customer_type.customer_type_name',
						'tbl_customer_type.customer_type_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_customer_type', 'header.distribution_type_id', '=', 'tbl_customer_type.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query->whereIn('header.customer_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query->whereIn('header.warehouse_id', explode(",", $warehouse));
					}
					$get_data1 =$query->get();   
				 
			}
			else if($order_type == 1)
			{
				  $query = DB::table('tbl_purchase_order_header as header')
						->select(
							'header.id',
							'header.status',
							'header.total_invoice_value',
							'header.purchase_order_number',
							'header.created_at',
							'tbl_customer.customer_name',
							'tbl_customer.customer_code',
							'tbl_currency_type.currency_notation'
						)
						->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
						->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
						if ($fromdate) {
							$query->whereDate('header.created_at', '>=', $fromdate);
						}
						if ($todate) {
							$query->whereDate('header.created_at', '<=', $todate);
						}
						if ($customer) {
							$query->whereIn('header.distributor_id', explode(",", $customer));
						}
						if ($warehouse) {
							$query->whereIn('header.warehouse_id', explode(",", $warehouse));
						}
						 
						$get_data1 =$query->get();
				 
			}
			else
			{
 
				$query1 = DB::table('tbl_company_order_header as header')
					->select(
						'header.id',
						'header.total_order_value as total',
						'header.company_order_number as order_number',
						'header.created_at',
						'header.status',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.customer_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query1->whereIn('header.warehouse_id', explode(",", $warehouse));
					}
								
			   $query2 = DB::table('tbl_purchase_order_header as header')
					->select(
						'header.id',
						'header.total_invoice_value as total',
						'header.purchase_order_number as order_number',
						'header.created_at',
						'header.status',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id');
					if ($fromdate) {
						$query2->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query2->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query2->whereIn('header.distributor_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query2->whereIn('header.warehouse_id', explode(",", $warehouse));
					}

			    $get_data1 = $query1->union($query2)->get();
  
			}
   
			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style=' color: white; background-color: #00000f;'>
			<th style='width:13%;' class='text-justify tfont-weight-bold  text-left'>Order No.</th>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-left'>Order Date</th>
			<th style='width:30%;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-left'>Order Status</th></tr>";
			$i=5;

			$count=count($get_data1);	    
			if($count<1) 
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
			 
			foreach($get_data1 as $key=>$details)
			 {

					$flag=0; 
					$tablename = substr($details->order_number,0,1);
					$flag  = $tablename=='S'  ? '1' : '2';
                  
					$model  = $details->id > 0  ? "modal" : "";
					$data_target  = $details->id > 0  ? "#myModal_sales" : "";
					$class= $details->id > 0  ? "report_modal" : "";
 
					$html .= "<tr class='font-weight-bold  text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$details->id.','.$flag.">
					<td class='font-weight-bold  text-left'>".$details->order_number."</td>
					<td class='font-weight-bold  text-left'>".date("d M Y g:i A",strtotime($details->created_at))."</td>
					<td class='font-weight-bold  text-left'>".$details->customer_code .' - '. ucfirst($details->customer_name)."</td>
					<td class='font-weight-bold  text-right '>".number_format($details->total,2)."</td>
					<td class='font-weight-bold  text-left'>".($details->status == 0 ? 'Pending' : ($details->status == 1 ? 'Delivered' : ($details->status == 2 ? 'Invoice' : ($details->status == 3 ? 'Completed' : ($details->status == 5 ? 'Partially GRN' : ($details->status == 6 ? 'GRN Completed' : ($details->status == 7 ? 'Partially Invoice' : '') ) )) ) ))."</td>
					</tr>";

			 }
		  
			}
			$html .="</tr></tfoot></tbody></table>";
			$return['html'] = $html;
			echo json_encode($return);die;  
   		}
		elseif($report_type == 2)
		{

				$material_c = array();
				$material_d = array();
				$unit = array();
				$unit_price = array();
				$quantity = array();
				$total = array();
				$final_total = 0;
 
			
		if($order_type == 3){

			$query = DB::table('tbl_company_order_header as header')
				->select(
					'detail.id', 
					'header.status', 
					'header.company_order_number', 
					'material.material_code', 
					'material.material_name',
					'uom.unit_notation', 
					'detail.unite_price', 
					'detail.material_id', 
					'detail.quantity', 
					'detail.uom_id', 
					'detail.total', 
					'header.created_at', 
					'header.total_order_value',
					'header.is_deliver', 
					'tbl_customer.customer_name', 
					'tbl_customer.customer_code',
					'tbl_customer_type.customer_type_name', 
					'tbl_customer_type.customer_type_code',
					'tbl_currency_type.currency_notation'
				)
				->leftJoin('tbl_company_order_detail as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_customer_type', 'header.distribution_type_id', '=', 'tbl_customer_type.id')
				->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom_id', '=', 'uom.id');
				if ($fromdate) {
					$query->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query->whereIn('header.customer_id', explode(",", $customer));
				}
				  
			 $get_data1 =$query->get();
			 
		}
		else if($order_type == 1)
		{
			 
				$get_data1 = DB::table('tbl_purchase_order_header as header')
					->select(
						'detail.id',
						'header.purchase_order_number',
						'header.status',
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						'detail.unite_price',
						'detail.material_id',
						'detail.quantity',
						'detail.uom',
						'detail.total',
						'header.created_at',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_purchase_order_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id');
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query->whereIn('header.distributor_id', explode(",", $customer));
					}
					if ($warehouse) {
						$query->whereIn('header.warehouse_id', explode(",", $warehouse));
					} 
				 $get_data1 =$query->get();
 
		}
		else
		{

			$query1 = DB::table('tbl_company_order_header as header')
				->select([
					'detail.id', 
					'header.status', 
					'header.company_order_number as order_number', 
					'material.material_code', 
					'material.material_name',
					'uom.unit_notation', 
					'detail.unite_price', 
					'detail.material_id', 
					'detail.quantity',
					'detail.uom_id', 
					'detail.total', 
					'header.created_at', 
					'tbl_customer.customer_name', 
					'tbl_customer.customer_code',
					'tbl_currency_type.currency_notation'
				])
				->leftJoin('tbl_company_order_detail as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom_id', '=', 'uom.id');
				if ($fromdate) {
					$query1->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query1->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query1->whereIn('header.customer_id', explode(",", $customer));
				}

		    $query2 = DB::table('tbl_purchase_order_header as header')
				->select([
					'detail.id', 
					'header.status', 
					'header.purchase_order_number as order_number', 
					'material.material_code', 
					'material.material_name',
					'uom.unit_notation', 
					'detail.unite_price', 
					'detail.material_id', 
					'detail.quantity',
					'detail.uom as uom_id',
					'detail.total', 
					'header.created_at', 
					'tbl_customer.customer_name', 
					'tbl_customer.customer_code',
					'tbl_currency_type.currency_notation'
				])
				->leftJoin('tbl_purchase_order_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id');
				if ($fromdate) {
					$query2->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query2->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query2->whereIn('header.distributor_id', explode(",", $customer));
				}
				if ($warehouse) {
					$query2->whereIn('header.warehouse_id', explode(",", $warehouse));
				} 
			 
			$get_data1 = $query1->union($query2)->get();
 
		}
		 
			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
				<thead class='bg-secondary text-white'> 	
				<tr style=' color: white; background-color: #00000f;'>
				<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Order No.</th>
				<th style='min-width:180px;' class='text-justify tfont-weight-bold  text-left'>Order Date</th>
				<th style='min-width:300px;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th> 

				<th style='min-width:140px;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
				<th style='min-width:250px;' class='text-justify tfont-weight-bold  text-left'>Material Description</th>
				<th style='min-width:100px;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
				<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
				<th style='min-width:130px;' class='text-justify tfont-weight-bold  text-right'>Order Qty</th>


				<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Total Value</th>
				<th style='min-width:130px;' class='text-justify tfont-weight-bold  text-right'>Delivered Qty</th>
				
				<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Delivered Value</th>

				<th style='min-width:130px;' class='text-justify tfont-weight-bold  text-right'>Pending Qty</th>
				<th style='min-width:160px;' class='text-justify tfont-weight-bold  text-left'>Order Status</th></tr>";
 
			$i=10;

			$count=count($get_data1);	
			if($count<1)
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
				 
			foreach($get_data1 as $key=>$details)
			 {
				
					$html .= "<tr>

					<td class='font-weight-bold  text-left'>".$details->order_number."</td>
					<td class='font-weight-bold  text-left'>".date("d M Y g:i A",strtotime($details->created_at))."</td>
					<td class='font-weight-bold  text-left'>".$details->customer_code .' - '. $details->customer_name."</td>
					<td class='font-weight-bold  text-left'>".$details->material_code."</td>
					<td class='font-weight-bold  text-left'>".$details->material_name."</td>
					<td class='font-weight-bold  text-left'>".$details->unit_notation."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->unite_price,2)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->quantity)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->total,2)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->quantity)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->total,2)."</td>
					<td class='font-weight-bold  text-right'>0</td>
					<td class='font-weight-bold  text-left'>".($details->status == 0 ? 'Pending' : ($details->status == 1 ? 'Delivered' : ($details->status == 2 ? 'Invoice' : ($details->status == 3 ? 'Completed' : ($details->status == 5 ? 'Partially GRN' : ($details->status == 6 ? 'GRN Completed' : ($details->status == 7 ? 'Partially Invoice' : '') ) )) ) ))."</td>
                   </tr>";
				   $final_total = +$details->total;
			 }
			
			}
			$html .="<tr>
			 <th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='10'>Total</th>
			 <th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
             </tr></tfoot></tbody></table>";

			$return['html'] = $html;  
			echo json_encode($return);die;    
 
		}


	}
 
	public function modal_popup($fromdate,$todate,$tabl_id)
   	{
		 
		   	$tab_id = explode(",", $tabl_id);
			  
			$final_total = 0;
 
            if($tab_id[1] == '1')
			{
			
				$get_data1 = DB::table('tbl_company_order_header as header')
					->select(
						'detail.id', 
						'header.status', 
						'header.company_order_number as order_number', 
						'material.material_code', 
						'material.material_name',
						'uom.unit_notation', 
						'detail.unite_price', 
						'detail.material_id', 
						'detail.quantity',
						'detail.uom_id', 
						'detail.total', 
						'header.created_at', 
						'header.total_order_value',
						'header.is_deliver', 
						'tbl_customer.customer_name', 
						'tbl_customer.customer_code',
						'tbl_customer_type.customer_type_name', 
						'tbl_customer_type.customer_type_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_company_order_detail as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_customer_type', 'header.distribution_type_id', '=', 'tbl_customer_type.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom_id', '=', 'uom.id')
					->whereDate('header.created_at', '>=', $fromdate)
					->whereDate('header.created_at', '<=', $todate)
					->where('header.id', '=', $tab_id[0])
					->get();
                  
			}
			else
			{
			
				$get_data1 = DB::table('tbl_purchase_order_header as header')
					->select(
						'detail.id',
						'header.purchase_order_number as order_number',
						'header.status',
						'material.material_code',
						'material.material_name',
						'uom.unit_notation', 
						'detail.unite_price', 
						'detail.material_id',
						'detail.quantity',
						'detail.uom', 
						'detail.total',
						'header.created_at',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_currency_type.currency_notation'
					)
					->leftJoin('tbl_purchase_order_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
					->whereDate('header.created_at', '>=', $fromdate)
					->whereDate('header.created_at', '<=', $todate)
					->where('header.id', '=', $tab_id[0])
					->get();
 
			}
 
			
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; '>
				<table class='table table-bordered' id='myTable' style='width:100%;'>
					<thead>
					<tr>
						<th style='min-width:180px; class='text-center'> Order No. </th>
						<th style='min-width:190px; class='text-center'> Order Date </th>
						<th style='min-width:300px; class='text-center'>Customer Name</th>
						<th style='min-width:140px; class='text-center'>Material Code</th>
						<th style='min-width:250px; class='text-center'>Material Description</th>
						
						<th style='min-width:110px; class='text-center'>Unit</th>
						<th style='min-width:160px; class='text-center'>Unit Price</th>
						<th style='min-width:110px; class='text-center'> Order Qty </th>

						<th style='min-width:160px; class='text-center'>Total Value</th>
						<th style='min-width:140px; class='text-center'> Delivered Qty</th>
						<th style='min-width:160px; class='text-center'> Delivered Value </th>
						<th style='min-width:140px; class='text-center'> Pending Qty</th>

						<th style='min-width:170px; class='text-center'>Order Status</th>
					</tr>
				</thead>
	  
				<tbody>";
				
				$i=10;

			$count=count($get_data1);	
			if($count<1)
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
				 
			foreach($get_data1 as $key=>$details)
			{
				
					$html .= "<tr>

					<td class='font-weight-bold  text-left'>".$details->order_number."</td>
					<td class='font-weight-bold  text-left'>".date("d M Y g:i A",strtotime($details->created_at))."</td>
					<td class='font-weight-bold  text-left'>".$details->customer_code .' - '. $details->customer_name."</td>
					<td class='font-weight-bold  text-left'>".$details->material_code."</td>
					<td class='font-weight-bold  text-left'>".$details->material_name."</td>
					<td class='font-weight-bold  text-left'>".$details->unit_notation."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->unite_price,2)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->quantity)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->total,2)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->quantity)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->total,2)."</td>
					<td class='font-weight-bold  text-right'>0</td>
					<td class='font-weight-bold  text-left'>".($details->status == 0 ? 'Pending' : ($details->status == 1 ? 'Delivered' : ($details->status == 2 ? 'Invoice' : ($details->status == 3 ? 'Completed' : ($details->status == 5 ? 'Partially GRN' : ($details->status == 6 ? 'GRN Completed' : ($details->status == 7 ? 'Partially Invoice' : '') ) )) ) ))."</td>

					</tr>";

					$final_total += $details->total;
			}
			
			}
			$html .="<tr>
			 <th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='10'>Total</th>
			 <th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
             </tr> </tfoot> </tbody> </table>";
			$return['html'] = $html;
			echo json_encode($return);die;  
    
    }
 
	public function export(Request $request){ 
 
        return Excel::download(new SalesOrderReportExport($request->fromdate1,$request->todate1,$request->order_type1,$request->customer1,$request->warehouse1,$request->report_type1), 'sales_order_report.xlsx');

		
	}
	 
}

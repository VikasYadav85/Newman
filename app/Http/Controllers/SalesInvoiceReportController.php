<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CustomerModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\CustomerTypeModel;
use App\Exports\SalesInvoiceReportExport;


/* use App\Exports\SalesReportExport; */

class SalesInvoiceReportController extends Controller 
  {
    public function list(Request $request) 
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

		return view('Report.sales_invoice_report_list',compact('distribution_type','warehouse'));  
	 } 
 
	public function get_customer($customer_type)
	 {
           
        $customer =CustomerModel::whereIn('customer_type',explode(",",$customer_type))->where('status', '=', 'active')->orderBy('id','DESC')->get();
          
         ?>
	     <option value=""> </option>
	     <option  value="<?php echo $customer->pluck('id')->implode(',') ?>" >Select All</option>
		<?php
	   foreach($customer as $customer_name)
		{
		   ?>
			 <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		  <?php		
		}
	     
	 }   
      
	public function get_report($customer_type,$customer,$warehouse,$report_type,$fromdate,$todate)
	 { 
            
		if($report_type == 1)
		{
			 
            if($customer_type ==3){ 

				$query = DB::table('tbl_company_invoice_header as header')
					->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
					->leftJoin('tbl_warehouse', 'header.warehouse', '=', 'tbl_warehouse.id')
					->select(
						'header.id',
						'header.company_invoice_number',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_warehouse.warehouse_code',
						'tbl_warehouse.warehouse_name'
					);
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query->whereIn('header.customer', explode(",", $customer));
					}
				 $get_data1 =$query->get();
			 
   		}
		elseif($customer_type ==1)
		{ 
			$query = DB::table('tbl_invoice_verification_header as header')
				->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_warehouse', 'header.warehouse_id', '=', 'tbl_warehouse.id')
				->select('header.id', 'header.invoice_code', 'header.created_at', 'header.total_invoice_value',
						'tbl_customer.customer_name', 'tbl_customer.customer_code',
						'tbl_warehouse.warehouse_code', 'tbl_warehouse.warehouse_name');
				  
				if ($fromdate) {
					$query->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query->whereIn('header.distributor_id', explode(",", $customer));
				}
			   $get_data1 =$query->get();
			  
   		}
		
		else{

			$query = DB::table('tbl_company_invoice_header as header')
				->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
				->leftJoin('tbl_warehouse', 'header.warehouse', '=', 'tbl_warehouse.id')
				->select(
					'header.id',
					DB::raw('header.company_invoice_number as invoice_number'),
					'header.created_at',
					'header.total_invoice_value',
					'tbl_customer.customer_name',
					'tbl_customer.customer_code',
					'tbl_warehouse.warehouse_code',
					'tbl_warehouse.warehouse_name'
				);
				if ($fromdate) {
					$query->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query->whereIn('header.customer', explode(",", $customer));
				}

				$query1 = DB::table('tbl_invoice_verification_header as header')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_warehouse', 'header.warehouse_id', '=', 'tbl_warehouse.id')
					->select(
						'header.id',
						DB::raw('header.invoice_code as invoice_number'),
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code',
						'tbl_warehouse.warehouse_code',
						'tbl_warehouse.warehouse_name'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.distributor_id', explode(",", $customer));
					}
					 
				$get_data1 = $query->union($query1)->get();
			 
		}
		$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style=' color: white; background-color: #00000f;'>
			<th style='width:11%;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
			<th style='width:24%;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
			<th style='width:28%;' class='text-justify tfont-weight-bold  text-left'>Warehouse Name</th>
			<th style='width:13%;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Payment Status</th></tr>";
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
			$total_base_sales  = array();
				  		
			foreach($get_data1 as $key=> $details)
			{
				$payment_status1='';
			   $count= DB::table('tbl_company_outstanding')->select('tbl_company_outstanding.id')->where('tbl_company_outstanding.invoice_id','=',$details->id)->get()->first();
				
				
				if(empty($count))
				{
					$payment_status1="Fully Paid";
				}else{
					$payment_status1="Pending";
				}
				$flag=0;
			    $tablename = substr($details->invoice_number,0,3);
			    $flag  = $tablename=='INV'  ? '1' : '2';
				
				 $model  =  $details->id  >  0   ? "modal" : "";
				 $data_target  = $details->id  > 0  ? "#myModal_sales" : "";
				 $class= $details->id  > 0  ? "invoice_value_report_modal" : "";
				 
				$html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-warehous-id=".$details->id.','.$flag.">
				    <td class='font-weight-bold  text-left'>".$details->invoice_number."</td>
					<td class='font-weight-bold  text-left'>".date("d M Y g:i A",strtotime($details->created_at))."</td>
					<td class='font-weight-bold  text-left'>".$details->customer_code .' - '. ucfirst($details->customer_name)."</td>
					<td class='font-weight-bold  text-left'>".$details->warehouse_code .' - '. ucfirst($details->warehouse_name)."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($details->total_invoice_value,2)."</td>
					<td class='font-weight-bold  text-left'>".$payment_status1."</td>
					 </tr>"; 
			 }
			  
			}
			$html .="</tr> 
			</tfoot> 
			</tbody> 
				</table>";
			$return['html'] = $html;
			echo json_encode($return);die;
		}
		elseif($report_type == 2)
		{
 
			$final_total = 0;
			
            if($customer_type ==3){
				$query1 = DB::table('tbl_company_invoice_header as header')
				->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
				->select(
					'detail.id',
					'header.company_invoice_number',
					'material.material_code',
					'material.material_name',
					'uom.unit_notation',
					'detail.unite_price',
					'detail.quantity',
					'detail.total',
					'header.created_at',
					'header.total_invoice_value',
					'tbl_customer.customer_name',
					'tbl_customer.customer_code'
				);
				if ($fromdate) {
					$query1->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query1->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query1->whereIn('header.customer', explode(",", $customer));
				}
			 
				$get_data1 = $query1->get();
			  
		}
		 
	     elseif($customer_type ==1){

				$customerIds = explode(',', $customer);

				$query1 = DB::table('tbl_invoice_verification_header as header')
					->leftJoin('tbl_invoice_verification_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
					->select(
						'detail.id',
						'header.invoice_code',
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						'detail.unit_price',
						'detail.quantity',
						'detail.total',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.distributor_id', explode(",", $customer));
					}
 
					$get_data1 = $query1->get();
 
		}
		else{

			$query1 = DB::table('tbl_company_invoice_header as header')
				->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
				->select(
					'detail.id',
					DB::raw('header.company_invoice_number as invoice_number'),
					'material.material_code',
					'material.material_name',
					'uom.unit_notation',
					DB::raw('detail.unite_price as unit'),
					DB::raw('detail.quantity as qty'),
					'detail.total',
					'header.created_at',
					'header.total_invoice_value',
					'tbl_customer.customer_name',
					'tbl_customer.customer_code'
				);
				if ($fromdate) {
					$query1->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query1->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query1->whereIn('header.customer', explode(",", $customer));
				}
 
				$query2 = DB::table('tbl_invoice_verification_header as header')
					->leftJoin('tbl_invoice_verification_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
					->select(
						'detail.id',
						DB::raw('header.invoice_code as invoice_number'),
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						DB::raw('detail.unit_price as unit'),
						DB::raw('detail.quantity as qty'),
						'detail.total',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($customer) {
						$query1->whereIn('header.distributor_id', explode(",", $customer));
					}
					 
				 
				$get_data1 = $query1->union($query2)->get();
  
		}
		
		$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='height: 56px;color: white; background-color: #00000f;'>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
			<th style='min-width:190px;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='min-width:250px;' class='text-justify tfont-weight-bold  text-left'>Material Description</th>
			<th style='min-width:110px;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
			<th style='min-width:120px;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
            <th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Total Value</th>";
			 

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
			 	 
			foreach($get_data1 as $details)
			{
				
					$html .= "<tr>

					<td class='font-weight-bold  text-left'>".$details->invoice_number."</td>
					<td class='font-weight-bold  text-left'>".date("d M Y g:i A",strtotime($details->created_at))."</td>
					<td class='font-weight-bold  text-left'>".$details->material_code."</td>
					<td class='font-weight-bold  text-left'>".$details->material_name."</td>
					<td class='font-weight-bold  text-left'>".$details->unit_notation."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->unit,2)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->qty)."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->total,2)."</td>
					 
					</tr>";
					$final_total += $details->total;
			} 
		  
			
			$html .="<tr>
            <th class='text-right' colspan='7'>Total</th>
			<th class='text-right'>".number_format($final_total,2)."</th>
             </tr> 
			 </tfoot> 
			</tbody>
			</table>";
			}
			$return['html'] = $html;
			echo json_encode($return);die;  

		}
		 
	}
	
	public function get_invoice_value_report_pop($fromdate,$todate,$customer,$customer_type)
      {
		  $cust=explode(",",$customer); 
		      
		  $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
                        <table class='table table-bordered' id='myTable' style='width:100%;'>
                  <thead>
					<tr>
						<th style='min-width:150px; class='text-center'>Invoice No.</th>
						<th style='min-width:190px; class='text-center'>Invoice Date</th>
						<th style='min-width:150px; class='text-center'>Material Code</th>
						<th style='min-width:250px; class='text-center'>Material Discription</th>
						<th style='min-width:110px; class='text-center'>Unit</th>
						<th style='min-width:150px; class='text-center'>Unit Price</th>
						<th style='min-width:120px; class='text-center'>Quantity</th>
						<th style='min-width:150px; class='text-center'>Total Value</th>
					</tr>
				</thead>
	  
				<tbody>";

		  if($cust[1]==1)
		   {
				$query1 = DB::table('tbl_company_invoice_header as header')
					->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
					->select(
						'detail.id',
						'header.company_invoice_number',
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						'detail.unite_price',
						'detail.quantity',
						'detail.total',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($cust[0]) {
						$query1->where('header.id', '=', $cust[0]);
					}
				$get_data1 =$query1->get();
  
			  }
		  else   
			 {
				$query1 = DB::table('tbl_invoice_verification_header as header')
					->leftJoin('tbl_invoice_verification_details as detail', 'header.id', '=', 'detail.header_id')
					->leftJoin('tbl_customer', 'header.distributor_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
					->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
					->select(
						'detail.id',
						'header.invoice_code',
						'material.material_code',
						'material.material_name',
						'uom.unit_notation',
						'detail.unit_price',
						'detail.quantity',
						'detail.total',
						'header.created_at',
						'header.total_invoice_value',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code'
					);
					if ($fromdate) {
						$query1->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('header.created_at', '<=', $todate);
					}
					if ($cust[0]) {
						$query1->where('header.id', '=', $cust[0]);
					}
					$get_data1 =$query1->get();
			  
			  }

			  $alltotal=0;
             foreach($get_data1 as $data){
				 $invoice_date=str_split($data->created_at,10);
				 
				$html .= "<tr>
				    <td class='font-weight-bold text-justify text-left'>".ucfirst($data->company_invoice_number)."</td>
					
				    <td class='font-weight-bold text-justify text-left'>".date("d M Y g:i A", strtotime($data->created_at.' '.$invoice_date[1]))."</td>
					
					 <td class='font-weight-bold text-justify text-left'>".ucfirst($data->material_code)."</td>
					 <td class='font-weight-bold text-justify text-left'>".ucfirst($data->material_name)."</td>
					 
					<td class='font-weight-bold text-justify text-left'>".ucfirst($data->unit_notation)."</td>
						
					<td class='font-weight-bold text-justify text-right'>".number_format($data->unite_price,2)."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($data->quantity)."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($data->total,2)."</td>
					
					</tr>";
					
					 $alltotal   += $data->total;
					 
				 }
				 $html .="<tr><th colspan='7' class='text-right'>Total</th>
				          <th class='text-right'>".number_format($alltotal,2)."</th></tr>";							
				$html .= "</tbody>
	                </table>";
					 
				$return['html'] = $html;
				echo json_encode($return);die;
			  
    }
	 
	public function export(Request $request){
 
        return Excel::download(new SalesInvoiceReportExport($request->fromdate1,$request->todate1,$request->customer_type1,$request->customer1,$request->warehouse1,$request->report_type1), 'sales_invoice_report.xlsx');
 
	}
	
	
	 
}
 
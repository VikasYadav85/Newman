<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupplierModel;
use App\Models\PurchaseOutstandingModel; 
use App\Models\SupplierTypeModel; 
use App\Models\LoginDetailsModels;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;


class PurchaseOutstandingController extends Controller
{
    //

    public function list(Request $request)
	{
	 
		$suppliers = SupplierModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

        $current_date=date("Y-m-d");	
		$where="";	

		if(count($request->all()) < 1)
		  {
			$where .= " AND DATE_FORMAT(outstanding.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		  }
  
		if($request->fromdate!='')
		  {
			$where .= " AND DATE_FORMAT(outstanding.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		  }
	 
		if($request->order_type!='')
		  {
			$where .= "AND outstanding.order_type = '".$request->order_type."'";
		  }
		   
          $result = DB::select("SELECT outstanding.invoice_number,outstanding.id,outstanding.order_type,outstanding.supplier_id,
                   outstanding.amount_paid,outstanding.amount_outstanding,outstanding.invoice_id,outstanding.invoice_amount,supplier.supplier_name,outstanding.due_date,warehouse.warehouse_code,warehouse.warehouse_name,customer.customer_code,customer.customer_name,outstanding.created_at 
                   FROM tbl_purchase_outstanding as outstanding	
		           LEFT JOIN tbl_supplier as supplier on outstanding.supplier_id = supplier.id
       	           LEFT JOIN tbl_customer as customer on outstanding.distributor_id = customer.id 
                   LEFT JOIN tbl_warehouse as warehouse on customer.id = warehouse.distributor			
		           WHERE outstanding.id IS NOT NULL ".$where." group by outstanding.invoice_id ORDER BY id DESC");

		  $grn=DB::table('tbl_good_receipt_note_header as grn')->select('grn.grn_code','grn.id')->get();


        return view('Purchase_Transaction.vendor_outstanding_list',compact('suppliers','result','grn','supliertype'));
    }
	
	
	 public function vendor_outstanding_list_ajax(Request $request)
	  {
		ini_set('memory_limit',-1);
		 if ($request->ajax())
		  {
			 
			$role=login_role_info();
			$current_date=date("Y-m-d");	
			$where="";
					
		if(count($request->all()) < 1)
		  {
			$where .= " AND DATE_FORMAT(outstanding.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		  }	  
		if($request->fromdate!='')
		  {
			$where .= " AND DATE_FORMAT(outstanding.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		  }
			 
		if($request->order_type!='')
		  {
			$where .= "AND outstanding.order_type = '".$request->order_type."'";
		  }
       if($role->is_route_access==1)
		  {
			$where .= "AND outstanding.distributor_id in(".$role->distributor_id.")";
		  }
		   
		 $get_data = DB::select("SELECT outstanding.invoice_number,outstanding.id,outstanding.order_type,outstanding.supplier_id,
                     outstanding.amount_paid,outstanding.amount_outstanding,outstanding.invoice_id,outstanding.invoice_amount,supplier.supplier_name,grn.grn_code,outstanding.due_date,warehouse.warehouse_code,warehouse.warehouse_name,customer.customer_code,
                     customer.customer_name,outstanding.created_at ,currency.currency_notation
					 FROM tbl_purchase_outstanding as outstanding	
					 LEFT JOIN tbl_supplier as supplier on outstanding.supplier_id = supplier.id
					 LEFT JOIN tbl_invoice_verification_header as header on outstanding.invoice_id = header.id 
					 LEFT JOIN tbl_good_receipt_note_header as grn on outstanding.grn_id = grn.id  
					 LEFT JOIN tbl_customer as customer on outstanding.distributor_id = customer.id 
					 LEFT JOIN tbl_warehouse as warehouse on customer.id = warehouse.distributor 
					 LEFT JOIN tbl_currency_type as currency on header.currency_id=currency.id
					 WHERE outstanding.id IS NOT NULL ".$where."  group by outstanding.invoice_id ORDER BY id DESC");
		 
		  $warehouse_stock=array();
		  foreach($get_data as $key=>$get_filter)
		   {
			 $order_type='';
			  
			   if($get_filter->order_type==1)
				{
					$order_type='Manufacturer'; 
				}
				else if($get_filter->order_type==2)
				{
					$order_type='Service Provider';
				}
				else if($get_filter->order_type==3)
				{
					$order_type='Local Supplier';
				}
				else if($get_filter->order_type==4)
				{
					$order_type='Import Supplier';
				}
			    $warehouse_stock[$key]['order_type']=$order_type;
			    $warehouse_stock[$key]['date']=date('d M Y H:i A',strtotime($get_filter->created_at));
		        $warehouse_stock[$key]['invoice_number']=$get_filter->invoice_number;
		        $warehouse_stock[$key]['grn_code']=$get_filter->grn_code; 
		        $warehouse_stock[$key]['customer_name']=$get_filter->customer_name;
				$warehouse_stock[$key]['warehouse_name']    = $get_filter->warehouse_code .'-'.$get_filter->warehouse_name;
				$warehouse_stock[$key]['invoice_amount'] =   $get_filter->currency_notation .' '.  number_format($get_filter->invoice_amount,2) ;
				$warehouse_stock[$key]['amount_outstanding'] =   $get_filter->currency_notation .' '.  number_format($get_filter->amount_outstanding,2) ;
				$warehouse_stock[$key]['amount_paid'] =   $get_filter->currency_notation .' '.  number_format($get_filter->amount_paid,2) ;
		  
		 }  
		  
	   return Datatables::of($warehouse_stock)
	   ->addColumn('action', function ($warehouse_stock)
	    {
		   $edit_button = '<a href="" class="btn btn-sm btn-outline-info waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="Edit"><i class="bx bx-pencil font-size-16 align-middle"></i></a>';
				  
          return $edit_button;
	   })
	   ->rawColumns(['action'])
	   ->make(true);
      }
    }

	public function get_purchase_order_type($order_type)
	 {
		$supplier_name = SupplierModel::activeWithType($order_type)->get();
		   
		?> 
		 	<option value=""></option>  
		<?php
	
	   foreach($supplier_name as $data)
		 {
		   ?>
		   <option value="<?php echo $data->id ?>"  ><?php echo $data->supplier_code.' - '.$data->supplier_name ?></option>	
		   <?php		
		 } 
	}

	public function get_purchase_grne($supplier_id)
	 {
		 
		$grn = explode(",",$supplier_id); 
		$get_grn = DB::table('tbl_purchase_outstanding')
			->leftJoin('tbl_good_receipt_note_header','tbl_purchase_outstanding.grn_id', '=', 'tbl_good_receipt_note_header.id')
			->select('tbl_purchase_outstanding.id','tbl_good_receipt_note_header.grn_code','tbl_good_receipt_note_header.id as grn_ids')
			->whereIn('tbl_purchase_outstanding.supplier_id' , $grn)
			->get();
		 
		//storing id in data-value attribute 
		if(count($get_grn)>0)
		 {
			foreach($get_grn as $ware)
			 {
				$all_warehouse[] = $ware->grn_ids;
			 }
			$warehouseId=implode(",",$all_warehouse);
		 }
		else
		 {
	      	$warehouseId = 0;
		 }
		//end 
		?>
		 
		<?php if(count($get_grn) > 1){ ?>
			<option  value="0" data-value="<?php echo $warehouseId ?>">Select All</option>
		<?php }   
	   foreach($get_grn as $data)
		 {
		   ?>
		   <option value="<?php echo $data->grn_ids ?>"  ><?php echo $data->grn_code ?></option>	
		   <?php		
		 }
	 }
   }

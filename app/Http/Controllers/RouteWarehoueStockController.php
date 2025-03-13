<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\RouteModel;
use App\Models\TypeModel;
use App\Models\MaterialMasterModel;
use App\Models\RouteWarehouseModel;
use App\Models\MaterialCategoryModel;
use App\Models\LoginDetailsModels;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use PDF;

class RouteWarehoueStockController extends Controller
 {
   public function index()  
    {  
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{	
	     $get_data=RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		 
		}
		else{
			 $get_data=RouteModel::where('status','=','active')->orderbyDesc('id')->get();
			}
        
		return view('Stock_Management.route_warehouse_stock_list',compact('get_data'));

    }
	   
	  public function get_route_warehouse_stock_pdf_list($route)
	   {
		   
		   $company=DB::table('tbl_route')
			 ->leftJoin('tbl_company as company', 'tbl_route.company_id', '=', 'company.id')
		     ->select('company.company_name','company.address as c_address','company.email_id','company.company_logo','company.company_tin_no','company.contact_no as c_contact_no','tbl_route.route_code','tbl_route.route_name')
			 ->where('tbl_route.id','=',$route)
             ->first();

		   $route_warehouse_stock =DB::table('tbl_route_warehouse_stock')
			 ->leftJoin('tbl_warehouse', 'tbl_route_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
			 ->leftJoin('tbl_material_master', 'tbl_route_warehouse_stock.item_id', '=', 'tbl_material_master.id')
			 ->leftJoin('tbl_unit_of_measurement', 'tbl_route_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
			 ->select(DB::raw('sum(tbl_route_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_route_warehouse_stock.bad_qty) as bad_qty'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_name')
			 ->where('tbl_route_warehouse_stock.route_id', $route)
			 ->groupBy('tbl_route_warehouse_stock.warehouse_id','tbl_route_warehouse_stock.item_id','tbl_route_warehouse_stock.uom_id')
			 ->get();	  
            
			 $html="";
			 $html.="<div class='row'> 
			            <div class='col-md-12 mb-2'>
				          <center> <h2 style='margin-top: -15px;'>Route Warehouse Stock </h2> 
                         </div>
			         </div>";
				
			   $html .= "<div class='form-group row'>
					 <label for='staticEmail' class='col-sm-2 col-form-label' style='font-size: 20px;'>Route :</label>
					 <div class='col-sm-10'>
						 <input type='text' readonly class='form-control' id='staticEmail' value='" . $company->route_code . " - " . $company->route_name . "'>
					 </div>
				   </div>";

				  $html .= "<table class='table table-bordered'>
				  <thead>
					  <tr>
						  <th style='width:25%; text-align: center;'>Parent Warehouse</th>
						  <th style='width:35%; text-align: center;'>Material</th>
						  <th style='width:8%; text-align: center;'>UOM</th>
						  <th style='width:20%; text-align: center;'>Available Qty</th> 
						  <th style='width:20%; text-align: center;'>Bad Qty</th> 
					  </tr>   
				  </thead>  
				  <tbody id='dynmic_row'>";
	  
	            foreach ($route_warehouse_stock as $key => $stock) {
		          $html .= "<tr id='row_{$key}'>
					  <td style='text-align: left;'>{$stock->warehouse_code} - {$stock->warehouse_name}</td>
					  <td style='text-align: left;'>
						  <label class='font-weight-bold ml-2' readonly>{$stock->material_code} - {$stock->material_name}</label>
					  </td>
					  <td style='text-align: left;'>
						  <label class='font-weight-bold ml-2' readonly>PCS</label>
					  </td> 
					  <td style='text-align: right;'>
						  <label class='font-weight-bold ml-2' readonly>" . number_format($stock->total_qty) . "</label>
					  </td>
					  <td style='text-align: right;'>
						  <label class='font-weight-bold ml-2' readonly>" . number_format($stock->bad_qty) . "</label>
					  </td>     
					</tr>";
	              }
	  
				$html .= "</tbody>
				</table>";
	   
		      $table = $html;
			  return response($table);
	   }  

	   public function get_route_warehouse_stock_pdf($route)
	    {
		 
		   $company=DB::table('tbl_route')
			 ->leftJoin('tbl_company as company', 'tbl_route.company_id', '=', 'company.id')
		     ->select('company.company_name','company.address as c_address','company.email_id','company.company_logo','company.company_tin_no','company.contact_no as c_contact_no','tbl_route.route_code','tbl_route.route_name')
			 ->where('tbl_route.id','=',$route)
             ->first();

		   $route_warehouse_stock =DB::table('tbl_route_warehouse_stock')
			 ->leftJoin('tbl_warehouse', 'tbl_route_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
			 ->leftJoin('tbl_material_master', 'tbl_route_warehouse_stock.item_id', '=', 'tbl_material_master.id')
			 ->leftJoin('tbl_unit_of_measurement', 'tbl_route_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
			 ->select(DB::raw('sum(tbl_route_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_route_warehouse_stock.bad_qty) as bad_qty'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_name')
			 ->where('tbl_route_warehouse_stock.route_id', $route)
			 ->groupBy('tbl_route_warehouse_stock.warehouse_id','tbl_route_warehouse_stock.item_id','tbl_route_warehouse_stock.uom_id')
			 ->get();	  
              
		    $pdf=PDF::loadView('export.pdf.warehouse_stock_pdf',compact('route_warehouse_stock','company'));
		   
		    return $pdf->download('route_warehouse_stock_pdf.pdf'); 
	    }  

 }

<?php
namespace App\Http\Controllers;
use App\Models\MaterialMasterModel;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PDF; 
use App\Exports\MovingAverageReportExportData;

class MovingAverageReportController extends Controller
 {
	    
   public function list(Request $request)
    {
		$material=MaterialMasterModel::where('status','=','active')->where('material_types_id','=','3')->get();
		 
	    return view('Report.moving_average_report_list',compact('material')); 
    }
	 
   public function get_moving_average_report_data(Request $request)
	{
		   $moving=DB::table('tbl_moving_average_price')
		      ->select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_moving_average_price.qty','tbl_moving_average_price.operation','tbl_moving_average_price.standard_price','tbl_moving_average_price.current_moving_price','tbl_moving_average_price.current_inventory_value','tbl_moving_average_price.source','tbl_moving_average_price.last_moving_price','tbl_moving_average_price.last_inventory_value')
		      ->leftJoin('tbl_material_master','tbl_moving_average_price.item_id','=','tbl_material_master.id')
		      ->leftJoin('tbl_unit_of_measurement','tbl_moving_average_price.unite','=','tbl_unit_of_measurement.id')
		      ->whereIn('tbl_moving_average_price.item_id',explode(",",$request->material_id))
			  ->whereDate('tbl_moving_average_price.created_at','>=',$request->from_date)
			  ->whereDate('tbl_moving_average_price.created_at','<=',$request->to_date)
			  ->get();
			  
			  $html="";
              $html.="<table class='table table-bordered'>
						<thead>
						 <tr>
							<th>Material</th>
							<th>UOM</th>
							<th>Qty</th>
							<th>Source</th>
							<th>Operation</th>
							<th>Standard Price</th>
							<th>Current Moving Price</th>
							<th>Current Inventory</th>
							<th>Last Moving Price</th>
							<th>Last Inventory Value</th>
						 </tr>
						</thead><tbody>";
				 
			 if($moving->isNotEmpty())
			 {
			  foreach($moving as $moving_data)  
			   {
                   $html.="<tr>
				             <td class='text-left'>".$moving_data->material_code .'-'.$moving_data->material_name ."</td>
				             <td class='text-left'>".$moving_data->unit_notation."</td>
				             <td class='text-right'>".$moving_data->qty."</td>
				             <td class='text-left'>".$moving_data->source."</td>
				             <td class='text-left'>".$moving_data->operation."</td>
				             <td class='text-right'>".number_format($moving_data->standard_price,2)."</td>
				             <td class='text-right'>".number_format($moving_data->current_moving_price,2)."</td>
				             <td class='text-right'>".number_format($moving_data->current_inventory_value,2)."</td>
				             <td class='text-right'>".number_format($moving_data->last_moving_price,2)."</td>
				             <td class='text-right'>".number_format($moving_data->last_inventory_value,2)."</td>
				          </tr>";
			   }
			}else{
				$html.="<tr>
				<td class='text-danger' colspan='10'>No Data Found</td>
				 
			 </tr>";
			}
			   $html=['html'=>$html];
			   $table=$html;
			   return response()->json($table);

	}
    
   public function get_moving_average_report_export_data(Request $request)
	{
		return Excel::download(new MovingAverageReportExportData($request->material_id1,$request->from_date1,$request->to_date1), 'moving_average_report_data.xlsx');
		 
	}

  }

<?php
namespace App\Exports;
use App\user;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\DB;

use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\UnitOfMeasurementModel;

class PricingExportRowWise implements FromView,ShouldAutoSize
   {
  
	  protected $saleorder;

	  
	  function __construct($saleorder)
	  {
        $this->saleorder = $saleorder;
       }
	   
	public function view(): View
    {
		
            $result = DB::table('tbl_pricing_plan')
		             ->select( 'tbl_pricing_plan.*')
				     ->where('tbl_pricing_plan.id','=',$this->saleorder)
				     ->get()->all();
				 
			$get_data_details =DB::table('tbl_new_price')
					->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
					->select('tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_new_price.new_price','tbl_new_price.current_price','tbl_new_price.material_id','tbl_new_price.uom_id')
					->where('tbl_new_price.header_id','=',$this->saleorder)
                    ->get()
			        ->all();

                   

                    $material_uom=UnitOfMeasurementModel::get()->sortBy('id')->all();
           $old_price=array();
           $new_price=array();
            foreach($get_data_details as $mat){
                   
                if($mat->uom_id==1){
                    $old_price[$mat->material_id][$mat->uom_id]=$mat->current_price;
                    $new_price[$mat->material_id][$mat->uom_id]=$mat->new_price;
                }else if($mat->uom_id==2){
                    $old_price[$mat->material_id][$mat->uom_id]=$mat->current_price;
                    $new_price[$mat->material_id][$mat->uom_id]=$mat->new_price;

                }else{
                    $old_price[$mat->material_id][$mat->uom_id]=$mat->current_price;
                    $new_price[$mat->material_id][$mat->uom_id]=$mat->new_price;

                }
                
               }

               $get_data_details =DB::table('tbl_new_price')
					->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
					->select('tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_new_price.new_price','tbl_new_price.current_price','tbl_new_price.material_id','tbl_new_price.uom_id')
					->where('tbl_new_price.header_id','=',$this->saleorder)
                    ->groupby('tbl_new_price.material_id')
                    ->get()
			        ->all();
            


               return view('export.pricing_plan.pricing_plan_row_wise_export', compact('result','get_data_details','material_uom','old_price','new_price'));
               
  
  }
  }

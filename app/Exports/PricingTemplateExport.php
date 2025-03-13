<?php
namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\UnitOfMeasurementModel;
use App\Models\MaterialMasterModel; 
 use PDF;
use Illuminate\Support\Facades\DB;
class PricingTemplateExport implements FromView,ShouldAutoSize
   {
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		    $final_array=array();
			$material =DB::table('tbl_material_master')->select('tbl_material_master.id','tbl_material_master.material_name','tbl_material_master.material_code','tbl_brand_type.brand_name','tbl_material_category.category_name')
						->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
						->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
			            ->where('tbl_material_master.status','=','active')
			            ->where('tbl_material_master.material_types_id',3)
						->orderBy('tbl_material_master.id', 'DESC')->get()->all();
						
              
			 $material_uom=UnitOfMeasurementModel::get()->sortBy('id')->all();
		/* 	  dd($material_uom); */
			  /* $material_uom_price=DB::table('tbl_material_uom')
			 ->select('tbl_material_uom.*')->where('material_id', '=',$material->id)->get()->all(); */

		
		    return view('export.pricing_plan.pricing_plan_export',compact('material','material_uom'));
					
              
  }
	
 }

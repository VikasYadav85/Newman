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
 use PDF;
use Illuminate\Support\Facades\DB;
class MaterialConsumptionReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
 
	protected $material_name1;
	protected $material_type1;
	protected $from_date1;
	protected $to_date1;
	protected $production1;
	  
	public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('elitesotlab.png'));
        $drawing->setHeight(87);
        $drawing->setCoordinates('A1');

        return $drawing;
    }
	
	public function startCell(): string
    {
        return 'A6';

    }
	
 public function registerEvents(): array
    {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event-> sheet->mergeCells('A1:C5');
                   
                $event->sheet->getStyle('A6:K6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]
				 
				    
				]); 
				 
	 }
        ];
    }
	
    function __construct($material_name1,$material_type1,$from_date1,$to_date1,$production1) {
           $this->material_name1 = $material_name1;
           $this->material_type1 = $material_type1;
           $this->from_date1 = $from_date1;
           $this->to_date1 = $to_date1;
           $this->production1 = $production1;
         
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
     {

        if($this->material_type1=='2'){
            $query = DB::table('tbl_production_order_header as header')
                ->select(
                    'header.production_order',
                    'header.production_date',
                    'tbl_material_master.material_code',
                    'tbl_material_master.material_name',
                    'tbl_unit_of_measurement.unit_notation',
                    DB::raw('SUM(details.consumed_qty) as consumed_qty')
                )
                ->leftJoin('tbl_production_order_material_details as details', 'header.id', '=', 'details.header_id')
                ->leftJoin('tbl_material_master', 'details.material_description', '=', 'tbl_material_master.id')
                ->leftJoin('tbl_unit_of_measurement', 'details.uom', '=', 'tbl_unit_of_measurement.id')
                ->where('header.fg_status','=','Fg Confirmed');
            
                if ($this->from_date1) {
                    $query->whereDate('header.created_at', '>=', $this->from_date1);
                }
                if ($this->to_date1) {
                    $query->whereDate('header.created_at', '<=', $this->to_date1);
                }
                if ($this->material_name1) {
                    $materialIds = explode(",", $this->material_name1);
                    $query->whereIn('details.material_description', $materialIds);
                }
                if ($this->production1) {
                    $productionIds = explode(",", $this->production1);
                    $query->whereIn('header.id', $productionIds);
                }
                if ($this->material_type1) {
                    $material_typeIds = explode(",", $this->material_type1);
                    $query->whereIn('tbl_material_master.material_types_id', $material_typeIds);
                }
                
              $production = $query->groupBy('details.material_description')->get();
            }   
      else if($this->material_type1=='1'){
                $query = DB::table('tbl_production_order_header as header')
                ->select(
                    'header.production_order',
                    'header.production_date',
                    'tbl_material_master.material_code',
                    'tbl_material_master.material_name',
                    'tbl_unit_of_measurement.unit_notation',DB::raw('SUM(tbl_popup_material_details.qty) as consumed_qty')
                )
                ->leftJoin('tbl_fg_header', 'header.id', '=', 'tbl_fg_header.production_id')
                ->leftJoin('tbl_fg_details', 'tbl_fg_header.id', '=', 'tbl_fg_details.header_id')
                ->leftJoin('tbl_popup_material_details', 'tbl_fg_details.id', '=', 'tbl_popup_material_details.header_id')
                ->leftJoin('tbl_material_master', 'tbl_popup_material_details.material_id', '=', 'tbl_material_master.id')
                ->leftJoin('tbl_unit_of_measurement', 'tbl_popup_material_details.uom_id', '=', 'tbl_unit_of_measurement.id')
                ->where('header.fg_status','=','Fg Confirmed');
                if ($this->from_date1) {
                    $query->whereDate('header.created_at', '>=', $this->from_date1);
                }
                if ($this->to_date1) {
                    $query->whereDate('header.created_at', '<=', $this->to_date1);
                }
                if ($this->production1) {
                    $productionIds = explode(",", $this->production1);
                    $query->whereIn('header.id', $productionIds);
                }
                if ($this->material_name1) {
                    $materialIds = explode(",", $this->material_name1);
                    $query->whereIn('tbl_popup_material_details.material_id', $materialIds);
                }
                if ($this->material_type1) {
                    $material_typeIds = explode(",", $this->material_type1);
                    $query->whereIn('tbl_material_master.material_types_id', $material_typeIds);
                }
                
            $production = $query->groupBy('tbl_popup_material_details.material_id')->get();
           
      }

		 return view('export.report.material_consumption_report_export',compact('production'));	
     }
             
		
     }

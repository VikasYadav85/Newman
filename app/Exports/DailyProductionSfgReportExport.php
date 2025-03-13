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
class DailyProductionSfgReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
 
	protected $material_name1;
	protected $from_date1;
	protected $to_date1;
	  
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
	
    function __construct($material_name1,$from_date1,$to_date1) {
           $this->material_name1 = $material_name1;
           $this->from_date1 = $from_date1;
           $this->to_date1 = $to_date1;
         
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
     {

        $query=DB::table('tbl_production_order_header as header')->select('header.production_order','header.production_date','header.qty_to_produced','tbl_material_master.material_code','tbl_material_master.material_name','tbl_production_order_confirmation.produced_qty','tbl_unit_of_measurement.unit_notation')
            ->leftjoin('tbl_production_order_confirmation','header.id','=','tbl_production_order_confirmation.header_id')
            ->leftjoin('tbl_material_master','header.product','=','tbl_material_master.id')
            ->leftjoin('tbl_unit_of_measurement','header.production_unit','=','tbl_unit_of_measurement.id');

            if ($this->from_date1)
            {
                $query->whereDate('header.created_at', '>=', $this->from_date1);
            }
            
            if ($this->to_date1)
            {
                $query->whereDate('header.created_at', '<=', $this->to_date1);
            }
            if($this->material_name1)
            {
                $materialIds = explode(",", $this->material_name1);
                $query->whereIn('header.product',$materialIds);
            }

            $production=$query->get();
          
		 return view('export.report.daily_production_sfg_export',compact('production'));	
     }
             
		
     }

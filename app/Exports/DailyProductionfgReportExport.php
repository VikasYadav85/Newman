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
class DailyProductionfgReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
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

        $query=DB::table('tbl_fg_header as header')
            ->select('pro_header.production_order','pro_header.production_date','pro_header.qty_to_produced','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation',DB::raw('SUM(tbl_fg_details.confirm_qty) as confirm_qty'),'header.created_at','header.fg_code')
            ->leftjoin('tbl_fg_details','header.id','=','tbl_fg_details.header_id')
            ->leftjoin('tbl_production_order_header as pro_header','header.production_id','=','pro_header.id')
            ->leftjoin('tbl_material_master','tbl_fg_details.product_id','=','tbl_material_master.id')
            ->leftjoin('tbl_unit_of_measurement','tbl_material_master.uom_id','=','tbl_unit_of_measurement.id');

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
               $query->whereIn('tbl_fg_details.product_id',$materialIds);
            }

              $production=$query->groupBy('tbl_fg_details.product_id','header.id')->get();
          
		 return view('export.report.daily_production_fg_export',compact('production'));	
     }
             
		
     }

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
use App\Models\OutstandingModel;
use App\Models\CustomerModel;
use Carbon\Carbon;  

use Session;
class MovingAverageReportExportData implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $material_id1;
	protected $from_date1;
	protected $to_date1;
	  
	public function drawings()
    {
        $company_details = DB::table('tbl_company')
        ->select('tbl_company.company_logo')->where('tbl_company.id',Session::get('company_id'))->first();
            
        if(isset($company_details->company_logo)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath('storage/app/'.$company_details->company_logo);
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
           }else{
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath(public_path('elitesotlab.png'));
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
           }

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
                   
                $event->sheet->getStyle('A6:D6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]
				 
				    
				]); 
				 
	 }
        ];
    }
	
    function __construct($material_id1,$from_date1,$to_date1) {
           $this->material_id1  = $material_id1 ;
           $this->from_date1  = $from_date1 ;
           $this->to_date1  = $to_date1 ;
	  }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$material_id1=$this->material_id1;
		$from_date1=$this->from_date1;
		$to_date1=$this->to_date1;
		  
        $moving=DB::table('tbl_moving_average_price')
            ->select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_moving_average_price.qty','tbl_moving_average_price.operation','tbl_moving_average_price.standard_price','tbl_moving_average_price.current_moving_price','tbl_moving_average_price.current_inventory_value','tbl_moving_average_price.source','tbl_moving_average_price.last_moving_price','tbl_moving_average_price.last_inventory_value')
            ->leftJoin('tbl_material_master','tbl_moving_average_price.item_id','=','tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement','tbl_moving_average_price.unite','=','tbl_unit_of_measurement.id')
            ->whereIn('tbl_moving_average_price.item_id',explode(",",$material_id1))
            ->whereDate('tbl_moving_average_price.created_at','>=',$from_date1)
            ->whereDate('tbl_moving_average_price.created_at','<=',$to_date1)
            ->get();

	  return view('export.report.moving_average_report_export_data',compact('moving'));
				 
    }
	
 }

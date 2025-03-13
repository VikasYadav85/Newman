<?php
namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
class MaterialPerformanceExport implements  FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{
	
	protected $year;
	protected $month;

    function __construct(int $year,$month) {
        $this->year = $year;
        $this->month = $month;
	}
	 public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('elitesotlab.png'));
        $drawing->setHeight(100);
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
                   
                 $event->sheet->getStyle('A6:D6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        'color' => ['argb' => '#000000'],
                    ],
					'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'dff0d8',
                         ],           
                    ]
				 
				    
				]); 
				 
	 }
        ];
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
          {
		   if($this->month=='all')	
	          {  
		    $get_data  = DB::table('tbl_route_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
		     ->select(DB::raw('sum(tbl_route_invoice_details.total) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as qty'),'tbl_material_master.material_name as material_name','tbl_material_master.material_code')
			/*  ->orderBy(DB::raw('sum(tbl_route_invoice_details.total)'),'desc') */
			->groupBy('tbl_route_invoice_details.material_code')  
			->whereYear('tbl_route_invoice_details.created_at', $this->year)       
			 ->get()->all();
			 //dd($get_data);
		    }
		    else	
	          {  
		    $get_data  = DB::table('tbl_route_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
		     ->select(DB::raw('sum(tbl_route_invoice_details.total) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as qty'),'tbl_material_master.material_name as material_name','tbl_material_master.material_code')
			    ->orderBy(DB::raw('sum(tbl_route_invoice_details.total)'),'desc')  
			  ->groupBy('tbl_route_invoice_details.material_code')    
			   ->whereYear('tbl_route_invoice_details.created_at', $this->year)
			->whereMonth('tbl_route_invoice_details.created_at', $this->month)   
			 ->get()->all();
			  
		     } 
		   return view('export.report.material_performance_report_exports', 
		                  ['header' => $get_data] 
		                   
						  
		            );
          }		   
}

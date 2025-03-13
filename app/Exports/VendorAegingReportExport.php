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
use App\Models\PurchaseOutstandingModel;
use Carbon\Carbon;

use Session;
class VendorAegingReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $vendor_id1;
	protected $vender_type1;
	  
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
	
    function __construct($vendor_id1,$vender_type1) {
           $this->vendor_id1  = $vendor_id1;
           $this->vender_type1  = $vender_type1;
	  }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$vendor_id1=$this->vendor_id1;
		  
        $supplierIds = array_filter(explode(",", $vendor_id1));
        $outstanding = PurchaseOutstandingModel::with(['supplier' => function($query) {
               $query->select('id', 'supplier_code', 'supplier_name');
           }])
            ->selectRaw('supplier_id, SUM(invoice_amount) as invoice_amount')
            ->whereIn('supplier_id', $supplierIds)
            ->groupBy('supplier_id')
            ->get();

			$today = Carbon::today();
			$last30Days =  Carbon::today()->subDays(29);
			$days31Ago  =  Carbon::today()->subDays(30);
			$days60Ago  =  Carbon::today()->subDays(59);
			$days61Ago  =  Carbon::today()->subDays(60);
			$days90Ago  =  Carbon::today()->subDays(89);
			$days91Ago  =  Carbon::today()->subDays(90);

	  return view('export.report.vendor_aeging_report_export',compact('outstanding','today','last30Days','days31Ago','days60Ago','days61Ago','days90Ago','days91Ago'));
				 
    }
	
 }

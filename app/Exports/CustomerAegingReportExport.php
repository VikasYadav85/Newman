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
class CustomerAegingReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $customer1;
	protected $aeging1;
	  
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
	
    function __construct($customer1,$aeging1) {
           $this->customer1  = $customer1;
           $this->aeging1  = $aeging1;
	  }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$customer1=$this->customer1;
		$aeging1=$this->aeging1;
		   
		 $customerIds = array_filter(explode(",", $customer1));
		 $outstanding = OutstandingModel::with(['customer' => function($query) {
				$query->select('id', 'customer_name', 'customer_code');
			}])
			 ->selectRaw('customer_id, SUM(total_invoice_amount) as total_invoice_amount')
             ->whereIn('customer_id', $customerIds)
			 ->groupBy('customer_id')
			 ->get();

        if($aeging1=='1'){

			$today = Carbon::today();
			$last30Days =  Carbon::today()->subDays(29);
			$days31Ago  =  Carbon::today()->subDays(30);
			$days60Ago  =  Carbon::today()->subDays(59);
			$days61Ago  =  Carbon::today()->subDays(60);
			$days90Ago  =  Carbon::today()->subDays(89);
			$days91Ago  =  Carbon::today()->subDays(90);
	     return view('export.report.customer_aeging_report_export',compact('outstanding','today','last30Days','days31Ago','days60Ago','days61Ago','days90Ago','days91Ago','aeging1'));

        }
        elseif($aeging1=='2')
        {
            $today = Carbon::today();
            $last60Days =  Carbon::today()->subDays(59);
            $days61Ago  =  Carbon::today()->subDays(60);
            $days120Ago  =  Carbon::today()->subDays(119);
            $days121Ago  =  Carbon::today()->subDays(120);
            $days180Ago  =  Carbon::today()->subDays(179);
            $days181Ago  =  Carbon::today()->subDays(180);
            return view('export.report.customer_aeging_report_export',compact('outstanding','today','last60Days','days61Ago','days120Ago','days121Ago','days180Ago','days181Ago','aeging1'));
        }
        else
        {
            $today = Carbon::today();
            $last89Days =  Carbon::today()->subDays(89);
            $days91Ago  =  Carbon::today()->subDays(90);
            $days180Ago  =  Carbon::today()->subDays(179);
            $days181Ago  =  Carbon::today()->subDays(180);
            $days270Ago  =  Carbon::today()->subDays(269);
            $days271Ago  =  Carbon::today()->subDays(270);
            $days360Ago  =  Carbon::today()->subDays(359);
            $days361Ago  =  Carbon::today()->subDays(360);
	      return view('export.report.customer_aeging_report_export',compact('outstanding','today','last89Days','days91Ago','days180Ago','days181Ago','days270Ago','days271Ago','days360Ago','days361Ago','aeging1'));


        }
				 
    }
	
 }

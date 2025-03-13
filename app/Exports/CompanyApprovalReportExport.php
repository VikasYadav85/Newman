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
use Session;
class CompanyApprovalReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $region1;
	protected $subregion1;
	protected $warehouse1;
	protected $fromdate1;
	protected $todate1;
	protected $approval_status1;
	 
	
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
                $event-> sheet->mergeCells('A1:E5');
                   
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
 
    function __construct($region1,$subregion1,$warehouse1,$fromdate1,$todate1,$approval_status1) 
	{
		 //dd($customer1);
          $this->region  = $region1;
          $this->subregion  = $subregion1;
		  $this->warehouse  = $warehouse1;
          $this->fromdate  = $fromdate1;
          $this->todate  = $todate1;
          $this->approval_status  = $approval_status1;
         
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
	  
		$status_q = '';
		if ($this->approval_status == 1) {
			$status_q = 'Pending';
		} elseif ($this->approval_status == 2) {
			$status_q = 'Approved';
		} elseif ($this->approval_status == 3) {
			$status_q = 'Rejected';
		}

		$approved = 'Approved'; 
		$pending = 'Pending'; 
		$reject = 'Rejected';
        
		$query = DB::table('tbl_pending_customer as riheader')
			->select('riheader.id', 'riheader.customer_code', 'riheader.customer_name', 'customer_type.customer_type_code', 'customer_type.customer_type_name', 'route.route_code', 'route.route_name', 'city.city_name', 'city.city_code', 'riheader.approval_status')
			->leftJoin('tbl_route as route', 'riheader.route_id', '=', 'route.id')
			->leftJoin('tbl_region as region', 'riheader.region', '=', 'region.id')
			->leftJoin('tbl_sub_region as sub_region', 'riheader.sub_region', '=', 'sub_region.id')
			->leftJoin('tbl_customer_type as customer_type', 'riheader.customer_type', '=', 'customer_type.id')
			->leftJoin('tbl_city as city', 'riheader.city', '=', 'city.id')
			->when($status_q, function ($query,$status_q) {
				return $query->where('riheader.approval_status', $status_q);
			})
			->when($this->fromdate && $this->todate, function ($query) {
				return $query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at, '%Y-%m-%d'))"), [$this->fromdate, $this->todate]);
			})
			->when($this->region, function ($query) {
				return $query->whereIn('riheader.region', explode(",", $this->region));
			})
			->when($this->subregion, function ($query) {
				return $query->whereIn('riheader.sub_region', explode(",", $this->subregion));
			})
			->when($this->warehouse, function ($query) {
				return $query->whereIn('riheader.warehouse', explode(",", $this->warehouse));
			});

		$get_data = $query->groupBy('riheader.id')->get();
        
	  return view('export.report.company_approval_report_export',compact('get_data','status_q')); 
  }
 

 }
   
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

class NonMovingProductReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $region1;
	protected $subregion1;
	protected $warehouse1;
	protected $fromdate1;
	protected $todate1;
    public $agent_name     = array(); 
	public function drawings()
     {
		$company_details = DB::table('tbl_company')
        ->select('tbl_company.company_logo')->where('tbl_company.id',Session::get('company_id'))->first();
            
        if(isset($company_details->company_logo)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath('storage/app/'.$company_details->company_logo);
            $drawing->setHeight(87);
            $drawing->setCoordinates('A1');
           }else{
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath(public_path('elitesotlab.png'));
            $drawing->setHeight(87);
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
                $event-> sheet->mergeCells('A1:D5');
                   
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
    function __construct($region1,$subregion1,$warehouse1,$fromdate1,$todate1)
	 { 
          $this->region  = $region1;
          $this->subregion  = $subregion1;
          $this->warehouse  = $warehouse1; 
          $this->fromdate  = $fromdate1; 
          $this->todate  = $todate1; 
          
     }   
    public function view(): View
     { 
			$final_data  = array();  
			$final_total = 0; 
			$agent_name  = array(); 
			$agent_id    = array();
		  
			$query = DB::table('tbl_route_invoice_details as details')
				->leftJoin('tbl_route_invoice_header as header', 'details.header_id', '=', 'header.id')
				->select('details.material_code');
				if($this->fromdate)
				 {
					$query->whereDate('header.created_at', '>=', $this->fromdate);
                 }
				if($this->todate)
				 {
					$query->whereDate('header.created_at', '<=', $this->todate);
                 }
				if($this->warehouse)
				 {
					$query->whereIn('header.warehouse_id', explode(",", $this->warehouse));
                 }
				if($this->region)
				 {
					$query->whereIn('header.region_id', explode(",", $this->region));
                 }
				if($this->subregion)
				 {
					$query->whereIn('header.subregion_id', explode(",", $this->subregion));
                 }
			   $get_data = $query->groupBy('details.material_code')->pluck('details.material_code');   
 
			if($get_data)
			 {
				$mat_data = DB::table('tbl_material_master')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->select('tbl_material_master.*', 'tbl_brand_type.brand_name', 'tbl_material_category.category_name')
					->whereNotIn('tbl_material_master.id', $get_data)
					->get();
			 }else{
				$mat_data ='';
			 }

	       return view('export.non_moving_product_report_export',compact('get_data','mat_data'));   
       }
 }
 
   
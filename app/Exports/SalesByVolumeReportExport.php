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

class SalesByVolumeReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $fromdate1;
	protected $todate1;
	protected $region1;
	protected $subregion1;
	protected $distributor1;
	protected $route1;
	protected $warehouse1;
	protected $sales_type1;
	protected $customer1;
	 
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
	
    function __construct($sales_type1,$customer1,$fromdate1,$todate1,$region1,$subregion1,$route1,$warehouse1) {
          
          $this->fromdate    = $fromdate1 ;
		  $this->todate      = $todate1 ;
          $this->sales_type  = $sales_type1;
          $this->customer    = $customer1;
          $this->region      = $region1;
          $this->sub_region  = $subregion1;
          $this->route       = $route1;
          $this->warehouse   = $warehouse1;
		 
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
         
			$from=$this->fromdate;
			$to=$this->todate;
			$region=$this->region;
			$sub_region=$this->sub_region;
			$route=$this->route;
			$warehouse=$this->warehouse;
			$customer=$this->customer;
			if($this->sales_type) 
			{ 
			  
				   $query=DB::table("tbl_route_invoice_header as h")
					  ->select(DB::raw("SUM(d.base_qty) as total"),'item.material_code as mat_code','item.material_name', 'item.id as item_id','currency.currency_notation','h.id as header_id','h.region_id','h.subregion_id','h.route_id','h.warehouse_id','h.customer_name')
					  ->leftjoin('tbl_route_invoice_details as d', 'h.id','=','d.header_id')
					  ->leftjoin('tbl_material_master as item', 'd.material_code','=','item.id')
					  ->leftjoin('tbl_customer as customer1', 'h.customer_name','=','customer1.id')
					  ->leftjoin('tbl_currency_type as currency', 'h.currency_id','=','currency.id')
                      ->where('h.is_counter','=','0')
                      ->where('h.reverse_flag','=','0');
					if ($this->fromdate && $this->todate) {
						   $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate]);
					  }  
					if ($this->region) {
						   $query->whereIn('h.region_id', explode(",",$this->region));
					  }
					if ($this->sub_region) {
						   $query->whereIn('h.subregion_id', explode(",",$this->sub_region));
					  }
					if ($this->route) {
						   $query->whereIn('h.route_id', explode(",",$this->route));
					  }
					if ($this->warehouse) {
						   $query->whereIn('h.warehouse_id', explode(",",$this->warehouse));
					  }
					if ($this->customer) {
						   $query->whereIn('h.customer_name',explode(",",$this->customer));
					}
	
			   $get_sales_material_wise = $query->groupBy('d.material_code')->get();
					 
		   }
		  
	  return view('export.report.route_return_sales_by_volume_report_export',compact('get_sales_material_wise','from','to','region','sub_region','route','warehouse','customer'));
					
              
  }
	
 }

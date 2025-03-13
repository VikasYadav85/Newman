<?php 

namespace App\Exports;

use App\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Session;

class CompanyCounterSalesReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{ 

	protected $fromdate1;
	protected $todate1;
	protected $customer_id1;
	protected $warehouse_id1;
	 
	protected $report_type1;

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
                $event-> sheet->mergeCells('A1:E5');
                   
                $event->sheet->getStyle('A6:L6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				 
	 }
        ];
    }   

	
    function __construct($fromdate1,$todate1,$customer_id1,$warehouse_id1,$report_type1) {
        $this->fromdate = $fromdate1;
        $this->todate = $todate1;
        $this->all_customer = $customer_id1;
        $this->all_warehouse = $warehouse_id1;
         $this->report_type = $report_type1;
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
 
        $final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array();  
		$counter_number = array();
		$wre = array();
		$date = array();
		$customers = array();
		 $total = array();
		//$status = array();

        $material_c = array();
        $material_d = array();
        $unit = array();
        $unit_price = array();
        $quantity = array();
         $currency_n = array();
         $total = array();
        $final_total = 0;
 
	
        $report_type = $this->report_type;

        if($this->report_type == 1)
		{
			$get_data1 = DB::select("SELECT header.id,header.created_at,header.counter_sales_code, header.cash_customer, header.invoice_date, header.total_invoice_value 
			 FROM `tbl_route_invoice_header` as header 
			 WHERE header.is_counter = '1' AND date(header.created_at) >= '".$this->fromdate."' AND  date(header.created_at) <= '".$this->todate."'");
			 // dd($get_data1);
			 
		  	foreach($get_data1 as $key=> $warehous)
			{
				$coun_date=str_split($warehous->created_at,10);
			  $counter_number[$warehous->id] = $warehous->counter_sales_code;
			  $date[$warehous->id] = date("d M Y g:i a",strtotime($warehous->invoice_date/* .' '.$coun_date[1] */)); 
			   $customers[$warehous->id] = $warehous->cash_customer /* .' - '. $warehous->customer_name */;
			  $total[$warehous->id] =  number_format($warehous->total_invoice_value,2);
			   $wre[$warehous->id] = $warehous->id;
			   $agent_id[]=$warehous->id;
			} 

        }elseif($this->report_type == 2)
		{
 
			$get_data1 = DB::select("SELECT detail.id, header.counter_sales_code,header.created_at, material.material_code, material.material_name,
			uom.unit_notation ,detail.unite_price, detail.quantity, detail.total, header.invoice_date, 
			tbl_currency_type.currency_notation	FROM `tbl_route_invoice_header` as header
			LEFT JOIN tbl_route_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_code = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			WHERE header.is_counter = '1' AND date(header.created_at) >= '".$this->fromdate."' AND  date(header.created_at) <= '".$this->todate."'");
			 // dd($get_data1);
			foreach($get_data1 as $key=> $warehous)
			{
				$coun_date=str_split($warehous->created_at,10);
				$counter_number[$warehous->id] = $warehous->counter_sales_code;
				$date[$warehous->id] = date("d M Y g:i a",strtotime($warehous->invoice_date.' '.$coun_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				//$customers[$warehous->id] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$warehous->id] = number_format($warehous->total_order_value,2);

				$material_c[$warehous->id] = $warehous->material_code;
				$material_d[$warehous->id] = $warehous->material_name;
				$unit[$warehous->id] = $warehous->unit_notation;
				$currency_n[$warehous->id] = $warehous->currency_notation;
				 	$unit_price[$warehous->id] = number_format($warehous->unite_price,2);
				$quantity[$warehous->id] = number_format($warehous->quantity);
				$total[$warehous->id] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 

			 	$agent_id[]=$warehous->id;
			} 
   
        }

		// dd($report_type, $counter_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total);

	    return view('export.report.company_counter_sales_report_export',compact('report_type','counter_number','date','customers','material_c','material_d','unit','unit_price','quantity','total','final_total', 'agent_id','currency_n','wre'));	   		    
     
    }
	
 }


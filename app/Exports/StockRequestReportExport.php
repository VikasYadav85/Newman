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

class StockRequestReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $fromdate1;
	protected $todate1;
	protected $route_id1;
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
                   
                $event->sheet->getStyle('A6:M6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				
				
			/* 	$event->sheet->getStyle('A11:K11')->applyFromArray ([
				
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
				 
				    
				]); */
				 
            
	 }
        ];
    }
	
    function __construct($fromdate1,$todate1,$route_id1,$report_type1) {
        $this->fromdate = $fromdate1;
        $this->todate = $todate1;
        $this->route_id = $route_id1;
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
		$order_number = array();
		$load_date = array();
		$total_value = array();
		$total = array();
		$status = array();

        $material_c = array();
        $material_d = array();
        $unit = array();
        $unit_price = array();
        $quantity = array();
        $final_total = 0;

        $route_c = array();
        $route_n = array();


        $report_type = $this->report_type;
		
		if($report_type == 1)
		{

		
			$get_data1 = DB::select("SELECT header.id, header.load_date, header.status, header.load_number, header.total_load_value FROM `tbl_route_salesmanload_header` as header 

			WHERE date(header.created_at) >= '".$this->fromdate."' AND  date(header.created_at) <= '".$this->todate."' AND header.route_id in (".$this->route_id.")");
			
			

		  	foreach($get_data1 as $key=> $warehous)
			{
			
			  $order_number[$warehous->id] = $warehous->load_number;
			  $load_date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->load_date));
			  $total_value[$warehous->id] = $warehous->total_load_value;
			  $status[$warehous->id] = $warehous->status;

			  $agent_id[]=$warehous->id;
			} 


        }elseif($report_type == 2)
		{

			$material_c = array();
			$material_d = array();
			$unit = array();
			$unit_price = array();
			$quantity = array();
			$total = array();
			$final_total = 0;

            $route_c = array();
            $route_n = array();

			

			$get_data1 = DB::select("SELECT detail.id, header.load_number, header.load_date, tbl_route.route_code, tbl_route.route_name,
            material.material_code, material.material_name, uom.unit_notation, detail.price, detail.quantity, detail.total
   
            FROM `tbl_route_salesmanload_header` as header
			LEFT JOIN tbl_route_salesmanload_details as detail on header.id = detail.header_id 

			LEFT JOIN tbl_route on header.route_id = tbl_route.id
            LEFT JOIN tbl_material_master as material on detail.material_id = material.id
            LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id

			WHERE date(header.created_at) >= '".$this->fromdate."' AND  date(header.created_at) <= '".$this->todate."' AND header.route_id in (".$this->route_id.")");


            foreach($get_data1 as $key=> $warehous)
            {
                
                $order_number[$key] = $warehous->load_number;
                $load_date[$key] = date("d M Y g:i A",strtotime($warehous->load_date));
                $route_c[$key] = $warehous->route_code;
                $route_n[$key] = $warehous->route_name;

                $material_c[$key] = $warehous->material_code;
                $material_d[$key] = $warehous->material_name;

                $unit[$key] = $warehous->unit_notation;
                $unit_price[$key] = $warehous->price;
                $quantity[$key] = $warehous->quantity;
                $total[$key] = $warehous->total;

                $final_total += $warehous->total;
                $agent_id[]=$key;

            } 


        }

		// dd($report_type, $order_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total);

	    return view('export.report.stock_request_report_export',compact('order_number','load_date','total_value','status','route_c','route_n','material_c','material_d','unit','unit_price','quantity','total','final_total', 'agent_id','report_type'));			    
    
    
    }
	
 }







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

class CompanyCreditNoteReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $fromdate1;
	protected $todate1;
	protected $customer_type1;
	protected $distribution_type1;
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
                $event-> sheet->mergeCells('A1:E5');
                   
                $event->sheet->getStyle('A6:F6')->applyFromArray ([
				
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
	
    function __construct($customer_type1,$customer1, $fromdate1,$todate1) {
       
        $this->fromdate = $fromdate1;
        $this->todate = $todate1;
        $this->customer_type = $customer_type1;
        // $this->distribution_type = $distribution_type1;
        $this->customer = $customer1;
         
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
		$date = array();
		$customers = array();
		$total = array();
		$status = array();
 
        // $get_data1 = DB::select("SELECT header.id,header.company_credit_note_number, header.created_at,tbl_return_order_header.total_order_value,
		// 	tbl_customer.customer_name, tbl_customer.customer_code,
        //     tbl_customer_type.customer_type_name, tbl_customer_type.customer_type_code, 
		// 	tbl_return_order_header.return_order_number,tbl_return_order_header.delevary_date as dates
		// 	FROM `tbl_company_credit_note_header` as header 
		// 	LEFT JOIN tbl_customer on header.customer = tbl_customer.id 
		// 	LEFT JOIN tbl_customer_type on header.customer_type = tbl_customer_type.id
		// 	LEFT JOIN tbl_return_order_header on header.return_order_d = tbl_return_order_header.id
		// 	 ");  
       

        $get_data1 = DB::table('tbl_company_credit_note_header as header')
            ->select('header.id', 'header.company_credit_note_number', 'header.created_at', 'tbl_return_order_header.total_order_value',
                     'tbl_customer.customer_name', 'tbl_customer.customer_code',
                     'tbl_customer_type.customer_type_name', 'tbl_customer_type.customer_type_code',
                     'tbl_return_order_header.return_order_number', 'tbl_return_order_header.delevary_date as dates')
            ->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
            ->leftJoin('tbl_customer_type', 'header.customer_type', '=', 'tbl_customer_type.id')
            ->leftJoin('tbl_return_order_header', 'header.return_order_d', '=', 'tbl_return_order_header.id')
            ->whereDate('header.created_at', '>=', $this->fromdate)
            ->whereDate('header.created_at', '<=', $this->todate)
            ->whereIn('header.customer_type', explode(',', $this->customer_type))
            ->get();
        
		  	foreach($get_data1 as $key=> $warehous)
			{ 
			
			  $order_number[$warehous->id] = $warehous->return_order_number;
			  $date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->dates));
			  $customers[$warehous->id] = number_format($warehous->total_order_value,2);
			  $total[$warehous->id] = $warehous->company_credit_note_number;
			  $credit_date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->created_at));
			  $status[$warehous->id] = $warehous->id;
              $agent_id[]=$warehous->id;
			} 
		 

        

		// dd($report_type, $order_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total);

	    return view('export.report.company_credit_note_report_export',compact('order_number','date','customers','credit_date','total','status','agent_id'));			    
    
    
    }
	
 }

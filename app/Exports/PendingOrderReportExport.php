<?php
namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
use Session;

class PendingOrderReportExport implements FromView,ShouldAutoSize,WithDrawings,WithEvents,WithCustomStartCell
  {
	protected $fromdate;
	protected $todate;
    protected $customer; 
    protected $warehouse; 


    function __construct($fromdate,$todate,$customer,$warehouse) {

        $this->fromdate = $fromdate;
        $this->todate = $todate;
	    $this->customer = $customer;
	    $this->warehouse = $warehouse;

	    $agent_id     = array(); 
			 
	}
	/* public function headings():array{
		return[
		'Customer',
		'Warehouse',
		'Order Number',
		'Delivery Date',
		'Invoice Total'
	   ];
      } */
	      public function startCell(): string
          {
            return 'A6';

          }   
		  
	  public function registerEvents(): array
      {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event-> sheet->mergeCells('A1:C5');
                   
                $event->sheet->getStyle('A6:G6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ] 
				   
				]); 
            } 
        ]; 
       }
        /**
        * @return \Illuminate\Support\Collection
        */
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
	 
    public function view(): View
    {
		$where=" ";
	   
		if($this->warehouse != 's'){

		$where .= " AND riheader.warehouse_id = ".$this->warehouse."";
		
		}
				
		$order_header = DB::select("SELECT riheader.company_order_number,
		riheader.delevary_date,
		riheader.created_at,
		riheader.customer_id,
		riheader.warehouse_id,
		customer.customer_code,
		customer.customer_name,
		details.material_id,
		mat.material_code,
		mat.material_name,
		uom.unit_notation, 

		details.unite_price,
		details.unite_price,

		details.quantity,
		details.uom_id,
		uom.unit_notation, 
		riheader.id as order_id

		FROM tbl_company_order_header as riheader
		LEFT JOIN tbl_company_order_detail as details on riheader.id=details.header_id
		LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
		LEFT JOIN tbl_material_master as mat on details.material_id=mat.id
		LEFT JOIN tbl_unit_of_measurement as uom on details.uom_id=uom.id
		
		WHERE date(riheader.created_at) >= '".$this->fromdate."' 
		AND  date(riheader.created_at) <= '".$this->todate."' 
		AND riheader.customer_id='".$this->customer."' $where AND riheader.order_type_id = '1' ");
		
		foreach($order_header as $key => $ord){

			$delivery[] = DB::table('tbl_company_delivery_header as header')
			->leftJoin('tbl_company_delivery_detail as detail','detail.header_id','=','header.id')
			->select(
			'header.order_number',
			'detail.material_id',
			'detail.header_id',
			DB::raw('sum(detail.quantity) as qty')
			)
			->groupBy('header.order_number','detail.quantity') 
			->where('header.order_number', $ord->order_id)
			->where('detail.material_id',$ord->material_id)
			->first();  
			
		}

		foreach($order_header as $key=>$data) 
		   {
			$row1 = date("d M Y g:i A", strtotime($data->created_at));
			$pending_qty = 0;
			$pending_qty = $data->quantity - $delivery[$key]->qty;

			$final_data[$key]['order_no']			=	$data->company_order_number;
			$final_data[$key]['order_date']			=	$row1;
			$final_data[$key]['customer']			=	$data->customer_code.' - '.ucfirst($data->customer_name);
			$final_data[$key]['material_code']		=	$data->material_code;
			$final_data[$key]['material_name']		=	$data->material_name;
			$final_data[$key]['unit']				=	$data->unit_notation;
			$final_data[$key]['unit_price']			=	number_format($data->unite_price,2);
			$final_data[$key]['order_qty']			=	$data->quantity;
			$final_data[$key]['delivery_qty']		=	$delivery[$key]->qty;
			$final_data[$key]['pending_qty']		=	($pending_qty < 0 ? '0' : $pending_qty);
				
			} 
			
		return view('export.report.pending_order_report_export',compact('final_data'));
     }		  
   
   }
 

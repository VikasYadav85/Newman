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
class RouteTransactionsReportsExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
 
	protected $route1;
	protected $customer1;
  
	public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('elitesotlab.png'));
        $drawing->setHeight(87);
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
                $event-> sheet->mergeCells('A1:E5');
                   
                $event->sheet->getStyle('A6:F6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]  
				]); 
				 }
        ];
    }
	 
    function __construct($route1,$customer1) {
   
          $this->route1 = $route1; 
          $this->customer1 = $customer1;
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
       { 
		  
		if($this->customer1!='s'){
			$customer_report=DB:: table('tbl_outstanding_details')
			->select('tbl_customer.customer_code','tbl_customer.id','tbl_customer.customer_name','tbl_customer.credit_limit','tbl_customer.credit_days','tbl_customer.customer_type','tbl_outstanding_details.customer_id','tbl_outstanding_details.amount_paid','tbl_outstanding_details.amount_outsatnding', DB::raw('sum(tbl_outstanding_details.amount_outsatnding) as total'))
			->leftjoin('tbl_customer','tbl_outstanding_details.customer_id','=','tbl_customer.id')
			->where('tbl_customer.status', '=', 'active')
			->whereIn('tbl_customer.id',explode(',',$this->customer1)) 
			->groupBy('tbl_customer.id')
			->get();
		  }
	//  dd($customer_report); 
	 return view('export.route_transactions_reports_exports',compact('customer_report'));   
  }
	
 }
   
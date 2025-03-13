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

class AdminExpensesReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
       
	protected $fromdate1;
	protected $todate1;
	protected $expense1;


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
				 
            
	 }
        ];
    }
	
    function __construct($fromdate1,$todate1,$expense1) {
        $this->fromdate = $fromdate1;
        $this->todate = $todate1;
        $this->expense = $expense1;
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {


        $expense_date  = array();
		$expense_no     = array(); 
		$expense_code     = array(); 
        $expense_name = array();
        $comment = array();
        $expense_amount = array();
        $user_name = array();
        $agent_id = array();
        $date = array();

			$get_data1 = DB::select(" SELECT header.id, header.expense_date, header.expense_no, tbl_expense_type.expense_code, tbl_expense_type.expense_name,
			header.comment, header.expense_amount,user.user_name,header.created_at FROM `tbl_company_expenses` as header 
			LEFT JOIN tbl_expense_type on header.expense_type = tbl_expense_type.id 
			LEFT JOIN tbl_user as user on header.created_user = user.id

			WHERE date(header.created_at) >= '".$this->fromdate."' AND  date(header.created_at) <= '".$this->todate."' AND header.expense_type in (".$this->expense.")");


			// dd($get_data1);


			

		  	foreach($get_data1 as $key=> $warehous)
			{
			
			  $expense_date[$warehous->id] =  date("d M Y g:i a",strtotime($warehous->expense_date));
			  $expense_no[$warehous->id] = $warehous->expense_no;
			  $expense_code[$warehous->id] = $warehous->expense_code;
			  $expense_name[$warehous->id] =  $warehous->expense_name;
			  $comment[$warehous->id] =  $warehous->comment;
			  $expense_amount[$warehous->id] =  $warehous->expense_amount;
			  $user_name[$warehous->id] =  $warehous->user_name;
			  $date[$warehous->id] =  $warehous->created_at;

			  
			  $agent_id[]=$warehous->id;
			} 



		// dd($report_type, $order_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total);

	    return view('export.report.admin_expenses_report_export',compact('expense_date','expense_no','expense_code','expense_name','comment','expense_amount','user_name','date','agent_id'));			    
    
    
    }
	
 }

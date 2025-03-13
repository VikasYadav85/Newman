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

class OutletExpensesReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   { 
	protected $expense_type;
	protected $fromdate;
	protected $todate;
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
                   
                $event->sheet->getStyle('A6:H6')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ];
    } 
    function __construct($expense_type1,$fromdate1,$todate1) { 
          $this->expense_type1 = $expense_type1;
          $this->fromdate1 = $fromdate1;
          $this->todate1 = $todate1; 
    }  
    public function view(): View
    { 
		   $final_data  		= array();  
		   $final_total  		= 0; 
		   $agent_name     		= array();   
		   $agent_id     		= array();
		   
			$data1 = explode(',',$this->expense_type1); 
		  $get_data1 = DB::table('tbl_expense_type')
		    ->select('tbl_expense_type.expense_code','tbl_expense_type.expense_name','tbl_expense_type.id') 
		    ->whereIn('tbl_expense_type.id',$data1)					
		    ->get();
		   
		 foreach($get_data1 as $key=> $expense_type)
		  {
		   $agent_name[$expense_type->id] = $expense_type->expense_name;
		   $agent_id[]=$expense_type->id; 
		  }
	    // dd($agent_id);
		$get_sales_material_wise = DB::select("
		SELECT 
		outletexpense.expense_date,
		outletexpense.expense_no,
		outletexpense.comment,
		outletexpense.expense_amount,
		outletexpense.created_at,
		expensestype.expense_name,
		user.first_name,
		user.last_name 
		
		FROM `tbl_outlet_expenses` as outletexpense 
		LEFT JOIN tbl_expense_type as expensestype on outletexpense.expense_type=expensestype.id
		LEFT JOIN tbl_user as user on outletexpense.created_user=user.id
		  
	    WHERE date(outletexpense.created_at) >= '".$this->fromdate1."' 
		AND  date(outletexpense.created_at) <= '".$this->todate1."' 
		AND expensestype.id in (".implode(',',$agent_id).")");
		 
		$count=count($get_sales_material_wise);
	    foreach($get_sales_material_wise as $key=> $row) 
		 {
			$final_data['expense_date']		[$key]  	= 	$row->expense_date;
			$final_data['expense_no']		[$key]  	= 	$row->expense_no ;
			$final_data['comment']			[$key]  	= 	$row->comment ;
		    $final_data['expense_amount']	[$key]   	= 	$row->expense_amount;
		    $final_data['created_at']		[$key]   	= 	$row->created_at;
		    $final_data['expense_name']		[$key]   	= 	$row->expense_name;
		    $final_data['first_name']		[$key]   	= 	$row->first_name.'-'.$row->last_name ;
			
		    $final_total					   			+= 	$row->expense_amount; 
		 }		
	  
	 return view('export.report.outlet_expenses_report_export',compact('agent_name','agent_id','final_data','final_total'));   
  }
	}
 
   
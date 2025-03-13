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
class BankReconciliationReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $fromdate1;
	protected $todate1;
	protected $gl_id1;
	protected $transaction1;
	  
	 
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
	
    function __construct($fromdate,$todate,$gl_id1,$transaction1) {
          
           $this->fromdate  = $fromdate ;
		   $this->todate  = $todate ;
           $this->gl_id  = $gl_id1 ;
           $this->transaction  = $transaction1 ;
         
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$from_date=$this->fromdate;
		$to_date=$this->todate;
		$transaction=$this->transaction;

		if($transaction=='debit')
		{
		  $query=DB::table('tbl_journal_entry_details as details')
				  ->select('details.id','details.debit','header.journal_code','header.journal_date','details.is_reconcile')
				  ->leftjoin('tbl_journal_entry_header as header','details.header_id','=','header.id')
				   
				  ->where('details.gl_id',$this->gl_id);
				  if($from_date != ''){
					  $query->whereBetween(DB::raw("(STR_TO_DATE(details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
				  }
				  if ($from_date) {
					  $query->where(function ($query) use ($from_date, $to_date) {
						  $query->whereDate('details.created_at', '>=', $from_date)
							  ->whereDate('details.created_at', '<=', $to_date);
					  });
				  }
			   
				 $jouirnal=$query->get();
		 } 

		 if($transaction=='credit')
		  {
			  $query=DB::table('tbl_journal_entry_details as details')
					  ->select('details.id','details.credit','header.journal_code','header.journal_date','details.is_reconcile')
					  ->leftjoin('tbl_journal_entry_header as header','details.header_id','=','header.id')
					   
					  ->where('details.gl_id',$this->gl_id);
					  if($from_date != ''){
					  $query->whereBetween(DB::raw("(STR_TO_DATE(details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
					  }
					  if ($from_date) {
					  $query->where(function ($query) use ($from_date, $to_date) {
						  $query->whereDate('details.created_at', '>=', $from_date)
								  ->whereDate('details.created_at', '<=', $to_date);
					  });
					  }
				  
					$jouirnal=$query->get();
			} 
			  
			$total=0;
			$pending=0;
			
	  return view('export.report.bank_reconciliation_report_export',compact('total','jouirnal','from_date','to_date','transaction','pending'));
				 
    }
	
 }

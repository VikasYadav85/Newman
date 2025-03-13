<?php

namespace App\Exports;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
 use PDF;
use Illuminate\Support\Facades\DB;
use App\Models\GLMasterModel;
use App\Models\JournalEntryDetailsModel;
use App\Models\OpeningBalanceFYModel;
use Maatwebsite\Excel\Concerns\FromCollection;

class DisplayGLBalanceReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{

    protected $fromdate1;
	protected $todate1;
	protected $gl_code1;  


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
                $event-> sheet->mergeCells('A1:O5');
                   
                $event->sheet->getStyle('A6:O6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				 
	 }
        ];
    }
	
    function __construct($fromdate1,$todate1,$gl_code1) {
        $this->fromdate1 = $fromdate1;
        $this->todate1 = $todate1;
        $this->gl_code1 = $gl_code1; 
        
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
       /*  $journal_details = DB::table('tbl_journal_entry_details')
        ->leftJoin('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
        ->select('tbl_journal_entry_details.*','tbl_journal_entry_header.journal_code','tbl_journal_entry_header.journal_date')
        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1])
        ->where('tbl_journal_entry_details.gl_id',$this->gl_code1)
        ->where('tbl_journal_entry_header.status','approved');

        $reversal_journal = DB::table('tbl_reversal_journal_entries as rj')
        ->leftJoin('tbl_reversal_journal_entry_details as rjd', 'rj.id', '=', 'rjd.header_id')
        ->select('rjd.*','rj.reversal_jv_code as journal_code','rj.journal_date')
        ->whereBetween(DB::raw("(STR_TO_DATE(rjd.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1])
        ->where('rjd.gl_id',$this->gl_code1)
        ->where('rj.status','approved')
        ->unionAll($journal_details)
        ->orderBy('journal_date', 'desc')
        ->get();

        
        $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->where('status','active')->where('gl_id',$this->gl_code1)->first();  */
        
        $reversal_journal = DB::table('tbl_journal_entry_details')
        ->leftJoin('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
        ->select('tbl_journal_entry_details.*','tbl_journal_entry_header.journal_code','tbl_journal_entry_header.journal_date')
        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1])
        ->where('tbl_journal_entry_details.gl_id', $this->gl_code1)
        ->where('tbl_journal_entry_header.status','approved') 
        ->orderBy('tbl_journal_entry_header.journal_date', 'asc')
        ->get();
    
               $total_credit=0;
               $total_debit=0;

               $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')
                                ->whereDate('created_at',$this->fromdate1)
                                ->where('status','active')->where('gl_id', $this->gl_code1)->first();
              
              if($opening_balance1!=''){
                 $opening_balance=$opening_balance1->nu_open_amount;
                 $accounttype=$opening_balance1->ch_open_type;
               }else{
                   $opening_balance=0;
                   $accounttype='Cr';
               }
	    return view('export.report.display_gl_balances_report_export',compact('reversal_journal','opening_balance1'));			    
     
    
}
}


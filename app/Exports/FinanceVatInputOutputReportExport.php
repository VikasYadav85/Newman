<?php

namespace App\Exports;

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
use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
use App\Models\CompanyModel;
use Session;

use PDF;
use Illuminate\Support\Facades\DB;

class FinanceVatInputOutputReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{
    protected $fromdate1;
	protected $todate1;
	protected $gl_code1;  


    public $agent_name     = array();
	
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
        $journal_details = DB::table('tbl_journal_entry_details')
        ->Join('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
        ->select('tbl_journal_entry_details.id as cus_id',
        'tbl_journal_entry_header.journal_code as refrence_code',
        'tbl_journal_entry_header.journal_date as date',
        'tbl_journal_entry_header.approved_date as approved_date', 
        'tbl_journal_entry_header.remark as description',
        'tbl_journal_entry_details.debit as debit',
        'tbl_journal_entry_details.credit as credit',
        'tbl_journal_entry_header.transaction_code as transaction_code',
        'tbl_journal_entry_header.transaction_source as reference_type'
      )
       ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1])
       ->where('tbl_journal_entry_details.gl_id',$this->gl_code1) 
       ->where('tbl_journal_entry_header.status','approved'); 
      // ->get();

       $credit_cus_vender_details = DB::table('tbl_reversal_journal_entry_details')
       ->Join('tbl_reversal_journal_entries', 'tbl_reversal_journal_entry_details.header_id', '=', 'tbl_reversal_journal_entries.id')
       ->leftJoin('tbl_journal_entry_header','tbl_reversal_journal_entries.jv_entry', '=', 'tbl_journal_entry_header.id')
       ->select('tbl_reversal_journal_entry_details.id as cus_id',
       'tbl_reversal_journal_entries.reversal_jv_code as refrence_code',
       'tbl_reversal_journal_entries.reversal_jv_date as date',
       'tbl_reversal_journal_entries.approved_date as approved_date', 
       'tbl_reversal_journal_entries.remark as description',
       'tbl_reversal_journal_entry_details.debit as debit',
       'tbl_reversal_journal_entry_details.credit as credit',
       'tbl_journal_entry_header.transaction_code as transaction_code',
        'tbl_journal_entry_header.transaction_source as reference_type')
      ->whereBetween(DB::raw("(STR_TO_DATE(tbl_reversal_journal_entry_details.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1])
      ->where('tbl_reversal_journal_entry_details.gl_id',$this->gl_code1)
      ->where('tbl_reversal_journal_entries.status','approved')   
      ->unionAll($journal_details) 
      ->orderBy('date', 'desc')
      ->get();
        //  dd($credit_cus_vender_details);
      return view('export.report.vat_input_output_report_export',compact('credit_cus_vender_details'));	
    }
}

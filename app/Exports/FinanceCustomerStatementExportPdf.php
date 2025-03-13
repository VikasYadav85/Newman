<?php
namespace App\Exports;
use App\Models\SupplierModel;
use Illuminate\Contracts\View\View; 
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class FinanceCustomerStatementExportPdf implements FromView,ShouldAutoSize,WithCustomStartCell,WithEvents
   {
	   protected $report_type1; 
	   protected $fromdate1; 
	   protected $todate1; 

		/**
		* @return \Illuminate\Support\Collection
		*/
        //$request->report_type1,$request->fromdate1,$request->todate1
	 function __construct($report_type1,$fromdate1,$todate1) {
        $this->type = $report_type1;
        $this->fromdate = $fromdate1;
        $this->todate = $todate1; 
       // dd($report_type1,$fromdate1,$todate1);
       }
	    
	public function startCell(): string
    {
        return 'A9'; 
    }
	
	 public function registerEvents(): array
    {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event-> sheet->mergeCells('A1:D5');
                   
                $event->sheet->getStyle('A6:H6')->applyFromArray ([ 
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
				]); 
				
				$event->sheet->getStyle('A10:H10')->applyFromArray ([ 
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
				]); 
	 }
        ];
    }
	  
    public function view(): View
    { 
		 
          $final_data = array();
          $final_total_d = 0;
          $final_total_c = 0; 
          $final_data_cust = array();
            $get_customer_details = DB::table('tbl_gl_master')
            ->Join('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
            ->Join('tbl_city', 'tbl_customer.id', '=', 'tbl_city.id')
            ->Join('tbl_country', 'tbl_customer.id', '=', 'tbl_country.id') 
            ->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.customer_name','tbl_customer.address',
            'tbl_city.city_name','tbl_country.country_name')
          // ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate])
           ->where('tbl_gl_master.id',$this->type)
           ->get();
        //dd($get_customer_details);
          $journal_details = DB::table('tbl_journal_entry_details')
          ->Join('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
          ->select('tbl_journal_entry_details.id as cus_id','tbl_journal_entry_header.journal_code as refrence_code',
          'tbl_journal_entry_header.journal_date as date','tbl_journal_entry_details.post_reference as description',
          'tbl_journal_entry_details.debit as debit','tbl_journal_entry_details.credit as credit')
         ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate])
         ->where('tbl_journal_entry_details.gl_id',$this->type);
        // ->get();
  
         $jv_reversal_details = DB::table('tbl_reversal_journal_entry_details')
         ->Join('tbl_reversal_journal_entries', 'tbl_reversal_journal_entry_details.header_id', '=', 'tbl_reversal_journal_entries.id')
         ->select('tbl_reversal_journal_entry_details.id as cus_id','tbl_reversal_journal_entries.reversal_jv_code as refrence_code',
         'tbl_reversal_journal_entries.reversal_jv_date as date','tbl_reversal_journal_entry_details.post_reference as description',
         'tbl_reversal_journal_entry_details.debit as debit','tbl_reversal_journal_entry_details.credit as credit')
        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_reversal_journal_entry_details.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate])
        ->where('tbl_reversal_journal_entry_details.gl_id',$this->type);
  
        $debit_cus_details = DB::table('tbl_debit_not_customer_details')
        ->Join('tbl_debit_not_customer_header', 'tbl_debit_not_customer_details.header_id', '=', 'tbl_debit_not_customer_header.id')
        ->select('tbl_debit_not_customer_details.id as cus_id','tbl_debit_not_customer_header.dnc_code as refrence_code',
        'tbl_debit_not_customer_header.dnc_date as date','tbl_debit_not_customer_details.post_reference as description',
        'tbl_debit_not_customer_details.debit as debit','tbl_debit_not_customer_details.credit as credit')
       ->whereBetween(DB::raw("(STR_TO_DATE(tbl_debit_not_customer_details.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate])
       ->where('tbl_debit_not_customer_details.gl_id',$this->type);
  
        $credit_cus_details = DB::table('tbl_credit_note_customer_details')
       ->Join('tbl_credit_note_customer_header', 'tbl_credit_note_customer_details.header_id', '=', 'tbl_credit_note_customer_header.id')
       ->select('tbl_credit_note_customer_details.id as cus_id','tbl_credit_note_customer_header.cnc_code as refrence_code',
       'tbl_credit_note_customer_header.cnc_date as date','tbl_credit_note_customer_details.post_reference as description',
       'tbl_credit_note_customer_details.debit as debit','tbl_credit_note_customer_details.credit as credit')
        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_credit_note_customer_details.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate])
        ->where('tbl_credit_note_customer_details.gl_id',$this->type);
  
        $debit_cus_vender_details = DB::table('tbl_debit_note_vendor_details')
        ->Join('tbl_debit_note_vendor_header', 'tbl_debit_note_vendor_details.header_id', '=', 'tbl_debit_note_vendor_header.id')
        ->select('tbl_debit_note_vendor_details.id as cus_id','tbl_debit_note_vendor_header.dnv_code as refrence_code',
        'tbl_debit_note_vendor_header.dnv_date as date','tbl_debit_note_vendor_details.post_reference as description',
        'tbl_debit_note_vendor_details.debit as debit','tbl_debit_note_vendor_details.credit as credit')
       ->whereBetween(DB::raw("(STR_TO_DATE(tbl_debit_note_vendor_details.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate])
       ->where('tbl_debit_note_vendor_details.gl_id',$this->type);
  
        $credit_cus_vender_details = DB::table('tbl_credit_note_detail')
       ->Join('tbl_credit_note_header', 'tbl_credit_note_detail.header_id', '=', 'tbl_credit_note_header.id')
       ->select('tbl_credit_note_detail.id as cus_id','tbl_credit_note_header.credit_code as refrence_code',
       'tbl_credit_note_header.credit_date as date','tbl_credit_note_detail.post_reference as description',
       'tbl_credit_note_detail.debit as debit','tbl_credit_note_detail.credit as credit')
        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_credit_note_detail.created_at,'%Y-%m-%d'))"),[$this->fromdate,$this->todate])
        ->where('tbl_credit_note_detail.gl_id',$this->type)
        ->unionAll($journal_details)
        ->unionAll($jv_reversal_details)
        ->unionAll($debit_cus_details)
        ->unionAll($credit_cus_details)
        ->unionAll($debit_cus_vender_details)
       // ->unionAll($credit_cus_vender_details)
        ->get();
        foreach($credit_cus_vender_details as $key => $final_statement){
            //dd($credit_cus_vender_details); 
            $final_data['cus_id'][$key] = $final_statement->cus_id;
            $final_data['refrence_code'][$key]  = $final_statement->refrence_code;
            $final_data['date'][$key]  = $final_statement->date;
            $final_data['description'][$key]  = $final_statement->description;
            $final_data['debit'][$key]  = $final_statement->debit;
            $final_data['credit'][$key]  = $final_statement->credit;
            $final_total_d += $final_statement->debit;	
            $final_total_c += $final_statement->credit;	
           
         }

         foreach($get_customer_details as $cust_details){
            // dd($cust_details); 
           // $final_data_cust['id'] = $cust_details->id; 
            $final_data_cust['cus'] = $cust_details->customer_name;
            $final_data_cust['address']  = $cust_details->address;
            $final_data_cust['city']  = $cust_details->city_name;
            $final_data_cust['country']  = $cust_details->country_name;
            
         }
        // dd($final_data_cust);
		   //dd($credit_cus_vender_details,$get_customer_details);
        return view('export.pdf.finance_customer_statement_export_pdf', ['header' => $credit_cus_vender_details] , ['details' => $get_customer_details] );
    } 
	 
 }

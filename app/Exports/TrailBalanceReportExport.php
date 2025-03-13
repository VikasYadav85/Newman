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
use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
use App\Models\CompanyModel;
use Session;

use PDF;
use Illuminate\Support\Facades\DB;
class TrailBalanceReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
    protected $fromdate1;
    protected $todate1;
    protected $selection_type1;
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
                   
                $event->sheet->getStyle('A10:M10')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				
							 
	 }
        ];
    }
	
    function __construct($fromdate1,$todate1,$selection_type1,$report_type1) {
        $this->fromdate1 = $fromdate1;
        $this->todate1 = $todate1;
        $this->selection_type1 = $selection_type1;
        $this->report_type1 = $report_type1;

		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
     {

            $company_name = CompanyModel::select('company_name')->where('id',Session::get('company_id'))->first();
           
            $fromdate =$this->fromdate1;
            $todate = $this->todate1;
            $type= $this->report_type1;
            
            $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();
              
            if($type==1)
            {
            
              $whole_sum_of_assets = 0;
              $sum_total_grp = 0;
              $sum_total_grp1 = 0;
              $total_credit = 0;
              $total_debit = 0;
              $total_glp_cr = 0;
              $total_glp_dr = 0;

      

        $credit_note_debit_details = DB::table('tbl_journal_entry_details')
                  ->select(DB::raw("SUM(credit) as credit"),DB::raw("SUM(debit) as debit"),'gl_id')->where('is_approve', '1')
                  ->whereBetween('created_at', [$fromdate, $todate])
                  ->groupBy('gl_id')                  
                  ->get(); 
           
            return view('export.report.trail_balance_report_export',compact('type','whole_sum_of_assets','sum_total_grp','sum_total_grp1','total_credit','total_debit','total_glp_cr','total_glp_dr','company_name','fromdate','todate','credit_note_debit_details'));

       } 
      elseif($type==0)
       {
       
                  $whole_sum_of_assets = 0;
                  $sum_opening_balance_value = 0;

                  $total_credit = 0;
                  $total_debit = 0;

                  $sum_total_grp = 0;
                  $debit = 0;
                  $credit = 0;
                  $total_glp_cr = 0;
                  $total_glp_cr1 = 0;
                  $total_glp_dr = 0;
                  $total_glp_dr1 = 0;
                  $total_sum_total_grp = 0;
                  $o_b_cr = 0;
                  $o_b_dr = 0;

                $group = DB::table('tbl_account_group as group')
                      ->leftjoin('tbl_account_sub_group as sub_group','group.id','sub_group.group_id')
                      ->leftjoin('tbl_gl_master','sub_group.id','tbl_gl_master.account_sub_group')
                      ->select('sub_group.sub_account_group','sub_group.id as subgroup_id','tbl_gl_master.id as gl_master_id')
                      ->where('group.status','active')
                      ->where('sub_group.status','active')
                      ->where('tbl_gl_master.status','active')
                      ->GroupBy('sub_group.id')
                      ->orderBy('sub_group.id')
                      ->get()->toArray();
             
	          return view('export.report.trail_balance_report_export',compact('type','whole_sum_of_assets','sum_opening_balance_value','total_credit','total_debit','sum_total_grp','debit','credit','total_glp_cr','total_glp_cr1','total_glp_dr','total_glp_dr1','o_b_cr','o_b_dr','total_sum_total_grp','group','company_name','fromdate','todate'));

            } 
  
    }
 }

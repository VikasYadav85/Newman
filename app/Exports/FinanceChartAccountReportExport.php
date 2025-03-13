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
class FinanceChartAccountReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $fromdate1;
	protected $todate1;
	protected $order_type1;
	protected $customer1;
	protected $warehouse1;
	protected $report_type1;

	public $agent_name     = array();
	
	public function drawings()
    {
         $get_data1 = DB::table('tbl_company')
            ->select('tbl_company.company_logo')
            ->first();
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        // $drawing->setPath(asset('storage/app/($get_data1->company_logo)'));
        $drawing->setPath(storage_path('app/' . $get_data1->company_logo));
        $drawing->setHeight(100);
        $drawing->setCoordinates('B1');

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
	
    function __construct($status1,$account_division2) {
        $this->status = $status1;
        $this->account_division2 = $account_division2;
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {


		$get_data1 = DB::table('tbl_gl_master as gl')
        ->leftJoin('tbl_account_group','gl.account_group','=','tbl_account_group.id')
        ->leftJoin('tbl_account_sub_group','gl.account_sub_group','=','tbl_account_sub_group.id')
        ->select(
            'gl.gl_code',
            'gl.account_division',
            'gl.gl_name',
            'gl.gl_type',
            'gl.status',
            'tbl_account_group.group_name',
            'tbl_account_sub_group.sub_account_group'
        );
        if($this->status == 2){
        $get_data1->where('gl.status','active');
        }
        if($this->status == 3){
        $get_data1->where('gl.status','inactive');
        }
        if ($this->account_division2) {
            $get_data1->where('gl.account_division', $this->account_division2);
        }
       
        $datas = $get_data1->orderBy('tbl_account_group.id','asc')->get()->all();



	    return view('export.report.finance_chart_account_report_export',compact('datas'));			    
    
    
    }
	
 }

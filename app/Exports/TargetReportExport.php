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
class TargetReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
 {
 
	protected $month_id1;
	protected $year_id1;
	protected $target_category1;
	protected $target_based_on1;
	protected $customer1;
	protected $salesman1;
	  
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
                $event-> sheet->mergeCells('A1:B5');
                   
                $event->sheet->getStyle('A6:K6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]
				 
				    
				]); 
				 
	 }
        ];
    }
	
    function __construct($month_id1,$year_id1,$target_category1,$target_based_on1,$customer1,$salesman1) {
           $this->month_id1 = $month_id1;
           $this->year_id1   = $year_id1;
           $this->target_category1 = $target_category1;
           $this->target_based_on1 = $target_based_on1;
           $this->customer1 = $customer1;
           $this->salesman1 = $salesman1;
     }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
     {
        $month =$this->month_id1;
        $year=$this->year_id1;
        $target_category=$this->target_category1;
        $target_based_on=$this->target_based_on1;
        $customer=$this->customer1;
        $salesman=$this->salesman1;
        $query = DB::table('tbl_route_invoice_header as invoice_header')
        ->select(DB::raw('SUM(invoice_details.total) as total_sale'),'tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_salesman.id')
        ->leftJoin('tbl_salesman', 'invoice_header.salesman_id', '=', 'tbl_salesman.id')
        ->leftJoin('tbl_route_invoice_details as invoice_details', 'invoice_header.id', '=', 'invoice_details.header_id');
    
        if ($month) {
            $query->whereMonth('invoice_header.created_at', $month);
        }
        
        if ($year) {
            $query->whereYear('invoice_header.created_at', $year);
        }
        
        if ($customer!=0) {
             
            $query->whereIn('invoice_header.customer_name', explode(",", $customer));
        }
        
        if ($salesman!=0) {

            $query->whereIn('invoice_header.salesman_id', explode(",", $salesman));
        }
        
        $get_data = $query->groupBy('invoice_header.salesman_id')->get();
    
    $query1 = DB::table('tbl_salesman_target_header as target_header')
        ->select(DB::raw('SUM(target_header.monthaly_target) as monthaly_target'),'tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_salesman.id')
        ->leftJoin('tbl_salesman', 'target_header.apply_on_salesman', '=', 'tbl_salesman.id');
    
        if ($month) {
            $query1->whereMonth('target_header.created_at', $month);
        }
        
        if ($year) {
            $query1->whereYear('target_header.created_at', $year);
        }
        
        if (!empty($target_category)) {
             
            $query1->where('target_header.target_category',$target_category);
        }
        
        if (!empty($target_based_on)) {

            $query1->where('target_header.target_based', $target_based_on);
        }
        if ($salesman!=0) {

            $query1->whereIn('target_header.apply_on_salesman', explode(",", $salesman));
        }
        if ($customer!=0) {

            $query1->whereIn('target_header.apply_on_distributor', explode(",", $customer));
        }
        $get_data1 = $query1->groupBy('target_header.apply_on_salesman')->get();

        $query2 = DB::table('tbl_salesman_target_header as target_header')
        ->select('target_details.lower_range','target_details.upper_range','target_details.commission_value')
        ->leftJoin('tbl_salesman_target_commission_details as target_details', 'target_header.id', '=', 'target_details.header_id');
    
        if ($month) {
            $query2->whereMonth('target_header.created_at', $month);
        }
        
        if ($year) {
            $query2->whereYear('target_header.created_at', $year);
        }
        
        if (!empty($target_category)) {
             
            $query2->where('target_header.target_category',$target_category);
        }
        
        if (!empty($target_based_on)) {

            $query2->where('target_header.target_based', $target_based_on);
        }
        if ($salesman!=0) {

            $query2->whereIn('target_header.apply_on_salesman', explode(",", $salesman));
        }
        if ($customer!=0) {

            $query2->whereIn('target_header.apply_on_distributor', explode(",", $customer));
        }
        $target_details = $query2->groupBy('target_header.apply_on_salesman')->get();

        $combined_data = [];

        foreach ($get_data as $data)
         {
                $total_sale = $data->total_sale;
                $salesman_id = $data->id;

                if (!isset($combined_data[$salesman_id])) {
                    $combined_data[$salesman_id] = ['salesman_code' => $data->salesman_code, 'salesman_name' => $data->salesman_name];
                }

                foreach ($target_details as $detail) {
                    if ($total_sale >= $detail->lower_range && $total_sale <= $detail->upper_range) {
                        $combined_data[$salesman_id]['commission_value'] = $detail->commission_value;
                        break;
                    }
                }
               $combined_data[$salesman_id]['total_sale'] = $total_sale;
                                    
         }

        foreach ($get_data1 as $data1)
         {
            $salesman_id = $data1->id;
            if (!isset($combined_data[$salesman_id]))
             {
                $combined_data[$salesman_id] = ['salesman_code' => $data1->salesman_code, 'salesman_name' => $data1->salesman_name];
             }
            $combined_data[$salesman_id]['monthaly_target'] = $data1->monthaly_target;
             
         }  
		 return view('export.report.target_report_export',compact('combined_data'));	
     }
              
		
     }

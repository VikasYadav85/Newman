<?php 

namespace App\Exports;

use App\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
//use Maatwebsite\Excel\Concerns\WithDrawings;
//use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Session;

class AssetMasterReportExport implements FromView,ShouldAutoSize,WithCustomStartCell,WithEvents
{ 
	 
	protected $asset_class1;
	protected $asset_category1;
	protected $asset_id1;
	protected $asset_status_id1;
	  
	public $agent_name     = array();
	
	
	
	public function startCell(): string
    {
        return 'A1';

    }
	
 public function registerEvents(): array
    {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event-> sheet->mergeCells('A1:O1');
                   
                $event->sheet->getStyle('A1:O1')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				 
	 }
        ];
    }   
	 
    function __construct($asset_class1,$asset_category1,$asset_id1,$asset_status_id1) {
        $this->asset_class = $asset_class1;
        $this->asset_category = $asset_category1;
        $this->asset_id = $asset_id1;
        $this->asset_status_id = $asset_status_id1; 
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
       {
		//dd($this->asset_class,$this->asset_category,$this->asset_id);
		
		$get_data=DB::table('tbl_asset_master')
		->select('tbl_asset_master.*','tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.serial_number','tbl_asset_master.model_number','tbl_asset_master.brand','tbl_asset_master.assigned_date','tbl_asset_master.manufacturer','tbl_asset_master.purchase_date','tbl_asset_master.purchase_cost','tbl_asset_master.deprecation_start_date','tbl_asset_master.accum_deprecation','tbl_asset_master.asset_life','tbl_asset_master.status','tbl_asset_class.asset_class_code','tbl_asset_class.asset_class_name','tbl_asset_category.asset_category_code','tbl_asset_category.asset_category_name','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
		->leftjoin('tbl_asset_class','tbl_asset_master.asset_class','=','tbl_asset_class.id')
		->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
		->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id')

		->whereIn('tbl_asset_master.asset_class',explode(",",$this->asset_class))
		->whereIn('tbl_asset_master.asset_category_id',explode(",",$this->asset_category))
		->whereIn('tbl_asset_master.id',explode(",",$this->asset_id))
		->whereIn('tbl_asset_master.id',explode(",",$this->asset_status_id))
		->get();

		 // dd($get_data);
		 $company_details = DB::table('tbl_company')
		 ->select('tbl_company.company_name')->where('tbl_company.id',Session::get('company_id'))->first();
	    return view('export.asset_master_report_export',compact('get_data','company_details'));	   		    
     
        }
	
 }


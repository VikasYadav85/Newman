<?php
namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
class OrderDropdownExport implements FromCollection,WithHeadings
  {

	protected $id;
	protected $order_date;

	function __construct($id,$order_date){
	
	  $this->order_date = $order_date;
	
	}

	public function headings():array
	{
				   
		return
		[
			
			'id',
			'order_number',
			'order_date',
			'customer_name'	,
			'customer_code'

		]; 
	}
	
	
	/*	public function drawings()
		  {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('abc.jpg'));
        $drawing->setHeight(150);
        $drawing->setCoordinates('F1');

        return $drawing;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
		$role=login_role_info();
		if($role->is_route_access==1){
                   			
			$get_data1 =DB::table('tbl_route_order_header')
			->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
			->select('tbl_route_order_header.id','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_customer.customer_name','tbl_customer.customer_code')
			->where('tbl_route_order_header.is_deliver', '=', '0')->whereIn('tbl_route_order_header.route_id',explode(",",$role->route_id))
			->where('tbl_route_order_header.status', '=', 'approved')
			->whereDate('tbl_route_order_header.created_at',$this->order_date)
			->get();
			
			
		}else{
			$get_data1 =DB::table('tbl_route_order_header')
			->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
			->select('tbl_route_order_header.id','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_customer.customer_name','tbl_customer.customer_code')
			->where('tbl_route_order_header.is_deliver', '=', '0')
			->where('tbl_route_order_header.status', '=', 'approved')
			->whereDate('tbl_route_order_header.created_at',$this->order_date) 
			->get();
		 
		}
		return $get_data1;
    }
	
}

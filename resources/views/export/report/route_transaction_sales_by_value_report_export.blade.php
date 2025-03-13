
<br>
<br>
<br>
<br>
<br>

<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
       <table class='table table-bordered' id='myTable' style='width:100%;'>
        <thead>
					<tr style="background:#25258e; color:white;">
						<th style='background:#25258e; color:white;'>Material Code</th>
						<th style='background:#25258e; color:white;' class='text-center'>Material Discription</th>
						<th style='background:#25258e; color:white;' class='text-center'>Currency</th>
						<th style='background:#25258e; color:white;' class='text-right'>Invoice Amount</th>
                        <th style='background:#25258e; color:white;' class='text-right'>Return Amount</th>
						<th style='background:#25258e; color:white;' class='text-right'>Sales Amount</th>
						 
					</tr>
				</thead>
	  
				<tbody>
				  @php 
				    $alltotal =0;
				    $allreturn =0;	
			        $final_data =0;
					$inv =0;
			        $ret =0;
			        $sale =0;
				  @endphp
				  
				  @if(count($get_sales_material_wise)>0)
				@foreach($get_sales_material_wise as $key=> $data)
				   <?php
				       
						$get_return_sales_material_wise=DB::table("tbl_return_sales_details as d")
							->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'item.id') 
							->leftjoin('tbl_material_master as item', 'd.material_id','=','item.id')
							->where('item.id',$data->id)
							->whereBetween('d.created_at', [$from, $to])
							->first();

							$inv=$data->net_amount + $data->vat;
							$ret=$get_return_sales_material_wise->net_amount+$get_return_sales_material_wise->vat;
                            $sale=abs(($inv)-($ret));
				   ?>
				<tr>
					<td class='font-weight-bold text-justify text-left'>{{$data->mat_code}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->material_name}} </td>
					<td class='font-weight-bold text-justify text-left'>{{$data->currency_notation}} </td>
					<td class='font-weight-bold text-justify text-right' style='text-align:right'>{{number_format($data->net_amount + $data->vat,2)}}</td>
					<td class='font-weight-bold text-justify text-right'>{{number_format($get_return_sales_material_wise->net_amount+$get_return_sales_material_wise->vat,2)}} </td>
					<td class='font-weight-bold text-justify text-right' style='text-align:right'>{{number_format($sale,2)}}</td>
					 
			   </tr>
			      @php  
				    $alltotal += $data->net_amount + $data->vat;	
					$allreturn   += $get_return_sales_material_wise->net_amount+$get_return_sales_material_wise->vat;	
				   $final_data=abs(($allreturn)-($alltotal));
				  @endphp
			@endforeach
				     <tr>
						<th class='font-weight-bold text-justify ' style='text-align:left' colspan='3'>Total</th>
						<th class='font-weight-bold text-justify ' style='text-align:right'>{{number_format($alltotal,2)}}</th>
                        <th class='font-weight-bold text-justify ' style='text-align:right'>{{number_format($allreturn,2)}}</th>
						<th class='font-weight-bold text-justify ' style='text-align:right'>{{number_format($final_data,2)}}</th>
					 </tr>
					  
					@else
					<tr>
                    <td class='font-weight-bold text-justify' style='text-align:center; color:red;' colspan='5'>No Data Found 
					</td>
					</tr>
					@endif
 

		</tbody>
	  <tfoot>
			</tfoot>
	</table>
<br>

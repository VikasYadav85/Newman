
<br>
<br>
<br>
<br>
<br>

<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
       <table class='table table-bordered' id='myTable' style='width:100%;'>
        <thead>
					<tr style="background:#25258e; color:white;">
						<th style='background:#25258e; color:white;'>Trip N0.</th>
						<th style='background:#25258e; color:white;' class='text-center'>Warehouse</th>
						<th style='background:#25258e; color:white;' class='text-center'>Route</th>
						<th style='background:#25258e; color:white;' class='text-center'>Trip Start Date</th>
						<th style='background:#25258e; color:white;' class='text-center'>Trip End Date</th>
						<th style='background:#25258e; color:white;' class='text-center'>Salesman Name</th>
						<th style='background:#25258e; color:white;' class='text-center'>Vehicle</th>
						<th style='background:#25258e; color:white;' class='text-center'>No. of Stock Load</th>
						<th style='background:#25258e; color:white;' class='text-center'>Total Load Stock </th>
						<th style='background:#25258e; color:white;' class='text-center'>Total Unload Stock</th>
						<th style='background:#25258e; color:white;' class='text-center'>Total Sales</th>
						<th style='background:#25258e; color:white;' class='text-center'>Total Collection</th>
						<th style='background:#25258e; color:white;' class='text-center'>Other Collection </th>
						<th style='background:#25258e; color:white;' class='text-center'>Total Expenses</th>
						<th style='background:#25258e; color:white;' class='text-center'>Total Credit</th>
						<th style='background:#25258e; color:white;' class='text-center'>Total Deposit</th>
						<th style='background:#25258e; color:white;' class='text-center'>Variance</th>
						<th style='background:#25258e; color:white;' class='text-center'>Variance in</th>
						<th style='background:#25258e; color:white;' class='text-center'>Trip Closure Status</th>

					</tr>
				</thead>
	  
				<tbody>
				 
				@foreach($get_data as $key=> $data)
					
				@php
				$total_sales=$final_array[$key][$data->trip_id]['load_total']-$final_array[$key][$data->trip_id]['unload_total'];
				$total_credit=$total_sales-$final_array[$key][$data->trip_id]['collection_total'];
				$total_deposite=$final_array[$key][$data->trip_id]['collection_total']+$final_array[$key][$data->trip_id]['collection_total']-$final_array[$key][$data->trip_id]['expense_total'];
				
				$status= $data->end_time=='' ? "Pending" : " Completed";
				
				@endphp
					
				<tr>
					<td class='font-weight-bold text-justify text-left'>{{$data->trip_code}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->warehouse_code}} - {{$data->warehouse_name}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->route_code}} - {{$data->route_name}}</td>
						
					<td class='font-weight-bold text-justify text-left'>{{date("d M Y g:i A", strtotime($data->start_time))}}</td>
						
					<td class='font-weight-bold text-justify text-left'>{{date("d M Y g:i A", strtotime($data->end_time))}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->salesman_code}} - {{$data->salesman_name}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->vehicle_number}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$final_array[$key][$data->trip_id]['load_count']}}</td>
				 
				    <td class='font-weight-bold text-justify text-left' style='text-align: right;'>{{number_format($final_array[$key][$data->trip_id]['load_total'])}}</td>

					<td class='font-weight-bold text-justify text-center' style='text-align: right;'>{{number_format($final_array[$key][$data->trip_id]['unload_total'])}}</td>
						
					<td class='font-weight-bold text-justify text-center' style='text-align: right;'>{{number_format($total_sales,2)}}</td>
					
					<td class='font-weight-bold text-justify text-center' style='text-align: right;'>{{number_format($final_array[$key][$data->trip_id]['collection_total'],2)}}</td>
					<td class='font-weight-bold text-justify text-center' style='text-align: right;'>{{number_format($final_array[$key][$data->trip_id]['collection_total'],2)}}</td>

					<td class='font-weight-bold text-justify text-center' style='text-align: right;'>{{number_format($final_array[$key][$data->trip_id]['expense_total'],2)}}</td>
					<td class='font-weight-bold text-justify text-center' style='text-align: right;'>{{number_format($total_credit,2)}}</td>
					<td class='font-weight-bold text-justify text-center' style='text-align: right;'>{{number_format($total_deposite,2)}}</td>
					<td class='font-weight-bold text-justify text-center'></td>
					<td class='font-weight-bold text-justify text-center'></td>
					
					<td class='font-weight-bold text-justify text-center' style='text-align: center;'>{{$status}}</td>

					
					
			   </tr>
			@endforeach
					
					
		</tbody>
	  <tfoot>
			</tfoot>
	</table>
<br>


<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Customer Code</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >1-90 Days</th>
			<th style="background:#25258e; color:white;" >91-180 Days</th>
			<th style="background:#25258e; color:white;" >181-270 Days</th>
			<th style="background:#25258e; color:white;" >271-360 Days</th>
			<th style="background:#25258e; color:white;" >Above 360 Days</th>
			<th style="background:#25258e; color:white;" >Total</th>
		  
		</tr> 
    </thead>   
	<tbody>
		@php
		  use App\Models\OutstandingModel;
	   @endphp
         @foreach ($outstanding as $record)
		   
			 <?php
				$currentTotal = 0;   
				$days91to180Total = 0;
				$days181to270Total = 0;
				$days271to360Total = 0;
				$above360Total = 0;
 
				$sum90details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					    ->where('customer_id', $record->customer_id)
					    ->whereBetween('created_at', [$last89Days, $today])
						->groupBy('customer_id')->get();
					 
				$sum91details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
				     ->whereBetween('created_at', [$days180Ago, $days91Ago])
					 ->groupBy('customer_id')
                     ->get(); 

				$sum181details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereBetween('created_at', [$days270Ago, $days181Ago])
					 ->groupBy('customer_id')
					 ->get();

				$sum271details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereBetween('created_at', [$days360Ago, $days271Ago])
					 ->groupBy('customer_id')
					 ->get();
				$sum361details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereDate('created_at','<=',$days361Ago)
					 ->groupBy('customer_id')
					 ->get();
               
					foreach ($sum90details as $sum90details_data) {
						 
						$currentTotal += $sum90details_data->total_invoice_amount;
					}
					foreach ($sum91details as $sum91details_data) {
						 
						$days91to180Total += $sum91details_data->total_invoice_amount;
					}
					foreach ($sum181details as $sum181details_data) {
						 
						$days181to270Total += $sum181details_data->total_invoice_amount;
					}
					foreach ($sum271details as $sum271details_data) {
						 
						$days271to360Total += $sum271details_data->total_invoice_amount;
					}
					foreach ($sum361details as $sum361details_data) {
						 
						$above360Total += $sum361details_data->total_invoice_amount;
					}
			  ?>
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_name}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($currentTotal,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days91to180Total,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days181to270Total,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($days271to360Total,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($above360Total,2)}}</td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->total_invoice_amount,2)}}</td>   
		     
        </tr>
		
		 @endforeach
 
	 </tbody>   
</table>
<br>

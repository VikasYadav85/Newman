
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
			<th style="background:#25258e; color:white;" >1-60 Days</th>
			<th style="background:#25258e; color:white;" >61-120 Days</th>
			<th style="background:#25258e; color:white;" >121-180 Days</th>
			<th style="background:#25258e; color:white;" >Above 180 Days</th>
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
				$days61to120Total = 0;
				$days121to180Total = 0;
				$above180Total = 0;
 
				$sum60details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
				->where('customer_id', $record->customer_id)
				->whereBetween('created_at', [$last60Days, $today])
				->groupBy('customer_id')->get();
			 
		$sum61details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
			 ->where('customer_id', $record->customer_id)
			 ->whereBetween('created_at', [$days120Ago, $days61Ago])
			 ->groupBy('customer_id')
			 ->get(); 

		$sum121details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
			 ->where('customer_id', $record->customer_id)
			 ->whereBetween('created_at', [$days180Ago, $days121Ago])
			 ->groupBy('customer_id')
			 ->get();

		$sum181details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
			 ->where('customer_id', $record->customer_id)
			 ->whereDate('created_at','<=',$days181Ago)
			 ->groupBy('customer_id')
			 ->get();
	   
			foreach ($sum60details as $sum60details_data) {
				 
				$currentTotal += $sum60details_data->total_invoice_amount;
			}
			foreach ($sum61details as $sum61details_data) {
				 
				$days61to120Total += $sum61details_data->total_invoice_amount;
			}
			foreach ($sum121details as $sum121details_data) {
				 
				$days121to180Total += $sum121details_data->total_invoice_amount;
			}
			foreach ($sum181details as $sum181details_data) {
				 
				$above180Total += $sum181details_data->total_invoice_amount;
			}
			  ?>
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_name}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($currentTotal,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days61to120Total,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days121to180Total,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($above180Total,2)}}</td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->total_invoice_amount,2)}}</td>   
		     
        </tr>
		
		 @endforeach
 
	 </tbody>   
</table>
<br>

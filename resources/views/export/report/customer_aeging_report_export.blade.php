
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
		@if($aeging1=='1') 
		 
			<th style="background:#25258e; color:white;" >Customer Code</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >1-30 Days</th>
			<th style="background:#25258e; color:white;" >31-60 Days</th>
			<th style="background:#25258e; color:white;" >61-90 Days</th>
			<th style="background:#25258e; color:white;" >Above 90 Days</th>
			<th style="background:#25258e; color:white;" >Total</th>
		 
		@elseif($aeging1=='2')
		 
			<th style="background:#25258e; color:white;" >Customer Code</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >1-60 Days</th>
			<th style="background:#25258e; color:white;" >61-120 Days</th>
			<th style="background:#25258e; color:white;" >121-180 Days</th>
			<th style="background:#25258e; color:white;" >Above 180 Days</th>
			<th style="background:#25258e; color:white;" >Total</th>
		 
		@else
		 
			<th style="background:#25258e; color:white;" >Customer Code</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >1-90 Days</th>
			<th style="background:#25258e; color:white;" >91-180 Days</th>
			<th style="background:#25258e; color:white;" >181-270 Days</th>
			<th style="background:#25258e; color:white;" >271-360 Days</th>
			<th style="background:#25258e; color:white;" >Above 360 Days</th>
			<th style="background:#25258e; color:white;" >Total</th>
		@endif

		</tr> 
    </thead> 
	<tbody>
		@php
		  use App\Models\OutstandingModel;
	   @endphp
         @foreach ($outstanding as $record)
		   
			 <?php
			 if($aeging1=='1') 
			 {
			 $currentTotal = 0;
			 $days31to60Total = 0;
			 $days61to90Total = 0;
			 $above90Total = 0;
 
			 $sum30details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereBetween('created_at', [$last30Days, $today])
					 ->groupBy('customer_id')->get();
				  
			 $sum31details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
				  ->where('customer_id', $record->customer_id)
				  ->whereBetween('created_at', [$days60Ago, $days31Ago])
				  ->groupBy('customer_id')
				  ->get(); 

			 $sum61details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
				  ->where('customer_id', $record->customer_id)
				  ->whereBetween('created_at', [$days90Ago, $days61Ago])
				  ->groupBy('customer_id')
				  ->get();

			 $sum91details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
				  ->where('customer_id', $record->customer_id)
				  ->whereDate('created_at','<=',$days91Ago)
				  ->groupBy('customer_id')
				  ->get();
			
				 foreach ($sum30details as $sum30details_data) {
					  
					 $currentTotal += $sum30details_data->total_invoice_amount;
				 }
				 foreach ($sum31details as $sum31details_data) {
					  
					 $days31to60Total += $sum31details_data->total_invoice_amount;
				 }
				 foreach ($sum61details as $sum61details_data) {
					  
					 $days61to90Total += $sum61details_data->total_invoice_amount;
				 }
				 foreach ($sum91details as $sum91details_data) {
					  
					 $above90Total += $sum91details_data->total_invoice_amount;
				 }
			 }
			elseif($aeging1=='2')
			 {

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

			 }
			else
			{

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

			}
			  ?>
	    <tr> 

		@if($aeging1=='1') 
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_name}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($currentTotal,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days31to60Total,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days61to90Total,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($above90Total,2)}}</td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->total_invoice_amount,2)}}</td>   
	    @elseif($aeging1=='2')
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_name}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($currentTotal,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days61to120Total,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days121to180Total,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($above180Total,2)}}</td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->total_invoice_amount,2)}}</td>
		@else
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$record->customer->customer_name}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($currentTotal,2)}} </td>
			<td class='font-weight-bold  text-right'>{{number_format($days91to180Total,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days181to270Total,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days271to360Total,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($above360Total,2)}}</td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->total_invoice_amount,2)}}</td>
		@endif
        </tr>
		
		 @endforeach
 
	 </tbody>   
</table>
<br>

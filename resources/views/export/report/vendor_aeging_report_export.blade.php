
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Vendor Code</th>
			<th style="background:#25258e; color:white;" >Vendor Name</th>
			<th style="background:#25258e; color:white;" >1-30 Days</th>
			<th style="background:#25258e; color:white;" >31-60 Days</th>
			<th style="background:#25258e; color:white;" >61-90 Days</th>
			<th style="background:#25258e; color:white;" >Above 90 Days</th>
			<th style="background:#25258e; color:white;" >Total</th>
		  
		</tr> 
    </thead> 
	<tbody>
		@php
		  use App\Models\PurchaseOutstandingModel;
	   @endphp
         @foreach ($outstanding as $record)
		   
			 <?php
			$currentTotal = 0;
			$days31to60Total = 0;
			$days61to90Total = 0;
			$above90Total = 0;
 
			$sum30details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
					->where('supplier_id', $record->supplier_id)
					->whereBetween('created_at', [$last30Days, $today])
					->groupBy('supplier_id')->get();
				 
			$sum31details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
				 ->where('supplier_id', $record->supplier_id)
				 ->whereBetween('created_at', [$days60Ago, $days31Ago])
				 ->groupBy('supplier_id')
				 ->get(); 

			$sum61details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
				 ->where('supplier_id', $record->supplier_id)
				 ->whereBetween('created_at', [$days90Ago, $days61Ago])
				 ->groupBy('supplier_id')
				 ->get();

			$sum91details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
				 ->where('supplier_id', $record->supplier_id)
				 ->whereDate('created_at','<=',$days91Ago)
				 ->groupBy('supplier_id')
				 ->get();
		   
				foreach ($sum30details as $sum30details_data) {
					 
					$currentTotal += $sum30details_data->invoice_amount;
				}
				foreach ($sum31details as $sum31details_data) {
					 
					$days31to60Total += $sum31details_data->invoice_amount;
				}
				foreach ($sum61details as $sum61details_data) {
					 
					$days61to90Total += $sum61details_data->invoice_amount;
				}
				foreach ($sum91details as $sum91details_data) {
					 
					$above90Total += $sum91details_data->invoice_amount;
				}
			  ?>
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$record->supplier->supplier_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$record->supplier->supplier_name}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($currentTotal,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days31to60Total,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($days61to90Total,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($above90Total,2)}}</td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->invoice_amount,2)}}</td>   
		     
        </tr>
		
		 @endforeach
 
	 </tbody>   
</table>
<br>

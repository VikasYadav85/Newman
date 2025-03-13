
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Sr.No</th>
			<th style="background:#25258e; color:white;" >Transaction No</th>
			<th style="background:#25258e; color:white;" >Transaction Date</th>
			<th style="background:#25258e; color:white;" >Transaction Type</th>
			<th style="background:#25258e; color:white;" >Amount</th>
			<th style="background:#25258e; color:white;" >Status</th>
		  
		</tr> 
    </thead> 
	<tbody>
		 
         @foreach ($jouirnal as $key => $jouirnal_data)
		   
			 <?php
			 if($transaction=='debit'){
                 $amount=$jouirnal_data->debit;
                 $type="Debit";
			  }
			  if($transaction=='credit'){
				$amount=$jouirnal_data->credit;
				$type="Credit";

			  }
			  $reconcileValue = $jouirnal_data->is_reconcile == 1 ? 1 : 0;
			  if($reconcileValue==1){
                $cons='Consiled';
				$total+=$amount;

			  }else if($reconcileValue==0){
				$cons='Pending';
				$pending+=$amount;

			  }
			  ?>
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$key + 1}}</td>
		    <td class='font-weight-bold  text-left'>{{$jouirnal_data->journal_code}}</td>
			<td class='font-weight-bold  text-left'>{{$jouirnal_data->journal_date}} </td>
		    <td class='font-weight-bold  text-left'>{{$type}} </td>
		    <td class='font-weight-bold  text-right' style="text-align: right; font-weight: bold;" >{{number_format($amount,2)}} </td>   
		    <td class='font-weight-bold  text-right' style="text-align: right; font-weight: bold;" >{{$cons=='Consiled' ? 'Reconciled': $cons}}</td>   
		     
        </tr>
		
		 @endforeach

	     <tr>
			<th style="background:#00EABD;  text-align: right; font-weight: bold;" colspan='5' >Total Reconciled </th> 
			<th style="background:#00EABD; font-weight: bold; text-align: right;">{{number_format($total,2)}}</th> 
        </tr> 
		<tr>
			<th style="background:#F1FB09;  text-align: right; font-weight: bold;" colspan='5' >Total Pending </th> 
			<th style="background:#F1FB09; font-weight: bold; text-align: right;">{{number_format($pending,2)}}</th> 
        </tr> 
	 
	 </tbody>   
</table>
<br>

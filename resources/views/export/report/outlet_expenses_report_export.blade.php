
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Expense Date</th>
			<th style="background:#25258e; color:white;" >Expense No</th>
			<th style="background:#25258e; color:white;" >Expense Type</th>
			<th style="background:#25258e; color:white;" >Expense Description</th>
			<th style="background:#25258e; color:white;" >Expense Amount</th>
			<th style="background:#25258e; color:white;" >Approve By</th>
			<th style="background:#25258e; color:white;" >Approved Date</th>
			<th style="background:#25258e; color:white;" >Status</th>
			 
		</tr> 
    </thead> 
	 <tbody> 
 
	  @foreach($final_data['expense_date'] as $item_id => $expensdate)
	 <?php
	  $payment_status1="Approved";
	 ?>
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{date("d M Y",strtotime($expensdate))}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['expense_no'][$item_id]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['expense_name'][$item_id]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['comment'][$item_id]}}</td>
		    <td class='font-weight-bold  text-left' style="text-align: right;">{{number_format($final_data['expense_amount'][$item_id],2)}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['first_name'][$item_id]}}</td>
		    <td class='font-weight-bold  text-left'>{{ date("d M Y g:i A",strtotime($final_data['created_at'][$item_id]))}}</td>
		    <td class='font-weight-bold  text-left'>{{$payment_status1}}</td>  
        </tr> 
    @endforeach    
	   <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='4' >Total Sales </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th>
        </tr>
	
	 </tbody>   
</table>
<br>

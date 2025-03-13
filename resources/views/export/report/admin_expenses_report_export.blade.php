
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
			<th style="background:#25258e; color:white;" >Expense Date</th>
			<th style="background:#25258e; color:white;" > Expense No.</th>
			<th style="background:#25258e; color:white;" >Expense Type </th>

			<th style="background:#25258e; color:white;" >Expense Description </th>
			<th style="background:#25258e; color:white;" > Expense Amount</th>
			<th style="background:#25258e; color:white;" >Approve By</th>
			<th style="background:#25258e; color:white;" >Approved Date </th>
			<th style="background:#25258e; color:white;" >Status</th>


		</tr>
		
    </thead>

	<tbody>



	@foreach($agent_id as $agent)

	    <tr>

			<td class='font-weight-bold  text-left'>{{date("d M Y",strtotime($expense_date[$agent]))}}</td>
		    <td class='font-weight-bold  text-left'>{{$expense_no[$agent]}} - {{$expense_code[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$expense_name[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{ucfirst($comment[$agent])}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($expense_amount[$agent],2)}}</td>
		    <td class='font-weight-bold  text-left'>{{ucfirst($user_name[$agent])}}</td>
		    <td class='font-weight-bold  text-left'>{{date("d M Y g:i A",strtotime($date[$agent]))}}</td>
		    <td class='font-weight-bold  text-left'>Approved</td>

    	</tr>

	@endforeach


	
	 </tbody>   
</table>
<br>

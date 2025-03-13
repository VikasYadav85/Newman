
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Expense No.</th>
			<th style="background:#25258e; color:white;" >Expense Date</th>
			<th style="background:#25258e; color:white;" >Description </th>
			<th style="background:#25258e; color:white;" >Car Parking</th>
			<th style="background:#25258e; color:white;" >Airtime</th>
			<th style="background:#25258e; color:white;" >Mobile Data</th>
			<th style="background:#25258e; color:white;" >Facilitation</th>
			<th style="background:#25258e; color:white;" >ETC</th>
			 
		</tr> 
    </thead> 
	 <tbody> 
	               
 
	  @foreach($get_data as $key => $route)  
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$route->expense_no}}</td>
		    <td class='font-weight-bold  text-left'>{{date("d M Y",strtotime($route->expense_date))}}</td>
			<td class='font-weight-bold  text-left'>{{ucfirst($route->comment)}}</td>
			 @if ($route->expense_type == 8)
		    <td class='font-weight-bold  text-left' style="font-weight- bold; text-align: right;">{{number_format($route->expense_amount,2) }}</td>
@else		
	<td class='font-weight-bold  text-left' style="font-weight- bold; text-align: right;">0.00 </td>
		    @endif
			 @if ($route->expense_type == 11)
		    <td class='font-weight-bold  text-left' style="font-weight- bold; text-align: right;">{{number_format($route->expense_amount,2) }}</td>
@else		
	<td class='font-weight-bold  text-left' style="font-weight- bold; text-align: right;"> 0.00</td>
		    @endif
			@if ($route->expense_type ==  '')
		    <td class='font-weight-bold  text-left' style="font-weight- bold; text-align: right;">{{number_format($route->expense_amount,2) }}</td>
@else		
	<td class='font-weight-bold  text-left' style="font-weight-bold; text-align: right;"> 0.00</td>
		    @endif
			@if ($route->expense_type ==  '') 
		    <td class='font-weight-bold  text-left' style="font-weight- bold; text-align: right;">{{number_format($route->expense_amount,2) }}</td>
@else		
	<td class='font-weight-bold  text-left' style="font-weight- bold; text-align: right;"> 0.00</td>
		    @endif
			@if ($route->expense_type != 8 && $route->expense_type != 11)
		    <td class='font-weight-bold  text-left' style="font-weight-bold; text-align: right;">{{number_format($route->expense_amount,2) }}</td>
@else		
	<td class='font-weight-bold  text-left' style="font-weight-bold; text-align: right;">0.00 </td>
		    @endif
			 
        </tr>
  
    @endforeach    
	   <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='3' >Total </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th>
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total_air,2)}}</th>
			<th style="background:#d27979; font-weight: bold; text-align: right;"> 0.00</th>
			<th style="background:#d27979; font-weight: bold; text-align: right;"> 0.00</th>
			<th style="background:#d27979; font-weight: bold; text-align: right;" colspan=''>{{number_format($final_total_etc,2)}}</th>
        </tr>
	
	 </tbody>   
</table>
<br>

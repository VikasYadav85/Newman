
<br>
<br>
<br>
<br>
<br>
<link src="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
<table>
    <thead>
	  <tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Salesman</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Total Sales</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Total Commision</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Commision Value</th>
     </tr>
	</thead>
	 
	<tbody>
       
    @foreach($combined_data as $key=>$details)
        
        <?php
              $salesman_code=$details['salesman_code'] ?? '';
              $salesman_name=$details['salesman_name'] ?? '';
              $total_sale=$details['total_sale'] ?? 0;
              $monthly_target=$details['monthaly_target'] ?? 0;
              $commission_value=$details['commission_value'] ?? 0;
        ?>  
        <tr>
            <td class='font-weight-bold text-left'>{{$salesman_code}} - {{$salesman_name}}</td>
            <td class='font-weight-bold text-left'>{{number_format($total_sale,2)}}</td>
            <td class='font-weight-bold text-left'>{{number_format($monthly_target,2)}}</td>
            <td class='font-weight-bold text-right'>{{$commission_value}}</td>
             
        </tr>
    @endforeach
</tbody>
   
</table>
<br>

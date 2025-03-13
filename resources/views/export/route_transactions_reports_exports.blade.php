<br>
<br>
<br>
<br>
<br>

<table>
    <thead>
    <tr>
	                    <th >Customer Code</th>
						<th>Customer Name</th>
						<th >Credit Limit</th>
						<th >Credit Days</th>
						<th >Utilized CL</th>
						<th>Remaining CL % Of Utilization</th>
    
    </tr>
    </thead>
    <tbody>
	 
		@foreach($customer_report as $customer_reports)
		
		@php
		if($customer_reports->credit_limit <= '0')
		{
			
		$creditlimit='0.00';
		}	
		else
		{
		$creditlimit=$customer_reports->credit_limit;
		
		}
		if($customer_reports->total==0)
		{
			$total='0.00';
		}
		else
		{
			$total=$customer_reports->total;
		}
		if($customer_reports->credit_days==0)
		{
			$credit_days='0';
		}
		else
		{
			$credit_days=$customer_reports->credit_days;
		} 
		$persent='0.00';
		$formattedNum1='0.00';
		if($creditlimit > '0' && $total > '0'  )
		{
		
		$persent= $total*100 /$creditlimit ; 
		$formattedNum1 = number_format($persent, 2);
		}
		@endphp
    
        <tr>
            <td>{{$customer_reports->customer_code}}</td>
            <td>{{$customer_reports->customer_name}}</td>
            <td>{{$creditlimit}}</td>
            <td>{{$credit_days}}</td>
            <td>{{$total}}</td>
            <td>{{$formattedNum1}}%</td>
            
        </tr>
   @endforeach
    </tbody>
</table>


         

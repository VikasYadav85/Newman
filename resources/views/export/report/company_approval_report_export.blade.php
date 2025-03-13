
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
         
			<th style="background:#25258e; color:white;" >Customer</th>
			<th style="background:#25258e; color:white;" > Customer Type</th>
			<th style="background:#25258e; color:white;" > Route</th>
			<th style="background:#25258e; color:white;" >City</th>
			<th style="background:#25258e; color:white;" >Approved Status</th>
		  
		</tr> 
    </thead> 
	<tbody>
 
	        @foreach($get_data as $data)
                <tr>
                    <td class="font-weight-bold text-justify text-left">
                        {{ $data->customer_code }} - {{ ucfirst($data->customer_name) }}
                    </td>
                    <td class="font-weight-bold text-justify text-left">
                        {{ $data->customer_type_code }} - {{ ucfirst($data->customer_type_name) }}
                    </td>
                    <td class="font-weight-bold text-justify text-left">
                        {{ $data->route_code }} - {{ ucfirst($data->route_name) }}
                    </td>
                    <td class="font-weight-bold text-justify text-left">
                        {{ $data->city_code }} - {{ ucfirst($data->city_name) }}
                    </td>
                    <td class="font-weight-bold text-justify text-left">
                        {{ ucfirst($data->approval_status) }}
                    </td>
                </tr>
            @endforeach
	  
	 </tbody>   
</table>
<br>

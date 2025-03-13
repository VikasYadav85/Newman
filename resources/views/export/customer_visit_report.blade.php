
<br>
<br>
<br>
<br>
<br>
  
   <table  >
   <thead>
      <tr style="background:#25258e; color:white;">  
         <th style="background:#25258e; color:white;"> Date Time</th> 
         <th style="background:#25258e; color:white;"> Route</th> 
         <th style="background:#25258e; color:white;"> Customer Name</th> 
         <th style="background:#25258e; color:white;"> Salesman Name</th> 
         <th style="background:#25258e; color:white;"> Distributor</th> 
         <th style="background:#25258e; color:white;"> Start Time</th> 
         <th style="background:#25258e; color:white;"> End Time</th> 
         <th style="background:#25258e; color:white;"> Time Spent</th> 
         <th style="background:#25258e; color:white;"> Distance(m)</th> 
      </tr>
</thead>
<tbody> 
  
@foreach($final_array as $data) 

<tr>
   <td class='font-weight-bold  text-left'>{{$data['date_time']}}</td>
   <td class='font-weight-bold  text-left'>{{$data['route']}}</td> 
   <td class='font-weight-bold  text-left'>{{$data['customer_name']}}</td> 
   <td class='font-weight-bold  text-left'>{{$data['salesman_name']}}</td> 
   <td class='font-weight-bold  text-left'>{{$data['distributor']}}</td> 
   <td class='font-weight-bold  text-left'>{{$data['start_time']}}</td> 
   <td class='font-weight-bold  text-left'>{{$data['end_time']}}</td> 
   <td class='font-weight-bold  text-left'>{{$data['time_spent']}}</td> 
   <td class='font-weight-bold  text-left'>{{$data['distance']}}</td> 
</tr>
@endforeach
	 
</tbody>
 
</table>
<br>

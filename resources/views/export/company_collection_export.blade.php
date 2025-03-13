<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
	    <th>Collection Number</th>
        <th>Customer Type</th>

        @if($header[0]->customer_type_id==2)
        <th>Distributor</th>
        @endif

        <th>Customer </th>
        <th>Warehouse </th>
        

        
        <th>Collection Type</th>
        <th>Collection Date</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            
            <td>{{$header[0]->collection_number}}</td>
            <td>{{$header[0]->customer_type_id==1? 'Manufacturer':'Distributor'}}</td>

            @if($header[0]->customer_type_id==2)
            <td>{{$header[0]->dist_code}} - {{ucfirst($header[0]->dist_name)}}</td>
            @endif

            <td>{{$header[0]->customer_code}} - {{ucfirst($header[0]->customer_name)}}</td>
            <td>{{$header[0]->warehouse_code}} - {{ucfirst($header[0]->warehouse_name)}}</td>
            

            
            <td>{{$header[0]->collection_type == 1 ? "Cash" :($header[0]->collection_type == 2 ? "Cheque" :($header[0]->collection_type == 3 ? "Transfer" :($header[0]->collection_type == 4 ? "Credit Note" : "Advance Payment")))}}</td>
            <td>{{date("d M Y", strtotime($header[0]->created_at))}}</td>
        </tr>
   
    </tbody>
</table>
<br>

         <table>
		 
			<tr>
				<th>Invoice Number</th>
				<th>Outstanding Debit</th>
				<th>Outstanding Credit</th>
				<th>Paid Amount</th>
				<th>Credit Amount</th>
				
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->invoice_no}}</td>
				<td>{{number_format($details1->outstanding_dr,2)}}</td>
				<td>{{number_format($details1->outstanding_cr,2)}}</td>
				<td>{{number_format($details1->paid_amt,2)}}</td>	
				<td>{{number_format($details1->credit_amt,2)}}</td>	
			 </tr>
			@endforeach
		</table>
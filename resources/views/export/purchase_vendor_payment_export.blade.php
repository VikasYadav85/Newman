<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
      <tr>
        <th>Order Type </th>
        <th>Vendor Payment Number</th>
		<th>Payment Type</th>
		@if($header[0]->collection_type=='1')
		 <th>Date</th>
   	    @endif
		 @if($header[0]->collection_type=='2')
		  <th> Cheque Number  </th>
		  <th> Cheque Date   </th>
		  <th> Date   </th>
		  @endif
		   @if($header[0]->collection_type=='3')
			<th>Bank Name </th>
            <th>Account Number  </th>
            <th>Branch Name </th>	
             <th> Date   </th>			
            @endif
      </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->order_type==1? 'Manufacturer':'Other Order'}}</td>
            <td>{{$header[0]->vendor_payment_code}}</td> 
            <td>{{$header[0]->collection_type==1?'Cash':($header[0]->collection_type==2?'Cheque':'  Transfer')}}</td> 
			@if($header[0]->collection_type=='1')
				<td>{{date("d M Y",strtotime($header[0]->created_at))}}</td>
			@endif
			 @if($header[0]->collection_type=='2')
				  <td>{{$header[0]->cheque_no}}</td>
				   <td>{{date("d M Y",strtotime($header[0]->cheque_date))}}</td>
				   <td>{{date("d M Y",strtotime($header[0]->created_at))}}</td>
				    @endif 
				  @if($header[0]->collection_type=='3')
				     <td>{{$header[0]->bank_name}}</td>
				    <td>{{$header[0]->account_no}}</td>
				    <td>{{$header[0]->branch_name}}</td>
				    <td>{{date("d M Y",strtotime($header[0]->created_at))}}</td>
				   @endif
        </tr>
   
    </tbody>
</table>
<br> 
         <table>
		 
			<tr>
				<th>Invoice Number</th>
				<th>Total Outstanding</th>
				<th>Remaining Outstanding</th>
				<th>Currently Paid Amount</th> 
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->invoice_number}}</td>
				<td>{{number_format($details1->total_outstanding,2)}}</td>
				<td>{{number_format($details1->outstanding_amt,2)}}</td>
				<td>{{number_format($details1->paid_amount,2)}}</td>
				 
	       </tr>
			@endforeach
		</table>
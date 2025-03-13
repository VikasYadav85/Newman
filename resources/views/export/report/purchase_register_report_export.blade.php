
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Purchase Order</th>
			<th style="background:#25258e; color:white;" >Purchase Date</th>
			<th style="background:#25258e; color:white;" >Vendor Name</th>
			<th style="background:#25258e; color:white;" >Vendor Type</th>
			<th style="background:#25258e; color:white;" >Material</th>
			<th style="background:#25258e; color:white;" >UOM</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Order Qty</th>
			<th style="background:#25258e; color:white;" >GRN Qty</th>
			<th style="background:#25258e; color:white;" >Pending Qty</th>
			 
		</tr> 
    </thead> 
	<tbody> 
	    
         @foreach ($purchase as $record)
		   
			 <?php
			   $purchase_details = DB::table('tbl_good_receipt_note_header as grn')
			   ->select(DB::raw('SUM(grn_details.quantity) as grn_quantity'))
			   ->leftJoin('tbl_good_receipt_note_details as grn_details', 'grn.id', '=', 'grn_details.header_id')
			   ->where('grn.purchase_order_id', $record->id)
			   ->groupBy('grn_details.material_id')
			   ->get();
			   $grn_qty=0;
			 foreach($purchase_details as $purchase_details_data)
			  {
				$grn_qty +=$purchase_details_data->grn_quantity;
			  }
			
			  $pending=$record->quantity - $grn_qty;
			  ?>
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$record->purchase_order_number}}</td>
		    <td class='font-weight-bold  text-left'>{{date("d-m-Y",strtotime($record->created_at))}}</td>
			<td class='font-weight-bold  text-left'>{{$record->supplier_name}} </td>
		    <td class='font-weight-bold  text-left'>{{$record->supplier_type_name}} </td>
		    <td class='font-weight-bold  text-left'>{{$record->material_name}} </td>   
		    <td class='font-weight-bold  text-left'>{{$record->unit_notation}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->unite_price,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($record->quantity,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format($grn_qty,2)}} </td>   
		    <td class='font-weight-bold  text-right'>{{number_format(abs($pending),2)}} </td>   
		     
        </tr>
		
		 @endforeach
  
	 </tbody>   
</table>
<br>

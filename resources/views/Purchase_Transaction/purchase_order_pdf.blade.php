<!doctype html>
<html lang="en">
<body>
<head>
</head>
<img src="{{asset('/public/images/logos/elitesotlab.png')}}"   alt="Elite SoftLab width="120" height="50">

 <table style="border-collapse: collapse; width:100%" >
	 <tr style="with:80%;">
		<td>	 
		  <strong> Supplier  :  </strong> {{$get_data->supplier_code}} - {{$get_data->supplier_name}}
		</td>
		 <td> 
		  <strong> Tin No : </strong> {{$get_data->tin_no}} 
		 </td>
     </tr>
	 <br>
	 <tr>
		<td> 
		  <strong> Delivery Date : </strong> {{$get_data->delivery_date}}
		</td> 
	    <td> 
		 <strong>Remark : </strong>  {{$get_data->remark}}
	    </td>
	 </tr>
   </table>
     <br>	    
       <div style="float:right; color: red;"> 
		<strong> Purchase Code: #{{$get_data->purchase_order_number}} </strong>
	   </div>   
			
	<br><br>
		<table style="border-collapse: collapse; width:100%" border="1px solid">
		  <thead>
			<tr>
				<th style="width:15%; text-align: center;">Material </th>
				<th style="width:13%; text-align: center;">UOM</th>
				<th style="width:10%; text-align: center;">Qty</th>
				<th style="width:10%; text-align: center;">Unit Price</th>
				<th style="width:10%; text-align: center;">Discount</th>
				<th style="width:10%; text-align: center;">Vat</th>
				<th style="width:12%; text-align: center;">Net Amount</th>
				<th style="width:20%; text-align: center;">Total</th>     
			</tr>
		
		 <tbody id="dynmic_row">
		  
		  @foreach($get_data_details as $details)
		   
		    <tr id="row_0">
			
			<td style="width: 15%;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->mat_code}} - {{$details->material_name}} 
			 </label>
			</td>
			
			<td id="uitem_0"   style="width: 13%;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
									
		    <td id="qitem_0">
		     <label readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
		     </label>
		    </td>
		
		    <td id="pitem_0">
		     <label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unite_price,2)}}
		      </label>
		    </td>
		
			<td id="ditem_0">
			 <label value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details->discount,2)}}
			 </label>
			</td>
			
			<td id="vitem_0">
			 <label value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details->vat,2)}}
			 </label>
			</td>
			 
			<td id="naitem_0">
			 <label value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount">{{number_format($details->net_amount,2)}}
			 </label>
			</td>
			
			<td id="titem_0">
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->total,2)}}
			 </label>
			</td>
			
	        </tr>
			
				   
		   @endforeach
			
		  </tbody>
	     </thead>
        </table>
       <br>
	   <table style="width: 40%; float:right;">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded" style="width: 50%; background-color: #dfe2e8;"><strong>Gross Amount:</strong></td>
            <td id="gross_amount_total" style="width: 50%;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_gross,2)}}</td>
          </tr>
          <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8;"><strong>VAT Amount:</strong></td>
            <td id="vat_amount_total"  style="width: 50%;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_vat,2)}}</td>
          </tr> 
		  
		  <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8;"> <strong>Net
             Amount:</strong></td>
            <td id="vat_amount_total"  style="width: 50%;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->net_total_amount,2)}}</td>
          </tr> 
		  <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8;"><strong>Discount:</strong></td>
            <td style="width: 50%;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_discount,2)}}  <span class="font-weight-bold ml-1" id="discount_amount_total"></span></td>
          </tr> 
           <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8;"><strong>Invoice Total:</strong></td>
            <td id="invoice_amount_total"  style="width: 50%;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_invoice_value,2)}}</td>
          </tr> 
          </table> 
	    <!--container-->
	 <br><br>
     
</body>    <!--app-main__outer-->
</html>

		   
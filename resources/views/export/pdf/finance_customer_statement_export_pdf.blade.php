<!doctype html>
<html lang="en">

<head>
  <style>
    .float-container { 
    
     } 

  .float-child {
    width: 46%;
    float: left;
    padding: 20px;
	 
    
   }
   
   .float-container2 {
      border: 3px solid #fff;
       padding: 20px;
     }

  .float-child2 {
     width: 40%;
	 
     float: left;
     border: 1px solid ;
   }
   th:last-child {
  align: right;
}

th:last-child {
	text-align: right;
}
.table{
  align: right;
}
   
  </style>
</head>
<body>
         
		 <div> <center><h1 style="color: blue; "><u>CUSTOMER</u> <u> STATEMENT</u></h1> </div>
		 <br>
 <div><b style="font-size:16px; text-align: left;">CUSTOMER'S NAME & ADDRESS</b></div> 
 <br>  
    <table style="width:120%;"> 
		<td style=" align: left;">  
			<table style="border-collapse: collapse; width:100%;height:200px;  border:2px solid; ">
				<tr  bgcolor="white">
					<td>
						<table style="border-collapse: collapse; width:100%; min-height:143px; border: 0px solid; ">
							<tr  bgcolor="white">  
								<td>        
								@foreach($get_customer_details as $details)
									<table> 
										<tr><td style="font-size:13px; text-align: left;" ><strong>Customer Name</strong> <b>: </b><span style="font-size: 12px; ">{{ucfirst($details->customer_name)}}</span></td></tr>
										<tr><td style="font-size:13px; text-align: left;"><strong style="margin-right: 45px;">Address </strong><b>: </b><span style="font-size: 12px; ">{{ucfirst($details->address)}}</span></td></tr>  
										<tr><td style="font-size:13px; text-align: left;"><strong style="margin-right: 33px;">Telephone </strong><b>: </b><span style="font-size: 12px; ">{{ucfirst($details->customer_contact_no)}}</span></td></tr>
										<tr><td style="font-size:13px; text-align: left;"><strong style="margin-right: 56px;">Email </strong><b>: </b><span style="font-size: 12px; ">{{ucfirst($details->email)}}</span></td></tr>
									 	
									</table> 
									@endforeach 
								</td> 
							</tr><br>
						</table> 
					</td> 
				</tr>    
        	</table>   
		</td>
		<td style=" align: right;" class="td:last-child">
			<table style="border-collapse: collapse; width:70%; height:200px; border:2px solid; margin-left: 25px;">
				<tr bgcolor="white">
					<td> 
						<table style="border-collapse: collapse; height:100px; width:100%;  border: 0px solid;  align: right;"> 
							<tr bgcolor="white">
								<td style=" align: right;"> 
									@foreach($get_customer_details as $details_company)
									<table style=" width:100%; height: 119px;"> 
										<tr> <th style="font-size:12px; text-align: left;" class="th:last-child">{{ucfirst($details->company_name)}}</th></tr>
										<tr><th style="font-size:12px; text-align: left;">{{ucfirst($details->company_add)}} </th></tr>
										<tr><th style="font-size:12px; text-align: left;"> {{ucfirst($details->ci_name)}}, {{ucfirst($details->cou_name)}}, {{ucfirst($details->pincode)}}</th></tr>
										<tr><td style="font-size:13px; text-align: left;"><strong style="margin-right: 19px;">Tel</strong> <b>:</b> <span style="font-size:12px;"> {{ucfirst($details->contact_no)}}</span></td> </tr>
										<tr><td style="font-size:13px; text-align: left;"><strong>E-mail</strong> <b>:</b> <span  style="font-size:12px;">{{ucfirst($details->email_id)}}</span></td></tr>
										<tr><td style="font-size:13px; text-align: left;"><strong>Tin No</strong> <b>:</b> <span style="font-size:12px;">{{ucfirst($details->company_tin_no)}}</span></td></tr>	 
									</table> 
									@endforeach          
								</td>   
							</tr><br> 
						</table>   
					</td>
				</tr> 
			</table>
			<div style="margin-top:-50px;">
	  		<b style="font-size:12px; text-align: right;"></b></div>
	    </td> 
    </table> 
	 
   @if (isset($final_data['formdate'])) 
   <div style="margin-top:-30px;">
    <b style="font-size:13px;">From Date: </b>
	<p style="font-size:12px;  margin: -16px 0 0 72px;"> {{date("d-m-Y", strtotime($final_data['formdate']))}}</p> 
     </div>  
	<div style="margin-top:-19px;">
	  <b style="font-size:13px; margin: -16px 0 0 139px;">To Date: </b>
	  <p style="font-size:12px; margin: -16px 0 0 191px;"> {{date("d-m-Y", strtotime($final_data['todate']))}}</p>
	</div> 
	@endif   
	<br>       
		<table style="border-collapse: collapse; width:101%;" border="1px solid">
		  <thead>
			 <tr style="background-color:black;">
				<th style="width:14%; text-align: ; color:white; font-size: 13px;" >Transaction No</th>
				<th style="width:17%; text-align: ;color:white; font-size: 13px;"  >Transaction Date</th> 
				<th style="width:22%; text-align: ; color:white; font-size: 13px;" >Description</th>
				<th style="width:12%; text-align: right; color:white; font-size: 13px;"  >Debit</th>
				<th style="width:12%; text-align:right ; color:white; font-size: 13px;" >Credit</th>
				<th style="width:16%; text-align: right; color:white; font-size: 13px;"  >Balance</th> 
				<th style=" text-align: left; color:white; font-size: 13px;" >B Type</th> 
			 </tr>
		  </thead>
			<tbody id="dynmic_row">
   
			@php 
				$total_credit=0;
				$total_debit=0;
				$clb=0; 
				$opening_balance=0;
				$accounttype= ''; 
			@endphp

			@if($opening_balance1!='') 
                     @php $opening_balance=$opening_balance1->nu_open_amount;
                     $accounttype=$opening_balance1->ch_open_type;  @endphp 
                   @else 
				   @php       
				     $opening_balance=0;
                     $accounttype='Cr';
					 @endphp 
                   @endif
				   <tr>
                   <td class='font-weight-bold  text-left ' > </td> 
                   <td class='font-weight-bold  text-left ' > </td> 
                   <td class='font-weight-bold  text-left font-size:13px' >Opening Balance</td> 
                   <td class='font-weight-bold  text-right ' ></td> 
                   <td class='font-weight-bold  text-right ' >  </td> 
                   <td class='font-weight-bold  text-right  'style=' text-align: right; font-size: 12px;' >{{number_format($opening_balance,2)}}</td> 
                   <td class='font-weight-bold  text-left font-size:12px' >{{  $accounttype }} </td>  
				   </tr>
		     
 
				   @foreach($credit_cus_vender_details as $cs_details) 
				@if($cs_details->debit) 
					@if($accounttype=='Cr') 
					@php   $clb = $opening_balance-$cs_details->debit;
					   $accounttype=($clb>0 ? 'Cr':'Dr');   @endphp
					@else 
					@php   $clb = $opening_balance+$cs_details->debit;  @endphp
					@endif 
				@else
					  	@if($accounttype=='Cr') 
						  @php	$clb = $opening_balance+$cs_details->credit;  @endphp
				   		@else 
						   @php	 $clb = $opening_balance-$cs_details->credit;
						 $accounttype=($clb>0 ? 'Dr':'Cr');  @endphp
					    @endif

				@endif

				@php	$total_credit+=$cs_details->credit;
				$total_debit+=$cs_details->debit;
				$opening_balance=abs($clb);  @endphp

		    <tr id="row_0">  
			<td style=" font-size:12px;" id="mitem_0">
			 <label type="text"  id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{ ($cs_details->transaction_code ? $cs_details->transaction_code : ($cs_details->refrence_code)) }} 
			 </label>
			</td> 

			<td style=" font-size:12px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{ date("d-m-Y",strtotime($cs_details->date)) }} 
			 </label>
			</td> 

			<td id="uitem_0"   style=" font-size:12px;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{ $cs_details->description}} 
			</td> 				
		    <td id="qitem_0" style=" font-size:12px;">
		     <label readonly value="" style="float:right"  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{ number_format($cs_details->debit,2) }}
		     </label>  
		    </td>
		
		    <td id="pitem_0" style=" font-size:12px;">
		     <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{ number_format($cs_details->credit,2) }} 
		      </label> 
		    </td> 
			<td id="pitem_0" style=" font-size:12px;">
		     <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{ number_format(abs($clb),2) }}
		      </label> 
		    </td> 
			<td id="pitem_0" style="font-size:12px;">
		     <label style="float:left" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{ $accounttype }}
		      </label> 
		    </td> 
	        </tr> 
		   @endforeach
			<tr> 
			<td style='min-width: 140px; font-weight: bold; text-align: right; font-size: 13px;' class='font-weight-bold ' colspan='3'>Total</td>
			<td id="pitem_0" style=" font-size:12px;">
		     <label style="float:right font-weight: bold;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"><b>{{  number_format($total_debit,2) }}</b>
		      </label> 
		    </td> 
			<td id="pitem_0" style=" font-size:12px;">
		     <label style="float:right font-weight: bold;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"><b>{{  number_format($total_credit,2) }}</b>
		      </label> 
		    </td> 
			<td id="pitem_0" style=" font-size:12px;">
		     <label style="float:right font-weight: bold;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"><b>{{  number_format($opening_balance,2) }}</b>
		      </label> 
		    </td> 

			<td id="pitem_0" style=" font-size:12px;">
		     <label style="float:left font-weight: bold;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"><b>{{ $accounttype }} </b>
		      </label> 
		    </td> 
		  </tr>
	     </tbody>
     </table> 
</body>    <!--app-main__outer-->
</html>   
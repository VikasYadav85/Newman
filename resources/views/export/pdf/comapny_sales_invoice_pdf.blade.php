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
   .order{
	margin:50px -50px 50px -50px;
   }
   .table-bordered {
	
    table-layout: fixed;
	width:100%;
	  border-collapse: collapse;  
    word-wrap:break-word;   
	 
	   }
 
  </style>   
</head>
<body>
        <div class="float-container">

		@if(isset($company_details->company_logo))
		  <div class="float-child">
			<img src="{{asset('storage/app/'.$company_details->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>	
		 @else
		  <div class="float-child">
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 @endif
		 
		  <div class="float-child">
		 
		    <table>
			<tr><td style="font-size:13px;"><b>{{$company_details->company_name}}</b></td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> {{$company_details->address}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel:</b> {{$company_details->contact_no}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: </b>{{$company_details->email_id}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> TIN No: </b>{{$company_details->company_tin_no}}</td></tr>     
			 </table>
			 		 
		  </div>
  
         </div>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 
		 
		 <table style="border-collapse: collapse; width:105%; margin: 0px 5px 2px -29px;" border="1px solid">  
			 <tr>    
			 <td style="padding:22px; font-size:15px;">
			 <div class="col-12">
				<div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px;"> Sales Invoice </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                     
		 </table>    
	        
      <table style="border-collapse: collapse; width:105%; margin: -5px 5px 2px -29px" border="1px solid"> 
    	<tr>
			<td style="width: 52.2%;"> 
				<table style="border-collapse: collapse; width:100%;"> 
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 17px;">Customer Name </strong> <b>: </b><span style="font-size: 12px; "> {{$get_data->customer_name}}  </span> </td> </tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 45px;">warehouse </strong> <b>: </b><span style="font-size: 12px; ">  {{$get_data->warehouse_name}} </span> </td> </tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 67px;">Address</strong> <b>: </b><span style="font-size: 12px;  ">{{$get_data->address}}, {{$company_details->city_name}}, {{$company_details->country_name}} </span></td></tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 70px;">Tin No</strong> <b>: </b><span style="font-size: 12px;  ">{{$get_data->tin_no}}</span></td></tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 50px;">Telphone </strong> <b>: </b>  <span style="font-size: 12px; ">{{$get_data->contact_no}}</span></td></tr>    
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 73px;">Email</strong> <b>: </b><span style="font-size: 12px;  ">{{$get_data->email}}</span></td></tr>
				</table>                
			</td>                 
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
				<tr><td style="font-size:13px;"><strong style="margin-right: 23px;">Invoice Number </strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->company_invoice_number}}</span></td></tr>
				<tr><td style="font-size:13px; width:100%;" ><strong style="margin-right: 47px;">Invoice Date</strong> <b>:</b> <span style="font-size: 12px;">{{date("d M Y", strtotime($get_data->created_at))}}</span></td></tr>
				<tr><td style="font-size:13px; width:100%;" ><strong style="margin-right: 23px;">Delivery Number</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->company_delivery_number}}</span></td></tr>
				<tr><td style="font-size:13px; width:100%;" ><strong style="margin-right: 35px;">Delivery Date</strong> <b>:</b> <span style="font-size: 12px;"> {{date("d M Y", strtotime($get_data->delivery_date))}}</span></td></tr>
	
			   </table>   
			</td>
		  </tr>
		</table>	
		 
		 	@php $space= '' ; @endphp
		<table class="table table-bordered " style="width:105%; margin: -5px 5px 2px -29px;" border="1px solid" >
		<thead>
			<tr>
				<th style="width:2%; text-align: center; font-size: 13px;">S.No </th>
				<th style="width:5%; text-align: center; font-size: 13px;">Material Code</th>
				<th style="width:11%; text-align: center; font-size: 13px;">Material Name</th>
				<th style="width:3%; text-align: center; font-size: 13px;">  UOM </th>
				<th style="width:5%; text-align: center; font-size: 13px;">Qty</th> 
				<th style="width:4%; text-align: center; font-size: 13px;">Unit Price</th>
				<th style="width:4%; text-align: center; font-size: 13px;">Discount</th>
				{{--  <th style="width:4%; text-align: center; font-size: 13px;">Vat</th>  --}}
				<th style="width:4%; text-align: center; font-size: 13px;">Excise</th>
				<th style="width:4%; text-align: center; font-size: 13px;">Net Amount</th>
				<th style="width:4%; text-align: center; font-size: 13px;">Total</th>     
			</tr>    
		</thead>  
		<tbody id="dynmic_row"  > 
		@foreach($get_data_details as $key=> $details)
		    <tr id="row_0">
				<td style="font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" >{{$key+1}}</td>
				<td class="col" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" id="mitem_0">
				<label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}} </label>
				</td>
				<td style=" font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" id="mitem_0">
				<label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}}  </label>
				</td> 			
				<td id="uitem_0"   style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
				</td>				
				<td id="pitem_0" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label value="" readonly id="price_0" type="text" name="quantity[]" class=" font-weight-bold ml-2">{{$details->quantity}}</label> 
				</td>		
				<td id="ditem_0" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label value="" readonly id="discount_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unite_price,2)}}</label> 
				</td>			
				<td id="vitem_0" style=" font-size:12px; text-align: center; border-left:2px solid #ffffff00">
				<label value="" readonly id="vat_0" type="text" name="discount[]" class=" font-weight-bold ml-2" required="">{{number_format($details->discount,2)}}</label> 
				</td> 
				{{--  <td id="vitem_0" style=" font-size:12px; text-align: center; border-left:2px solid #ffffff00">
				<label value="" readonly id="vat_0" type="text" name="discount[]" class=" font-weight-bold ml-2" required="">{{number_format($details->vat,2)}}</label> 
				</td>   --}}
				<td id="vitem_0" style=" font-size:12px; text-align: center; border-left:2px solid #ffffff00">
				<label value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details->excise,2)}}</label> 
				</td> 
				<td id="vitem_0" style=" font-size:12px; text-align: center; border-left:2px solid #ffffff00">
				<label value="" readonly id="vat_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2" required="">{{number_format($details->net_amount,2)}}</label> 
				</td> 
				<td id="vitem_0" style=" font-size:12px; text-align: center; border-left:2px solid #ffffff00">
				<label value="" readonly id="vat_0" type="text" name="total[]" class=" font-weight-bold ml-2" required="">{{number_format($details->gross_total,2)}}</label> 
				</td> 
	        </tr> 
		   @endforeach
		   <tr> 
			<td style="padding: 11px; border-right: 2px solid #ffffff00;"></td> 
			<td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" > </td> 
			<td style="border-right: 2px solid #ffffff00;"></td>
			<td style="border-right: 2px solid #ffffff00;"></td>
			<td style="border-left: 2px solid #ffffff00;"> </td> 
			{{--  <td style="border-left: 2px solid #ffffff00;"> </td>  --}}
			<td style="border-left: 2px solid #ffffff00;"> </td>
			<td style="border-left: 2px solid #ffffff00;"> </td>
			<td style="border-left: 2px solid #ffffff00;"> </td>
          	</tr>
		  </tbody>
        </table>
		
		<table style="border-collapse: collapse; width:105%;    margin: -3px 5px 2px -29px; float:left;" border="1px solid" >  
		    @php
			$space=" ";
			@endphp 
		   <tr>
			<td style="width:65%;">
			<table style="border-collapse: collapse; width:100%;" >  
			 <tr>
			 <td class="bg-faded" style=" width:70%; padding: 5px; font-size: 13px;"> <strong> Terms & Condition:  </strong><br> <b> 1) </b> WHT EXEMPTED.<br> <b> 2) </b> The above goods are received in good order and condition.<br><b> </b><br><br><br>  
			  </td>   
			  </tr>              
			</table>
	  		</td>
	<td style="width:33%;">
		  <table style="border-collapse: collapse; width:100%; margin: 0px 0 0 0px; float:left;" border="1px solid">  
			 <tr>    
			 
            <td  class="bg-faded" style="width: 58%; background-color: #dfe2e8; padding:2px;  font-size: 12px;"><strong>Gross Amount ({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total" style="width: 40%; padding:2px; font-size: 12px; text-align: right;">{{$space}} {{number_format($get_data->total_gross,2)}}</td>
          </tr>
		  <tr>
		  
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 12px;"><strong>VAT Amount({{$get_data->currency_notation}})</strong></td>
            <td style="width: 40%; padding:3px; font-size:12px; text-align: right;"> <span class="font-weight-bold ml-1" id="discount_amount_total"></span>{{$space}} {{number_format($get_data->total_vat,2)}}</td>
          </tr>
		  <tr><td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"> <strong>Discount
             ({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total"  style="width: 40%; padding:3px; font-size:12px; text-align: right;">{{$space}} {{number_format($get_data->total_discount,2)}} </td>
          </tr>  
          <tr>  
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:2px; font-size: 12px;"><strong>Net Amount ({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total"  style="width: 40%; padding:2px; font-size:12px; text-align: right;"> {{$space}} {{$space}} {{number_format($get_data->net_total_amount,2)}}</td>
          </tr>   
		   <tr>
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"><strong>Invoice Value({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total"  style="width: 40%; padding:3px; font-size:13px; text-align: right;">  {{$space}} {{number_format($get_data->total_invoice_value,2)}}</td>
          </tr> 
		  </table> 
	    </td>
	   </tr>
     </table>     

		  <br><br><br><br><br><br><br>   

		  <table style="border-collapse: collapse; width:105%;    margin: -16px 5px 2px -29px; " border="1px solid">  
			<tr>   
			<?php 
				$f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
				$name_value= $f->format(round($get_data->total_invoice_value),2); 
			?> 

			 <td style="padding:13px; font-size:15px;">
			   <div class="col-12"> 

                <div class="col-md-6 row">
				  <p style="margin:-12px 0px 0px 0px"><strong> Amount In Word: </strong> <span>{{ucfirst($name_value)}}({{($get_data->currency_notation)}}) Only</span></p> 
				 </div>
                </div> 
			  </td> 
            </tr>          
         </table>      
	      
		<table style="border-collapse: collapse; width:105%;    margin: -4px 5px 2px -29px; " border="1px solid">  
			<tr>    
			 <td style="padding:58px; font-size:15px;">
			   <div class="col-12">
                                      
				<div class="col-md-6 row">
				 <p style="margin: -48px 0px 0px 50px; font-size: 13px;"> <b> Prepared By : </b>{{$get_data->first_name}}  </p> 
				 <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b>    </p> 
			
				</div>

				<div class="col-md-6 row"> 
				 <p style="margin: -25px 0px 0px 50px; font-size: 13px;"> <b> Prepared Date : </b> {{date("d M Y",strtotime($get_data->created_date))}}   </p> 
				 <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Signature By : </b> </p> 
				</div>   
             
               </div> 
               </td>       
            </tr>  
        </table>            
		<table style="width:100%; text-align:center">
			<tr><td><b style="">"Thank You For Your Business"</b> </td> </tr>
		 </table> 
</body>    <!--app-main__outer-->
</html>                  
          
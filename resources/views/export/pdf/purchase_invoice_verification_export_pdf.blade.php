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

		@if(isset($get_data->company_logo))

		  <div class="float-child">
		
			<img src="{{asset('storage/app/'.$get_data->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>	
		 @else
		  <div class="float-child">
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 @endif
		 
		  <div class="float-child">
		 @if($get_data->order_type==1) 
		    <table>
			<tr> 
			<td style="font-size:13px;"><b> {{$get_data->company_name}}</b></td></tr>
             <tr> 
			 <td style="font-size:13px;"><b> {{$get_data->com_address}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel: {{$get_data->com_contact}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: {{$get_data->com_email}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tin No: {{$get_data->company_tin_no}}</td></tr>
                        
			 </table>
			@else
			<table>
			<tr> 
			<td style="font-size:13px;"><b> {{$get_data->company_name}}</b></td></tr>
             <tr> 
			 <td style="font-size:13px;"><b> {{$get_data->com_address}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel: {{$get_data->com_contact}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: {{$get_data->com_email}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tin No: {{$get_data->company_tin_no}}</td></tr>
     
			 </table>
             @endif			 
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
				<center> <h2 style="margin-top: -15px;">Invoice Verification </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>     
	 
	 @if($get_data->order_type==1)
	        
      <table style="border-collapse: collapse; width:105%; margin: -5px 5px 2px -29px" border="1px solid"> 
    	<tr>
		    <td style="width: 52.2%;"> 
			   <table style="border-collapse: collapse; width:100%;"> 
			     <tr>
					<td style="font-size:13px; width:60%;">
                     <strong>Supplier Name :</strong><span style="font-size: 12px; "> {{$get_data->supplier_name}} </span>  </td>        
			     </tr> 
		        <tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 38px;">Address</strong> <b>:</b> <span style="font-size: 12px; ">{{$get_data->address}},{{$get_data->city_name}}</span></td></tr>    
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 38px;">TIN No.</strong> <b>:</b> <span style="font-size: 12px;  ">{{$get_data->tin_no}}</span></td></tr>
			     <tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 32px;">Telphone</strong> <b>:</b> <span style="font-size: 12px; "> {{$get_data->contact_number}}</span></td></tr>
			     <tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 51px;">Email</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->email_id}}</span></td></tr>
				 <tr><td style="font-size:13px;">.<strong style="margin-right: 51px;">  </strong><b> </b><span style="font-size:12px;">  </span></td></tr>
			   </table>                
			</td>                
			      
			<td>
			<table style="border-collapse: collapse; width:100%;"> 
			     <tr>
				   <td style="font-size:13px;"><strong style="margin-right: 2px;"> Invoice Verification Number</strong><b>:</b>
					<span style="font-size:12px;">  {{$get_data->invoice_code}}</span></td>
					</tr>
				  
				<tr>	  
					<td style="font-size:13px;" ><strong style="margin-right: 20px;">Purchase Order Number </strong><b>:</b>
					<span style="font-size:12px;">  {{$get_data->purchase_order_number}}</span>
					</td>
				 </tr>
				 <tr>
				   <td style="font-size:13px;"><strong style="margin-right: 83px;">GRN Number</strong><b>:</b>
					<span style="font-size:12px;">  {{$get_data->grn_code}}</span></td>
					</tr>
				 <tr>				  
					<td style="font-size:13px;" ><strong style="margin-right: 92px;">Invoice Date</strong><b>:</b>
					<span style="font-size:12px;">   {{date("d M Y",strtotime($get_data->delivery_date))}}</span>
					</td>
				 </tr>      
				 <tr><td style="font-size:14px;"><strong style="margin-right: 69px;">Payment Term </strong><b>:</b><span style="font-size:12px;">  </span></td></tr>
			     <tr><td style="font-size:13px;"><strong style="margin-right: 109px;">Remarks </strong><b>:</b><span style="font-size:12px;">   </span></td></tr>
				    
			   </table>  
			
			</td>
		  </tr>
		</table>	
		 @else
		 
         <table style="border-collapse: collapse; width:105%; margin: -5px 5px 2px -29px;" border="1px solid">
		  <tr>
		    <td style="width: 52.2%;"> 
			   <table style="border-collapse: collapse; width:100%;"> 
			  
				 <tr><td style="font-size:13px;"><strong>Supplier Name :</strong> <span style="font-size:12px;"> {{$get_data->supplier_name}}</span></td></tr>  

                 <tr><td style="font-size:13px;"><strong style="margin-right: 38px;">Address</strong><b>:</b><span style="font-size:12px;"> {{$get_data->address}},{{$get_data->city_name}}</span></td></tr> 

				 <tr><td style="font-size:13px;"><strong style="margin-right: 38px;">TIN No. </strong><b>:</b> <span style="font-size:12px;"> {{$get_data->tin_no}}</span></td></tr>
   
			     <tr><td style="font-size:13px;"><strong style="margin-right: 32px;">Telphone </strong><b>:</b> <span style="font-size:12px;"> {{$get_data->contact_number}}</span></td></tr>

			     <tr><td style="font-size:13px;"><strong style="margin-right: 51px;">Email </strong><b>:</b><span style="font-size:12px;"> {{$get_data->email_id}}</span></td></tr>
				 <tr><td style="font-size:13px;">.<strong style="margin-right: 51px;">  </strong><b> </b><span style="font-size:12px;">  </span></td></tr>
				 <br>
			   </table>    
			</td> 
			    
		
			<td>
			<table style="border-collapse: collapse; width:100%;"> 
			     <tr>
				   <td style="font-size:13px;"><strong style="margin-right: 2px;"> Invoice Verification Number</strong><b>:</b>
					<span style="font-size:12px;">  {{$get_data->invoice_code}}</span></td>
					</tr>
				  
				<tr>	     
					<td style="font-size:13px;" ><strong style="margin-right: 20px;">Purchase Order Number </strong><b>:</b>
					<span style="font-size:12px;">  {{$get_data->purchase_order_number}}</span>
					</td>
				 </tr>
				 <tr>
				   <td style="font-size:13px;"><strong style="margin-right: 83px;">GRN Number </strong><b>:</b>
					<span style="font-size:12px;">  {{$get_data->grn_code}}</span></td>
					</tr>
				 <tr>				  
					<td style="font-size:13px;" ><strong style="margin-right: 92px;">Invoice Date </strong><b>:</b>
					<span style="font-size:12px;">   {{date("d M Y",strtotime($get_data->delivery_date))}}</span>
					</td>
				 </tr>      
				 <tr><td style="font-size:14px;"><strong>Payment Term :</strong><span style="font-size:12px;">  </span></td></tr>
			     <tr><td style="font-size:13px;"><strong style="margin-right: 109px;">Remarks </strong><b>:</b><span style="font-size:12px;">   </span></td></tr>
				    
			   </table>
			
			</td>
		  </tr>
		</table>
        @endif	
		 	
		<table class="table table-bordered " style="width:105%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th style="width:2%;  text-align: center; font-size: 13px;">S.No </th>
				<th style="width:5%;  text-align: center; font-size: 13px;">Material Code</th>
				<th style="width:11%; text-align: center; font-size: 13px;">Material Description</th>
				<th style="width:3%; text-align: center; font-size: 13px;">  UOM </th> 
				<th style="width:4%;  text-align: center; font-size: 13px;">Price</th>
				<th style="width:3%; text-align: center; font-size: 13px;">Discount</th>
				<th style="width:4%; text-align: center; font-size: 13px;">Vat</th>
				<th style="width:4%;  text-align: center; font-size: 13px;">Total</th>     
			</tr>
			       
		 <tbody id="dynmic_row"  > 
		  @foreach($get_data_details as $key=> $details) 
		    <tr id="row_0">
			<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$key+1}}</td>
			 
			<td class="col" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->mat_code}} 
			 </label>
			</td>

			<td style=" font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td> 
			
			<td id="uitem_0"   style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
				 
		    <td id="pitem_0" style=" font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
		     <labe value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unit_price,2)}}
		      </labe> 
		    </td>
		
			<td id="ditem_0" style=" font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
			<labe value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details->discount,2)}}
			 </labe> 
			</td>
			
			<td id="vitem_0" style=" font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
			<labe value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details->vat,2)}}
			 </labe> 
			</td> 
			
			 

			<td id="titem_0" style=" font-size:12px; text-align: right;"  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->total,2)}}
			 </label> 
			</td>  
	        </tr> 
		   @endforeach
		   <tr>
			 
		    <td  style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
			<td style="border-right: 2px solid #ffffff00;" ></td>
            <td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" > </td> 
            <td  style="border-right: 2px solid #ffffff00;"></td>
            <td style="border-right: 2px solid #ffffff00;"></td>
			<td style="border-right: 2px solid #ffffff00;"> </td> 
            <td  ></td>
			 
          </tr>
		  </tbody>
		  </thead>
	     
        </table>
	 
		   <table style="border-collapse: collapse; width:105%;    margin: -3px 5px 2px -29px; float:left;" border="1px solid" >  
		   <tr>
			<td style="width:65%;">
			<table style="border-collapse: collapse; width:100%;" >  
			 <tr>
			 <td class="bg-faded" style=" width:70%; padding: 3px; font-size: 13px;"> <strong> Terms & Condition:  </strong><br> <b> 1) </b><br> <b> 2)</b><br><b> </b><br><b> </b><br><br><br>  
			  </td>   
			  </tr>      
			         
		 </table>
	  </td>
	<td style="width:33%;">
		  <table style="border-collapse: collapse; width:100%;  float:left;" border="1px solid">  
		     
			 <tr>    
			 
            <td  class="bg-faded" style="width: 58%; background-color: #dfe2e8; padding:4px;  font-size: 13px;"><strong>Basic Amount: ({{($get_data->currency_notation)}})</strong></td>
            <td id="gross_amount_total" style="width: 40%; padding:4px; font-size: 12px; text-align: right;">
			{{number_format($get_data->total_gross,2)}} </td>
          </tr>
		  <tr>
		  
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"><strong>Discount: ({{ ($get_data->currency_notation)}})</strong></td>
            <td style="width: 40%; padding:3px; font-size:12px; text-align: right;"> {{number_format($get_data->total_discount,2)}} <span class="font-weight-bold ml-1" id="discount_amount_total"></span></td>
          </tr>
		  <tr>
		 
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"> <strong>Sub Total
             : ({{($get_data->currency_notation)}})</strong></td>
            <td id="vat_amount_total"  style="width: 40%; padding:3px; font-size:12px; text-align: right;"> 0.00 </td>
          </tr>  
          <tr>
		  
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:4px; font-size: 13px;"><strong>VAT Amount: ({{ ($get_data->currency_notation)}})</strong></td>
            <td id="vat_amount_total"  style="width: 40%; padding:4px; font-size:12px; text-align: right;"> {{number_format($get_data->total_vat,2)}}</td>
          </tr> 
		  
		   <tr>
		   
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"><strong>Total Amount : ({{ ($get_data->currency_notation)}})</strong></td>
            <td id="invoice_amount_total"  style="width: 40%; padding:3px; font-size:12px; text-align: right;"> {{number_format($get_data->total_invoice_value,2)}} </td>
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
				  <p style="margin:-12px 0px 0px 0px"><strong> Amount In Word: </strong> <span>{{ucfirst($name_value)}}({{ ($get_data->currency_notation)}}) Only</span></p> 
				 </div>
                </div> 
			  </td> 
            </tr>          
         </table>      
	      
		 <table style="border-collapse: collapse; width:105%;    margin: -4px 5px 2px -29px; " border="1px solid">  
			 <tr>    
			 <td style="padding:44px; font-size:15px;">
			   <div class="col-12">
                                      
				<div class="col-md-6 row">
				 <p style="margin: -33px 0px 0px 50px; font-size: 13px;"> <b> Created By : </b>{{$get_data->first_name}}   </p> 
				 <!-- <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Authorised By : </b> </p>  -->
				</div>

				<div class="col-md-6 row">
				 <p style="margin: -4px 0px 0px 50px; font-size: 13px;"> <b> Created Date : </b>{{date("d M Y",strtotime($get_data->created_at))}} </p> 
				 <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Signature By : </b>  </p> 
				</div>   
             <!-- <div class="col-md-6 row mb-2">
				 <p style="margin:3px 0px 0px 50px"> <b> </b> </p> 
				 <p style="margin:-43px 0px 0px 420px; font-size: 13px;"> <b>  Signature By : </b> </p>
	           </div> -->
               </div> 
               </td>       
                  </tr>  
              </table>            
                                         
</body>    <!--app-main__outer-->
</html>   
                
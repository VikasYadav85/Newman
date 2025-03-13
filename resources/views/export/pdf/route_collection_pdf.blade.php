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

		@if(isset($result->company_logo))
		  <div class="float-child">
			<img src="{{asset('storage/app/'.$result->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>	
		 @else
		  <div class="float-child">
			
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 @endif
		 
		  <div class="float-child">
		 
		    <table>
			<tr> 
			 <td style="font-size:13px;"><b> {{$result->company_name}}</td></tr>
             <tr> 
			 <td style="font-size:13px;"><b> {{$result->com_address}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel: {{$result->com_contact}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: {{$result->com_email}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tin No:  {{$result->company_tin_no}}</td></tr>
                        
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
				<center> <h2 style="margin-top: -15px;"> Route Collection </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>    
	        
      <table style="border-collapse: collapse; width:105%; margin: -5px 5px 2px -29px" border="1px solid"> 
    	<tr>
			<td style="width: 52.2%;"> 
				<table style="border-collapse: collapse; width:100%;"> 
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 55px;">Customer Name</strong> <b>: </b><span style="font-size: 12px; "> {{$result->customer_name}} </span> </td> </tr> 
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 80px;">Warehouse </strong> <b>: </b>  <span style="font-size: 12px; ">{{$result->warehouse_name}}</span></td></tr>    
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 110px;">Route </strong> <b>: </b>  <span style="font-size: 12px; ">{{$result->route_name}}</span></td></tr> 
				
				</table>                
			</td>                 
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
				<tr><td style="font-size:13px;"><strong style="margin-right: 23px;">Collection Number </strong> <b>:</b> <span style="font-size: 12px;">{{$result->collection_number}}</span></td></tr>
				<tr><td style="font-size:13px; width:100%;" ><strong style="margin-right: 60px;">Collection Date</strong> <b>:</b> <span style="font-size: 12px;">{{date("d M Y g:i a", strtotime($result->created_at))}}</span></td></tr>
			   </table>   
			</td>
		  </tr>
		</table>	
		 
		 	@php $space= '' ; @endphp
		<table class="table table-bordered " style="width:105%; margin: -5px 5px 2px -29px;" border="1px solid" >
		<thead>
			<tr>
				<th style="width:10%; text-align: center; font-size: 13px;">Sr.No </th>
				<th style="width:15%; text-align: center; font-size: 13px;">Invoice Number</th>
				<th style="width:15%; text-align: center; font-size: 13px;">Date</th>
				<th style="width:22%; text-align: center; font-size: 13px;"> Total Outstanding</th>
				<th style="width:20%; text-align: center; font-size: 13px; ">Paid Amount</th> 
				<th style="width:25%; text-align: center; font-size: 13px; ">Remaining Oustanding</th>
				<th style="width:0%; text-align: center; font-size: 13px; "></th>
				    
			</tr>    
		</thead>  
		<tbody id="dynmic_row"  > 
		@foreach($get_data as $key=> $details)
		    <tr id="row_0">
				<td style="font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" >{{$key+1}}</td>
				<td class="col" style=" font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" id="mitem_0">
				<label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->invoice_no}} </label>
				</td>
				<td style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" id="mitem_0">
				<label type="text" id="get_material_0" name="uom[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{date("d M Y ", strtotime($details->created_at))}}</label>
				</td> 			
				<td id="uitem_0"   style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label  id="uom_0" name="quantity[]" class=" font-weight-bold ml-2" readonly>{{number_format($details->total_outstanding,2)}}</label>
				</td>				
				<td id="pitem_0" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->paid_amt,2)}}</label> 
				</td>		
				<td id="ditem_0" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00; ">
				<label value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details->outstanding_amt,2)}}</label> 
				</td>			
				<td id="ditem_0" style=" font-size:12px; text-align: center; border-left: 2px solid #ffffff00; ">
				<label value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2"></label> 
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
          	</tr>
		  </tbody>
        </table>
	 
		   <table style="border-collapse: collapse; width:105%;    margin: -3px 5px 2px -29px; float:left;" border="1px solid" >  
		   <tr>
			<td style="width:65%;">
			<table style="border-collapse: collapse; width:100%;" >  
			 <tr>
			 <td class="bg-faded" style=" width:90%; padding: 3px; font-size: 13px;"> <strong> Terms & Condition:  </strong><br> <b> 1) </b><br> <b> 2)</b><br><b> </b><br><b> </b><br><br><br>  
			  </td>   
			  </tr>      
			         
		 </table>
	  </td>
	<!-- <td style="width:13%;">
		  <table style="border-collapse: collapse; width:100%; margin: -2px 0 0 -122px; float:left;" border="1px solid">  
		     
			 <tr>    
			 
            <td  class="bg-faded" style="width: 58%; background-color: #dfe2e8; padding:4px;  font-size: 13px;"><strong>Basic Amount: </strong></td>
            <td id="gross_amount_total" style="width: 40%; padding:4px; font-size: 12px; text-align: right;"> </td>
          </tr>
		  <tr>
		  
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"><strong>Discount: </strong></td>
            <td style="width: 40%; padding:3px; font-size:12px; text-align: right;"> <span class="font-weight-bold ml-1" id="discount_amount_total"></span></td>
          </tr>
		  <tr>
		 
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"> <strong>Sub Total
             : </strong></td>
            <td id="vat_amount_total"  style="width: 40%; padding:3px; font-size:12px; text-align: right;"></td>
          </tr>  
          <tr>  
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:4px; font-size: 13px;"><strong>VAT Amount: </strong></td>
            <td id="vat_amount_total"  style="width: 40%; padding:4px; font-size:12px; text-align: right;"> </td>
          </tr>   
		   <tr>
            <td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding:3px; font-size: 13px;"><strong>Total Amount : </strong></td>
            <td id="invoice_amount_total"  style="width: 40%; padding:3px; font-size:12px; text-align: right;">  {{$space}} {{number_format($details->total_outstanding,2)}}</td>
          </tr> 
		  </table> 
	    </td> -->
	   </tr>
     </table>     

		  <br><br><br><br><br><br><br>   

		  <table style="border-collapse: collapse; width:105%;    margin: -16px 5px 2px -29px; " border="1px solid">  
			<tr>   
			<?php 
				   $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
                   $name_value= $f->format(round($details->total_outstanding),2); 
				   ?> 

			 <td style="padding:13px; font-size:15px;">
			   <div class="col-12"> 

                <div class="col-md-6 row">
				  <p style="margin:-12px 0px 0px 0px"><strong> Amount In Word: </strong> <span>{{ucfirst($name_value)}}) Only</span></p> 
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
				 <p style="margin: -48px 0px 0px 50px; font-size: 13px;"> <b> Created By : </b>  {{$result->first_name}}  </p> 
				 <!-- <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Authorised By : </b> </p>  -->
				</div>

				<div class="col-md-6 row">
				 <p style="margin: -25px 0px 0px 50px; font-size: 13px;"> <b> Created Date : </b> {{date("d M Y",strtotime($result->created_at))}} </p> 
				 <!-- <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Authorised Date : </b>
				  </p>  -->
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
                  
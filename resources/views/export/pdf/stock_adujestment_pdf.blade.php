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

		@if(isset($get_data[0]->company_logo))
		  <div class="float-child">
			<img src="{{asset('storage/app/'.$get_data[0]->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>	
		 @else
		  <div class="float-child">
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 @endif
		 
		  <div class="float-child">
		 
		    <table>
			<tr> 
			<td style="font-size:13px;"><b>{{$get_data[0]->company_name}}  </b></td></tr>
             <tr> 
			 <td style="font-size:13px;"><b> {{$get_data[0]->address}} </b></td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel: </b>{{$get_data[0]->contact_no}} </td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: </b>{{$get_data[0]->email_id}} </td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tin No: </b>{{$get_data[0]->company_tin_no}} </td></tr>
                        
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
				<center> <h2 style="margin-top: -15px;"> Stock Adjustment </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>    
	        
      <table style="border-collapse: collapse; width:105%; margin: -5px 5px 2px -29px" border="1px solid"> 
    	<tr>
		    <td style="width: 52.2%;"> 
			   <table style="border-collapse: collapse; width:100%;"> 
			     <tr>
					<td style="font-size:13px; width:60%;">
                     <strong style="margin-right: 62px;">Distributor </strong> <b>:</b> <span style="font-size: 12px; ">{{ucfirst($get_data[0]->customer_name)}}</span>  </td>        
			     </tr> 
			 
                <tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 78px;">Warehouse</strong> <b>:</b> <span style="font-size: 12px; ">{{ucfirst($get_data[0]->warehouse_name)}}</span></td></tr>    
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 38px;">Stock Adjust No</strong> <b>:</b> <span style="font-size: 12px;  ">{{$get_data[0]->stock_adjustment_number}}</span></td></tr>
			     <tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 52px;">PI Count No </strong> <b>:</b> <span style="font-size: 12px; "> {{$get_data[0]->pi_numner}}</span></td></tr>
			     
			   </table>                
			</td>             
			      
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
			     <tr>
				   <td style="font-size:13px;"><strong style="margin-right: 23px;">PI Count Date</strong> <b>:</b> <span style="font-size: 12px;">{{date("d M Y",strtotime($get_data[0]->pi_count_date))}}</span></td>
					</tr>
				
				<tr>	  
					<td style="font-size:13px; width:100%;" ><strong style="margin-right: 43px;">Entered By</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data[0]->user_name}}</span></td>
				 
				 </tr>
				   
				 
				 <tr><td style="font-size:14px; width:100%;"><strong style="margin-right: 28px;">Count Remark</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data[0]->remark}}</span></td></tr>
			    
			   </table>   
			
			</td>
		  </tr>
		</table>	
		 
		 	
		<table class="table table-bordered " style="width:105%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th style="width:2%;  text-align: center; font-size: 13px;">Sr.No </th>
				<th style="width:5%;  text-align: center; font-size: 13px;">Material Code</th>
				<th style="width:11%; text-align: center; font-size: 13px;">Material Name</th>
				<th style="width:3%; text-align: center; font-size: 13px;">Available Unit</th> 
				<th style="width:4%;  text-align: center; font-size: 13px;">Available Qty</th>
				<th style="width:3%; text-align: center; font-size: 13px;">Onhand Qty</th>
				<th style="width:4%; text-align: center; font-size: 13px;">Variance in Qty</th>    
			</tr>
			       
		 <tbody id="dynmic_row"  > 
         @foreach($get_data_details as $key=> $details)
		    <tr id="row_0">
			<td style="font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" >{{$key+1}}</td>
			 
			<td class="col" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}}
			 </label>
			</td>

			<td style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td> 
			
			<td id="uitem_0"   style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
				 
		    <td id="pitem_0" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
		     <labe value="" readonly id="price_0" type="text" name="quantity[]" class=" font-weight-bold ml-2">{{$details->available_qty}}
		      </labe> 
		    </td>
		
			<td id="ditem_0" style=" font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
			<labe value="" readonly id="discount_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{$details->onhand_qty}}
			 </labe> 
			</td>
			
			<td id="vitem_0" style=" font-size:12px; text-align: center; border-left: 2px solid #ffffff00;">
			<labe value="" readonly id="vat_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2" required="">{{$details->variance_qty}}
			 </labe> 
			</td> 
	        </tr> 
		   @endforeach
		   <tr>
			 
		    <td style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
			<td style="border-right: 2px solid #ffffff00;" ></td>
            <td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" > </td> 
            <td style="border-right: 2px solid #ffffff00;"></td>
            <td style="border-right: 2px solid #ffffff00;"></td>
			<td style="border-left: 2px solid #ffffff00;"> </td> 
			 
          </tr>
		  </tbody>
		  </thead>
	     
        </table>
	 
		   <table style="border-collapse: collapse; width:105%;    margin: -3px 5px 2px -29px; float:left;" border="1px solid" >  
		   <tr>
			<td style="width:65%;">
			<table style="border-collapse: collapse; width:100%;" >  
			 <tr>
			 <td class="bg-faded" style=" width:90%; padding: 3px; font-size: 13px;"> <strong> Terms & Condition:  </strong><br> <b> 1) </b>WHT EXEMPTED.<br> <b> 2)</b>The above goods are received in good order and condition.<br><b> </b><br><b> </b><br><br><br>  
			  </td>   
			  </tr>      
			         
		 </table>
	  </td>
	  <td style="width: 13%;">
		<table style="border-collapse: collapse; width: 100%;" border="1">
			<tr>
				<td class="bg-faded" style="width: 58%; background-color: #dfe2e8; padding: 4px; font-size: 13px;">
					<strong>Basic Amount</strong>
				</td>
				<td id="gross_amount_total" style="width: 40%; padding: 4px; font-size: 12px; text-align: right;"></td>
			</tr>
			<tr>
				<td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding: 3px; font-size: 13px;">
					<strong>Discount</strong>
				</td>
				<td style="width: 40%; padding: 3px; font-size: 12px; text-align: right;">
					<span class="font-weight-bold ml-1" id="discount_amount_total"></span>
				</td>
			</tr>
			<tr>
				<td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding: 3px; font-size: 13px;">
					<strong>Sub Total</strong>
				</td>
				<td id="vat_amount_total" style="width: 40%; padding: 3px; font-size: 12px; text-align: right;"></td>
			</tr>
			<tr>
				<td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding: 4px; font-size: 13px;">
					<strong>VAT Amount</strong>
				</td>
				<td id="vat_amount_total" style="width: 40%; padding: 4px; font-size: 12px; text-align: right;"></td>
			</tr>
			<tr>
				<td class="bg-faded" style="width: 30%; background-color: #dfe2e8; padding: 3px; font-size: 13px;">
					<strong>Total Amount</strong>
				</td>
				<td id="invoice_amount_total" style="width: 40%; padding: 3px; font-size: 12px; text-align: right;"></td>
			</tr>
		</table>
	</td>
	
	   </tr> 
     </table>     

		  <br><br><br><br><br><br><br>   

		  <table style="border-collapse: collapse; width:105%;    margin: -16px 5px 2px -29px; " border="1px solid">  
			 <tr>   
				

			 <td style="padding:13px; font-size:15px;">
			   <div class="col-12"> 

                <div class="col-md-6 row">
				  <p style="margin:-12px 0px 0px 0px"><strong> Amount In Word: </strong> <span> Only</span></p> 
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
				 <p style="margin: -48px 0px 0px 50px; font-size: 13px;"> <b> Created By : </b>  </p> 
				 <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Authorised By : </b></p> 
				</div>

				<div class="col-md-6 row">
				 <p style="margin: -25px 0px 0px 50px; font-size: 13px;"> <b> Created Date : </b>  </p> 
				 <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Authorised Date : </b> </p> 
				</div>   
             <div class="col-md-6 row mb-2">
				 <p style="margin:3px 0px 0px 50px"> <b> </b> </p> 
				 <p style="margin:-43px 0px 0px 420px; font-size: 13px;"> <b>  Signature By : </b> </p>
	           </div>
               </div> 
               </td>       
                  </tr>  
              </table>            
                                         
</body>    <!--app-main__outer-->
</html>   
                  
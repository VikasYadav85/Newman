<!doctype html>
<html lang="en">

<head>
  <style>
   
   .table {
  border: 1px solid black;
}
	 .addbtn{
		 margin-right: 14% !important; 
	 }

    
    .float-container {
		width:100%;
    
     }

  .float-child {
    width: 40%;
    float: left;
    padding: 20px;
	 
    
   }

   .float-child2 {
    width: 35%;
    float: right;
    padding: 20px;
	 
    
   }
    
     .float-container2 {
		width:100%;
     }

  .float-child3 {
    width: 45%;
    float: left;
    padding: 20px;
   }

   .float-child4 {
    width: 50%;
    float: right;
    padding: 20px;
   }
 .float-container3 {
		width:100%;
     }

  .float-child5 {
    width: 45%;
    float: left;
    padding: 20px;
   }

   .float-child6 {
    width: 47%;
    float: right;
    padding: 20px;
   }

    
   
  </style>
</head>
<body>
<?php
  $usages_details = '';
			   $usages_code = '';
			   $usages_name = '';
			   if($get_data->usage_id=='1'){
				$usages_details ='Site';
				$usages_code = $get_data->site_code;
				$usages_name = $get_data->site_name;
			   }else if($get_data->usage_id=='2'){
				$usages_details ='Employee';
				$usages_code = $get_data->em_code;
				$usages_name = $get_data->em_name;
			   }else if($get_data->usage_id=='3'){
				$usages_details ='Customer';
				$usages_code = $get_data->customer_code;
				$usages_name = $get_data->customer_name;
			   }
				 ?> 
				  <table class="table table-striped jambo_table bulk_action" style="border-collapse: collapse; width:70%; border: 1px solid black" border="1px solid">  
						 <thead></thead>
 
						 	 <tr>
						 <div class="float-container">  
						 @if(isset($login_user->company_logo)) 
							 <div class="float-child">
						   <img src="{{asset("storage/app/".$login_user->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
						 </div>	
						 @else
								 <div class="float-child">
						   <img src="{{asset("/public/images/logos/sec_photo.jpg")}}"   alt="Elite SoftLab"  height="120.px" width="190px">
						 </div>
						@endif 
						 
						 <div class="float-child2" >
						 <b>
						 Company Name :</b> {{$login_user->company_name}}  <br> 
						 
						 <b> Address : </b>{{$login_user->address}}  <br> 
						 
						 <b> Contact No. : </b>{{$login_user->contact_no}}  <b>Email ID : </b> {{$login_user->email_id}}    
						 
						 </div>	  
						 </div> 
						  </tr>
					</table> 
						  <table class="table table-striped" style="border-collapse: collapse; width:70%;" border="1px solid ">  
						  <thead></thead> 
						 <tr>
						 <div class="float-container2">
						  <div class="float-child3" >
						 <b> For Check-Out Person :	</b>
						  </div>
						  <div class="float-child4" >
						  <b>  Gate Pass	</b>
						  </div> 
						  </div> </tr>

						  <tr>
						  <div class="float-container2">
						   <div class="float-child3" >
						   <b>  Checkout No : </b>  {{$get_data->check_out_code}}<br>
						   <b> Checkout Date : </b>  {{date("d-m-Y",strtotime($get_data->check_out_date))}}<br>
						   <b>  Checkout Type : </b> {{$get_data->reservation_type}}<br>
						   <b>  Assign To : </b> {{$usages_details}}<br>
						   <b> Particular Name : </b> {{$usages_code." - ".$usages_name}}<br>
						   <b> Check Out Note : </b> {{ucfirst($get_data->check_out_note)}}
						   </div>
						   <div class="float-child4" >
						   <b> Asset Details : </b> {{$get_data->asset_code. " - " .$get_data->asset_description}}<br>
						   <b>  Asset Category : </b> {{$get_data->asset_category_name}}<br>
						   <b>  Quantity : </b> {{$get_data->customer_name}}<br>
						   <b>  Expected Return Date : </b> {{date("d-m-Y",strtotime($get_data->resev_return_date))}}<br>
						   <b>  Check Out Person : </b>  {{$get_data->customer_name}}
						   </div> 
						   </div> </tr> 
 
						   <tr>
						  <div class="float-container3">
						   <div class="float-child5" >
						   <b>  Prepared By : </b>  {{$login_user->first_name. " " .$login_user->last_name}}<br>
						   <b> Prepared Date : </b>  {{date("d-m-Y",strtotime($currents))}} 
						   </div>
						   <div class="float-child6" >
						   <b> Authorised By : </b> {{$get_data->first_name. " " .$get_data->last_name}}<br>
						   <b>  Authorised Date : </b> {{date("d-m-Y",strtotime($get_data->entered_date))}}<br>
						   <b> Signature : </b> 
						   </div> 
						   </div>
						    </tr>  

						  </table> 

						  <br> 
						 
						  <table class="table table-striped jambo_table bulk_action" style="border-collapse: collapse; width:70%;" border="1px solid">  
						  <thead></thead>
 
						 
						 
						  	 <tr>
						  
						  	 <div class="float-container">  
						 @if(isset($login_user->company_logo)) 
							 <div class="float-child">
						   <img src="{{asset("storage/app/".$login_user->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
						 </div>	
						 @else
								 <div class="float-child">
						   <img src="{{asset("/public/images/logos/sec_photo.jpg")}}"   alt="Elite SoftLab"  height="120.px" width="190px">
						 </div>
						@endif
						  
						    
						  
						  <div class="float-child2" >
						  <b>
						  Company Name :</b> {{$login_user->company_name}}  <br> 
						  
						  <b> Address : </b>{{$login_user->address}}  <br> 
						  
						  <b> Contact No. : </b>{{$login_user->contact_no}}  <b>Email ID : </b> {{$login_user->email_id}}    
						  
						  </div>	  
						  </div> 
						   </tr>
					 </table> 
						   <table class="table table-striped jambo_table bulk_action" style="border-collapse: collapse; width:70%;" border="1px solid">  
						   <thead></thead> 
						  <tr>
						  <div class="float-container2">
						   <div class="float-child3" >
						  <b> For Company Record :		</b>
						   </div>
						   <div class="float-child4" >
						   <b>  Gate Pass	</b>
						   </div> 
						   </div> </tr>
 
						  
						  <tr>
						  <div class="float-container2">
						   <div class="float-child3" >
						   <b>  Checkout No : </b>  {{$get_data->check_out_code}}<br>
						   <b> Checkout Date : </b>  {{date("d-m-Y",strtotime($get_data->check_out_date))}}<br>
						   <b>  Checkout Type : </b> {{$get_data->reservation_type}}<br>
						   <b>  Assign To : </b> {{$usages_details}}<br>
						   <b> Particular Name : </b> {{$usages_code." - ".$usages_name}}<br>
						   <b> Check Out Note : </b> {{ucfirst($get_data->check_out_note)}}
						   </div>
						   <div class="float-child4" >
						   <b> Asset Details : </b> {{$get_data->asset_code. " - " .$get_data->asset_description}}<br>
						   <b>  Asset Category : </b> {{$get_data->asset_category_name}}<br>
						   <b>  Quantity : </b> {{$get_data->customer_name}}<br>
						   <b>  Expected Return Date : </b> {{date("d-m-Y",strtotime($get_data->resev_return_date))}}<br>
						   <b>  Check Out Person : </b>  {{$get_data->customer_name}}
						   </div> 
						   </div> </tr> 
 
						   <tr>
						  <div class="float-container3">
						   <div class="float-child5" >
						   <b>  Prepared By : </b>  {{$login_user->first_name. " " .$login_user->last_name}}<br>
						   <b> Prepared Date : </b>  {{date("d-m-Y",strtotime($currents))}} 
						   </div>
						   <div class="float-child6" >
						   <b> Authorised By : </b> {{$get_data->first_name. " " .$get_data->last_name}}<br>
						   <b>  Authorised Date : </b> {{date("d-m-Y",strtotime($get_data->entered_date))}}<br>
						   <b> Signature : </b> 
						   </div> 
						   </div>
						    </tr>  
 
						   </table>   
						  
					  </tbody></table> 
</body>    <!--app-main__outer-->
</html>
 
		   
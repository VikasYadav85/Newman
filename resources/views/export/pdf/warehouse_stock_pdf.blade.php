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

		@if(isset($company->company_logo))
		  <div class="float-child">
			<img src="{{asset('storage/app/'.$company->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>	
		 @else
		  <div class="float-child">
			
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 @endif
		 
		  <div class="float-child">
		 
		    <table>
			<tr> 
			<td style="font-size:13px;"><b>  {{$company->company_name}}</b></td></tr>
             <tr> 
			 <td style="font-size:13px;"><b> {{$company->c_address}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel: {{$company->c_contact_no}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: {{$company->email_id}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tin No: {{$company->company_tin_no}}</td></tr>
                        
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
		 
		 
		 <table style="border-collapse: collapse; width:108%; margin: 0px 5px 2px -29px;" border="1px solid">  
			 <tr>    
			 <td style="padding:22px; font-size:15px;">
			 <div class="col-12">
				<div class="col-md-6 row">
				 <center> <h2 style="margin-top: -15px;">Route Warehouse Stock </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>    
	         
		 <table class="table table-bordered" style="width:108%; margin:-5px 5px 2px -29px;" border="1px solid">
		   <thead>
			<tr>
				<th style="width:1%; text-align: left; font-size: 14px; border-right: 2px solid #ffffff00;" >Route :</th>
				<td style="width:10%; text-align: left; font-size: 12px; border-right: 2px solid #ffffff00;">{{$company->route_code}} - {{$company->route_name}}</td>
				<th style="width:1%; border-right: 2px solid #ffffff00;"></th>
				<th style="width:1%; border-right: 2px solid #ffffff00;"></th> 
				<th style="width:1%;"></th> 
			</tr>   
		   </thead>
	     </table>

		<table class="table table-bordered" style="width:108%; margin:-5px 5px 2px -29px;" border="1px solid">
		  <thead>
			<tr>
				<th style="width:7%; text-align: center; font-size: 13px;">Parent Warehouse</th>
				<th style="width:9%; text-align: center; font-size: 13px;">Material</th>
				<th style="width:2%; text-align: center; font-size: 13px;">UOM</th>
				<th style="width:3%; text-align: center; font-size: 13px;">Available Qty</th> 
				<th style="width:2%; text-align: center; font-size: 13px;">Bad Qty</th> 
			</tr>   
			       
		 <tbody id="dynmic_row"  > 
		  @foreach($route_warehouse_stock as $key=>  $route_warehouse_stock) 
		    <tr id="row_0">
			<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$route_warehouse_stock->warehouse_code}} - {{$route_warehouse_stock->warehouse_name}}</td>
			 
			<td class="col" style=" font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$route_warehouse_stock->material_code}} - {{$route_warehouse_stock->material_name}}
			 </label>
			</td>

			<td style=" font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly> PCS
			 </label>
			</td> 
			
			<td id="uitem_0"   style=" font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{number_format( $route_warehouse_stock->total_qty)}}</label>
			</td>
			  
			<td id="titem_0" style=" font-size:12px; text-align: right;"  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format( $route_warehouse_stock->bad_qty)}}
			 </label> 
			</td>  
	        </tr> 
		   @endforeach
		    <tr>  
			 
		    <td style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
			<td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" ></td>
            <td style="border-right: 2px solid #ffffff00;" ></td>
			  <td ></td> 
			 
            </tr>
		  </tbody>
		  </thead>
	   </table>
	                             
</body>    <!--app-main__outer-->
</html>   
                  
<!doctype html>
<html lang="en">

<head>
  <style>
	.totalvalue
{
	width:100% !important;
}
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

		<div class="float-child">
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 
		  <div class="float-child">
		 
		    <table>
			<tr> 
			<td style="font-size:13px;"><b>  {{$get_company->company_name}}</b></td></tr>
             <tr> 
			 <td style="font-size:13px;"><b> {{$get_company->address}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel:</b> {{$get_company->contact_no}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: </b> {{$get_company->email_id}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tin No: </b> {{$get_company->company_tin_no}}</td></tr>
                        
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
			 <td style="padding:3px; font-size:15px;">
			 <div class="col-12">
				<div class="col-md-6 row">
				<center> <h2 style="margin-top: -2px;"> Loading Sheet </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table> 
		 <table style="border-collapse: collapse; width:108%; margin: -5px 5px 2px -29px;" border="1px solid">
		  <tr>
		    <td style="width: 52.2%;"> 
			   <table style="border-collapse: collapse; width:100%;"> 
			  
				 <tr><td style="font-size:13px; padding:3px;"> <strong style="margin-right: 35px;">From Date</strong><b>:</b><span style="font-size: 13px; padding:3px;">  {{date("d-m-Y", strtotime($final_datas['fromdate']))}} </span> </td></tr>  

                 <tr><td style="font-size:13px; padding:3px;"> <strong style="margin-right: 50px;">To Date</strong><b>:</b> <span style="font-size: 13px; padding:3px;">{{date("d-m-Y", strtotime($final_datas['todate']))}} </span></td></tr>  
				 <tr><td style="font-size:13px; padding:4px;"><strong style="margin-right: 38px;"></strong> <b></b> <span style="font-size: 13px; padding:4px;">.  </span></td></tr> 
			   </table>    
			</td>  
		
			<td>
			<table style="border-collapse: collapse; width:100%;"> 
			     <tr>
				   <td style="font-size:13px; padding:3px;"> <strong style="margin-right: 40px;">Sales Area</strong> <b>:</b> <span style="font-size: 13px;  padding:3px;"> {{$final_datas['sales_area_name']}} </span></td>
					</tr>
					@if($final_data['request_route_id']=='0') 
				 
					<tr>	  
					<td style="font-size:13px; padding:3px;" > <strong style="margin-right: 47px;">Presellers</strong><b>:</b>
					<span style="font-size:13px; padding:3px;"> @foreach( $final_datas['pre_salesman'] as $p_slaesman => $final_p_salesman_name) 
					{{$final_p_salesman_name}} , @endforeach </span>
					</td>
				 </tr>
				 <tr>				  
					<td style="font-size:13px; padding:4px;" > <strong style="margin-right: 13px;">Delivery Person</strong><b>:</b>
					<span style="font-size:13px; padding:4px;">  @foreach( $final_datas['delivery_salesman'] as $slaesman => $final_salesman_name) 
					{{$final_salesman_name}} , @endforeach   </span>
					</td>
				 </tr>   
				
				 @else
				 <tr>	  
					<td style="font-size:13px; padding:3px;" > <strong style="margin-right: 47px;">Presellers</strong><b>:</b>
					<span style="font-size:13px; padding:3px;">  {{$final_datas['pre_salesman']}} </span>
					</td>
				 </tr>
				 <tr>				  
					<td style="font-size:13px; padding:4px;" > <strong style="margin-right: 13px;">Delivery Person</strong><b>:</b>
					<span style="font-size:13px; padding:4px;">  {{$final_datas['delivery_salesman']}} </span>
					</td>
				 </tr>      
				 @endif
			   </table>
			
			</td>
		  </tr>
		</table>   
		  
		<table class="table table-bordered " style="width:108%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th style="width:2%;  text-align: center; font-size: 13px;">S.No </th>
				<th style="width:5%;  text-align: center; font-size: 13px;">Material Code</th>
				<th style="width:12%; text-align: center; font-size: 13px;">Material Description</th>
				<th style="width:4%; text-align: center; font-size: 13px;">   Pieces in a Carton </th> 
				<th style="width:4%; text-align: center; font-size: 13px;"> Main Loading in Pcs </th> 
				<th style="width:4%; text-align: center; font-size: 13px;"> Selling Price </th> 
				<th style="width:3%;  text-align: center; font-size: 13px;"> Carton</th>
				<th style="width:3%; text-align: center; font-size: 13px;"> Dozen</th>
				<th style="width:3%; text-align: center; font-size: 13px;">Pcs</th>
				<th style="width:5%; text-align: center; font-size: 13px;">Total Value</th>
			 	     
			</tr>
			       
		 <tbody id="dynmic_row"  > 
			 @php $footer_total=0; @endphp
		 @foreach($get_data as $key=> $row ) 	
			 <?php
					$ctn=0; 
					$ctn_rem=0; 
					$dzn=0; 
					$dzn_rem=0; 
					$pcs=0; 
					
					
					$get_packing_size=DB::table('tbl_material_uom')->where("material_id",$row->material_id)->where("uom_id",1)->first();
					$selling_price=DB::table('tbl_pricing_plan')
										->leftJoin('tbl_new_price', 'tbl_new_price.header_id', '=', 'tbl_pricing_plan.id')
										->where('tbl_pricing_plan.status','=','active')
										->where("tbl_new_price.material_id",$row->material_id)->where("tbl_new_price.uom_id",3)->first();

						$selling=isset($selling_price) ? $selling_price->new_price : $row->unit_price;
						
						$total_row=round($selling*$row->total_qty,2);
						$footer_total+=$total_row;

						$ctn=intval($row->total_qty/$get_packing_size->packing_size);
						$ctn_rem=intval($row->total_qty%$get_packing_size->packing_size);
						if($ctn_rem>=12){
						$dzn=intval($ctn_rem/12);
						$dzn_rem=intval($ctn_rem%12);
						$pcs=$dzn_rem;
						}else{
						$pcs=$ctn_rem;

						}
			 ?>
		  <tr id="row_0">
			<td style=" width:auto;font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" >{{$key+1}} </td>
			 
			<td class="col" style="width:auto; font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>  {{$row->material_code}}
			 </label>
			</td>

			<td style=" width:auto; font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly> {{$row->material_name}}
			 </label>
			</td> 
			
			<td id="uitem_0"   style=" width:auto; font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$get_packing_size->packing_size}} </label>
			</td>
			<td id="uitem_0"   style="  width:auto; font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{number_format($row->total_qty)}} </label>
			</td> 
		    <td id="pitem_0" style=" width:auto; font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
		     <labe value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"> 
		     {{number_format($selling)}} </labe> 
		    </td> 
			
			<td id="vitem_0" style=" width:auto; font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
			<labe value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required=""> 
			{{number_format($ctn)}} </labe> 
			</td> 

			<td id="vitem_0" style=" width:auto; font-size:12px; text-align: right;  ">
			<labe value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required=""> 
			{{number_format($dzn)}} </labe> 
			</td>  
			
			</td> 
			<td id="vitem_0" style="  width:auto; font-size:12px; text-align: right;  ">
			<labe value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required=""> 
			{{number_format( $pcs)}} </labe> 
			</td> 

			<td id="vitem_0" style=" width:auto; font-size:12px; text-align: right;  ">
			<labe value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required=""> 
			{{number_format( $total_row)}} </labe> 
			</td> 

	        </tr> 
		   @endforeach
		   <tr>
		   <td class='font-weight-bold  text-left' style=' font-size:13px;' colspan='9'>Total Loading Value</td>
		   <td id="vitem_0" style=" width:auto; font-size:12px; text-align: right;  ">
			<labe value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required=""> 
			{{number_format( $footer_total)}} </labe> 
			</td> 
		    <!-- <td style="border-right: 2px solid #ffffff00;"> </td> 
			<td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" ></td>
            <td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" > </td> 
            <td  style="border-right: 2px solid #ffffff00;"></td>
            <td style="border-right: 2px solid #ffffff00;"></td>
			<td  style="border-right: 2px solid #ffffff00;"></td>
            <td style="border-right: 2px solid #ffffff00;"></td>
			<td style="border-right: 2px solid #ffffff00;"></td> --> 
	
        
          </tr>
		  </tbody>
		  </thead>
	     
        </table> 
	  </td>
	 
	   </tr>
     </table>     
 
		   
                                         
</body>    <!--app-main__outer-->
</html>   
                  
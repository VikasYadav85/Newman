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
		  <div class="float-child">
		    <table>
			  <tr>
			  <td style="padding:1px; font-size:15px;  text-align: center;"> 
			  
				  <h3 style="margin-top: 1px;"> Company Name: {{$company_details->company_name}} </h3> 
 
			</td>
			  </tr>			  
			 </table>
		  </div>
  
         </div>
		 <br>
		 <br>
		  <br>
		 <br>
		 
		     <table style="border-collapse: collapse; width:105%; margin: 0px 5px 2px -29px;" border="1px solid">  
			   <tr>    
			    <td style="padding:10px; font-size:15px;">
			     <div class="col-12">
				  <div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px;">Asset Register <!-- Asset Master Report--> </h2> 
				</div>
	           </div>
			  </td> 
             </tr>              
		    </table>  
		 		 <?php
					$itemCount = 0;
				 ?>
		<table class="table table-bordered " style="width:105%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr> 
				<th style="width:2%;  text-align: center; font-size: 13px;">Count</th>
				<th style="width:5%;  text-align: center; font-size: 13px;">Asset Description</th>
				<th style="width:2%;  text-align: center; font-size: 13px;">Asset Class	</th>
				<th style="width:2%;  text-align: center; font-size: 13px;">Asset Category	</th>
				<th style="width:2%;  text-align: center; font-size: 13px;">Serial No.</th>
				<th style="width:2%;  text-align: center; font-size: 13px;">Model</th>
				<th style="width:2%;  text-align: center; font-size: 13px;">Brand</th>
				<th style="width:2%;  text-align: center; font-size: 13px;">Manufacturer</th>     
				<th style="width:2%;  text-align: center; font-size: 13px;">Supplier</th> 
				<th style="width:2%;  text-align: center; font-size: 13px;">Purchase Date</th> 
				<th style="width:2%;  text-align: center; font-size: 13px;">Purchase Cost</th> 
				<th style="width:2%;  text-align: center; font-size: 13px;">End of Life Date</th> 
				<th style="width:2%;  text-align: center; font-size: 13px;">Acquisition Date</th> 
				<th style="width:2%;  text-align: center; font-size: 13px;">Asset Life (Month)</th> 
				<th style="width:2%;  text-align: center; font-size: 13px;">Status</th>    
			</tr>
			       
		 <tbody id="dynmic_row"  > 
		 @foreach($get_data as $key=> $assets)
		 			  <?php 
                   		  $itemCount+=$assets->purchase_cost;
						 ?>
		    <tr id="row_0">
			<td style="font-size:12px; text-align: right; border-right: 2px solid " >{{$key+1}}</td>
			 
			<td class="col" style=" font-size:12px; text-align: left; border-right: 2px solid " id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$assets->asset_code}} - {{$assets->asset_description}}
			 </label>
			</td>

			<td style=" font-size:12px; text-align: left; border-right: 2px solid " id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$assets->asset_class_name}}
			 </label>
			</td> 
			
			<td id="uitem_0"   style=" font-size:12px; text-align: left; border-right: 2px solid ">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$assets->asset_category_name}}</label>
			</td>
				 
		    <td id="pitem_0" style=" font-size:12px; text-align: left; border-right: 2px solid ">
		     <labe value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{$assets->serial_number}}
		      </labe> 
		    </td>
			 <td id="pitem_0" style=" font-size:12px; text-align: left; border-right: 2px solid ">
		     <labe value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{$assets->model_number}}
		      </labe> 
		    </td>
		
			<td id="ditem_0" style=" font-size:12px; text-align: left; border-right: 2px solid ">
			<labe value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{$assets->brand}}
			 </labe> 
			</td>
			
			<td id="vitem_0" style=" font-size:12px; text-align: left; border-right: 2px solid ">
			<labe value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{$assets->manufacturer}}
			 </labe> 
			</td> 
			
			<td id="titem_0" style=" font-size:12px; text-align: left; border-right: 2px solid "  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{$assets->supplier_name}}
			 </label> 
			</td>
			<td id="titem_0" style=" font-size:12px; text-align: left; border-left: 2px solid "  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{$assets->purchase_date}}
			 </label> 
			</td> 

			<td id="titem_0" style=" font-size:12px; text-align: right; border-right: 2px solid "  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($assets->purchase_cost,2)}}
			 </label> 
			</td>

			<td id="titem_0" style=" font-size:12px; text-align: left; border-right: 2px solid "  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{$assets->deprecation_start_date}}
			 </label> 
			</td>

			<td id="titem_0" style=" font-size:12px; text-align: left; border-right: 2px solid "  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{$assets->aquisition_date}}
			 </label> 
			</td>

			<td id="titem_0" style=" font-size:12px; text-align: left; border-right: 2px solid "  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{$assets->asset_life}}
			 </label> 
			</td>

			<td id="titem_0" style=" font-size:12px; text-align: left; border-right: 2px solid "  >
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{ucfirst($assets->status)}}
			 </label> 
			</td> 

	        </tr> 
		   @endforeach
		   <tr>
			 
		    <td  style="padding: 11px; border-right: 2px solid "> </td> 
			<td style="border-right: 2px solid " ></td>
            <td style="border-right: 2px solid " ></td>
			<td style="border-right: 2px solid " > </td> 
            <td  style="border-right: 2px solid "></td>
            <td style="border-right: 2px solid "></td>
			<td style="border-right: 2px solid "> </td> 
			<td style="border-right: 2px solid "> </td> 
			<td style="border-right: 2px solid " ></td>			 
			<td style="border-right: 2px solid " ></td>
            <td style="border-right: 2px solid " ></td>
			<td style="border-right: 2px solid " > </td> 
            <td  style="border-right: 2px solid "></td>
            <td style="border-right: 2px solid "></td>
            <td style="border-right: 2px solid "></td>
			     </tr>

		  </tbody>
		  </thead>
	     
        </table> 
		 <table style="border-collapse: collapse; width:105%; margin: 0px 5px 2px -29px;" border="1px solid">  
			<tr>
			<td id="titem_0" style=" font-size:12px; text-align: right; border-right: 2px solid " colspan="14"> <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">Total
			 </label> 
			</td>
              <td id="titem_0" style=" font-size:12px; text-align: right; border-right: 2px solid " class="font-weight-bold "><label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($itemCount,2)}}
			 </label> </td>
		       </tr>
			                 
		 </table>     
       
			                  
</body>    <!--app-main__outer-->
</html>   
                        
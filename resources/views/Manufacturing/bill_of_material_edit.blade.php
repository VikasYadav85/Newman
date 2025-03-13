@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Bill of Material
	 </div>
	</div>      <!--page-title-heading--> 
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('manufacturing_bomList')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('bill_of_material') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}

	 <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">BOM Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="bom_number" name="bom_number" class="form-control ordernumber" value="{{$result->bom_code}}" readonly required>
		    	<input autocomplete="off"  type="hidden" id="updated_id" name="updated_id" class="form-control" value="{{$result->id}}" readonly required>
				<span id="order_numbers" style="color:red;font-weight: bold;"></span>
		   </div>     <!--position-relative form-group-->    
	   </div> 
  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">BOM Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="bom_name" name="bom_name" class="form-control " value="{{$result->bom_name}}" required>
				<span id="bom_name" style="color:red;font-weight: bold;"></span>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Material Description<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="material_id" id="material_name" required >  
                     <option value=""> </option>

					@foreach($material as $material_name)
					<option {{$result->product_description==$material_name->id ? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
					@endforeach
                      
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
		
		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">UOM<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				 <input autocomplete="off"  type="text" id="material_uom" name="" class="form-control " value="" readonly>		          
				 <input autocomplete="off"  type="hidden" id="material_uom_id" name="material_uom_id" class="form-control " value="" >
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Routing<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="routing" id="routing" required >  
                     <option value=""> </option>

					 @foreach($routing_data as $routing)
						<option {{$result->routing_id==$routing->id ? 'selected':''}} value ="{{$routing->id}}">{{$routing->routing_code}} - {{$routing->routing_name}}</option>
						@endforeach
                       
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
 
		<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Standard Damage Qty(%)<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="standard_damage_qty" name="standard_damage_qty" class="form-control ordernumber" value="{{$result->standard_damage_qty}}" >
				<span id="order_numbers" style="color:red;font-weight: bold;"></span>
		   </div>     <!--position-relative form-group-->    
	   </div>
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Created By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="createdby1" name="createdby1" class="form-control ordernumber" value="{{$result->first_name}}" readonly>
				<input autocomplete="off"  type="hidden" id="createdby" name="createdby" class="form-control ordernumber" value="{{$result->created_by}}" readonly>
				<span id="order_numbers" style="color:red;font-weight: bold;"></span>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Status</label>
		    	  <select class="form-control" name="status" id="status">
                     <option></option>
                     <option {{ isset($result->status) && $result->status == 'active' ? 'selected' : '' }} value="active">Active</option>
                     <option {{ isset($result->status) && $result->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
                  </select>
		   </div>     <!--position-relative form-group-->    
	   </div>

 </div> 

     <div class="mb-3 card">

        <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
			
      
	    <li id="account_details" class="nav-item "><a data-toggle="tab" href="#tab-eg115-2" class=" active nav-link">Material Component</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Routing Operations</a></li>
		  
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	  
	
  <div class="tab-pane" id="tab-eg115-1" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer "  id="routing_operation" > 
       
      </div>
        </section>
		 
   </div>
   
   <div class="tab-pane active" id="tab-eg115-2" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users" id="myTable1" style="width: 100%;">
        <thead>
         <tr> 
		   <th id="mt" style="min-width:30px; text-align: center;">S.No.</th>
		   <th id="mt" style="min-width:380px; text-align: center;">Material discription</th>
		   <th id="mt" style="min-width:200px; text-align: center;">Unit</th>
		   <th id="qt" style="min-width:310px; text-align: center;"> Unit Price</th>
		   <th id="um" style="min-width: 130px; text-align: center;">Quantity</th>
		   <th id="del"> </th>       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
		@foreach($details1 as $key=> $details_data)
		 <tr id="row1_{{$key}}">
			<td id="spareamunt_{{$key}}"> 
			  <label  class="spare_amunt_text font-weight-bold ml-4 " id="index_{{$key}}" for="comment">{{$key+1}}</label>
			</td>
			<td style="width: 15%;" id="mitem_{{$key}}"> 
				<select type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material" required="" >
				      <option value="" ></option>
					@foreach($row_materrial as $material_name)
				      <option {{$details_data->material_description==$material_name->id ? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
					@endforeach
				</select> 
			</td>

		   <td id="uitem_{{$key}}" style="width: 10%;">
		      <label class="luom_{{$key}} font-weight-bold ml-4 " id="uom_{{$key}}" > {{$details_data->unit_notation}}</label>
			  <input type="hidden" id="uomh_{{$key}}" name="uomh[]" value="{{$details_data->uom_id}}" class="form-control uomh">
		    </td> 
		 
		   <td id="pitem_{{$key}}">
				<label  class="lprice font-weight-bold ml-4 " id="lprice_{{$key}}" for="comment">{{$details_data->unit_price}}</label>
				<input autocomplete="off" value="{{$details_data->unit_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" required=""> 
		   </td>

		   <td id="qitem_{{$key}}"> 
				<input autocomplete="off" value="{{$details_data->quantity}}"  id="qty_{{$key}}" type="number" name="quantity[]" class="form-control quantity" required="" step="any">
				<input autocomplete="off" id="rowm_{{$key}}" type="hidden" name="rowm[]" value="0" class="form-control rowm" required>
				<input autocomplete="off" id="spare_amunt" type="hidden" name="spare_amunt[]" value="{{$details_data->total_amount}}" class="form-control spare_amunt" required>
		   </td>

		   <td>
			    <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow1(this,{{$key}})">
				 <i class="fa fa-trash" aria-hidden="true" ></i>
			   </button>
		   </td>
			@php
			$j=$key;
			@endphp

		 </tr> 
		 @endforeach
		   <input id="inc" name="inc" type="hidden" value="{{$j}}">

		</tbody> 
       </table>
		  <td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow1">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		  </td>
      </div>
        </section>
		 <table class="table  table-bordered float-right" style="width: 30%;">   
		@php
		$space=" ";
		@endphp
         <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			  <strong class="float-left">Material Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			  <input autocomplete="off" id="material_total0" type="hidden" name="material_total" value="{{$result->material_total_price}}" class="form-control material_total">
			  <span  class="font-weight-bold ml-1 float-right " id="material_total">{{number_format($result->material_total_price,2)}}</span>
			</td> 
         </tr>         
       </table>
      </div>
     </div>
    </div>
   </div> <!--mb-3 card-->
		 
	      <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
			@endif
			<a href="{{route('manufacturing_bomList')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	      </div>      <!--row-->
	    </form> 
	   </div>      <!--card-body-->
      </div>      <!--main-card mb-3 card-->
     </div>      <!--tab-pane tabs-animation fade show active-->
    </div>      <!--tab-content-->
   </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
 <script>
   var jq = $.noConflict();
     
			$(".submit1").click(function(){
	 var flag='';
	   jq('.check_req').each(function(){
		   var check=jq(this).val();
		   
        if(!check){
			flag=1;
		  
        } 
	  
    });
	
	if(flag==1){
		
		Swal.fire({
	   
	  icon: 'error',
	  title: 'Please Fill All Mandatory Fields',
	  showConfirmButton: false,
	
	  timer: 2000
		})
	}
	
  });
			
		 
   jq(document).ready(function(){
      $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      $('#material_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      $('#routing').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
    
	 
<!--row calculation-->
  
	jq('tbody').delegate('.quantity','focusout',function(){
		 
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
		var price_unite=tr.find('.price').val();
      
		   
		if(quantity==''){ 
			reset_value();
			function reset_value(){
		      tr.find('.spare_amunt').val('');  
			  tr.find('.spare_amunt_text').text(''); 
		     }
	    }
		  
			/* Getting total */ 

    	   var total=(quantity*price_unite);
		   var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

     
            tr.find('.spare_amunt').val(total); 
			 
		     calculate();   
			
    });
	
	var inc=$('#inc').val();
	$('#get_material_inc').change(function(){
		    var value=inc;
			 var material_id =  jq('#get_material_'+value+'').val();
		      get_material_details(material_id,value);
			  setTimeout(function(){
							var uom_id =  jq('#uomh_'+value+'').val();  
						    var route12 =  '0';		
							get_material_price(uom_id,material_id,value,route12);
							
						}, 1000);
		 });

		 $('#routing').change(function(){
		     var value=inc;
			 var routing =  jq('#routing').val();
		      get_routing_data(routing);
			  setTimeout(function(){
							var uom_id =  jq('#uomh_'+value+'').val();  
						    var route12 =  '0';		
							get_material_price(uom_id,material_id,value,route12);
							
						}, 1000);
		 });

		 
			 var routing =  jq('#routing').val();
			 var value=inc;
			 var material_id =  jq('#get_material_'+value+'').val();

		      get_routing_data(routing);
			  setTimeout(function(){
							var uom_id =  jq('#uomh_'+value+'').val();  
						    var route12 =  '0';		
							get_material_price(uom_id,material_id,value,route12);
							
						}, 1000);
	 var inc=$('#inc').val();
    var i=inc;
    jq('.addRow1').on('click',function(){
		i++;
        addRow1(i);
    }); 
 
	 function addRow1(value){

		var tr='<tr id="row1_'+value+'">'+
		 '<tr id="row1_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><label  class="spare_amunt_text font-weight-bold ml-4 " id="spare_amunt_text_'+value+'" for="comment">'+(value+1)+'</td>'+

		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""></td>'+
		'<td id="qitem_'+value+'"><label   class="luom_0 font-weight-bold ml-4 " id="uom_'+value+'" >     </label> <input type="hidden" id="uomh_'+value+'" name="uomh[]" class="form-control uomh">  </td>'+
		
		    
        '<td id="priceperunite_'+value+'"> <label  class="lprice font-weight-bold ml-4 " id="lprice_'+value+'" for="comment"></label> <input autocomplete="off" value=""  id="price_'+value+'" type="hidden" name="price[]" class="form-control price" required="">  </td> '+

        '<td id="spareamunt_'+value+'"> <input autocomplete="off" value=""  id="qty_'+value+'" type="number" name="quantity[]" class="form-control quantity" required="" step="any" ><input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required>  <input autocomplete="off" id="spare_amunt_'+value+'" type="hidden" name="spare_amunt[]" value="0" class="form-control spare_amunt" required></td>'+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow1(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row1').append(tr); 

		get_material(value);

		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				 document.getElementById('row1_'+value+'').style.border = "1px solid #e9ecef";
		       var material_id =  jq('#get_material_'+value+'').val();
			 
			   calculate();
			   
			   get_material_details(material_id,value);
			 
			   var warehouse1_id =  jq('#warehouse_id').val();	
		
				   setTimeout(function(){
							var uom_id =  jq('#uomh_'+value+'').val();  
						
							var warehouse1_id =  jq('#warehouse_id').val();		
							var route12 =  '0';		
							get_material_price(uom_id,material_id,value,route12);
							
						}, 1000);
				   
              		
             });
 

		}
	 
    	
    });
 
	<!--get_material_name-->
	function get_material(value){
		 jq.ajax({
		      url: "{{ URL('row_bill_of_materials/') }}",
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{
				jq('#get_material_'+value+'').html(respons);
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#get_material_'+value+'')[0].sumo.reload(); 
			}
         
          }
       });
     }

	 function get_material_price(uom_id1,material_id1,row,route12){
		
		 jq.ajax({
		       url: "{{ URL('get_material_price11') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,    
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
				
				var price_result=respons.split("-");
				document.getElementById('price_'+row+'').value =price_result[0];
				document.getElementById('lprice_'+row+'').innerHTML =price_result[0];
	
			}
         
          }
       });
     }


	 

	 function get_material_details(material_id1,row)
	     {
				 
		 jq.ajax({
		      url: "{{ URL('get_transfer_material_detailsUom2/') }}"+"/" +material_id1+'/'+row,
              type:"GET",
              
          success:function(respons)
          {
            const uom = respons.split("-");
			  
				document.getElementById('uom_'+row+'').innerHTML  = uom[0];
				jq('#uomh_'+row+'').val(uom[1]);
				
          }
       });
     }

	 $("#material_name").change(function(){
		var material_id = jq('#material_name').val();
	 	 
		    get_material_uom(material_id);
		  
     });

	 @if(request()->route('id'))
	 var material_id = jq('#material_name').val();
	 	 
		  get_material_uom(material_id);
       
	 @endif  


	 function get_material_uom(material_id){ 
		 
		 jq.ajax({
			  url: "{{ URL('get_material_uom/') }}"+"/" +material_id,       
			  type:"GET",
			  
		  success:function(respons)
		  {
			if(respons) 
			 {
				 var json = JSON.parse(respons);
				  
				$('#material_uom').val(json.unit_notation);
				$('#material_uom_id').val(json.uom_id);
				 
			}
		  }
	   });
	 } 


	 function get_routing_data(routing)
	     {
				 
		 jq.ajax({
		      url: "{{ URL('get_routing_data/') }}"+"/" +routing,
              type:"GET",
              
          success:function(respons)
          {
			    var data = jQuery.parseJSON(respons);
				$('#routing_operation').html(data.html);
			  
				
				
          }
       });
     }

	<!--total calculation-->
   function calculate(){
	  var final_spare_total=0; 
	  var final_service_total=0; 
	  var final_total=0; 
	  var fspare_total=0; 
 
<!-- spare total-->
		   setTimeout(function(){
                        
                   jq('.spare_amunt').each(function() {
                   var spare_totals=jq(this).val()-0;
			       fspare_total+=spare_totals;
			 
                     });
              var spare_value = fspare_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("material_total").innerHTML  = spare_value;
				   document.getElementById("material_total0").value = fspare_total;
           
                }, 200);   			   
				 
    } 
<!--end calculation	-->	
   
function deleteRow1(r, row) {
    var table = document.getElementById("myTable1");
    var rowCount = table.rows.length;
    console.log(table,rowCount);
    if (row == 0) {
        Swal.fire({
            icon: 'error',
            title: 'You Can Not Remove First Row!',
        });
    } else if (row < rowCount) {
        var i = r.parentNode.parentNode.rowIndex;
        table.deleteRow(i);
        calculate();
    } else {
        console.error("Invalid row index: " + row);
    }
}
                      
</script>   
 
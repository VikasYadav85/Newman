@include('theme_layout/header')
@include('theme_layout/nav')
 <div class="app-main__outer">
  <div class="app-main__inner"> 
   <div class="app-page-title">
    <div class="page-title-wrapper">
     <div class="page-title-heading">
              
      <div>Edit Warehouse Stock Request</div>
     </div> <!-- end page title heading -->
         @php 
		     $warehouse1=explode(",",$login_details['warehouse_id']);
			 $route=explode(",",$login_details['route_id']);
		   
		@endphp              
     <div class="page-title-actions">
      <div class="d-inline-block dropdown">
       <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
       <i class="fa fa-arrow-left fa-w-20 text-white"></i>  
        Back 
       </a>
      </div>    <!--d-inline-block dropdown-->
     </div>    <!--page-title-actions--> 
    </div>    <!--page-title-wrapper-->
   </div>    <!--app-page-title-->           
           
   <div class="tab-content">
    <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
     <div class="main-card mb-3 card">
      <div class="card-body">
       <form onsubmit="return checkForm(this);" class="" action="{{ route('warehouse_stock_request_updated') }}" method="post">
        @csrf
        <div class="form-group row">
		 
		<div class="col-md-4">
		  <div class="position-relative form-group">
			<label class="font-weight-bold ml-2">Warehouse Stock Request Number</label>
			<input name="stock_transfer_number" id="stock_transfer_number" type="text" class="form-control" value="{{$result->warehouse_stock_number}}" autocomplete="off" readonly required>

		  </div>    <!--position-relative form-group-->
	    </div>

		<div class="col-md-4" >
         <div class="position-relative form-group">
           <label for="select_warehouse" class="font-weight-bold ml">From Warehouse</label> 
           <input  value="{{$result->warehouse_name}}" id="from_warehouse" name="from_warehouse" type="text" class="form-control" readonly  >
           <input  value="{{$result->from_warehouse}}" id="warehouse_id" name="warehouse_id" type="hidden" class="form-control">
           <input  value="{{$result->id}}" id="updated_id" name="updated_id" type="hidden" class="form-control">
		     <input type="hidden" id="reason_type" name="reason_type" class="form-control" value="1">
			  <input type="hidden" id="reason_add" name="reason_is" class="form-control" value="1">
         </div>    <!--position-relative form-group-->
        </div>

		<div class="col-md-4" > 
         <div class="position-relative form-group">
		  <label for="select_warehouse" class="font-weight-bold ml">To Warehouse</label> 
          <input class="mb-2 form-control" value="{{$result->t_warehouse_name}}"  name="transfer_warehouse" id="transfer_warehouse" readonly >         
         </div>    <!--position-relative form-group-->
        </div>
 
			   
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  
			<label  class="font-weight-bold" for="" class="">Requested Date</label>
		
			<input autocomplete="off" type="" id="transfer_date" value="{{date('d-m-Y',strtotime($result->transfer_date))}}" name="transfer_date" class="form-control" readonly>
		
		 </div>	    <!--position-relative form-group-->
		</div>

		<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label class="font-weight-bold ml "  for="comment" class="">Remark</label>
		
			<input required maxlength="20" name="comment" id="comment" value="{{ $result->remark}}"  type="text" class="form-control" readonly>
		 </div>    <!--position-relative form-group-->
		</div>	
		
		<!--FOR STOCK TRANSFER CODE--> 
	    </div>       <!--form-group row-->
	   
        <section> 
       <div class="panel panel-footer col-md-12 col-sm-12 col-xs-12 mb-5" style="">
        <table class="table table-bordered table-sm" id="myTable" style="table-layout: fixed;">
          <thead>
			<tr>
			  <th style="width:56%; text-align: center;">Material</th>
			  <th style="width:15%; text-align: center;">UOM</th>
			  <th style="width:15%; text-align: center;">Available Qty</th>
			  <th style="width:16%; text-align: center;">Requested Quantity</th>
			  <th style="width:15%; text-align: center;">Balance Quantity</th>
			  <th style="width:4%; text-align: center;"> </th> 
			</tr>
		  </thead> 

		   <tbody id="dynmic_row">
	    @foreach($get_details as $key=> $details) 
		           @php
				 $alt_unit_price = DB::select('SELECT qty as stock FROM `tbl_warehouse_stock` as ws WHERE ws.warehouse_id='.$result->from_warehouse.' AND  `material_id` ='.$details->material_id.'');
			
			$s=0;
			$count=count($alt_unit_price);
					if($count > 0)
					$stock_check = $alt_unit_price[0]->stock;
					else
					$stock_check =  $s;
				  @endphp  
		  <tr id="row_{{$key}}" >
		    
		      <td style="width: 15%;" id="mitem_{{$key}}" > 
			  <select type="text" id="get_material_{{$key}}" value="" name="material_name[]" class="form-control material get_gl_code" placeholder="{{$key}}"  required>
			   @foreach($material as $material_mast)
				<option {{$details->material_id == $material_mast->id ? 'selected' : '' }} value="{{$material_mast->id}}" > {{$material_mast->material_code}} - {{$material_mast->material_name}}
				 </option>			
			   @endforeach
			  
			 </select> 
			</td>   
			
			<td id="uitem_{{$key}}" style="width: 10%;">
			
			<!-- <input readonly id="uom_0" name="uom[]" class="form-control"> -->
			
			 <label   class="luom_{{$key}} font-weight-bold ml-4 " id="uom_{{$key}}" value="{{ $details->unit_notation }}" placeholder="{{$key}}">  {{ $details->unit_notation }}   </label>
			 <input type="hidden" id="uomh1_{{$key}}" name="uomh1[]" value="{{ $details->unit_notation }}" class="form-control uomh1" readonly placeholder="{{$key}}">
			 <input type="hidden" id="uomh_{{$key}}" name="uomh[]" value="{{ $details->uom_id }}" class="form-control uomh" placeholder="{{$key}}"> 
			</td>  
			  
			<td id="pitem_{{$key}}">
			 <label  style="word-break: break-all;" value="" class="lprice font-weight-bold ml-4 " id="lprice_{{$key}}" for="comment">{{number_format($stock_check)}}    </label>
			 <input autocomplete="off" value="{{$stock_check}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price"> 
			 <input autocomplete="off" value="0"  id="dis_flag_{{$key}}" type="hidden"  class="form-control dis_flag">

			</td>
			 

			<td id="qitem_{{$key}}"> 
			 <input autocomplete="off" value="{{ $details->stock_qty }}"  id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
			 
			 <input autocomplete="off" value=""  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			 
			</td>
			
			<td id="ditem_{{$key}}">
			 <label  style="word-break: break-all;" class="ldiscount font-weight-bold ml-4 " id="ldiscount_{{$key}}" for="comment">{{number_format($details->balance_qty)}} </label>
			 <input autocomplete="off" value="{{ $details->balance_qty }}"  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount"> 
			</td> 
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
			 <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
			 
		</tr> 
		   @php
			 $k=$key;
		   @endphp
		@endforeach
		<input type="hidden" value="{{$k}}" id="inc1">

	   </tbody> 
      </table>  
		 <td>
		  <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
		  <i class="fa fa-plus  text-white " aria-hidden="true" ></i>  ADD</button>
		 </td>
       </div>     <!--panel panel-footer-->
	    <div class="full-width-box text-center mt-5">        
         <button id="transfer_stock" name="btnsubmit" class="mt-5 btn btn-primary btn-lg">Save</button>        
         <a href="{{route('company_stock_transfer_list')}}"  class="mt-5 ml-2 btn btn-secondary  btn-lg">Cancel</a>
        </div>   <!--form-row-->
      </section>
     </form>
    </div>    <!--card-body-->
   </div>     <!--main-card mb-3 card-->
  </div>    <!--tab-pane tabs-animation fade show active--> 
 </div>   <!--tab-content-->
</div>     <!--app-main__inner-->
   
@include('theme_layout/footer')
  <script>
    var jq = $.noConflict();
	function checkForm(form)
	 { 
		form.btnsubmit.disabled = true;
		return true;
	 }
    jq(document).ready(function(){
		 
	   jq("#back").click(function(){
		   window.history.back();
	   });

	    $('#reason_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 	    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#transfer_resion').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
	      $("#warehouse_id").change(function(){
			 var warehouse_id= jq('#warehouse_id').val();
			 get_transfer_warehouse_list(warehouse_id);
		  }); 
     
        function get_transfer_warehouse_list(warehouse)
		 {
	  
			jq.ajax({
			url: "{{ URL('get_transfer_warehouse_stock_request_list/') }}" +"/" +warehouse,
			type:"GET",
			success:function(respons){
				jq('#transfer_warehouse').html(respons);
				$('#transfer_warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#transfer_warehouse')[0].sumo.reload();
			 }
			});
         }

   });
 

   <!--row calculation-->
     jq('tbody').delegate('.quantity,.price,.adjs_type','keyup',function(){
	 
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
		var adjs_type=tr.find('.adjs_type').val();
		 
		if(quantity=='')
		{
			reset_value();
			function reset_value(){
		
		      tr.find('.total').val('');
              tr.find('.gross').val('');
		      tr.find('.vat').val('');
		      tr.find('.net_amount').val('');
			  tr.find('.ltotal').text('');
              tr.find('.lvat').text('');
			  tr.find('.lnet_amount').text('');
			  tr.find('.discount').text('');
  			  
		     }
		
	    }
		else
		{ 

		   var quantity1=tr.find('.quantity').val();
        var price1=tr.find('.price').val();
		var amount=parseInt(price1);
		var qty=parseInt(quantity1); 
		var balance_qty1=0;
		 
			 if(parseInt(price1) <  parseInt(quantity1)){
				
				tr.find('.dis_flag').val(1);
				Swal.fire({
					icon: 'error',
					title: 'quantity should be lesser than stock!',
					})

			 }else{
				tr.find('.dis_flag').val(0);
			 } 
		 
		var balance_qty1= parseInt(price1) - parseInt(quantity1);  
		 //alert(balance_qty);
		 // variance colculation in -
				tr.find('.discount').val(balance_qty1);
				tr.find('.ldiscount').text(balance_qty1);
				
		   
		}

		  var counter=0;

	setTimeout(function(){
				$('.dis_flag').each(function() {
					counter = parseInt(counter) + parseInt($(this).val());
					
				});
			
				if(parseInt(counter)>0){ 

					$('#transfer_stock').prop('disabled', true);

				}else{
					$('#transfer_stock').prop('disabled', false);
				}
	      }, 1000);

    });
	 
<!--add row	-->	
	 var inc1='';
	var inc1=$('#inc1').val();
	var i=inc1;
    jq('.addRow').on('click',function(){
		i++;
		
		 var warehouse_id=jq('#warehouse_id').val();
		 var reason_type=jq('#reason_type').val();
		 if(warehouse_id!='' && reason_type!='')
		  {  
		    addRow(i);
          }
		 else
		 {
			
			Swal.fire({
	                icon: 'error',
				    title: 'Please Select Warehouse And Reason Type',
				    showConfirmButton: false,
				    timer: 2000
					})
			
		 }
       
    });
<!--getting material of first row-->		
	 if(inc1>=0){ 

	 $('.get_gl_code').change(function(){
		var inc11= jq(this).attr('placeholder');
	    var material_id1 =  jq('#get_material_'+inc11+'').val();
	    var row=0;
	    var warehouse_id=jq('#warehouse_id').val();
		var reason_type=jq('#reason_type').val();
	    get_material_details(material_id1,inc11);

	setTimeout(function(){
	    var uom_id =  jq('#uomh_'+inc11+'').val();  
	    var warehouse_id=jq('#warehouse_id').val();
	    var reason_type=jq('#reason_type').val();
	 		   
	   get_material_price(warehouse_id,material_id1,uom_id,inc11,reason_type);

	  }, 1000); 
	  reset_value1(inc11);

	});
	 
	 jq('#adjs_type_0').change(function(){ 
		 var row=0;
		   reset_value12(row);
		       
             });
	 
}  
	
    function addRow(value)
    {
		
		
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><label   class="luom_'+value+'" font-weight-bold ml-4 " id="uom_'+value+'" >     </label> <input type="hidden" id="uomh_'+value+'" name="uomh[]" class="form-control uomh"></td>'+
		
		  
		'<td id="pitem_'+value+'"><label style="word-break: break-all;" class="lprice font-weight-bold ml-4 " id="lprice_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price"><input autocomplete="off" value=""  id="dis_flag_'+value+'" type="hidden"  class="form-control dis_flag"></td>'+
		
        '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" value=""  id="packing_size_'+value+'" type="hidden" name="packing_size[]" class="form-control packing_size"></td>'+
		
        
		
        '<td id="ditem_'+value+'"><label style="word-break: break-all;"  class="ldiscount font-weight-bold ml-4 " id="ldiscount_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount"></td>'+
		
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		    
			   $('#get_material_'+value+'').change(function(){
				 
		          var material_id =  jq('#get_material_'+value+'').val();
			       get_material_details(material_id,value); 
			   
			    setTimeout(function(){
                  var uom_id =  jq('#uomh_'+value+'').val();  
				    var warehouse_id=jq('#warehouse_id').val();
                 	var reason_type=jq('#reason_type').val(); 			   
				   get_material_price(warehouse_id,material_id,uom_id,value,reason_type);
           
                }, 1000);
				  reset_value1(value);
             });

			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
		       var uom_id =  jq('#uom_'+value+'').val();
			    var warehouse_id=jq('#warehouse_id').val();
			   var material_id =  jq('#get_material_'+value+'').val();
			     
			   var reason_type=jq('#reason_type').val(); 
			   get_material_price(warehouse_id,material_id,uom_id,value,reason_type);
			   
			   reset_value1(value);
			   
             });
			 
			 jq('#adjs_type_'+value+'').change(function(){
		       reset_value12(value);
		       
             });
		
    };	
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row)
	     {
				 
		 jq.ajax({
		      url: "{{ URL('get_transfer_material_detailsUom2/') }}"+"/" +material_id1+'/'+row,
              type:"GET",
              
          success:function(respons)
          {
            const uom = respons.split("-");
				//jq('#uom_'+row+'').val(uom[0]);
				
				document.getElementById('uom_'+row+'').innerHTML  = uom[0];
				jq('#uomh_'+row+'').val(uom[1]);
				jq('#packing_size_'+row+'').val(uom[2]);
          }
       });
     }
	 
	    <!--get_material_price-->
	 function get_material_price(warehouse_id,material_id1,uom_id,row,reason_type)
	     {
			//alert(reason_type);
		 jq.ajax({
		      url: "{{ URL('get_transfer_material_price2/') }}"+"/" +warehouse_id+'/'+material_id1+"/"+uom_id+"/"+reason_type,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons){
				
			      var packing_size=jq('#packing_size_'+row+'').val();
				  if(! parseInt(respons)==0)
				  {
				   var calculate_price1=parseInt(respons)/parseInt(packing_size);
				   var calculate_price=Math.trunc(calculate_price1);
				  }
				  else
				  {
					var calculate_price=respons;  
				  }
				document.getElementById('price_'+row+'').value =calculate_price;
				document.getElementById('lprice_'+row+'').innerHTML  = calculate_price.toLocaleString(
     
												undefined, 
												{ minimumFractionDigits: 2 }
												); 
					
			}
         
          }
       });
     }
	
	<!--get_material_name-->
	function get_material(value){
				 
		 jq.ajax({ 
		      url: "{{ URL('get_material_warehouse_stock_request/') }}",
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#get_material_'+value+'').html(respons);
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,  triggerChangeCombined : true});
                $('#get_material_'+value+'')[0].sumo.reload();
			}
         
          }
       });
     }
	 
	 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('price_'+row+'').value ='';
		        document.getElementById('qty_'+row+'').value ='';
		        document.getElementById('discount_'+row+'').value ='';
		        
		        <!--for lebel-->
				document.getElementById('lprice_'+row+'').innerHTML='';
		        document.getElementById('ldiscount_'+row+'').innerHTML=''
		     }
			 function reset_value12(row){
		        
		        document.getElementById('qty_'+row+'').value ='';
		        document.getElementById('discount_'+row+'').value ='';
		        document.getElementById('ldiscount_'+row+'').innerHTML=''
		     }
	 
<!-- Deleting row-->
  function deleteRow(r,row) {
	 
        if(row==0){
            
			Swal.fire({
			  icon: 'error',
			  text: 'You Can Not Remove First Row!',
			  })
        }
		else{
       //calculate();

      var i = r.parentNode.parentNode.rowIndex;
     document.getElementById("myTable").deleteRow(i);
		}
}

$("#reason_type").change(function(){
  var route = jq('#reason_type').val();
  get_reason(route);
        });
		
		
	function get_reason(route){
		jq.ajax({
		url: "{{ URL('company_stock_transfer/get_reason/') }}"+"/" +route,       
        type:"GET",
        success:function(respons)
        {
              if(respons){
				jq('#reason_add').html(respons);
				$('#reason_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				
                $('#reason_add')[0].sumo.reload();
				 }
        }
          });
        }

		   
</script>    
                

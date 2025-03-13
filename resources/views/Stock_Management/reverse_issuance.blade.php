@include('theme_layout/header')
@include('theme_layout/nav')
@if(request()->route('id'))
@php
$row2 = date("d M Y ", strtotime($get_data->issue_date));
@endphp
@endif
<div class="app-main__outer"> 
 <div class="app-main__inner"> 
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  
			{{ request()->route('id') ? 'Add ' : 'Add ' }} 
			Reverse Issuance
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white">
	  </i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
			 		 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="material_form" class="" action="{{ route('reverse_issuance_store') }}" method="post" onsubmit="return checkForm(this);">
			{{ csrf_field() }}
			
	  <div class="form-group row"> 
	  
			 
	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Document No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		
			<input class="mb-2 form-control country1" type="text" name="document_no" id="document_no"  value="{{ request()->route('id') ? $last_code : $last_codes }}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">

			@if(request()->route('id'))
			<input name="requested_by" id="requested_by" placeholder="" type="hidden"   value="{{ $get_data->requested_by }}"> 
            <input name="cost_center" id="cost_center" placeholder="" type="hidden"   value="{{ $get_data->cost_center }}">  
			<input name="distributor_id" id="distributor_id" value="{{$get_data->distributor_id }}" type="hidden" autocomplete="off">
			<input name="warehouse_id" id="warehouse_id" value="{{ $get_data->warehouse_id}}" type="hidden" autocomplete="off">
			<input name="material_type_id" id="material_type_id" value="{{ $get_data->material_type_id}}" type="hidden" autocomplete="off">
			@endif
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="issue_date" class="">Document Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 	<input class="mb-2 form-control country1" type="date" name="document_date" id="document_date" min="<?php echo date("Y-m-d"); ?>" required value=" ">   
		 </div>       <!--position-relative form-group-->
		</div> 
	     
		<div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="reservation_no" class="font-weight-bold mb-2">Issue No</label>

                 	<select type="text" id="issue_no" name="issue_no" class="form-control" >
			 		<option value=""></option>

			  		@foreach($issue_resrvation as $material_name)
					<option {{ $material_name->id==request()->route('id')? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->issue_no}}</option>
					@endforeach

			 		</select>

	          	</div>
	    </div>
		 
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_date" class="">Issue Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 	<input class="mb-2 form-control country1" type="date" name="issue_date" id="issue_date"  required value="{{ request()->route('id') ? $get_data->issue_date : '' }}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		  
			 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Reversed By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			<input class="mb-2 form-control country1" type="text" name="reversed_by" id="reversed_by"   required value="{{$login_user->first_name}}" readonly>  
		 </div>       <!--position-relative form-group-->
		</div> 

		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			<input class="mb-2 form-control country1" type="text" name="reversed_remark" id="reversed_remark"   required >  
		 </div>       <!--position-relative form-group-->
		</div>  
		 </div> 
<!--  add row -->
		<section> 
		<div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:50px; text-align: center;">S.No.</th>
		   <th style="min-width:575px; text-align: left;">Material </th>
		   <th style="text-align: center;">UOM</th>
		   <th style="min-width: 200px; text-align: right;">Issued Qty</th>
		   <th style="min-width: 150px; text-align: center;">Reversed Qty</th>
		      
		   <th></th>      
		 </tr>
	    </thead> 
	   		  
		 <tbody id="dynmic_row">
		 @if(request()->route('id'))
		  @php($count=0)
		@foreach($get_data_details as $key=> $details)
		@php($count++)
		  <tr id="row_{{$key}}"> 
			<td> {{$count}}	</td> 
			 
			<td style="width: 30%;" id="mitem_{{$key}}" class="text-left"> 
			<label  class="font-weight-bold text-left" >{{$details->material_code}} - {{$details->material_name}}</label>
			<input type="hidden" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material" value =" {{$details->material_id}}  " required > 
			</td>
			
			
			<td id="uitem_{{$key}}" style="width: 15%;">
			<label  class="font-weight-bold text-left" >{{$details->unit_notation}}</label>
			<input type="hidden" id="uom_{{$key}}" name="uom[]" class="form-control get_material" value =" {{$details->uom_id}}  " required >
			 
			</td> 
			
			 <td id="get_issue_qtys_1" class="text-right">  
			 <label  class="font-weight-bold text-right" >{{number_format($details->issue_qty)}}</label>
				<input type="hidden" id="get_issue_qty" name="issue_qty[]" class="form-control issue_qty" value=" {{$details->issue_qty}}">
			  
			</td> 
			
			<td id="qitem_{{$key}}" style="width: 15%;">
			 <input autocomplete="off" value ="" id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
			 
			</td> 
			 
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
		    @endforeach
		 @endif
	      </tbody> 
        </table>
					 
		    
			
       </div>      <!--panel panel-footer-->
        </section>
        @if(request()->route('id'))
		
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif

<!--  End add row -->	
		 
	   <div class="full-width-box text-center">		
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg" id="issue_rese" name="btnsubmit">Save</button> 
			@else
			<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('reverse_issuance_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
		
		 function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}

		jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			   <!--Trading Center-->
		$('#issue_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
		
		   /* jq('#dynmic_row').empty();

				$(".addRow").removeAttr('disabled');
				$(".addRow").click();
		   
	    */
<!--Trading Center-->
/* jq("#get_material_1").change(function(){
			var get_material_1 = jq('#get_material_1').val();
			 get_material_stock_re(get_material_1);

			 
			 });
			 */
			 
	    $("#issue_no").change(function(){
    var customer_type = jq('#customer_type').val();
 
    var issue_no = jq('#issue_no').val();
     
	// alert(issue_no);
	if(issue_no != '')
	{  
	  location.replace("{{ URL('reverse_issuance/') }}"+"/"+issue_no);    	
	}
	  
    });
    var sas=jq('#dynmic_row').val();
			if(sas=='') 
			 {
				document.getElementById("issue_rese").setAttribute('disabled','disabled');
			 } else{
				 document.getElementById("issue_rese").setAttribute('undisabled','undisabled');
			 }
			 
   $(function(){
    var dates = jq('#asset_of_age_1').val(); 
     
    // or instead:
    // var maxDate = dtToday.toISOString().substr(0, 10);

   // alert(dates);
    $('#txtDate').attr('min', dates);
}); 
   
           
  
 });
 
  <!--row calculation-->
       jq('tbody').delegate('.quantity','keyup',function(){
	  
        var tr=jq(this).parent().parent();
        var issue_qty=tr.find('.issue_qty').val();
        var quantity=tr.find('.quantity').val();
	//	var adjs_type=tr.find('.adjs_type').val();
		//var balance_qty1=0;
		//var balance_qty1= parseInt(issue_qty) - parseInt(quantity);  
		if(parseInt(issue_qty) >= parseInt(quantity)){
			// alert(issue_qty+' '+quantity)
		 
				 // tr.find('.issue_qty').val("balance_qty1");
				 jq("#issue_rese").prop('disabled', false);
		  }
		   else{ 
			Swal.fire({
			 
			 icon: 'error',
			 title: 'quantity should be lesser than stock',
			 showConfirmButton: false,
			 timer: 2000
			 }) 
			 	 jq("#issue_rese").prop('disabled', true);
		       //   tr.find('.issue_qty').val("");
				//  tr.find('.issue_qty').text("");
		   }
		   
		 
    });   
	
	/* jq('tbody').delegate('.issue_qty','keyup',function(){
	  
        var tr=jq(this).parent().parent();
        var issue_qty=tr.find('.issue_qty').val();
        var quantity=tr.find('.quantity').val();
	//	var adjs_type=tr.find('.adjs_type').val();
	   var balance_qty1=0;
		var balance_qty1= parseInt(issue_qty) - parseInt(quantity);  
		
		//if(parseInt(issue_qty) < parseInt(quantity)){
			 
		 if(quantity>=issue_qty)
		  {
			//	tr.find('.discount').val(balance_qty1);
				//tr.find('.ldiscount').text(balance_qty1);
				jq("#issue_rese").prop('disabled', false);
		  }
		   else{ 
			Swal.fire({
			 
			 icon: 'error',
			 title: 'quantity should be lesser than stock',
			 showConfirmButton: false,
			 timer: 2000
			 })
			 	 jq("#issue_rese").prop('disabled', true);
		        // tr.find('.discount').val("");
				// tr.find('.ldiscount').text("");
		   }
		   
		 
    }); */
	 
<!--add row	-->	
	/* var i=0;

	//var brand_id = jq('#brand_id').val();
	$(".addRow").prop("disabled", true);

    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
	
	   var row=0;
	   
	   
	   get_material_details_stock_re(material_id,row);
	    var material_id =  jq('#get_material_0').val();
	  
	   
     });
		  */
/* <!--add row -->
		var i=0; 
		jq('.addRow').on('click',function(){
		i++;
		addRow(i);
		}); 
		
		  */

	/*  var row=0;
	 
		function addRow(value){
		// alert(i);
		var tr='<tr id="row_'+value+'">'+
		   
		' <td style="width: 15%;" id="s_no_"> '+value+'</td>'+
		
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" required=""></td>'+

		'<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+

		'<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
		
		'<td id="qitems_'+value+'"><input autocomplete="off" type="text" value="" id="qtys_'+value+'" name="quantitys[]" class="form-control quantitys" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
 
		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		  
		jq('#dynmic_row').append(tr);
  
		get_material_stock_re(value);

		$('#get_material_'+value+'').change(function(){
			
		//var route12 = jq('#route_id1').val();
		var material_id = jq('#get_material_'+value+'').val();
		get_material_details_stock_re(material_id,value);

		
		});

		 
		}; */
		
		 
		  
<!--end add row -->
<!--get_material_uom-->
	/* function get_material_details_stock_re(material_id,row){
		
		jq.ajax({
		url: "{{ URL('get_material_details_stock_re/') }}"+"/" +material_id+'/'+row,
		type:"GET",

		success:function(respons)
		{
		if(respons)
		{
		jq('#uom_'+row+'').html(respons);
		}
		 }
		  });
		}
 */
 <!-- reseting Value-->
    	/*  function reset_value1(row){
			//document.getElementById('price_'+row+'').value ='';
		
			//document.getElementById('total_'+row+'').value ='';
		 
			document.getElementById('qty_'+row+'').value ='';
		   
		 
			<!--for lebel-->
		//	document.getElementById('lprice_'+row+'').innerHTML='';
		   
			//document.getElementById('ltotal_'+row+'').innerHTML='';
				
		     } */
<!--get_material_price-->
		/* function get_material_price(uom_id1,material_id1,row,route12){
			
		jq.ajax({
		url: "{{ URL('get_material_price1') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		       
		      var price_result=respons.split("-");
			  console.log(price_result);
		      document.getElementById('price_'+row+'').value =price_result[0];
		      document.getElementById('pricing_plan'+row+'').value =price_result[1];

			  check_pricing_plan();
		 // document.getElementById('lprice_'+row+'').innerHTML  = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
		}
		}
		});
		} */
		/* function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_load_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
		         
				 document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons;
			}
          }
       });
     } */

<!--get_material_name-->
	/* 	function get_material_stock_re(value){
			
		jq.ajax({
		url: "{{ URL('get_material_stock_re/') }}",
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
		 } */

			/* function check_availbl_stock(warehouse1_id,uom_id1,material_id1,row,quantity){
				    console.log(warehouse1_id+','+uom_id1+','+material_id1+','+row,quantity);
				jq.ajax({
				url: "{{ URL('check_availbl_stock/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
				type:"GET",
				
			success:function(respons){
			
				if(respons)
				{
					if(parseInt(quantity)>parseInt(respons)){
					
						jq('#is_greatter_qty_'+row+'').val(1);
						document.getElementById('row_'+row+'').style.border = "solid red";
					}
					else
					{
						document.getElementById('row_'+row+'').style.border = "1px solid #e9ecef";
						 
						jq('#is_greatter_qty_'+row+'').val(0);
					}	
				}
			  }
	    	});
		} */
		<!-- Deleting row-->
		function deleteRow(r,row) {

		if(row==0){
			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
		
		  }
		else{

		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable").deleteRow(i);
		}
		  
		}

</script>
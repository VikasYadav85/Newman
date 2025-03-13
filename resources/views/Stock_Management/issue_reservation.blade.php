@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer"> 
 <div class="app-main__inner"> 
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  
			{{ request()->route('id') ? 'Add ' : 'Add ' }} 
			Issue Reservation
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
	 
	 <form id="material_form" class="" action="{{ route('issue_reservation_store') }}" method="post" onsubmit="return checkForm(this);">
			{{ csrf_field() }}
			
	  <div class="form-group row"> 
	  
			 
	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Issue No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		
			<input class="mb-2 form-control country1" type="text" name="issue_no" id="issue_no"  value="{{ request()->route('id') ? $last_codes : $last_codes }}" required readonly>  
			 
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="issue_date" class="">Issue Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 	<input class="mb-2 form-control country1" type="date" name="issue_date" id="issue_date" min="<?php echo date("Y-m-d"); ?>" required >   
		 </div>       <!--position-relative form-group-->
		</div> 
	     
		<div class="col-md-4">
			<div class="position-relative form-group">
			<label for="reservation_no" class="font-weight-bold mb-2">Reservation No</label>
			@if(request()->route('id'))
				<select type="text" id="reservation_no" name="reservation_no" class="form-control" >
			 
				@foreach($stock_resrvation as $material_name)
				<option {{ $material_name->id==request()->route('id')? 'selected':''}}  value ="{{$material_name->id}}">{{$material_name->reservation_no}}</option>
				@endforeach
				</select>

			@else

				<select type="text" id="reservation_no" name="reservation_no" class="form-control" >
				<option value=""></option>

				@foreach($stock_resrvation as $material_name)
				<option value ="{{$material_name->id}}">{{$material_name->reservation_no}}</option>
				@endforeach
				</select>

			@endif

			</div>
			</div> 
		 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_date" class="">Reservation Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 	<input class="mb-2 form-control country1" type="date" name="reservation_date" id="reservation_date" required value="{{ request()->route('id') && $get_data ? $get_data->reservation_date : '' }}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		 
		<div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reserve_for" class="">Reserve For<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		
			<select class="mb-2 form-control country1" type="text" name="reserve_for" id="reserve_for" required  readonly> 
		    @if(request()->route('id')) 												
	        <option>   </option>
	         <option {{ $get_data->reserve_for == '1' ? 'selected' : '' }} value ="1">Department</option>
	       <option {{ $get_data->reserve_for == '2' ? 'selected' : '' }}   value="2">Production</option>
	       <option {{ $get_data->reserve_for == '3' ? 'selected' : '' }}   value="3">Service Ticket Number</option>
	       <option {{ $get_data->reserve_for == '4' ? 'selected' : '' }}   value="4">Sampling</option>
	       <option {{ $get_data->reserve_for == '5' ? 'selected' : '' }}   value="5">Charity</option>
	       <option {{ $get_data->reserve_for == '6' ? 'selected' : '' }}   value="6">Others</option>
		   
	         @endif	
	       </select>
		 </div>       <!--position-relative form-group-->
		</div>  
		 @if(request()->route('id'))
		@if($get_data->reserve_for ==1)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Department</label>
		 	<input class="mb-2 form-control country1"  name="" id="" value="{{$get_data->department_code}} - {{$get_data->name}}" readonly> <input type="hidden" class="mb-2 form-control country1"  name="department" id="department" value="{{$get_data->id}}" readonly>  
		 
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==2)
		<div class="col-md-4" > 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" for="production" class="">Production</label> 
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="production" id="production" value="{{$get_data->production}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div> 
		@endif
		@if($get_data->reserve_for==3)
	 <div class="col-md-4" > 
		<div class="position-relative form-group " >
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Service Ticket Number</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="service_ticket_no" id="service_ticket_no" value="{{$get_data->service_ticket_no}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==4)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Sampling</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="sampling" id="sampling"  value="{{$get_data->sampling}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==5)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Charity</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="charity" id="charity" value="{{$get_data->charity}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@if($get_data->reserve_for==6)
		<div class="col-md-4" > 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reference_field" class="">Others</label>
		
			<input class="mb-2 form-control country1" maxlength="25" type="text" name="others" id="others"  value="{{$get_data->others}}" readonly>   
		 </div>       <!--position-relative form-group-->
		</div>  
		@endif
		@endif
			 <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="reservation_no" class="">Issued By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			<input class="mb-2 form-control country1" type="text" name="issued_by" id="issued_by" value="{{$login_user->first_name}}" required readonly>  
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
		   <th style="min-width:620px; text-align: left;">Material </th>
		   <th style="text-align: center;">UOM</th>
		   <th style="min-width: 150px; text-align: right;">Requested Qty</th>
		   <th style="min-width: 150px; text-align: right;">Available Qty</th>
		   <th style="min-width: 150px; text-align: center;">Issued Qty</th>
		      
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
			<label class=" font-weight-bold" id="lqty" >{{$details->material_code}} - {{$details->material_name}}</label>
			<input type="hidden" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material" value =" {{$details->material_id}}  " required >
			 
			</td>
			
			
			<td id="uitem_{{$key}}" style="width: 15%;" class="text-center">

			<label class=" font-weight-bold ml-4 " id="lqty">{{$details->unit_notation}}</label>
			<input type="hidden" id="uom_{{$key}}" name="uom[]" class="form-control get_material" value ="{{$details->uom_id}}" >
			 
			</td> 
			
			<td id="qitem_{{$key}}" style="width: 15%;"class="text-right">

			<label class=" font-weight-bold ml-4 " id="lqty">{{number_format($details->requested_qty)}}</label>
			<input autocomplete="off" value ="{{$details->requested_qty}}" id="qty_{{$key}}" type="hidden" name="quantity[]" class="form-control quantity" >
			 
			</td> 

			<td id="aqty_{{$key}}" style="width: 15%;" class="text-right">

			<label class=" font-weight-bold ml-4 " id="laqty">{{number_format($details->available_qty)}}</label>
			<input value ="{{$details->available_qty}}" id="aqty_{{$key}}" type="hidden" name="aquantity[]" class="form-control available_qty">
			
			</td> 	
			
			<td id="get_issue_qtys_1" >  
			   
			<input type="text" id="get_issue_qty" value="{{$details->requested_qty}}" name="issue_qty[]" class="form-control issue_qty" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
			  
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
        <input name="reservation_remark" id="reservation_remark" placeholder="" type="hidden"   value="{{ $get_data->reservation_remark }}"> 

        <input name="requested_by" id="requested_by" placeholder="" type="hidden"   value="{{ $get_data->requested_by }}"> 
        <input name="cost_center" id="cost_center" placeholder="" type="hidden"   value="{{ $get_data->cost_center }}"> 
        <input name="distributor_id" id="distributor_id" placeholder="" type="hidden"   value="{{ $get_data->distributor_id }}">
        <input name="warehouse_id" id="warehouse_id" placeholder="" type="hidden"   value="{{ $get_data->warehouse_id }}">
        <input name="material_type_id" id="material_type_id" placeholder="" type="hidden"   value="{{ $get_data->material_type_id }}">
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ $get_data->id }}">
		@endif
<!--  End add row -->	
		 
	   <div class="full-width-box text-center">		
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg" id="issue_rese" name="btnsubmit">Save</button> 
			@else
			<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('issue_reservation_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
		$('#reservation_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
		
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
			 
	    $("#reservation_no").change(function(){
    var customer_type = jq('#customer_type').val();
 
    var reservation_no = jq('#reservation_no').val();
     
	// alert(reservation_no);
	if(reservation_no != '')
	{  
	  location.replace("{{ URL('issue_reservation/') }}"+"/"+reservation_no);    	
	}
	  
    });
   
   $(function(){
    var dates = jq('#asset_of_age_1').val(); 
     
    // or instead:
    // var maxDate = dtToday.toISOString().substr(0, 10);

   // alert(dates);
    $('#txtDate').attr('min', dates);
}); 
   
           
  
 });
 
  <!--row calculation-->
       jq('tbody').delegate('.issue_qty','keyup',function(){
	  
        var tr=jq(this).parent().parent();
        var issue_qty=tr.find('.issue_qty').val();
        var quantity=tr.find('.quantity').val();
        var available_qty=tr.find('.available_qty').val();


		if(parseInt(available_qty) >= parseInt(issue_qty) )
		{
			jq("#issue_rese").prop('disabled', false);
			tr.removeClass("checked");

			if(parseInt(quantity) >= parseInt(issue_qty))
			{
			
				// tr.find('.issue_qty').val("balance_qty1");
				jq("#issue_rese").prop('disabled', false);
				tr.removeClass("checked");

			}
			else
			{ 
				tr.addClass("checked");


				Swal.fire({
				
				icon: 'error',
				title: 'Issue quantity should be lesser than requested quantity.',
				showConfirmButton: false,
				timer: 2000
				}) 

				jq("#issue_rese").prop('disabled', true);
				//   tr.find('.issue_qty').val("");
				//  tr.find('.issue_qty').text("");
			}

		}else{
			
			tr.addClass("checked");
			
			Swal.fire({
				
				icon: 'error',
				title: 'Issue quantity should be lesser than available quantity.',
				showConfirmButton: false,
				timer: 2000
				}) 

				jq("#issue_rese").prop('disabled', true);
		}	
			
		 
    });   


	if ($('.checked').length > 0){

		jq("#issue_rese").prop('disabled', true);

	}



	
	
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

@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Asset Disposal Request 
	 </div>
	</div>      <!--page-title-heading-->
                            
	 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content"> 
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{route('asset_disposal_request_save')}}" method="post"  enctype="multipart/form-data">
			{{ csrf_field() }}
  
		 <div class="row">  
			 <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="disposal_request_no" class="ml-2 font-weight-bold">Disposal Request No </label>
                <input name="disposal_request_no" id="disposal_request_no" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->disposal_request_no : $last_code }}" autocomplete="off" required>
                <input name="disposal_request_no" id="disposal_request_no" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->disposal_request_no : $last_code }}" autocomplete="off" disabled="true" required readonly>
                </div>
            </div>   
		 	  
			   <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_request_date" class="font-weight-bold mb-2">Disposal Request Date</label>
                <input name="disposal_request_date" id="disposal_request_date" placeholder="" type="date"   class="form-control" value="{{ request()->route('id') ? $get_data->disposal_request_date : '' }}" autocomplete="off" required readonly>
	          </div>
	         </div>
			 
		   <div class="col-md-4"> 
			  <div class="position-relative form-group">
				<label  class="font-weight-bold mb-2" for="" class="">Requested By  </label>
				<input maxlength="250" name="" id="" readonly value="{{ucfirst($get_data->first_name)}} "  placeholder=" " type="text" class="form-control" autocomplete="off" > <input maxlength="250" name="requested_by" id="requested_by" readonly value="{{$get_data->requested_by}} "  placeholder=" " type="hidden" class="form-control" autocomplete="off"   > 
				  
			   </div> 
			  </div> 
		     </div>
			 
			    <div class="row">  
			  <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="requested_date" class="font-weight-bold mb-2">Requested Date  </label> 
                <input name="requested_date" id="requested_date" placeholder="" type="text" readonly  class="form-control" value="{{$get_data->requested_date}}" autocomplete="off" required >
	          </div>
	         </div>
			   
			 @php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->attachment_file!='')		
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="attachment_file" class="">Attachment</label>
	         <a class="image-link" href="{{asset('storage/app/'.$get_data->attachment_file)}}">View image</a>
	          <input  maxlength="250"  name="attachment_file" id="attachment_file" placeholder="" type="file" class="form-control" autocomplete="off" readonly>
	       </div>
          </div>
	    @else		
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       
	       
		    <label class="font-weight-bold mb-2" for="attachment_file" class="">Attachment is not uploaded</label>
	        <input  maxlength="250"  name="attachment_file" id="attachment_file" placeholder="" type="file" class="form-control" autocomplete="off" readonly>
	       </div>  
	      </div>
	     @endif
        @else
	     
	     @endif 
	         </div> 
			 
			  <div class="row"> 
			   <div class="col-md-12">
		       <div class="position-relative form-group">
			    <label for="disposal_remark" class="font-weight-bold mb-2">Disposal Note</label> 
                <input name="disposal_remark" id="disposal_remark" placeholder="" type="text"   class="form-control" value="{{ request()->route('id') ? $get_data->disposal_remark : '' }}" autocomplete="off" required readonly> <input name="disposal_remark" id="disposal_remark" placeholder="" type="hidden"   class="form-control" value="{{$get_data->disposal_remark}}" autocomplete="off" required readonly>
				<input  maxlength="120" name="updated_id" id="updated_id" type="hidden" class="form-control" value="{{$get_data->id}}" autocomplete="off" required>
	          </div>
	         </div> 
	        </div>
			
	 <section> 
	   @php 	
		$j=''; 	
		@endphp
	<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
		 <tr>
		 <th style="min-width:190px; text-align: center;">Asset</th>
		   <th style="min-width: 190px; text-align: center;">Asset Tag No</th>
		   <th style="min-width: 190px; text-align: center;">Date of Purchase</th>
			<th style="min-width: 190px; text-align: center;">Age of Asset (Month)</th>
			<th style="min-width: 190px; text-align: left;">Net Book Value</th>
			<th style="min-width: 190px; text-align: left;">Asset Condition </th>
			
			<th style="min-width: 190px; text-align: left;">Method of Disposal</th>
			<th style="min-width: 190px; text-align: left;">Reason for Disposal</th>
			<th style="min-width: 190px; text-align: left;">Expected Disposal Date</th>
			<th>  </th> 
		 </tr>
		</thead>     
		 	
		<tbody id="dynmic_row">
		 @foreach($get_details as $key=> $get_detail)
		  <tr id="row_{{$key}}">  
			<td style="width: 30%;" id="mitem_{{$key}}" > 
			 
			 <input type="text" id="" value="{{$get_detail->asset_code}}" name="" class="form-control"  ="" readonly>
			 <input type="hidden" id="get_asset_{{$key}}" value="{{$get_detail->asset_id}}" name="asset[]" class="form-control"  ="" readonly>
			 	 	   
			</td>
							
			<td id="uitem_{{$key}}" style="width: 10%;">
			<input readonly  id="asset_tag_{{$key}}" name="asset_tag[]" value="{{ request()->route('id') ? $get_detail->asset_tag_no : '' }}" type="" class="form-control"> 
			 
			</td> 
									
			<td id="qitem_{{$key}}"> 
			<input  readonly id="date_of_pu_{{$key}}" value="{{ request()->route('id') ? $get_detail->date_of_purchase : '' }}" type="" name="date_of_purchase[]" class="form-control " autocomplete="off" required="" >
			</td>
			<td id="pitem_{{$key}}"> 
			<input  readonly  autocomplete="off" value="{{ request()->route('id') ? $get_detail->age_of_asset : '' }}"  id="asset_of_age_{{$key}}" type="" name="asset_of_age[]" class="form-control price"> 
			</td>
		 				
			<td id="vitem_{{$key}}" >
			   <input value="{{$key}}" id="increment" type="hidden" name="" class="form-control">
			<input  readonly value="{{ request()->route('id') ? $get_detail->net_book_value : '' }}"  id="net_book_v_{{$key}}"  type="" name="net_book_value[]" class="form-control vat" required="" autocomplete="off">  
			</td>
			
			 <td id="condition_codes_{{$key}}" >  
				<select type="text" id="get_condition_code_{{$key}}" name="condition_code[]" class="form-control" required="" > 
			       @if(request()->route('id')) 
					@foreach($get_dispose_conditions as $get_dispose_condition)
					<option {{$get_detail->asset_condition == $get_dispose_condition->id ? 'selected' : '' }} value ="{{$get_dispose_condition->id}}">{{$get_dispose_condition->description}} </option>
					@endforeach 
					 @else 
					 @foreach($get_dispose_conditions as $get_dispose_conditions)
					<option value ="{{$get_dispose_conditions->id}}">{{$get_dispose_conditions->description}} </option>
					@endforeach 
					@endif  
				</select>
			</td> 
			
			
			
			 <td id="vitem_{{$key}}" > 
			<select   id="get_condition_code3_{{$key}}" type="" name="condition_code3[]" class="form-control vat" required="" autocomplete="off"> 
			@if(request()->route('id')) 
					@foreach($get_dispose_conditions3 as $get_dispose_c)
					<option {{$get_detail->method_of_disposal == $get_dispose_c->id ? 'selected' : '' }} value ="{{$get_dispose_c->id}}">{{$get_dispose_c->description}} </option>
					@endforeach 
					 @else 
					 @foreach($get_dispose_conditions3 as $get_dispose_conditions3)
					<option value ="{{$get_dispose_conditions3->id}}">{{$get_dispose_conditions3->description}} </option>
					@endforeach 
					@endif  
				</select>
			</td>

			 <td id="vitem_{{$key}}" > 
			<select   id="get_condition_code2_{{$key}}" type="" name="condition_code2[]" class="form-control vat" required="" autocomplete="off"> 
			@if(request()->route('id')) 
					@foreach($get_dispose_conditions2 as $get_dispose_cond)
					<option {{$get_detail->reason_for_disposal == $get_dispose_cond->id ? 'selected' : '' }} value ="{{$get_dispose_cond->id}}">{{$get_dispose_cond->description}} </option>
					@endforeach 
					 @else 
					 @foreach($get_dispose_conditions2 as $get_dispose_conditions2)
					<option value ="{{$get_dispose_conditions2->id}}">{{$get_dispose_conditions2->description}} </option>
					@endforeach 
					@endif  
				</select> 
			</td>
			 
			<td id="titem_{{$key}}">
			 <input readonly value="{{ request()->route('id') ? $get_detail->expected_disposal_date : '' }}"  id="det_expected_disposal_date_{{$key}}" type="" name="expected_disposal_date[]" class="form-control expected_disposal_date" autocomplete="off"> 
			</td>
								
			<td> 
			<button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})"><i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		 </tr>
		 
		  @php
		 $j=$key;
		 @endphp  
		 		 @endforeach
			<input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">		
			
		</tbody>
       </table>
			
			<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
			</td>
	  </div>       <!--panel panel-footer-->
		</section>
			  
        @if(request()->route('id'))
		
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_disposal_request_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
// $('#invoice_date').val(new Date().toJSON().slice(0,10));
	   jq("#back").click(function(){
		   window.history.back();
	   })
  
         
			  


				// $(".addRow").removeAttr('disabled');
		
	    $('#get_asset_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 /*   function calculate(){
	 var ftotal=0;
	 var fnet_total=0;
	 var fvat=0;
	 var fgross=0;
	 var fexcise=0;
	 var fprice=0;
	 var ldisc=0; */
<!--Trading Center-->
 jq("#get_asset_1").change(function(){
			var get_asset_1 = jq('#get_asset_1').val();
			 get_assets(get_asset_1);

			  // calculate();
			 }); 
           
  
 });
	 
	 
	/*   var i=inc;
		  jq('.addRow').on('click',function(){
		  i++;
		  addRow(i);
		 }); */
<!--add row	-->	
  	var i=inc;

	//var brand_id = jq('#brand_id').val();
	//$(".addRow").prop("disabled", true);

    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	 
<!--getting material of first row-->		
	 $('#get_asset_0').change(function(){
	
	   var row=0;
	   
	    
	   
	    var id =  jq('#get_asset_0').val();
		 get_asset_alls(id,row);
	     calculate();
	   
     });
   
	 
    function addRow(value)
    {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_asset_'+value+'"   name="asset[]" class="form-control get_asset" required></td>'+
		
          '<td id="uitem_'+value+'" style="width: 10%;"><input type="text" readonly id="asset_tag_'+value+'" name="asset_tag[]" class="form-control asset_tag" required> </td>'+
		
        '<td id="qitem_'+value+'"><input readonly autocomplete="off" type="text" value="" id="date_of_pu_'+value+'" name="date_of_purchase[]" class="form-control date_of_purchase"  )"required></td>'+
		
		
        '<td id="pitem_'+value+'"> <input readonly type="text" value="" id="asset_of_age_'+value+'" name="asset_of_age[]" class="form-control asset_of_age">    </td>'+
	 
		'<td id="vitem_'+value+'"> <input readonly type="text" value="" id="net_book_v_'+value+'" name="net_book_value[]" class="form-control net_book_value" required=""> </td>'+
		
		
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_condition_code_'+value+'"  name="condition_code[]" class="form-control get_condition_code" required=""></td>'+ 
		
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_condition_code3_'+value+'"  name="condition_code3[]" class="form-control get_condition_code3" required=""></td>'+
		 	'<td style="width: 15%;" id="mitem_"><select type="text" id="get_condition_code2_'+value+'"  name="condition_code2[]" class="form-control get_condition_code2" required=""></td>'+
	 
        ' <td id="titem_'+value+'"> <input type="date" value="" id="det_expected_disposal_date_'+value+'" name="expected_disposal_date[]" class="form-control expected_disposal_date" required> </td>'+  
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr); 
		
		<!--getting material name-->
		   get_assets(value);
		    get_dispose_conditions(value);
		    get_dispose_conditions2(value);
		    get_dispose_conditions3(value);
			//alert(value);
		<!--getting material uom-->	
		     $('#get_asset_'+value+'').change(function(){
		       var id =  jq('#get_asset_'+value+'').val();
			  // reset_value1(value);
			 // alert(get_asset_'+value+');
			    get_asset_alls(id,value);
			  // reset_value1(value);
		 //calculate(); 
			   /*  setTimeout(function(){
                   var asset_tag_id_id =  jq('#asset_tag_id_'+value+'').val();  
                 				   
				   get_asset_price(asset_tag_id_id,asset_id,value);
				   get_asset_alt_packing_size(asset_tag_id_id,asset_id,value);
            
                }, 1000); */
             });
			  
    };	
<!--end add row	-->
  <!--get_asset_uom--> 
  
   function get_asset_alls(id,row)
    { 
			// alert($id);
			jq.ajax({
			url: "{{ URL('get_asset_alls/') }}"+"/" +id+'/'+row,   
			type:"GET",

			success:function(respons)
			{
				 //alert(respons);
				 var json = JSON.parse(respons);
			 
			 
			  // $('#get_asset_'+row+'').val(json.asset_code);
			  $('#asset_tag_'+row+'').val(json.asset_tag_id);
			  $('#date_of_pu_'+row+'').val(json.purchase_date); 
			  $('#asset_of_age_'+row+'').val(json.asset_life); 
			  $('#net_book_v_'+row+'').val(json.net_book_value); 

			 
	   }
   });
   }
	/* function get_asset_all(asset_id1,row){
		
		 jq.ajax({
		      url: "{{ URL('get_asset_all/') }}"+"/" +asset_id1+'/'+row,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#asset_tag_id_'+row+'').html(respons);
			}
         
          }
       });
     }
	  */
	  
	<!--get_asset_name--> 
	function get_assets(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_asset_detils/') }}",
              type:"GET",
              
          success:function(respons)
          {
            if(respons) 
			{
				jq('#get_asset_'+value+'').html(respons);
				$('#get_asset_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	            $('#get_asset_'+value+'')[0].sumo.reload();   
			}
          }
       });
     }
	 
	 function get_dispose_conditions(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_dispose_conditions/') }}",
              type:"GET",
              
          success:function(respons)
          {
            if(respons) 
			{
				jq('#get_condition_code_'+value+'').html(respons);
				$('#get_condition_code_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	            $('#get_condition_code_'+value+'')[0].sumo.reload();   
			}
          }
       });
     } 
	 
	 function get_dispose_conditions2(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_dispose_conditions2/') }}",
              type:"GET",
              
          success:function(respons)
          {
            if(respons) 
			{
				jq('#get_condition_code2_'+value+'').html(respons);
				$('#get_condition_code2_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	            $('#get_condition_code2_'+value+'')[0].sumo.reload();   
			}
          }
       });
     } 
	 
	 function get_dispose_conditions3(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_dispose_conditions3/') }}",
              type:"GET",
              
          success:function(respons)
          {
            if(respons) 
			{
				jq('#get_condition_code3_'+value+'').html(respons);
				$('#get_condition_code3_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	            $('#get_condition_code3_'+value+'')[0].sumo.reload();   
			}
          }
       });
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
       


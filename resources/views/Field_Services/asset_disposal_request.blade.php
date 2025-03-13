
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
                <label for="disposal_request_no" class="ml-2 font-weight-bold">Disposal Request No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
                <input name="disposal_request_no" id="disposal_request_no" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->disposal_request_no : $last_code }}" autocomplete="off" required>
                <input name="disposal_request_no" id="disposal_request_no" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->disposal_request_no : $last_code }}" autocomplete="off" disabled="true" required>
                </div>
            </div>   
		 	  
			   <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_request_date" class="font-weight-bold mb-2">Disposal Request Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="disposal_request_date" id="disposal_request_date" placeholder="" type="date"   class="form-control" value="{{ request()->route('id') ? $get_data->disposal_request_date : '' }}" autocomplete="off" required>
	          </div>
	         </div>
			 
		   <div class="col-md-4"> 
			  <div class="position-relative form-group">
				<label  class="font-weight-bold mb-2" for="" class="">Requested By  </label>
				<input maxlength="250" name="" id="" readonly value="{{ucfirst($login_user->first_name)}} "  placeholder=" " type="text" class="form-control" autocomplete="off"  {{$login_user->id}} > <input maxlength="250" name="requested_by" id="requested_by" readonly value="{{$login_user->id}} "  placeholder=" " type="hidden" class="form-control" autocomplete="off"   > 
				
			   </div> 
			  </div> 
		     </div>
			 
			    <div class="row">  
			  <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="requested_date" class="font-weight-bold mb-2">Requested Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>  </label> 
                <input name="requested_date" id="requested_date" placeholder="" type="text" readonly  class="form-control" value="{{$login_user->created_at}}" autocomplete="off" required>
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
	          <input  maxlength="250"  name="attachment_file" id="attachment_file" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
          </div>
	    @else		
         <div class="col-md-4">
	      <div class="position-relative form-group">
	       
	       
		    <label class="font-weight-bold mb-2" for="attachment_file" class="">Attachment is not uploaded</label>
	        <input  maxlength="250"  name="attachment_file" id="attachment_file" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>  
	      </div>
	     @endif
        @else
	     <div class="col-md-4">
	      <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="attachment_file" class="">Attachment</label> 
		    <input  maxlength="250"  name="attachment_file" id="attachment_file" placeholder="" type="file" class="form-control" autocomplete="off">
	       </div>
	      </div>	
	     @endif 
	         </div> 
			 
			  <div class="row"> 
			   <div class="col-md-12">
		       <div class="position-relative form-group">
			    <label for="disposal_remark" class="font-weight-bold mb-2">Disposal Note<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
                <input name="disposal_remark" id="disposal_remark" placeholder="" type="text"   class="form-control" value="{{ request()->route('id') ? $get_data->disposal_remark : '' }}" autocomplete="off" required>
	          </div>
	         </div> 
	        </div>
			
	 <section> 
	   
	<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
		 <tr>
		 <th style="min-width:350px; text-align: center;">Asset</th>
		   <th style="min-width: 150px; text-align: center;">Asset Tag No</th>
		   <th style="min-width: 150px; text-align: center;">Date of Purchase</th>
			<th style="min-width: 150px; text-align: center;">Age of Asset (Month)</th>
			<th style="min-width: 150px; text-align: left;">Net Book Value</th>
			<th style="min-width: 190px; text-align: left;">Asset Condition </th> 
			<th style="min-width: 190px; text-align: left;">Method of Disposal</th>
			<th style="min-width: 190px; text-align: left;">Reason for Disposal</th>
			<th style="min-width: 190px; text-align: left;">Expected Disposal Date</th>
			<th>  </th> 
		 </tr>
		</thead>     
							
		<tbody id="dynmic_row">
		 
			<td style="width: 30%;" id="mitem_1" > 
			<select type="text" id="get_asset_1" name="asset[]" class="form-control"  ="" >
			 <option value=""></option>
			  @foreach($get_asset_all as $material_name)
			<option value ="{{$material_name->id}}">
			{{$material_name->asset_code}} - {{$material_name->asset_description}}</option>
			@endforeach
			 </select> 
			</td>
							
			<td id="uitem_1" style="width: 10%;">
			<input  id="asset_tag_1" name="asset_tag[]" type="hidden" class="form-control"> 
			 
			</td> 
									
			<td id="qitem_1"> 
			<input  value=""  id="date_of_pu_1" type="hidden" name="date_of_purchase[]" class="form-control " autocomplete="off" required="" >
			</td>
			<td id="pitem_1">
			 
			<input  value="" autocomplete="off"  id="asset_of_age_1" type="hidden" name="asset_of_age[]" class="form-control price" required>
					 
			</td>
		 				
			<td id="vitem_1" >
			 
			<input value=""  id="net_book_v_1" type="hidden" name="net_book_value[]" class="form-control vat" required="" autocomplete="off"> 
			 
			</td>
			
			 <td id="condition_codes_1" > 
			   
				<select type="text" id="get_condition_code_1" name="condition_code[]" class="form-control" required="" >
			 <option value=""></option>
			  
			 </select> 
			 
			
			
			 <td id="vitem_1" >
		
			<input value=""  id="get_condition_code3_1" type="hidden" name="condition_code3[]" class="form-control vat" required="" autocomplete="off"> 
			
			</td>

			</td>
			
			 <td id="vitem_1" >
			 
			<input value=""  id="get_condition_code2_1" type="hidden" name="condition_code2[]" class="form-control vat" required="" autocomplete="off"> 
			 
			</td>
			 
			<td id="titem_1">
			 <input value=""  id="det_expected_disposal_date_1" type="date" name="expected_disposal_date[]" class="form-control expected_disposal_date" autocomplete="off" required> 
			</td>
								
			<td> 
			<button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,1)"><i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		 </tr>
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
 $('#invoice_date').val(new Date().toJSON().slice(0,10));
	   jq("#back").click(function(){
		   window.history.back();
	   })
  
         
			  
			   jq('#dynmic_row').empty();

				$(".addRow").removeAttr('disabled');
				$(".addRow").click();
		   
	    //$('#outlet').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   // $('#distibutor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#get_asset_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  
<!--Trading Center-->
jq("#get_asset_1").change(function(){
			var get_asset_1 = jq('#get_asset_1').val();
			 get_asset(get_asset_1);

			 
			 });
           
  
 });
	 
<!--add row	-->	
	var i=0;

	//var brand_id = jq('#brand_id').val();
	$(".addRow").prop("disabled", true);

    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_asset_0').change(function(){
	
	   var row=0;
	   
	   
	   get_asset_all(id,row);
	    var id =  jq('#get_asset_0').val();
	  
	   
     });
 
	 
    function addRow(value)
    {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_asset_'+value+'"   name="asset[]" class="form-control get_asset" ></td>'+
		
          '<td id="uitem_'+value+'" style="width: 10%;"><input type="text" readonly id="asset_tag_'+value+'" name="asset_tag[]" class="form-control asset_tag"> </td>'+
		
        '<td id="qitem_'+value+'"><input readonly autocomplete="off" type="text" value="" id="date_of_pu_'+value+'" name="date_of_purchase[]" class="form-control date_of_purchase"  )"></td>'+
		
		
        '<td id="pitem_'+value+'"> <input readonly type="text" value="{{ request()->route('id') ? $get_asset_all->asset_life : ''}}" id="asset_of_age_'+value+'" name="asset_of_age[]" class="form-control asset_of_age">    </td>'+
	 
		'<td id="vitem_'+value+'"> <input readonly type="text" value="" id="net_book_v_'+value+'" name="net_book_value[]" class="form-control net_book_value" required=""> </td>'+
		
		
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_condition_code_'+value+'"  name="condition_code[]" class="form-control get_condition_code" required=""></td>'+
			'<td style="width: 15%;" id="mitem_"><select type="text" id="get_condition_code3_'+value+'"  name="condition_code3[]" class="form-control get_condition_code3" required=""></td>'+
		
		
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_condition_code2_'+value+'"  name="condition_code2[]" class="form-control get_condition_code2" required=""></td>'+
		 
        ' <td id="titem_'+value+'"> <input type="date" value="" id="det_expected_disposal_date_'+value+'" name="expected_disposal_date[]" class="form-control expected_disposal_date"> </td>'+  
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr); 
		
		<!--getting material name-->
		    get_asset(value);
		    get_dispose_condition(value);
		    get_dispose_condition2(value);
		    get_dispose_condition3(value);
			//alert(value);
		<!--getting material uom-->	
		     $('#get_asset_'+value+'').change(function(){
		       var id =  jq('#get_asset_'+value+'').val();
			 //  reset_value1(value);
			 // alert(get_asset_'+value+');
			    get_asset_all(id,value);
			  
			   /*  setTimeout(function(){
                   var asset_tag_id_id =  jq('#asset_tag_id_'+value+'').val();  
                 				   
				   get_asset_price(asset_tag_id_id,asset_id,value);
				   get_asset_alt_packing_size(asset_tag_id_id,asset_id,value);
            
                }, 1000); */
             });
			  
    };	
<!--end add row	-->
  <!--get_asset_uom-->
  
   function get_asset_all(id,row)
    { 
			 
			jq.ajax({
			url: "{{ URL('get_asset_all/') }}"+"/" +id+'/'+row,   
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
	function get_asset(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_asset_detil/') }}",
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
	 
	 function get_dispose_condition(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_dispose_condition/') }}",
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
	 
	 function get_dispose_condition2(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_dispose_condition2/') }}",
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
	 
	 function get_dispose_condition3(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_dispose_condition3/') }}",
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
	 
        if(row==1){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{
      // calculate(); 
      var i = r.parentNode.parentNode.rowIndex;
     document.getElementById("myTable").deleteRow(i);
		}
}
		
</script>	
       


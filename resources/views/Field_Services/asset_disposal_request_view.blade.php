
@include('theme_layout/header')
@include('theme_layout/nav')

@php
	$row1 = date("d-m-Y", strtotime($get_data->disposal_request_date));
	@endphp
			

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Asset Disposal Request View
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
	 
	
		 <div class="row">  
			 <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="disposal_request_no" class="ml-2 font-weight-bold">Disposal Request No </label>
                <input name="disposal_request_no" id="disposal_request_no" placeholder="" type="hidden" maxlength="25" class="form-control" value="" autocomplete="off" required>
                <input name="disposal_request_no" id="disposal_request_no" placeholder="" type="text" maxlength="25" class="form-control" value="{{$get_data->disposal_request_no}} "  readonly autocomplete="off" disabled="true" required>
                </div>
            </div>   
		 	  
			   <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_request_date" class="font-weight-bold mb-2">Disposal Request Date</label>
                <input name="disposal_request_date" id="disposal_request_date" placeholder="" type=""   class="form-control" value="{{date('d-m-Y',strtotime($get_data->disposal_request_date))}} " readonly autocomplete="off" required>
	          </div> 
	         </div>
			 
		   <div class="col-md-4"> 
			  <div class="position-relative form-group">
				<label  class="font-weight-bold mb-2" for="" class="">Requested By  </label>
				<input maxlength="250" name="" id="" readonly value="{{ucfirst($get_data->first_name)}} "  placeholder=" " type="text" class="form-control" autocomplete="off"  >  
				
			   </div> 
			  </div> 
		     </div>
			 
			    <div class="row"> 
			 			
			  <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="requested_date" class="font-weight-bold mb-2">Requested Date  </label> 
                <input name="requested_date" id="requested_date" placeholder="" type="text" readonly  class="form-control" value="{{$get_data1->requested_date}}" autocomplete="off" required>
	          </div> 
	         </div>
			 
			  @if($get_data->attachment_file!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			<label class= "font-weight-bold ml-2" for="attachment_file" class="font-weight-bold mb-2">Attachment</label>
			<a href="{{asset('storage/app/'.$get_data->attachment_file)}}"  data-lightbox="mygallery">
			 <img src="{{asset('storage/app/'.$get_data->attachment_file)}}" alt="" height="80px" width="70px" class="ml-4"></a>
		   </div>  
		  </div>
		 @else
			 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		  
			 <label class="font-weight-bold mb-2" for="attachment_file" class="font-weight-bold mb-2">Attachment is not uploaded</label><input  type="file"  name="requested_date" id="requested_date" placeholder=""  readonly  class="form-control"  autocomplete="off" required>
			</div>  
		  </div>
	     @endif
			    
			   
	         </div> 
			 
			  <div class="row"> 
			   <div class="col-md-12">
		       <div class="position-relative form-group">
			    <label for="disposal_remark" class="font-weight-bold mb-2">Disposal Note</label> 
                <input name="disposal_remark" id="disposal_remark" placeholder="" type="text"   class="form-control" value="{{$get_data->disposal_remark}} " readonly autocomplete="off" required>
	          </div>
	         </div> 
	        </div> 
			
	<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
       <table class="table   table-hover  table-bordered" id=" " style=" ">
        <thead>
		 <tr>
		 <th style="min-width:350px; text-align: center;">Asset</th>
		   <th style="min-width: 150px; text-align: center;">Asset Tag No</th>
		   <th style="min-width: 150px; text-align: center;">Date of Purchase</th>
			<th style="min-width: 150px; text-align: center;">Age of Asset (Month)</th>
			<th style="min-width: 150px; text-align: left;">Net Book Value</th>
			<th style="min-width: 190px; text-align: left;">Asset Condition </th>
			<th style="min-width: 190px; text-align: left;">Reason for Disposal</th>
			<th style="min-width: 190px; text-align: left;">Method of Disposal</th>
			<th style="min-width: 190px; text-align: left;">Expected Disposal Date</th>
			 
		 </tr>
		</thead>     
							
		<tbody id="dynmic_row">
		
		@foreach($get_details as $get_detail)
		 <tr>
			<td style="width: 30%;" id="mitem_1" > 
			<label type="text" id="get_asset_1" value="" name="asset[]" class="form-control"   readonly> {{$get_detail->asset_code}} - {{$get_detail->asset_description}}</label>
			</td>
				 
			<td id="uitem_1" style="width: 10%;">
			<label  id="asset_tag_1" name="asset_tag[]" value="" type="text" class="form-control"readonly>  {{$get_detail->asset_tag_no}}  </label>
			 
			</td> 
			<td id="qitem_1"> 
			<label   id="date_of_pu_1" type="text" value="" name="date_of_purchase[]" class="form-control " autocomplete="off" required=""  readonly> {{date('d-m-Y',strtotime($get_detail->date_of_purchase))}} </label>
			</td>
				<td id="pitem_1">
			 
			<label  autocomplete="off"  id="asset_of_age_1" type="text" name="asset_of_age[]" class="form-control price" value="" readonly> {{$get_detail->age_of_asset}}  </label>
					 
			</td>
			<td id="vitem_1" >
			 
			<label   id="net_book_v_1" type="text" name="net_book_value[]" class="form-control vat" required="" autocomplete="off" value="" readonly> {{$get_detail->net_book_value}}  </label>
			 
			</td>
			
			 
			 <td id="condition_codes_1" >  
				<label type="text" id="get_condition_code_1" name="condition_code[]" class="form-control" required="" value="" readonly> {{$get_detail->descr1}}   </label>
			</td>
			 
			 <td id="vitem_1" > 
			<label   id="get_condition_code2_1" type="text" name="condition_code2[]" class="form-control vat" required="" autocomplete="off" value="" readonly> {{$get_detail->descr2}}  </label>
			 
			</td>
			 
			 <td id="vitem_1" >
		
			<label  id="get_condition_code3_1" type="text" name="condition_code3[]" class="form-control vat" required="" autocomplete="off" value="" readonly>{{$get_detail->descr3}}  </label>
			
			</td>
			 
			<td id="titem_1">
			 <label id="det_expected_disposal_date_1" type="text" name="expected_disposal_date[]" class="form-control expected_disposal_date" autocomplete="off" value=""  readonly>{{date('d-m-Y',strtotime($get_detail->expected_disposal_date))}} </label> 
			</td>
			</tr>
			@endforeach
			
 		
		</tbody>
       </table>
			
			 
	  </div>       <!--panel panel-footer-->
		
		
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
 <script>

    var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
       
		
</script>	
       


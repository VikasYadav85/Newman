@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Work Center
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('work_center_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('work_center_store') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
    <div class="mb-3 card">
	  <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
         <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Work Center</a></li>
	     <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Overhead Cost</a></li>
	     <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Operation</a></li>
	    </ul>
	 </div>
	<div class="card-body">
	  <div class="tab-content">
	   <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
         <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Center Code:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				 <div class="position-relative form-group"> 
			     	<input name="work_center_code" id="work_center_code" placeholder="" type="text"  class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_center_code : $last_code}}" readonly="readonly" autocomplete="off" required>  
				 </div>
			   </div>
			 
			   <div class="col-md-2">
		         <div class="position-relative form-group">
			       <label for="fname" class="font-weight-bold mb-2">Work Center Name:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
                 </div>
	          </div>
			  <div class="col-md-4">
		        <div class="position-relative form-group"> 
			      <input name="work_center_name" id="work_center_name" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_center_name : ''}}"  autocomplete="off" required>  
	            </div>
	           </div>
			 </div>

			  <div class="row">
			    <div class="col-md-2">
		         <div class="position-relative form-group">
			       <label for="fname" class="font-weight-bold mb-2">Cost Center <i class="fa   fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
                 </div>
	           </div>
			    <div class="col-md-4">
                    <div class="position-relative form-group">
                     <select name="cost_center" id="cost_center" class="form-control check_req" autocomplete="off" required>
                      <option value=""></option>
					   @foreach($cost_center as $cost_center_data)
				      <option value="{{$cost_center_data->id}}">{{$cost_center_data->cost_center_code}} -  {{$cost_center_data->cost_center_name}} </option>
			         	@endforeach
                      </select>
                   </div>
                </div>
				<!-- <div class="row"> -->
			   <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Plant<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				  <div class="col-md-4">
					<select class="form-control" name="plant" id="plant_id" >
						<option value=""></option>
					@foreach($plant as $key => $plant_data)
						<option value="{{$plant_data->id}}">{{$plant_data->plant_code}} - {{$plant_data->plant_name}}</option>
                      
                     @endforeach
                    </select>
              </div>  
               
			    
          </div> 
		       <div class="row">
			    <div class="col-md-2">
		         <div class="position-relative form-group">
			        <label for="fname" class="font-weight-bold mb-2">Operation Hour From:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
                 </div>
	            </div>
			    <div class="col-md-4">
		           <div class="position-relative form-group">
		            <input  placeholder="" name="operation_hour" id="operation_hour" type="time" class="form-control" <?php if(isset($get_data->operation_hour)) echo date('H:i',strtotime($get_data->operation_hour)); else echo date("Y-m-d"); ?>  autocomplete="off"> 
	               </div> 
	            </div>
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">To:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>

				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="to_hour" id="to_hour" placeholder="" type="time" class="form-control check_req" <?php if(isset($get_data->to_hour)) echo date('H:i',strtotime($get_data->to_hour)); else echo date("Y-m-d"); ?>  autocomplete="off">  
				</div>
			   </div>
			   
			  </div>
			  <div class="row">
			  <div class="col-md-2">
		         <div class="position-relative form-group">
                    <label class="font-weight-bold mb-2" for="" class=""> Status :<i class="fa  fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	             </div>
			    </div> 
	          <div class="col-md-4"> 
	            <div class="position-relative form-group">
				  <select class="mb-2 form-control check_req" name="status" id="status"    required>  
					@if(request()->route('id')) 												
						<option></option>
						<option {{ $get_data->status == 'Active' ? 'selected' : '' }} value ="Active">Active</option>
						<option {{ $get_data->status == 'Inactive' ? 'selected' : '' }} value ="Inactive">Inactive</option>
					@else 
	                   <option></option>
			        	<option value ="Active">Active</option>
			    	 <option value ="Inactive">Inactive</option> 				 
	                @endif	 			 
	              </select>
               </div>
            </div> 
			</div> 
	         </div>

			

	
     <div class="tab-pane " id="tab-eg115-1" role="tabpanel">
      <section> 
      
	  <div class="panel panel-footer "  > 
       <table class="table table-bordered users " id="myTable" style="width: 100%;">
        <thead>
         <tr>
		 
		   <th id="mt" style="min-width:380px; text-align: center;">Item Description </th>
		   <th  id="um" style="min-width: 130px; text-align: center;"> Unit Per Hour</th>
		   
		   <th style="min-width:140px; text-align: center;">Cost</th>  
		   <th id="del"> </th>       
		 </tr>
	    </thead>
							 
		<tbody class="tbody_dynmic" id="dynmic_row">
		 <tr id="row_0">
		  <td style="" id="servicelabour_0" > 
		     <input autocomplete="off" value="" required  id="item_description_0" type="text" name="item_description[]" class="form-control item_description"> 
		  </td>

		  <td id="unite_per_houre_0">
		   <input autocomplete="off" value="" required  id="unite_per_hour_0" type="text" name="unite_per_hour[]" class="form-control unite_per_hour" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		  </td> 

		 

		  <td id="serviceamount_0"> 
		   <input autocomplete="off" value=""  id="item_description_cost_0" type="text" name="item_description_cost[]" class="form-control item_description_cost" required="" > 
		   <input autocomplete="off" value="0" id="item_description_totali" type="hidden" name="item_description_totali" class="form-control "> 
		    </td>
 					
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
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
			 <strong class="float-left">Item Description Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right" id="item_description_total">0.00</span>
			</td> 
        </tr>        
       </table>
   </div>
   
   <div class="tab-pane " id="tab-eg115-2" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer "  > 
       <table class="table table-bordered users " id="myTable1" style="width: 100%;">
        <thead>
         <tr> 
		   <th id="mt" style="min-width:150px; text-align: center;">Operation</th>
		   <th  id="um" style="min-width: 330px; text-align: center;">Operation Description</th>
		      <th id="del"> </th>       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
		 <tr id="row1_0">
		  <td style="" id="sparepart_0" > 
		   <input autocomplete="off" value=""  id="operation_0" type="text" name="operation[]" class="form-control operation" required="" > 
		  </td> 

		  <td id="qitem_0"> 
		   <input autocomplete="off" value=""  id="operation_description_0" type="text" name="operation_description[]" class="form-control operation_description" required="" >
		    </td> 
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow1(this,0)">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow1">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
		 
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
			<a href="{{route('work_center_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
			
			function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			} 
   jq(document).ready(function(){
     $('#maintenance_request_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     $('#technician').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#operation_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#plant_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     
	 

	 
<!--row calculation-->
  
 

	jq('.tbody_dynmic').delegate('.item_description_cost','focusout',function(){
		   
        var tr=jq(this).parent().parent();
        var unite_per_hour_time=tr.find('.item_description_cost').val();
      //  var rate_amounts=tr.find('.rate').val();
	    var value=tr.find('.rowm').val();
        var dtotal=0; 
		  
			/* Getting total */  

			if(unite_per_hour_time==''){ 
			reset_value();
			function reset_value(){
		      tr.find('.item_description_cost').val('');  
			  tr.find('.item_description_cost_text').text(''); 
		     }
	    }
		  
			/* Getting total */ 

    	   var total=(unite_per_hour_time);
		   var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

            tr.find('.item_description_cost_text').text(total_value1);
            tr.find('.item_description_cost').val(total);  
		     calculate1();   
			 
    });

	

	var i=0;
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	  function addRow(value){
	 
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="servicelabour_'+value+'"> <input autocomplete="off" value="" required  id="item_description_'+value+'" type="text" name="item_description[]" class="form-control item_description"> </td>'+

		'<td id="unite_per_houre_'+value+'"> <input autocomplete="off" value=""  id="unite_per_hour_'+value+'" required type="text" name="unite_per_hour[]" class="form-control unite_per_hour" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
  
		' <td id="serviceamount_'+value+'"> <input autocomplete="off" value=""  id="item_description_cost_'+value+'" type="text" name="item_description_cost[]" class="form-control item_description_cost" required="" >   </td>'+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
		 
		
		}


 var i=0;
    jq('.addRow1').on('click',function(){
		i++;
        addRow1(i);
    }); 
 
	 
		 function addRow1(value){
	 
		var tr='<tr id="row1_'+value+'">'+
		 '<td style="" id="sparepart_'+value+'" > <input autocomplete="off" value=""  id="operation_'+value+'" type="text" name="operation[]" class="form-control operation" required=""></td>'+

		  '<td id="qitem_'+value+'"> <input autocomplete="off" value=""  id="operation_description_'+value+'" type="text" name="operation_description[]" class="form-control operation_description" required="">  </td>'+

		  
		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow1(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row1').append(tr); 
		 
		}
	 
    	
    }); 

 
<!--end calculation	-->	

<!--total calculation-->
   function calculate1(){
	
	  var ftotal=0;
	  var fitem_description_cost=0;
	   var final_spare_total=0; 
	  var final_service_total=0; 
	  var final_total=0;  
   
				<!-- total calculation-->
				 setTimeout(function(){
                        
                   jq('.item_description_cost').each(function() {
                   var item_description_cost=jq(this).val()-0;
			       fitem_description_cost+=item_description_cost;
			 
                     });
              var item_description_cost_value = fitem_description_cost.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
					   document.getElementById("item_description_total").innerHTML  = item_description_cost_value;
                    document.getElementById("item_description_totali").value = fitem_description_cost;
           
                }, 200);   
 
				 
    } 
<!--end calculation	-->	
  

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

	  calculate1(); 

		}
}

  function deleteRow1(r,row) { 
	 
        if(row==0){
           Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{ 
        var i = r.parentNode.parentNode.rowIndex;
       document.getElementById("myTable1").deleteRow(i);

	    calculate(); 

		}
}
                      
</script>   

<script>
  $(document).ready(function() {
   $('.image-link').magnificPopup({type:'image'});
  });
</script>	
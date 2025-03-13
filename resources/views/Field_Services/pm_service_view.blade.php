@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%; 
} 
 
.file_drag_area  
{  
	width:600px;  
	height:400px;  
	border:2px dashed #ccc;  
	line-height:400px;  
	text-align:center;  
	font-size:24px;  
}  
.file_drag_over{  
	color:#000;  
	border-color:#000;  
}  
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
            
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">  
            <div>  
		   {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			 PM Service   
		   </div> 
           </div>
		 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form  enctype="multipart/form-data">  
				  {{ csrf_field() }}
	 <div class="mb-3 card"> 
<div class="card-body">
 <div class="form-row">
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="asset_category" class="">Select Asset category</label> 
				  <input autocomplete="off"  name="pm_services" id="pm_services" type="text" class="form-control" value="{{ $get_data->category_code }} - {{ $get_data->category_name }} "  readonly> 
			   </div>  
			</div>
 
			<div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="pm_services" class="">PM Service</label>
				  <input autocomplete="off"  name="pm_services" id="pm_services" type="text" class="form-control" value="{{ $get_data->pm_services}} "  readonly> 
				 
			   </div>  
			</div>
			
			
			
			<div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="check_type" class="">Check Type</label>
			  <input autocomplete="off"  name="pm_services" id="pm_services" type="text" class="form-control" value="{{ $get_data->check_code}} - {{ $get_data->chk_name}} "  readonly> 
			   </div>  
			</div>
			<div class="col-md-4">
         <div class="position-relative form-group">
		 <label for="status" class="ml-2 font-weight-bold">Labour</label>
			 <input autocomplete="off"  name="labourhour" id="labourhour" type="time" class="form-control" value="{{ $get_data->labourhour}}" readonly  >  
		</div>
     </div>
			<div class="col-md-4">
         <div class="position-relative form-group">
		 <label for="enabled" class="ml-2 font-weight-bold">Enabled ?</label>
			 <input autocomplete="off"  name="enabled" id="enabled" type="text" class="form-control" value="{{ $get_data->enabled}}" readonly  >  
		</div>
     </div>
	 <div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="inspection_type" class="">Inspection Type</label> 
			   <input autocomplete="off"  name="inspection_type" id="inspection_type" type="text" class="form-control" value="{{ $get_data->inspection_code}} - {{ $get_data->insp_name}}" readonly  >
				 
			   </div>   
			</div> 
		   </div>
		 </div>

		 <div class="card-header card-header-tab-animation">
			<ul class="nav nav-justified">
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Frequency</a></li>
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Part</a></li>
			
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Instruction</a></li>   
			<li class="nav-item">
			<a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Advanced</a></li>    
			
			</ul> 
		 </div><!--card-header card-header-tab-animation--> 
		<div class="card-body">
		 
		<div class="tab-content">  
		 <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">  
		   <div class="form-row"> 
		  
		  <!-- <div class="col-md-4" > 
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="date" class="">Date</label>
				  <input type="checkbox" class="form-control" id="dateBox1">  
				 <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
			   </div>  
			</div> -->
			<div class="col-md-4" >   
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="due_every" class="">Due Every</label> 
				 <input autocomplete="off"  name="due_every" id="due_every" type="text" class="form-control check_req" value="{{$get_data->due_every}}" readonly>  
			   </div>  
			</div>
			<div class="col-md-4" > 
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="due_every_type" class="">&nbsp;</label> 
				 <input autocomplete="off"  name="due_every_type" id="due_every_type" type="text" class="form-control check_req" value="{{$get_data->due_every_type}}" readonly>
			   </div>  
			</div>  
			<div class="col-md-4" > 
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="notify_avd_day" class="">Notify Advance in Days:</label> 
				 <input autocomplete="off"  name="notify_avd_day" id="notify_avd_day" type="number" class="form-control check_req" value="{{ $get_data->notify_avd_day }}" readonly>  
			   </div>  
			</div>
			</div>
			 
			  <div class="form-row"> 
			  @if($get_data->due_every_hour !='')
			<div class="col-md-4  ">  
			   <div class="position-relative form-group">
			    
				  <label class="font-weight-bold ml-2" for="due_every_hour" class="">Due Every in Hour</label> 
				 <input autocomplete="off"  name="due_every_hour" id="due_every_hour" type="text" class="form-control check_req" value="{{ $get_data->due_every_hour }}" readonly>  
			   </div>  
			</div>
			<div class="col-md-4 "> 
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="notify_hour" class="">Notify Hours in Advance:</label>  
				 <input autocomplete="off"  name="notify_hour" id="notify_hour" type="text" class="form-control check_req" value="{{ $get_data->notify_hour }}" readonly>  
			   </div>  
			</div>
			@endif
			 
			@if($get_data->due_mileage !='')
			<div class="col-md-4 ">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="due_mileage" class="">Due Every in Mileage </label>
				  <input autocomplete="off"  name="due_mileage" id="due_mileage" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" type="text" class="form-control" value="{{ $get_data->due_mileage }}"  readonly>  
				 
			   </div>  
			</div> 
			<div class="col-md-4  "> 
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="notify_mileage" class="">Notify Mileage in Advance:</label>  
				 <input autocomplete="off"  name="notify_mileage" id="notify_mileage" type="text" class="form-control check_req" value="{{ $get_data->notify_mileage }}" readonly>  
			   </div>  
			</div>
			@endif 
  </div>   
  </div>   
  
   <div class="tab-pane" id="tab-eg115-1" role="tabpanel">  
    
   <!-- <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
		 <tr>
		 <th style="min-width:330px; text-align: center;">Part</th> 
		   
		 </tr>
		</thead>
							
		<tbody id="dynmic_row">
		 <tr id="row_1">
		  	<td style="width: 60%;" id="mitem_1" > 
			<select type="text" id="part_tabs_0" name="part_tabs[]" class="form-control" required=""  >
			<option value=""></option> 
			<option value =""></option> 
			</select> 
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
   
      
		<div class="form-row" >  
		  <div class="col-md-4" > 
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="part_tabs" class="">Part</label>
				    <input autocomplete="off"  name="part_tabs" id="part_tabs" type="text" class="form-control check_req" value="{{ $partss }}" readonly> 
			   </div>  
			</div>  
		</div>  
		<!--<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>--> 
  </div>   
      	
  <div class="tab-pane" id="tab-eg115-2" role="tabpanel">   
   <div class="form-row">
   
     <div class="col-md-6" >
      <div class="position-relative form-group">
	   <label for="equipment" class="font-weight-bold mb-2">Equipment</label>  
		<input autocomplete="off"  name="equipment" id="equipment" type="text" class="form-control check_req" value="{{ $equipments }}" readonly >      
	</div>  
	</div>
	 
	<div class="col-md-4">
	 <div class="position-relative form-group">
	 <label for="images" class="ml-2 font-weight-bold">Images </label> 
	@php  
		$i1 = 0;
        $imgss = array(); 
		//dd(count($img));
		
        foreach($img as   $img1){ 
              $img1 ; @endphp   
     <a href="{{asset('storage/app/'.$img1)}}" data-lightbox="mygallery">
	 <img src="{{asset('storage/app/'.$img1)}}" alt="" height="80px" width="70px" class="ml-2" ></a> 
    @php    } @endphp
	
	 </div>
	 </div> 
	 
	 
   </div>
 </div>  
 
   <div class="tab-pane" id="tab-eg115-3" role="tabpanel">  
	   <div class="form-row">  
		 
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>PM Service With E-Mail Notification </h5> 
		   </div>  
		</div> 
		<div class="col-md-4" > 
		   <div class="position-relative form-group">  
			<label class="font-weight-bold ml-2 switch" for="email_notification" class=""> 
			<input type="checkbox" name="email_notification" id="email_notification"  <?php echo ($get_data->email_notification_check == 'on' ? 'checked' : '');?> readonly  onclick="return false;" onkeydown="return false;" class="form-control" > 
               <span class="slider round"></span>  </label>  
		   </div>   
		</div> 
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 
		   </div>  
		</div> 
		 
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>Linked PM Service</h5> 
		   </div>  
		</div>
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			<label class="font-weight-bold ml-2 switch" for="linked_pm_service_box" class=""> <input type="checkbox" class="form-control" id="linked_pm_service_box" name="linked_pm_service_box" <?php echo ($get_data->linked_pm_service_box == 'on' ? 'checked' : '');?> readonly  onclick="return false;" onkeydown="return false;" ><span class="slider round" ></span></label> 
		   </div>  
		</div>  
		<div class="col-md-4" > 
		   <div class="position-relative form-group">  
		   </div>   
		</div> 
		
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>Linked PM Services</h5>   
		   </div>  
		</div>
		<div class="col-md-4" > 
		   <div class="position-relative form-group">  
			 <input autocomplete="off" required name="linked_pm_service" id="linked_pm_service" type="text" class="form-control check_req" value="{{ $get_data->linked_pm_service }}" readonly placeholder=" ">  
		   </div>  
		</div>  
  </div>   
  
  <h2><u>PM Service Termination</u></h2>   
  <br>
  <div class="form-row">
  <div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>Termination Tracking On (Date):</h5>   
		   </div>  
		</div>
		 
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			<label class="font-weight-bold ml-2 switch " for="term_track_date_box" class=""> <input type="checkbox" class="form-control " id="term_track_date_box" name="term_track_date_box" <?php echo ($get_data->term_track_date_box == 'on' ? 'checked' : '');?> readonly  onclick="return false;" onkeydown="return false;"><span class="slider round"></span></label> 
		   </div>  
		</div> 
  <div class="col-md-4" > 
		   <div class="position-relative form-group">  
			  <input autocomplete="off" required name="term_track_date" id="term_track_date" type="text" class="form-control " value="{{ $get_data->term_track_date }}" readonly>  
		   </div>  
		</div>  
     
	 <div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>Termination Tracking At (Meter):</h5>    
		   </div>  
		</div>
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
		   <label class="font-weight-bold ml-2 switch" for="term_track_meter_box" class=""> <input type="checkbox" class="form-control" id="term_track_meter_box" name="term_track_meter_box" <?php echo ($get_data->term_track_meter_box == 'on' ? 'checked' : '');?> readonly  onclick="return false;" onkeydown="return false;"><span class="slider round"></label>  
		   </div>  
		</div> 
      <div class="col-md-4" > 
		   <div class="position-relative form-group">  
			  <input autocomplete="off" required name="term_track_meter" id="term_track_meter" type="text" class="form-control" value="{{ $get_data->term_track_meter }}" readonly>  
		   </div>  
		</div>  
  </div>   
   
  <h2><u>Seasonal Tracking</u></h2> 
  <br>
 <div class="form-row"> 
	    <div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>Termination Tracking On (Date):</h5>  
		   </div>  
		</div>
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			<label class="font-weight-bold ml-2 switch" for="st_term_track_date_box" class=""> <input readonly type="checkbox" name="st_term_track_date_box" id="st_term_track_date_box"  class="form-control" <?php echo ($get_data->st_term_track_date_box == 'on' ? 'checked' : '');?> readonly  onclick="return false;" onkeydown="return false;">
               <span class="slider round"></span>  </label>  
		   </div>  
		</div>  
  
		   </div>  
		   
		   
		  <div class="form-row"> 
		  
		  <div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>Start Date:</h5>  
		   </div>  
		</div>
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			   
			 <input autocomplete="off" required name="st_term_track_date_strt_date" id="st_term_track_date_strt_date" type="text" class="form-control" value="{{ $get_data->st_term_track_date_strt_date }}" readonly>   
		   </div>  
		</div>  
		  <div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 
		   </div>    
		</div>  
		  
		   <div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			 <h5>End Date:</h5>  
		   </div>   
		</div>
		<div class="col-md-4" > 
		   <div class="position-relative form-group"> 
			  <input autocomplete="off" required name="st_term_track_date_end_date" id="st_term_track_date_end_date" type="text" class="form-control" value="{{ $get_data->st_term_track_date_end_date }}" readonly>  
		   </div>  
		</div>  
		</div>  
  </div> 
</div>   
  </div>  
  </div>   
		 
    </form>
   </div>
  </div>
 </div>  
</div>   
 </div> 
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
		
		var checkbox = document.querySelector("#linked_pm_service_box");
var input = document.querySelector("#linked_pm_service"); 

var toogleInput = function(e){
  input.disabled = !e.target.checked;
};

toogleInput({target: checkbox});
checkbox.addEventListener("change", toogleInput); 


var checkbox1 = document.querySelector("#term_track_date_box");
var input1 = document.querySelector("#term_track_date");

var toogleInput = function(e){
  input1.disabled = !e.target.checked;
};

toogleInput({target: checkbox1});
checkbox1.addEventListener("change", toogleInput); 




var checkbox3 = document.querySelector("#term_track_meter_box");
var input3 = document.querySelector("#term_track_meter");

var toogleInput = function(e){
  input3.disabled = !e.target.checked;
};

toogleInput({target: checkbox3});
checkbox3.addEventListener("change", toogleInput); 
 
var checkbox4 = document.querySelector("#st_term_track_date_box");
var input4 = document.querySelector("#st_term_track_date_strt_date");
var input5 = document.querySelector("#st_term_track_date_end_date");

var toogleInput = function(e){
  input4.disabled = !e.target.checked;
  input5.disabled = !e.target.checked;
};

toogleInput({target: checkbox4}); 
checkbox4.addEventListener("change", toogleInput); 
 
		  
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#check_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#enabled').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#inspection_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#equipment').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#asset_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#part_tabs').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
	  @if(request()->route('id'))
	 
        var country  = jq('#country').val(); 
        var for_edit  = jq('#city_edit_id').val(); 
        //alert(for_edit);
        get_emp_city(country,for_edit);
     
	 @endif
	 
	
	$("#asset_category").change(function(){ 
        var cate_ast  = jq('#asset_category').val(); 
       // var for_edit  = 0; 
      // alert(cate_ast);
        get_detail_cate_ast(cate_ast);
     });
	 
	 function get_detail_cate_ast(cate_ast) 
     {
		 // alert(asset_classv);
		 jq.ajax({
		      url: "{{ URL('get_detail_cate_ast/') }}" +"/" + cate_ast,
              type:"GET",
              
          success:function(respons)
          { 
		  
            if(respons == 'hours') 
			{ 
			  $(".hourhour").show();
			  $(".notify_hour_sh").show();
			  $(".mileagemileage").hide();
			  $(".notify_mileage_sh").hide();
			} 
			else  
			{ 
			  $(".hourhour").hide();
			  $(".notify_hour_sh").hide();
			  $(".mileagemileage").show();
			  $(".notify_mileage_sh").show();
			}  
          }
       });

     }
	// get_part(value); 
	 
	 <!--add row	-->	
	var i=0;  
	 //$(".addRow").prop("disabled", true);

    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	 
	     function addRow(value)
    {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="part_tabs_'+value+'"  name="part_tabs[]" class="form-control get_part" required=""></td>'+ 
	    
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr); 
		
		<!--getting material name-->
		    get_part(value); 
		  
    };	
	 
	 function get_part(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_part/') }}",
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#part_tabs_0').html(respons);
				jq('#part_tabs_'+value+'').html(respons);
				$('#part_tabs_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	            $('#part_tabs_'+value+'')[0].sumo.reload();   
			}
          }
       });
     }
	  

   });
   	 <!-- Deleting row-->
  function deleteRow(r,row) {
	 
        if(row==1){
            			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{
       calculate();
 	   
      var i = r.parentNode.parentNode.rowIndex;
     document.getElementById("myTable").deleteRow(i);
		}
}
 
 </script>
   
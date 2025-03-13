@include('theme_layout/header')
@include('theme_layout/nav')

@php
	$row1 = date("d-m-Y", strtotime($get_data->assign_date));
    $row2 = date("d-m-Y", strtotime($get_data->return_date));
    $row3 = date("d-m-Y", strtotime($get_data->entered_date));
@endphp
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 
	 <div>Assign To Location View</div>
	 
	</div>  <!--page-title-heading-->
	 <div class="page-title-actions">
	  <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  </div>
	 </div>   <!--page-title-actions-->
   </div> <!--page-title-wrapper -->
  </div>  <!--app-page-title -->  
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body">
      <div class="container">

	   <div class="row">    
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Asset <span
                      class="text-danger">*</span></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                 <input name="asset_id" id="asset_id" placeholder=""  type="text"   class="form-control" value="{{$get_data->asset_code}} - {{$get_data->asset_description}} " autocomplete="off" readonly  > 
                </div>
            </div> 
           </div>
		   
		   
		   	<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_tag_no" class="ml-2 font-weight-bold">Asset Tag No. </label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
                <input name="asset_tag_no" id="asset_tag_no" placeholder=""  type="text"   class="form-control" value="{{ $get_data->asset_tag_no  }}" autocomplete="off" readonly  > 
                  </div>
            </div>
			
            </div>
		   
		   

			<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Assign Date <span
                      class="text-danger">*</span></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="assign_date" id="assign_date" placeholder=""  type="text"   class="form-control" value="{{$row1}}" autocomplete="off" readonly>
                  </div>
            </div>
			
            </div>
			
<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Department <span
                      class="text-danger">*</span></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="department" id="department" placeholder=""     class="form-control" value="{{$get_data->department_code}} - {{$get_data->name}}" autocomplete="off" readonly>
                  </div>
            </div>
			
            </div><!--form-row-->
			
			

            <div class="row">
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Location</label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="location" id="location" placeholder=""     class="form-control" value="{{ $get_data->asset_location_code  }} - {{ $get_data->location_name  }}" autocomplete="off" readonly>
              </div>
            </div> 
            </div> 
@if($get_data->return_date!='')
        <div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Return Date</label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" placeholder=""  type=""   class="form-control" value="{{ $row2  }}" autocomplete="off" readonly>
            </div>
            </div>
            </div>
            @else
             <div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Return Date</label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" placeholder=""  type=""   class="form-control" value="" autocomplete="off" readonly>
            </div>
            </div>
            </div>
@endif
<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Responsible Person <span
                      class="text-danger">*</span></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
               <input name="responsible_person" id="responsible_person" placeholder=""  type="text"   class="form-control" value="{{ $get_data->emp_code  }} - {{ $get_data->emp_name  }}" autocomplete="off" readonly>
            </div>
            </div>

        </div><!--form-row-->

        <div class="row">
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Assign Note <span
                      class="text-danger">*</span></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="assign_note" id="assign_note" placeholder=""     class="form-control" value="{{ $get_data->assign_note  }}" autocomplete="off" readonly>
            </div>
            </div>
            </div>

<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Entered By <span
                      class="text-danger">*</span></label>
				 </div>
	         </div>
			 <div class="col-md-8"> 
		        <div class="position-relative form-group">
                <input name="entered_by" id="entered_by" placeholder="" type="text" class="form-control" value="{{ $get_data->first_name  }}" autocomplete="off" readonly>
            </div>
            </div>
            </div>
<div class="row"> 
            <div class="col-md-2">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Entered Date <span
                      class="text-danger">*</span></label>
				 </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="entered_date" id="entered_date" placeholder="" type="" class="form-control" value="{{ $row3  }}" autocomplete="off" readonly>
            </div>
            </div>
            </div>

        </div><!--form-row-->
        </div><!--form-row--> 
              <br><br>
     </div>     <!--card body-->
    </div>       <!--main-card mb-3 card"-->                    
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
  
@include('theme_layout/footer')
 
<script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 				    
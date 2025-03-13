
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>    
			Asset Transfer View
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
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" method="post">
			{{ csrf_field() }}
 
             
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="asset_name" class="font-weight-bold mb-2">Asset: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                 <input name="asset_name" id="asset_name" placeholder="" type="text"   class="form-control" value="{{ $get_data->asset_code }} - {{ ucfirst($get_data->asset_description) }}" autocomplete="off" readonly> 
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_date" class="font-weight-bold mb-2">Transfer Date: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="transfer_date" id="transfer_date" placeholder="" type="date"   class="form-control" value="{{ $get_data->transfer_date }}" autocomplete="off" readonly> 
	          </div>
	         </div> 
			 </div>	 
			 
              <div class="row">
			  
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="asset_tag_no" class="font-weight-bold mb-2">Asset Tag No.:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="asset_tag_no" id="asset_tag_no" placeholder="" type="text"   class="form-control" value="{{ $get_data->asset_tag_no  }}" autocomplete="off"  readonly>
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_department" class="font-weight-bold mb-2">Transfer Department:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
               <input name="transfer_department" id="transfer_department" placeholder="" type="text"   class="form-control" value="{{ $get_data->t_dep_code  }} - {{ ucfirst($get_data->t_dep_name)  }}" autocomplete="off" readonly >
	          </div>
	         </div> 
			 </div>	 
			 
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="initial_assign_date" class="font-weight-bold mb-2">Initial Assign Date: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="initial_assign_date" id="initial_assign_date" placeholder="" type="date"   class="form-control" value="{{ $get_data->initial_assign_date }}" autocomplete="off" readonly>
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_location" class="font-weight-bold mb-2">Transfer Location: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group"> 
                <input name="transfer_location" id="transfer_location" placeholder="" type="text"   class="form-control" value="{{ $get_data->t_loc_code }} - {{ ucfirst($get_data->t_loc_name) }}" autocomplete="off" readonly>
	          </div>
	         </div> 
			 </div>	 
			 
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="department_id" class="font-weight-bold mb-2">Department:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="department_id" id="department_id" placeholder="" type="text"   class="form-control" value="{{ $get_data->department_code  }} - {{ ucfirst($get_data->name)  }}" autocomplete="off" readonly>
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_return_date" class="font-weight-bold mb-2">Return Date:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="transfer_return_date" id="transfer_return_date" placeholder="" type="date"   class="form-control" value="{{ $get_data->transfer_return_date }}" autocomplete="off" readonly > 
	          </div>
	         </div> 
			 </div>	 
			 
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="location_id" class="font-weight-bold mb-2">Location: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="location_id" id="location_id" placeholder="" type="text"   class="form-control" value="{{ $get_data->asset_location_code }} - {{ ucfirst($get_data->location_name) }}" autocomplete="off" readonly > 
	          </div>
	         </div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_responsible_person" class="font-weight-bold mb-2">Responsible Person: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
               <input name="transfer_responsible_person" id="transfer_responsible_person" placeholder="" type="text"   class="form-control" value="{{ $get_data->t_emp_code }} - {{ ucfirst($get_data->t_emp_name) }}" autocomplete="off" readonly > 
	          </div>
	         </div>  
			 </div>	 
			 
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="return_date" class="font-weight-bold mb-2">Return Date:</label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" placeholder="" type="date"   class="form-control" value="{{  $get_data->return_date  }}" autocomplete="off" readonly>
	          </div>
	         </div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="transfer_note" class="font-weight-bold mb-2">Transfer Note: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="transfer_note" id="transfer_note" placeholder="" type="text"   class="form-control" value="{{  $get_data->transfer_note }}" autocomplete="off" readonly>
	          </div>
	         </div>
			 
			 </div>	     
			 
              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="responsible_person" class="font-weight-bold mb-2">Responsible Person: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="responsible_person" id="responsible_person" placeholder="" type="text"   class="form-control" value="{{ $get_data->emp_code }} - {{ ucfirst($get_data->emp_name) }}" autocomplete="off" readonly > 
	          </div>
	         </div>
			 
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="entered_date_first" class="font-weight-bold mb-2">Entered By: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="entered_date_first" id="entered_date_first" placeholder="" type=""   class="form-control" value="{{$get_data->first_name}} {{$get_data->last_name}}" autocomplete="off" readonly>
	          </div>
	         </div> 
			 
			 </div>	 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="assign_note" class="font-weight-bold mb-2">Assign Note: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="assign_note" id="assign_note" placeholder="" type="text"   class="form-control" value="{{  $get_data->assign_note }}" autocomplete="off" readonly>
	          </div>
	         </div>
			 <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="entered_date_second" class="font-weight-bold mb-2">Entered Date: <span
                      class="text-danger">*</span></label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
                <input name="entered_date_second" id="entered_date_second" placeholder="" type="date"   class="form-control" value="{{ $get_data->entered_date_second }}" autocomplete="off" readonly>
	          </div>
	         </div> 
			 </div>	  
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
     });	 
</script>
       


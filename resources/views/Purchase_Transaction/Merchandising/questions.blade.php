
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
    <!--page-title-icon-->
	 
	 <div>  
		{{ request()->route('survey_id') ? 'Edit' : 'Add ' }} 
		Questions 
	 </div> 
	</div>     <!--page-title-heading-->

	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a href="{{route('surveys_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	 </div>
	</div>     <!--page-title-actions--> 
   </div>     <!--page-title-wrapper-->
  </div>      <!--app-page-title-->      

  <div class="tab-content"> 
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <form class="" action="{{ route('questions_store') }}" method="post" enctype="multipart/form-data" onsubmit="return checkForm(this);">
		{{ csrf_field() }}
	 <div class="form-row">
	  <div class="col-md-6">
	   <div class="position-relative form-group">
	   
	    <label  class="font-weight-bold ml-2" for="question" class="">Question</label>
		<input maxlength="120" name="question" id="question" value=""  type="text" class="form-control" autocomplete="off" required> 
	    <input name="survey_id" id="survey_id" value="{{ request()->route('id')  }}" type="hidden"> 
	    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
		
	   </div>   <!--position-relative form-group-->
	  </div>

	  <div class="col-md-6">
	   <div class="position-relative form-group">
	   
	    <label for="questions_type" class="ml-2 font-weight-bold">Question  Type</label>
	    <select class="mb-2 form-control" name="questions_type" id="questions_type" required >  
	     @if(request()->route('survey_id'))  
		<option value="select"> </option>
		<option value ="commentbox">Comment box</option>
		<option value="checkbox">Checkbox</option>
		<option value="radiobtn">Radio button</option>
		<option value="textbox">Textbox</option>
		<option value="selectbox">Select box</option> 
		 @else 
		<option value="select"> </option>
		<option value ="commentbox">Comment box</option>
		<option value="checkbox">Checkbox</option>
		<option value="radiobtn">Radio button</option>
		<option value="textbox">Textbox</option>
		<option value="selectbox">Select box</option>
		@endif	 
	    </select>
		
	   </div>    <!--position-relative form-group-->
	  </div> 
	 </div>    <!--form-row-->

	 <div class="form-row">
	  <div class="field_wrapper" style="display:none;">
	   <div> 
	    <label for="questions_type" class="ml-2 font-weight-bold">Questions select type based</label><br> 
	    <input type="text" name="field_name[]" value="" class=""/>
	    <a href="javascript:void(0);" class="add_button" title="Add field">
		<i class="fa fa-fw fa-2x" aria-hidden="true"></i>
		<i class="" aria-hidden="true"></i>
		</a> 
	   </div> 
	  </div>
	 </div>     <!--form-row-->

	 <div class="form-row">
	  <div class="col-md-5"></div>
	   @if(request()->route('survey_id'))
	  <button type="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button>
	   @else 
	  <button type="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Submit</button>
	   @endif
	 </div>
	  </form>
	 </div>     <!--card-body-->
	</div>     <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>     <!--app-main__inner-->
 
@include('theme_layout/footer')
				
<script>

	function checkForm(form)
	{ 
	form.btnsubmit.disabled = true;
	return true;
		}


	$(document).ready(function(){
	$('.field_wrapper').hide();
		var maxField = 5; //Input fields increment limitation
		var addButton = $('.add_button'); //Add button selector
		var wrapper = $('.field_wrapper'); //Input field wrapper
		var fieldHTML = '<div><input type="text" name="field_name[]" value=""/><a href="javascript:void(0);" class="remove_button"><i class="fa fa-fw fa-2x" aria-hidden="true" title="Copy to use minus-circle"></i><i class="" aria-hidden="true"></i></a></div>'; //New input field html 
	//var len=$( "#inc1" ).val();
		var x = 1; //Initial field counter is 1
    
    //Once add button is clicked
    $(addButton).click(function(){
        //Check maximum number of input fields
        if(x < maxField){ 
            x++; //Increment field counter
            $(wrapper).append(fieldHTML); //Add field html
        }
    });
    
    //Once remove button is clicked
    $(wrapper).on('click', '.remove_button', function(e){
        e.preventDefault();
        $(this).parent('div').remove(); //Remove field html
        x--; //Decrement field counter
    });
	
	$("#questions_type").change(function(){

	var questions_type = $('#questions_type').val();


	if(questions_type=='commentbox'){
	$('.field_wrapper').hide();

	}
	if(questions_type=='checkbox'){
	$('.field_wrapper').show();

	}
	if(questions_type=='radiobtn'){
	
	$('.field_wrapper').show();

	}
	if(questions_type=='textbox'){
	
	$('.field_wrapper').hide();

	}
	if(questions_type=='selectbox'){
	
	$('.field_wrapper').show();

	}
	});
	});
</script>
				

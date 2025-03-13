@include('theme_layout/header')
@include('theme_layout/nav')

<style>
    .text-center {
     text-align: center;
     }
    .modal-body{ 
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
     }
	 
	 .scroll_dive{
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
     }
	  .container{ 
     max-width: 98%;
     max-height: 500px;
     overflow-x: auto !important;
     overflow-y: auto !important;
     }


	 /* public/css/styles.css */
body {
    font-family: Arial, sans-serif;
}
img {
    max-width: 100%;
    height: auto;
}

    </style>

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Project Task View
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('project_task_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" >
			{{ csrf_field() }}
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        
	</div>
	<div class="card-body">
	  <div class="tab-content">
	    <div class="form-row">
	     
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for=" " class="ml-2 font-weight-bold">Project</label>
	     
		  <select class="form-control" id="project" name="project">
			 <option value=""> </option>
           @foreach($project_type as $key => $project_data)
              <option value="{{$project_data->id}}">{{$project_data->project_no}}</option>
		   @endforeach
         </select>
	    </div>
	 </div>        
	 </div><!--form-row--> 
	 
	 <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		 <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="box-shadow: none; margin: 6.75rem auto;">
		  <div class="modal-content">
		  <div class="supercontainer">
               <div class="container1234">
               <div class="heading-nav123">
                <h4 class="details123">Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              </div>
		   
			<div class="modal-body" id="report_popup">				 
			</div>			 
			</div>			 
			</div>	

		  </div>
		 </div>
		</div> 
	 <div class="container" id="report">
	</div>
	</div>
	</div>
	</div> <!--mb-3 card-->
	 
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>      <!--tab-content-->
  </div>      <!--app-main__inner-->
  
 @include('theme_layout/footer')   
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="{{ asset('public/css/projectoverview.css') }}">

 <script>
	var jq = $.noConflict();
   jq(document).ready(function(){
    
	   jq('#project').on('change',function(){
            var project=jq('#project').val();
			get_phasewise_task(project);
	   });

	   function get_phasewise_task(project){

               jq.ajax({
				 url:"{{URL('get_phasewise_task/')}}"+"/"+project,
				 type:'GET',
				 success:function(response){
					  jq('#report').html(response);
				 }
			   })

	   }

	   jq(document).on('click', '.open-modal', function() {
            
			var rowId = jq(this).data('id');
			var phaseId = jq(this).data('phase');
			var detials_id = jq(this).data('detials_id');  
			var modalId = jq(this).data('target');  
			
            get_phasewise_popdata(rowId,phaseId,detials_id)
			
			jq(modalId).modal('show'); 
			  
        });


		  jq(document).on('click', '.submit2', function() {
                var phase_id     =jq('#phase_id').val();
                var rowid     =jq('#rowid').val();
			    var project_id   =jq('#project_id').val();
			    var task_id      =jq('#task_id').val();
			    var comment_name =jq('#comment_name').val();
			    var user_id      =jq('#user_id').val();
			 
			      save_review(phase_id,project_id,task_id,comment_name,user_id)
		    });

		function save_review(phase_id,project_id,task_id,comment_name,user_id)
		 {

				jq.ajax({
				url:"{{URL('save_review/')}}"+"/"+phase_id+"/"+project_id+"/"+task_id+"/"+comment_name+"/"+user_id,
				type:'GET', 
				success:function(response){
					      const textarea = document.getElementById('comment_name');
                          textarea.value = '';
						  var rowid     =jq('#rowid').val();
 
						  get_phasewise_popdata(rowid, phase_id, task_id);
						   
				}
			 })
		  }    

		
		 
		function get_phasewise_popdata(rowId,phaseId,detials_id)
		 {

				jq.ajax({
				url:"{{URL('project_comment_popup/')}}"+"/"+rowId+"/"+phaseId+"/"+detials_id,
				type:'GET',
				success:function(response){
					jq('#report_popup').html(response);
				 }
				})
		 }
 
   });
  </script>

  <script>
		var jq = $.noConflict();

		jq(document).ready(function(){
			jq('#project').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
		});

</script>
 
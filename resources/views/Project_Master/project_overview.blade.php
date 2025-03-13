@include('theme_layout/header')
@include('theme_layout/nav')

<style>
    .text-center {
     text-align: center;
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
	  <div> Project OverView </div>
	  </div>      <!--page-title-heading-->
                            
	  <div class="page-title-actions">
	   <div class="d-inline-block dropdown">
	    <a href="{{route('project_task_list')}}" class="mt-3 btn btn-primary btn-lg text-white"><i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	   </div>      <!--d-inline-block dropdown-->
	  </div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	  <div class="main-card mb-3 card">
	   <div class="card-body">  
	   <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation"> </div>
	     <div class="card-body">
	      <div class="tab-content">
	       <div class="form-row">
	        <div class="col-md-4">
	         <div class="position-relative form-group">
	          <label for=" " class="ml-2 font-weight-bold">Project</label>
	          <select class="form-control" id="project" name="project">
			        <option value=""> </option>
             @foreach($project_type as $key => $project_data)
              <option value="{{$project_data->id}}">{{$project_data->project_no}}-{{$project_data->project_title}}</option>
		         @endforeach
            </select>
	         </div>
	        </div>        
	       </div><!--form-row--> 
	 
          <!-- Tabs navs -->
          <ul class="nav nav-tabs nav-fill mb-3" id="ex2-tabs" role="tablist">
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link active " id="ex2-tab-1" data-toggle="tab" href="#ex2-tabs-1" role="tab" aria-controls="ex2-tabs-1" aria-selected="true" >Project Details</a >
            </li>
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link " id="ex2-tab-2" data-toggle="tab" href="#ex2-tabs-2" role="tab" aria-controls="ex2-tabs-2"
                aria-selected="false">Task</a>
            </li>
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link " id="ex2-tab-3" data-toggle="tab" href="#ex2-tabs-3" role="tab" aria-controls="ex2-tabs-3"
                aria-selected="false" >GRN</a>
            </li>
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link " id="ex2-tab-4" data-toggle="tab" href="#ex2-tabs-4" role="tab" aria-controls="ex2-tabs-4"
                aria-selected="false" >Payment</a>
            </li>
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link " id="ex2-tab-5" data-toggle="tab" href="#ex2-tabs-5" role="tab" aria-controls="ex2-tabs-5"
                aria-selected="false" >Expense</a>
            </li>
          
          </ul>
          <!-- Tabs navs -->

          <!-- Tabs content -->
            <!-- first tab start-->

          <div class="tab-content" id="ex2-content">
           <div class="tab-pane fade show active" id="ex2-tabs-1" role="tabpanel" aria-labelledby="ex2-tab-1">
              
           <div class="form-row">
	          <div class="col-md-4">
             <div class="position-relative form-group">
              <label class="ml-2 font-weight-bold">Project Master Code</label>  
              <input name="project_no" id="project_no" type="text" class="form-control" value="" readonly> 
             </div>
            </div>		
              
            <div class="col-md-4">
              <div class="position-relative form-group">
               <label class="ml-2 font-weight-bold">Project Type</label>
               <input name="project_type" id="project_type" type="text" class="form-control" value="" readonly> 
              </div>
            </div> 
              
            <div class="col-md-4">
              <div class="position-relative form-group">
                <label class="ml-2 font-weight-bold">Project Title </label>
                <input name="project_title" id="project_title" type="text" value=" " class="form-control" readonly> 
              </div>
            </div> 

            <div class="col-md-4">
              <div class="position-relative form-group">
               <label class="ml-2 font-weight-bold">Project Description </label>
               <input name="project_description" id="project_description" type="text" value=" " class="form-control" readonly> 
              </div>
            </div> 
              
            <div class="col-md-4">
             <div class="position-relative form-group">
               <label class="ml-2 font-weight-bold">Project Estimation Cost</label>
               <input name="project_estimation" id="project_estimation" type="text" value=" " class="form-control " readonly> 
             </div>
            </div>  
            
            <div class="col-md-4">
              <div class="position-relative form-group">
                <label class="font-weight-bold mb-2" >Project Contact Person</label>
                <input class="mb-2 form-control " name="project_contact_person" id="project_contact_person" value=" " readonly>  
              </div>
            </div>
              
            <div class="col-md-4">
             <div class="position-relative form-group">
                <label class="font-weight-bold mb-2" >Person Contact Number</label>
                <input class="mb-2 form-control " name="project_contact_contact" id="project_contact_contact" value=" " readonly>  
             </div>
            </div>
            
            <div class="col-md-4">
             <div class="position-relative form-group">
               <label class="font-weight-bold mb-2" >Location</label> 
               <input name="project_location" id="project_location" type="text" class="form-control" value="" readonly>
             </div>
            </div>
                
            <div class="col-md-4">
             <div class="position-relative form-group">
              <label class="ml-2 font-weight-bold">Project Start Date </label>
              <input name="project_start_date" id="project_start_date" type="date" value=" " class="form-control " readonly> 
             </div>
            </div> 
            
            <div class="col-md-4">
              <div class="position-relative form-group">
               <label class="ml-2 font-weight-bold">Project End Date </label>
               <input name="project_end_date" id="project_end_date" type="date" value=" " class="form-control " readonly> 
              </div>
            </div>  
              
            <div class="col-md-4">
             <div class="position-relative form-group">
                <label class="font-weight-bold mb-2" >Total Estimate Time</label>
                <input class="mb-2 form-control " name="total_estimate_time" id="total_estimate_time" value=" " readonly>  
             </div>
            </div>

            <div class="col-md-4">
              <div class="position-relative form-group">
                <label class="font-weight-bold mb-2" >Total Estimate Cost</label>
                <input class="mb-2 form-control " name="total_estimate_cost" id="total_estimate_cost" value=" " readonly> 
              </div>
            </div> 
              
            <div class="col-md-4">
              <div class="position-relative form-group">
                <label class="font-weight-bold mb-2" >Status</label>
                <input class="mb-2 form-control " name="project_status" id="project_status" value=" " readonly> 
              </div>
            </div> 
          </div><!--form-row--> 

            <div class="form-row"> 

              <div class="col-md-4">
                <div class="position-relative form-group">
                <label class="ml-2 font-weight-bold">Project Phases </label>
                <input name="project_phases" id="project_phases" type="text" value="" class="form-control" readonly> 
                </div>
              </div> 
            </div> 
              
            <div class="row_container1">
             <table id="myTable" class="table table-bordered">
              <thead>
                <tr>
                    <th>Phases</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Estimate Time</th>
                    <th>Estimate Cost</th>
                </tr>
              </thead>
              <tbody id="taskTable">
             
              </tbody>
            </table>
         </div> 
       </div>
       <!-- first tab end-->

            <!-- second tab start-->

            <div  class="tab-pane fade" id="ex2-tabs-2" role="tabpanel" aria-labelledby="ex2-tab-2">
            
            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		         <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="box-shadow: none; margin: 6.75rem auto;">
          
		           <div class="modal-content">
               <div class="supercontainer">
               <div class="container1234">
               <div class="heading-nav123">
                <h4 class="details123">Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              </div>
               
		           <div class="modal-body" id="report_popuptask">				 
			         </div>	

			        	

		          </div>

              </div>	
			         </div>

		         </div>
		        </div> 

               <div class="container" id="task"> </div>
 

           </div>
       <!-- second tab end-->

            <!-- third tab start-->
            <div class="tab-pane fade" id="ex2-tabs-3" role="tabpanel" aria-labelledby="ex2-tab-3">

            <div class="modal fade" id="myModalgrn" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		         <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="box-shadow: none; margin: 6.75rem auto;     max-width: 64%;">
             <div class="modal-content">
          
             <div class="modal-header">
              <h5 class="modal-title">GRN Details </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		           <div class="modal-body" id="report_popupgrn">				 
			         </div>	
   	
			         </div>

		         </div>
		        </div> 


                <div class="container" id="grn_data"> </div>
            </div>
       <!-- third tab end-->

            <!-- fourth tab start-->
            
            <div class="tab-pane fade" id="ex2-tabs-4" role="tabpanel" aria-labelledby="ex2-tab-4">
               <div class="container" id="payment_data"> </div>
           </div>
        <!-- fourth tab end-->

            <!-- five tab start-->

            <div class="tab-pane fade" id="ex2-tabs-5" role="tabpanel" aria-labelledby="ex2-tab-5">
                <div class="container" id="expense_data"> </div>
            </div>
  <!-- five tab end-->
 
  </div>
 <!-- Tabs content --> 
 
	</div>
	</div>
	</div> <!--mb-3 card-->
	 
	 </div>      <!--card-body-->
   </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>      <!--tab-content-->
  </div>      <!--app-main__inner-->
  
 @include('theme_layout/footer')   
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
  <link rel="stylesheet" href="{{ asset('public/css/projectoverview.css') }}">

 <script>
	var jq = $.noConflict();
   jq(document).ready(function(){
     
	   jq('#project').on('change',function(){
            var project=jq('#project').val();
		     	  get_phasewise_taskdata(project);
		     	  get_projectdetails_taskdata(project);
            get_expense_taskdata(project);
            get_grn_taskdata(project);
            get_payment_taskdata(project)
	   });

	   function get_phasewise_taskdata(project){

               jq.ajax({
               url:"{{URL('get_phasewise_taskdata/')}}"+"/"+project,
               type:'GET',
               success:function(response){
                    jq('#task').html(response);
                }
			       })

	    }


      function get_projectdetails_taskdata(project){

              jq.ajax({
              url:"{{URL('get_projectdetails_taskdata/')}}"+"/"+project,
              type:'GET',
              success:function(response){
                 
                 if(response.result){
                   var project_type=(response.result.project_type_code +'-'+ response.result.project_type_name);
                
                   jq('#project_no').val(response.result.project_no);
                   jq('#project_type').val(project_type);
                   jq('#project_title').val(response.result.project_title);
                   jq('#project_description').val(response.result.project_description);
                   jq('#project_estimation').val(response.result.project_estimation);
                   jq('#project_contact_person').val(response.result.project_contact_person);
                   jq('#project_contact_contact').val(response.result.project_contact_contact);
                   jq('#project_location').val(response.result.location_name);
                   jq('#project_start_date').val(response.result.project_start_date);
                   jq('#project_end_date').val(response.result.project_end_date);
                   jq('#total_estimate_time').val(response.result.total_estimate_time);
                   jq('#total_estimate_cost').val(response.result.total_phase_cost);
                   jq('#project_status').val(response.result.status); 
                   jq('#project_phases').val(response.result.project_phase);
                    
                   var tableHtml = ''; 
                    response.details.forEach(function (detail) {

                      var formattedStartDate1 = moment(detail.start_date).format('DD-MM-YYYY');  
                      var formattedEndDate1 = moment(detail.end_date).format('DD-MM-YYYY');

                      var formattedCost = new Intl.NumberFormat('en-US', {
                                style: 'decimal',  
                                minimumFractionDigits: 2,
                            }).format(detail.estimate_cost);

                        tableHtml += '<tr>';
                        tableHtml += '<td>' + detail.phase + '</td>';
                        tableHtml += '<td>' + formattedStartDate1 + '</td>';
                        tableHtml += '<td>' + formattedEndDate1 + '</td>';
                        tableHtml += '<td>' + detail.estimate_time + '</td>';
                        tableHtml += '<td style="text-align:right;">' + formattedCost + '</td>';
                        tableHtml += '</tr>';
                    });
                     
                    jq('#taskTable').html(tableHtml);
                 }

                else{
                   
                   jq('#project_no').val('');
                   jq('#project_type').val('');
                   jq('#project_title').val('');
                   jq('#project_description').val('');
                   jq('#project_estimation').val('');
                   jq('#project_contact_person').val('');
                   jq('#project_contact_contact').val('');
                   jq('#project_location').val('');
                   jq('#project_start_date').val('');
                   jq('#project_end_date').val('');
                   jq('#total_estimate_time').val('');
                   jq('#total_estimate_cost').val('');
                   jq('#project_status').val(''); 
                   jq('#project_phases').val('');
                     
                   jq('#taskTable').html('');
                 }
 
              }
              })
         }

        function get_grn_taskdata(project){

            jq.ajax({
            url:"{{URL('get_grn_taskdata/')}}"+"/"+project,
            type:'GET',
            success:function(response){
                   jq('#grn_data').html(response);
                  
            }
            })

        }

        function get_payment_taskdata(project){

            jq.ajax({
            url:"{{URL('get_payment_taskdata/')}}"+"/"+project,
            type:'GET',
            success:function(response){
              jq('#payment_data').html(response);
                  
            }
            })

        }

        function get_expense_taskdata(project){

            jq.ajax({
            url:"{{URL('get_expense_taskdata/')}}"+"/"+project,
            type:'GET',
            success:function(response){
              
                  jq('#expense_data').html(response);
 
            }
            })

        }
 
	   jq(document).on('click', '.open-modal', function() {
            
          var rowId      = jq(this).data('id');
          var phaseId    = jq(this).data('phase');
          var detials_id = jq(this).data('detials_id');  
          var modalId    = jq(this).data('target');  
          
          get_phasewise_popdata(rowId,phaseId,detials_id)
			
			    jq(modalId).modal('show'); 
			  
        });

        jq(document).on('click', '.open-modal1', function() {
            
            var rowId      = jq(this).data('id1');
            var poid = jq(this).data('poid');  
            get_phasewise_popdatagrn(rowId,poid)
        
            jq(modalId).modal('show'); 
          
          });


		  jq(document).on('click', '.submit2', function() {
                var phase_id     =jq('#phase_id').val();
                var rowid        =jq('#rowid').val();
			          var project_id   =jq('#project_id').val();
			          var task_id      =jq('#task_id').val();
			          var comment_name =jq('#comment_name').val();
			          var user_id      =jq('#user_id').val();
			 
			      save_reviewtask(phase_id,project_id,task_id,comment_name,user_id)
		    });

		function save_reviewtask(phase_id,project_id,task_id,comment_name,user_id)
		 {

				jq.ajax({
				url:"{{URL('save_reviewtask/')}}"+"/"+phase_id+"/"+project_id+"/"+task_id+"/"+comment_name+"/"+user_id,
				type:'GET', 
				success:function(response){
					      const textarea = document.getElementById('comment_name');
                textarea.value = '';
						    var rowid      =jq('#rowid').val();
 
						    get_phasewise_popdata(rowid, phase_id, task_id);
						   
			 	   }
			  })
		 }    
 
		function get_phasewise_popdata(rowId,phaseId,detials_id)
		 {

				jq.ajax({
				url:"{{URL('project_comment_popuptask/')}}"+"/"+rowId+"/"+phaseId+"/"+detials_id,
				type:'GET',
				success:function(response){
					  jq('#report_popuptask').html(response);
				  }
				})
		 }

     function get_phasewise_popdatagrn(rowId,poid)
		 {

				jq.ajax({
				url:"{{URL('get_phasewise_popdatagrn/')}}"+"/"+rowId+"/"+poid,
				type:'GET',
				success:function(response){
					  jq('#report_popupgrn').html(response);
				  }
				})
		 }
 
   });
  </script>

  <script>
		var jq = $.noConflict();

		jq(document).ready(function(){
			jq('#project').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  
          jq('#ex2-tab-1').css({
              'background-color': 'initial',
              'color': 'initial'
          });

          jq('#ex2-tab-2, #ex2-tab-3, #ex2-tab-4, #ex2-tab-5').css({
              'background-color': '#001b2b',
              'color': 'white'
          });
 
          jq('#ex2-tabs a').on('click', function (e) {
              e.preventDefault();
 
              jq('#ex2-tabs a').removeClass('active').css({
                  'background-color': '#001b2b',
                  'color': 'white'
              });
 
              jq(this).addClass('active').css({
                  'background-color': 'initial',
                  'color': 'initial'
              });
 
              jq('.tab-pane').removeClass('show');
              jq(jq(this).attr('href')).addClass('show');
          });

          

		});

</script>
 
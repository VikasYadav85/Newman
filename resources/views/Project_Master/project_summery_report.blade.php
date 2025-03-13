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

    .loader {
        border: 8px solid #f3f3f3;
        border-top: 8px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 20px auto;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); } 
    }

    </style>

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	  <div class="page-title-heading">
	  <div> Project Summery Report </div>
	  </div>      <!--page-title-heading-->
                             
	  <div class="page-title-actions">
	   <div class="d-inline-block dropdown">
	    <a href="{{route('project_summery_report')}}" class="mt-3 btn btn-primary btn-lg text-white"><i class="fa fa-arrow-left fa-w-20"></i> Back</a>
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
	 
         
         <div class="form-group row">
           
           <label class="col-sm-12 col-form-label text-center" style="font-size:140%;" id="company_name"> </label>
            
         </div>
 
         <div class="form-group row">
           
           <label class="col-sm-12 col-form-label text-center" style="font-size: 17px;">Project Summery Report</label>
           
         </div>

         <div class="form-group row" id="pdf" style="display:none;">
            <div class="col-md-12 text-right">
             <a id="pdfLink" href="" class="btn btn-primary btn-lg text-white"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a>
             </div>
         </div>
         <div id="loader" class="loader" style="display: none;"></div>

          <div class="form-group row">
           
            <label class="col-sm-2 col-form-label">Project Code	</label>
            <div class="col-sm-4">
              <input type="text" class="form-control" id="project_code" name="project_code" value="">
            </div>
             
            <label class="col-sm-2 col-form-label">Project Start Date	</label>
            <div class="col-sm-4">
              <input type="text" class="form-control" id="project_start_date" name="project_start_date" value="">
            </div>

          </div>
           
          <div class="form-group row">
           
            <label class="col-sm-2 col-form-label">Project Name	</label>
            <div class="col-sm-4">
              <input type="text" class="form-control" id="project_name" name="project_name" value="">
            </div>
             
            <label class="col-sm-2 col-form-label">Project End Date	</label>
            <div class="col-sm-4">
              <input type="text" class="form-control" id="project_end_date" name="project_end_date" value="">
            </div>

          </div>

          <div class="form-group row">
           
           <label class="col-sm-2 col-form-label">Project Description	</label>
           <div class="col-sm-4">
             <input type="text" class="form-control" id="project_description" name="project_description" value="">
           </div>
            
           <label class="col-sm-2 col-form-label">Actual End Date	</label>
           <div class="col-sm-4">
             <input type="text" class="form-control" id="actual_end_date" name="actual_end_date" value="">
           </div>

         </div>

         <div class="form-group row">
           
           <label class="col-sm-2 col-form-label">Project Manager	</label>
           <div class="col-sm-4">
             <input type="text" class="form-control" id="project_manager" name="project_manager" value="">
           </div>
            
           <label class="col-sm-2 col-form-label">Project Cost</label>
           <div class="col-sm-4">
             <input type="text" class="form-control" id="project_cost" name="project_cost" value="">
           </div>

         </div>

         <div class="form-group row">
           
           <label class="col-sm-2 col-form-label">Project Phases</label>
           <div class="col-sm-4">
             <input type="text" class="form-control" id="project_phases" name="project_phases" value="">
           </div>
            
           <label class="col-sm-2 col-form-label">Project Status</label>
           <div class="col-sm-4">
             <input type="text" class="form-control" id="project_status"  name="project_status" value="">
           </div>

         </div>

         <div class="form-group row">
           
           <label class="col-sm-12 col-form-label">Project Indication</label>
           
         </div>

         <div class="form-group row">
           
           <label class="col-sm-2 col-form-label">Cost</label>
           <div class="col-sm-2">
             <input type="text" class="form-control" id="cost" name="cost" value="">
           </div>
            
           <label class="col-sm-2 col-form-label">Timeline</label>
           <div class="col-sm-2">
             <input type="text" class="form-control" id="timeline" name="timeline" value="">
           </div>

           <label class="col-sm-2 col-form-label">Resources</label>
           <div class="col-sm-2">
             <input type="text" class="form-control" id="resources"  name="resources"value="">
           </div>

         </div>


          <!-- Tabs navs -->
          <ul class="nav nav-tabs nav-fill mb-3" id="ex2-tabs" role="tablist" style="display:none;">
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link active " id="ex2-tab-1" data-toggle="tab" href="#ex2-tabs-1" role="tab" aria-controls="ex2-tabs-1" aria-selected="true" >Project Expenses</a >
            </li>
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link " id="ex2-tab-2" data-toggle="tab" href="#ex2-tabs-2" role="tab" aria-controls="ex2-tabs-2"
                aria-selected="false">Supplier Payment</a>
            </li>
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link " id="ex2-tab-3" data-toggle="tab" href="#ex2-tabs-3" role="tab" aria-controls="ex2-tabs-3"
                aria-selected="false" >Supplier Payment Overdue (Liability)	</a>
            </li>
            <li class="nav-item mr-0 mb-3" role="presentation">
              <a class="nav-link " id="ex2-tab-4" data-toggle="tab" href="#ex2-tabs-4" role="tab" aria-controls="ex2-tabs-4"
                aria-selected="false">Project Cost Overview</a>
            </li>
              
          </ul>
          <!-- Tabs navs -->

          <!-- Tabs content -->
            <!-- first tab start-->

          <div class="tab-content" id="ex2-content">
           <div class="tab-pane fade show active" id="ex2-tabs-1" role="tabpanel" aria-labelledby="ex2-tab-1">
          
            <div class="row_container1" id="project_expense">  
              
         </div> 
       </div>
       <!-- first tab end-->

            <!-- second tab start-->

            <div  class="tab-pane fade" id="ex2-tabs-2" role="tabpanel" aria-labelledby="ex2-tab-2">
              <div class="container" id="supplier_payment"> </div>
            </div>
       <!-- second tab end-->

            <!-- third tab start-->
            <div class="tab-pane fade" id="ex2-tabs-3" role="tabpanel" aria-labelledby="ex2-tab-3">
                 <div class="container" id="supplier_payment_overdue"> </div>
            </div>
       <!-- third tab end-->

            <!-- fourth tab start-->
            
            <div class="tab-pane fade" id="ex2-tabs-4" role="tabpanel" aria-labelledby="ex2-tab-4">
               <div class="container" id="project_cost_overview"> </div>
           </div>
        <!-- fourth tab end-->
 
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/spin.js/2.3.2/spin.min.js"></script>

 <script>
	var jq = $.noConflict();
   jq(document).ready(function(){
	   jq('#project').on('change',function(){
            var project=jq('#project').val();
             jq('#ex2-tabs').show();
             jq('#pdf').show();
             showLoader();

		     	  get_phasewise_taskdata(project);
		     	  get_project_summery_report(project);
            get_expense_taskdata(project);
            get_grn_taskdata(project);
            get_payment_taskdata(project)

              var pdfLink = "{{ route('project_summery_report_pdf', ['project' => ':project']) }}";
              pdfLink = pdfLink.replace(':project', project);
              jq('#pdfLink').attr('href', pdfLink);
 
	   });
 
	   function get_phasewise_taskdata(project){

               jq.ajax({
               url:"{{URL('get_summery_report_supplier_payment/')}}"+"/"+project,
               type:'GET',
               success:function(response){
                   hideLoader();

                    jq('#supplier_payment').html(response);
                }
			       })

	    }


      function get_project_summery_report(project){

              jq.ajax({
              url:"{{URL('get_project_summery_report/')}}"+"/"+project,
              type:'GET',
              success:function(response){
                hideLoader();
                 
                 if(response.result){
                      var project_type=(response.result.first_name +'  '+ response.result.last_name);
                      var formattedStartDate1 = moment(response.result.project_start_date).format('DD-MM-YYYY');  
                      var formattedEndDate1 = moment(response.result.project_end_date).format('DD-MM-YYYY');
                      const formattedCost = new Intl.NumberFormat('en-US', {
                                style: 'decimal',  
                                minimumFractionDigits: 2,  
                          }).format(response.result.total_phase_cost);


                   jq('#project_code').val(response.result.project_no);
                   jq('#company_name').text(project_type);
                   jq('#project_name').val(response.result.project_title);
                   jq('#project_description').val(response.result.project_description);
                   jq('#project_start_date').val(formattedStartDate1);
                   jq('#project_end_date').val(formattedEndDate1);
                   jq('#actual_end_date').val(formattedEndDate1);
                   jq('#project_status').val(response.result.status); 
                   jq('#project_phases').val(response.result.project_phase);
                   jq('#project_manager').val(response.result.project_contact_person);
                   jq('#project_cost').val(formattedCost);
                   jq('#cost').val(formattedCost);
                   jq('#timeline').val(formattedEndDate1);
                     
                 }

                else{
                   
                   jq('#project_no').val('');
                   jq('#project_type').val('');
                   jq('#project_title').val('');
                   jq('#project_description').val('');
                   jq('#project_start_date').val('');
                   jq('#project_end_date').val('');
                   jq('#actual_end_date').val('');
                   jq('#project_status').val(''); 
                   jq('#project_phases').val('');
                   jq('#project_cost').val('');
                   jq('#project_manager').val('');
                   jq('#cost').val('');
                   jq('#timeline').val('');

                 }
 
              }
              })
         }

        function get_grn_taskdata(project){

            jq.ajax({
            url:"{{URL('get_supplier_payment_overdue/')}}"+"/"+project,
            type:'GET',
            success:function(response){
              hideLoader();

                   jq('#supplier_payment_overdue').html(response);
                  
            }
            })

        }

        function get_payment_taskdata(project){

            jq.ajax({
            url:"{{URL('get_project_cost_overview/')}}"+"/"+project,
            type:'GET',
            success:function(response){
              hideLoader();

              jq('#project_cost_overview').html(response);
                  
            }
            })

        }

        function get_expense_taskdata(project){

            jq.ajax({
            url:"{{URL('get_expense_summery_report/')}}"+"/"+project,
            type:'GET',
            success:function(response){
              hideLoader();
              
                  jq('#project_expense').html(response);
 
            }
            })

        }
    

        function showLoader() {
           document.getElementById('loader').style.display = 'block';
        }

        // Hide the loader after the AJAX request is complete
        function hideLoader() {
            document.getElementById('loader').style.display = 'none';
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
 
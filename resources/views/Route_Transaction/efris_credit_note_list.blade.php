@include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     max-width: 900px;
     overflow-x: auto !important;
     }
	  .container{
	   max-width:100%;
     overflow-x: auto !important;
     }
    </style>

   
<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
  <br>
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
   Efris Credit Note List
	 </div>
  
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown"> 
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div> 
  <br>	
  <div class="main-card mb-3 card">
  
   <div class="card-body">
   @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
	 
	<div class="form-row">
	 <input type="hidden" class="form-control" name="report_with" id="report_with" value="2" autocomplete="off">
    <div class="col-md-4" id="myDatepicker4">
	 <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	</div>
 
    <div class="col-md-4" id="myDatepicker5">
     <label for="" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
     </div>							   
	 
	</div>
	</br>
    
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit1" class="mt-3 btn btn-primary btn-lg">Search</button>
		  
		</div>	
     </div>	
    </div>
  <br><br> 			  

   <form id="" class="" action="{{ route('efris_credit_note_list') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden"> 
        <button  id="export" style="display:none;  " class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
        </form>   
         <div class="container" id="report_data">	
       </div> 
      </div> 
     </div>
  
	@include('theme_layout/footer')	
  
    <script>
     var jq = $.noConflict();
       jq(document).ready(function(){   
      $("#submit1").click(function(){  
        var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val(); 
	       jq('#fromdate1').val(fromdate);
         jq('#todate1').val(todate);
       
   var fromdate = jq('#fromdate').val();
	if(fromdate=='' || fromdate==null)
	  {
		  fromdate='s';
	  }
    var todate = jq('#todate').val();
	if(todate=='' || todate==null)
	  {
		  todate='s';
	  }
	  
    ifris_details(fromdate,todate);
   });
   
	function ifris_details(fromdate,todate)
	{
	  jq.ajax({
      url: "{{ URL('crdit_note_t111_ifris_details/') }}"+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
         { 
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').hide();
				 else
                   jq('#export').hide();						
			  }  
	        }
		  }); 
	    }
 
            $(document).delegate(".invoice_value_report_modal", "click", function() {
              Swal.fire({
                title: 'Are you sure you want to Cancel this entry?',
                showDenyButton: true,  
                confirmButtonText: 'Yes',
                denyButtonText: 'No'
              }).then((result) => { 
                if (result.isConfirmed) { 
                  var mat_id  = $(this).attr('data-customer-id'); 
                  var orinvoice  = $(this).attr('data-c-id'); 
                  $.ajax({
                      type: "GET", 
                      url: "{{ URL('crdit_note_t114_ifris_details/') }}"+"/" +mat_id+"/"+orinvoice,      
                    // data: {id:reson}, //set data 
                    beforeSend: function () {  
                     },
          success: function (response) { 
            Swal.fire('Cancel Success fully.', response, 'success')
            
            setTimeout(function () {
              //location.reload()
          window.location.reload();
          }, 5000);
        
              }
                  }); 
                  
                } else if (result.isDenied) {
                  Swal.fire('Changes are not saved', '', 'info')
            setTimeout(function () {
              //location.reload()
          window.location.reload();
          }, 10000);
                }
          
              });

              
          }); 

          @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 
			icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000
			})
			}
			
			{{ Session::forget('successMessage') }}
			
      @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
       
	   }); 
   </script>			
    			
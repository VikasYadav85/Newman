@include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
    
     overflow-x: auto !important;
     overflow-y: auto !important;
     }
    </style>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

   <div class="app-main__outer">
    <div class="app-main__inner">
	   <br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
        <div class="page-title-heading">
         <div class=" mb-2">Total Invoice Report
          @if(Session::has('successMessage'))
           <div class="alert  alert-success mt-3" >
            {{ Session::get('successMessage') }}
           </div>
          @endif  
         </div>
        </div>
							
    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
      <div class="page-title-actions"> 
        </div> 
         <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
           <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link">
               <i class="nav-link-icon lnr-inbox"></i>
               <span>
	               Inbox
               </span>
              <div class="ml-auto badge badge-pill badge-secondary">86</div>
              </a>
            </li>
			
            <li class="nav-item">
             <a class="nav-link">
              <i class="nav-link-icon lnr-book"></i>
                <span>
                Book
                </span>
              <div class="ml-auto badge badge-pill badge-danger">5</div>
              </a>
            </li>
	
            <li class="nav-item">
              <a class="nav-link">
                <i class="nav-link-icon lnr-picture"></i>
                  <span>
                Picture
                  </span>
                </a>
            </li>
	
            <li class="nav-item">
             <a disabled class="nav-link disabled">
              <i class="nav-link-icon lnr-file-empty"></i>
                <span>
                File Disabled
                </span>
                </a>
            </li>
          </ul>
        </div>
       </div>
      </div>
     </div>        <!--page-title-wrapper-->
    </div>          <!--app-page-title-->  

    <div class="main-card mb-3 card">
     <div class="card-body">
      <div class="form-row">

       <div class="col-md-4" id="myDatepicker4">
        <label class="font-weight-bold mb-2"> From Date</label>
         <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
       </div>
 
       <div class="col-md-4" id="myDatepicker5">
        <label class="font-weight-bold mb-2"> To Date</label>
         <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
       </div>	
            
			<div class="col-md-4">
			  <div class="position-relative form-group">
         <label class="font-weight-bold mb-2">Sale Type</label>
          <select class="mb-2 form-control" name="type" id="type" > 
            <option value=""></option>
            <option value="0">Select All</option>
            <option value="1">Direct</option>
            <option value="2">Route</option>
            <option value="3">Counter Sale</option>
          </select> 
        </div>
      </div>

      <div class="col-md-4">
			  <div class="position-relative form-group">
         <label class="font-weight-bold mb-2">Type</label>
          <select class="mb-2 form-control" name="v_type" id="v_type" > 
            <option value=""></option>
            <option value="1">Value</option>
            <option value="2">Valume</option>
          </select> 
        </div> 
      </div>

		 </div>
             
          <div class="full-width-box text-center mt-3">
           <div class="col-md-12 text-center"> 
            <button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
            <a href="{{route('total_invoice_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
           </div>	
          </div><!-- form-row -->	
        <br><br>
 
        <form action="{{ route('total_invoice_report_export') }}" method="post">
          {{ csrf_field() }}
          <input autocomplete="off" name="fromdate1" id="fromdate1" value="" type="hidden">
          <input autocomplete="off" name="todate1" id="todate1" value="" type="hidden">
          <input autocomplete="off" name="v_type1" id="v_type1" value="" type="hidden">
          <input autocomplete="off" name="type1" id="type1" value="" type="hidden">
          <button id="export" style="display:none; float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg">Export XLS
          </button> 
        </form>

        <div class="container" id="report_data">	 
        </div>
        <!-- <div class="modalpopup"> </div> -->

        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="box-shadow: inset 0px 0rem 0rem rgb(255 255 2);"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="myModalLabel">Total Invoice Details</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
              <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                 <div id="report_data1"></div>
              </div>
             </div>
            </div>
           </div>

       </div> 
      </div>
     </div>
 
	@include('theme_layout/footer')	
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
    var jq = $.noConflict();
    jq(document).ready(function(){
       
		$('#type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#v_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   
        $("#submit1").click(function(){
         
         var v_type=$('#v_type').val();
         var type=$('#type').val();
         var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val();
            
        jq('#fromdate1').val(fromdate);
        jq('#todate1').val(todate);
        jq('#type1').val(type);
        jq('#v_type1').val(v_type); 
         
        get_report_list(fromdate,todate,type,v_type);
         
        });
 
          function get_report_list(fromdate,todate,type,v_type)
          {
              jq('#img').show();
            
                jq.ajax({
                  url: "{{ URL('get_total_invoice_report/') }}"+"/" +fromdate+"/"+todate+"/"+type+"/"+v_type,      
                  type:"GET",    
                  success:function(respons)
                  { 
                  
                        $('#report_data').html(respons.html);
                          if(respons.html)
                            jq('#img').hide(),
                            jq('#export').show();
                          else
                            jq('#img').hide(),
                            jq('#export').hide();			
                  }
                });
          }
        
            $(document).on('click', '.popup', function() {
					   
                  jq('#myModal').modal('show');
                   var type=$(this).data('id');
                   var inv_id=$(this).data('sale');
                 
                 get_popup_data_show_total_invoice_details(type,inv_id); 
                
            });

            function get_popup_data_show_total_invoice_details(type,inv_id)
             {
               jq.ajax({
                 url:'{{URL("get_popup_data_show_total_invoice_details")}}'+'/'+type+'/'+inv_id,
                 type:'GET',
                
                 success:function(response)
                  {
                     
                     $('.loadering').hide();
				             $('#report_data1').html(response.html);
                    
                  }
               });
             }
 
 });
    
</script>			
    			
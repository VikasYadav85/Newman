@include('theme_layout/header')
@include('theme_layout/nav') 
 
 <div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title custom_list">
      @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
      @endif 
    </div>     <!--app-page-title-->
         
    <div class="app-page-title" >
     <div class="page-title-wrapper">
      <div class="page-title-heading">
       <div>Account Sub Group List</div>
      </div>     <!--page-title-heading-->
         
     <div class="page-title-actions"> 
      <div class="d-inline-block dropdown">
	     <a href="{{route('account_sub_group')}}" class="mb-2 mr-2 btn-square btn btn-primary"> <i class="fa fa-plus fa-w-20"></i> Add Account Sub Group</a>
	    </div>
     </div>         <!--page-title-actions-->
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 

		  <div class="main-card mb-3 card">
	     <div class="card-body">
             
         <div class="overflow-visible overflow-x-auto">
          <table class="table table-bordered data-table" style="width:100% !important">
            <thead>
              <tr>
                <th style="width:80px;">Group Name</th>
                <th style="width:100px;">Sub Group Code</th>
                <th style="width:90px;">Sub Account Group</th> 
                <th style="width:95px;">Account Type</th> 
                <th style="width:90px;">Status</th> 
                <th style="width:40px;">Action</th> 
              </tr>
            </thead>
            <tbody>  
            </tbody>
          </table>
         </div>    

       </div>      <!--card-body-->
      </div>      <!--main-card mb-3 card-->
     </div>    <!--app-main__inner-->
      @include('theme_layout/footer')	
     </div>    <!--app-main__outer-->
	 <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
	 
 <script>
  
var jq = $.noConflict();
  jq(document).ready(function () {
    
    jq(function () {

      jq.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jq('meta[name="csrf-token"]').attr('content')
            }
       })
 
	    const table = jq('.data-table').DataTable({
		    processing: true,
        serverSide: true,
        ajax:{
            url:"{{ URL('account_sub_group_list_ajax/') }}",
            type: 'GET',
            data: function (d){
                d.purchase_number = jq('#purchase_number').val(),
			          d.fromdate = jq('#fromdate').val()
			        }     
            },
        order: [[ 0 , "desc" ]],
	      columns: [
            {data: 'group_name', name: 'group_name', "class" : "align_left"},
            {data: 'sub_code', name: 'sub_code', "class" : "align_left"},
            {data: 'sub_account_group', name: 'sub_account_group', "class" : "align_left"},
            {data: 'type', name: 'type', "class" : "align_left"},
            {data: 'status', name: 'status', "class" : "align_left"},
            {data: 'action', name: 'action'},
     	   ]
      });  

      jq("#submit").on('click', function () {
         table.draw();
       });
    });
 
});

 </script> 
  
<script> 
  var jq = $.noConflict();
  jq(document).ready(function(){

    @if(Session::has('successMessage'))
      var toster=jq('#toster_id').val();
      if(toster!='')
       {
           Swal.fire({
            
            icon: 'success',
            title: ''+toster,
            showConfirmButton: false,
            timer: 2000
            });
       }
        
        {{ Session::forget('successMessage') }}
        
    @endif

    //  $('#Sync_sap').on('click', function() {
     $(document).on('click','#Sync_sap',function() {
         
         Sync_sap_data();
     });

    //  $(document).on('click','#Sync_sap_export',function() {
    //      alert('hello');
    //     Sync_sap_data_export();
    //  });

     {{--  function Sync_sap_data()
		 {
          var csrfToken = jq('meta[name="csrf-token"]').attr('content');
          jq.ajax({  
          url: "{{route('sync_sap_data') }}",       
          type:"POST",
          headers: {
                'X-CSRF-TOKEN': csrfToken
            },
          success:function(respons)
          {
            // jq('#Sync_sap').prop('disabled', true);

              if(respons.status==true){
                jq('.loadering').hide();

                  Swal.fire({
                  icon: 'success',
                  title: ''+respons.message,
                  showConfirmButton: false,
                  timer: 1000
                  }); 

                setTimeout(function(){
                  location.replace("{{ URL('pricing_plan_list/') }}");

              }, 1000);
                
                }
                else{
                  jq('.loadering').show();
                
                  Swal.fire({
                  icon: 'error',
                  title: ''+respons.message,
                  showCancelButton: false,
                  confirmButtonText: 'Ok'
                  });
                
                }

              }
          });
		 }  --}}

     {{--  function Sync_sap_data_export()
		 {
          var csrfToken = jq('meta[name="csrf-token"]').attr('content');
          jq.ajax({  
          url: "{{route('Sync_sap_data_export') }}",       
          type:"POST",
          headers: {
                'X-CSRF-TOKEN': csrfToken
            },
          success:function(respons)
            {
             
            }
          });
		 }  --}}

  });

</script>

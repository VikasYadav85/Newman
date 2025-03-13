@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 	<div class="app-main__inner"> 
  		<div class="app-page-title">

  			@if(Session::has('successMessage')) 
			  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
        @else
			  <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">		  
		    @endif
		</div>
           
		<div class="main-card mb-3 card">
	      	<div class="card-body">
	          	<div id="container">

            	</div>   <!--container-->
        	</div>      <!--card-body-->
    	</div>     <!--main-card mb-3 card-->
  	</div>    <!--app-main__inner--> 

    @include('theme_layout/footer')	

</div>    <!--app-main__outer-->
    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style> 

<script>

var grid = new Fancy.Grid({
  //config
  renderTo: document.querySelector('#container'),
  paging: true,
  title: 'Surveys List <a href="{{route("surveys")}}" class="mb-2 mr-2 btn-square btn btn-outline-info addbtn"> <i class="fa fa-plus fa-w-20"></i> Add Surveys</a>',
  renderTo: 'container',
  width: 1180,
  height: 500,
  trackOver: true,
   
tbar: [{
      type: 'search',
      width: 350,
      emptyText: 'Search',
      paramsMenu: false,
      paramsText: 'Parameters'
    }],
cellTrackOver: true, 
  
  paging: {
    pageSize: 20,
    pageSizeData: [5,10,20,50]
  },
  data: {
        remoteSort: true,
        remoteFilter: true,
        remotePage: true,
          proxy: { 
            url: "{{ URL('surveys_ajax_list') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{
          index: 'surveys_name',
          width: 300,
          title: 'Survey  Name'
      },
        
      {
          index: 'from_date',
          title: 'From Date',
          width: 220,
		  
           
        }, 

		{
          index: 'to_date',
          title: 'To Date',
          width: 230,
		  
           
        }, 
		
		{
          index: 'status',
          width: 180,
          title: 'Status',
		  render: function(o){
              if(o.value == 'Inactive'){
                o.style = {
                  color: '#E46B67'
                };
              }
              else{
                o.style = {
                  color: '#65AE6E'
                };
              }

              o.value = o.value;

              return o;
            }
          
        },


        {
            type: 'string',
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="surveys/' + o.id + '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> </a> <a class="dropdown-item" href="questions_list/' + o.id + '"><i class="fa fa-question-circle" aria-hidden="true"> Question</i> </a> </ul>  </div>'

            ].join('');
              
            return o;
            },
            flex: 1
      }
     
    ]
});

</script>



<script>
   var jq = $.noConflict();
   jq(document).ready(function(){
    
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





































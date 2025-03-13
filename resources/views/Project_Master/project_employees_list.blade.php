@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
    
      @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
       
    
  </div>     <!--app-page-title-->
			   
		<div class="main-card mb-3 card">
	     <div class="card-body">
        <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
          </div>      <!--card-body-->
         </div>    <!--main-card mb-3 card-->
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
  title: 'Employees Master List<a href="{{route("project_employees")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add Employees</a>',
  renderTo: 'container', 
  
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
            url: "{{ URL('employees_master_project_list_ajax') }}",   
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
         
          index: 'emp_id',
          width: 120,    
          title: 'Employee Id'
      },
	  {
          index: 'emp_name',
          width: 150,    
          title: 'Employee Name'
      },
	  {
          index: 'position',
          width: 150,    
          title: 'Designation'
      },
	  
        {
          index: 'department',
          width: 170,  
          title: 'Department'   
      },
         
         {
          index: 'company_mob_no',  
          width: 210,  
          title: 'Company Contact Number'  
      },
         
		{
          index: 'status',
          width: 120,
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
			width: 100,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="project_employees/' + o.id + '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> <a class="dropdown-item" href="project_employees_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  <a class="dropdown-item" href="project_employees_del/' + o.id + '"><i class="fas fa-trash" aria-hidden="true"> Delete</i> </a> </ul>  </div>' 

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
 @include('theme_layout/header')
 @include('theme_layout/nav')
 
<div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title">
     <div class="page-title-wrapper">
      <div class="page-title-heading">
       <div class="page-title-icon">
	   <i class="pe-7s-medal icon-gradient bg-tempting-azure">
	  </i>
    </div>
	
	<div>Stock Update
	  @if(Session::has('successMessage'))
	     <div class="alert anish alert-success mt-3" > 
		 {{ Session::get('successMessage') }}
	      </div>
		 @endif
	   </div>
    </div>
							
    <div class="page-title-actions"> 
      <div class="d-inline-block dropdown">
       <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
	    <a href="{{route('update_stock')}}" class="mb-2 mr-2 btn-icon btn-square btn btn-secondary btn-lg"> <i class="fa fa-plus fa-w-20"></i> Stock Update</a> 
      </div>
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
      </div>   <!--d-inline-block dropdown-->
     </div>    <!--page-title-actions-->
    </div>     <!--page-title-wrapper-->
   </div>      <!--app-page-title-->  

   <div class="main-card mb-3 card">
     <div class="card-body">
       <!-- date filte-->
         <form method="get" action="{{ route('stock_adjust_list') }}" >
          <div class="form-row">
          <div class="col-md-6  date position-relative form-group" id="myDatepicker4">
           <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
          <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
       </div>

   <div class="col-md-6  date position-relative form-group" id="myDatepicker5">
	   <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
	   <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
      </div>
    </div> 
								  
   <div class="form-row">
    <div class="col-md-6" >
       <div class="position-relative form-group">
	    <label for="select_warehouse" class="font-weight-bold ml-2"> Warehouse</label> <select class="mb-2 form-control" name="warehouse" id="warehouse_stock1" >
         @if(isset($_GET['warehouse']))
	     @foreach($warehouse as $warehouse_name)
		 <option {{$_GET['warehouse'] == $warehouse_name->id ? 'selected' : ''}} value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}</option>
	      @endforeach
           @else
	     <option value=""> </option>
	      @foreach($warehouse as $warehouse_name)
		 <option  value="{{$warehouse_name->id}}"> {{$warehouse_name->warehouse_code}} -  {{$warehouse_name->warehouse_name}}</option>
	     @endforeach
         @endif		
		</select> 
      </div>
    </div>


   <div class="col-md-6" >
     <div class="position-relative form-group">
      <label for="select_warehouse" class="font-weight-bold ml-2"> Approved By</label> <select class="mb-2 form-control" name="" id="" >
	    <option value=""> </option>
		 <option value="">xyz</option>
		 <option value="">ABC</option>
	    </select> 
	   </div>
     </div>
	</div>										
												
								 
		
    <div class="form-row">
	   <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>
      </div>	
     </div>									 
    </form>
    <br><br>
	  
	 <table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
	    <thead> 
		  <tr>
		  <th class="text-justify text-left">Warehouse</th>
		 <th class="text-justify text-left">Date</th>
		 <th class="text-justify text-left">Remark</th>
		 <th style="width: 13%;">Action</th> 
	   </tr>
	</thead>
								
    <tbody>
     @foreach($get_data as $data)
     <tr>
	@php
	 $row1 = date("d M Y", strtotime($data->invoice_date));
	  $space=" ";
	  @endphp
    <td class="font-weight-bold text-justify text-left">{{ucfirst($data->warehouse_code)}} - {{ucfirst($data->warehouse_name)}}</td>
     <td class="font-weight-bold text-justify text-left">{{$row1}}</td>
      <td class="font-weight-bold text-justify text-left">{{ucfirst($data->adjustment_type)}} </td> 
      <td>
       <a class= "mb-2 mr-2 btn-hover-shine btn btn-shadow btn-success btn-lg" href=" {{ URL::to('stock_adjust_view/'.$data->id)}}"><i class="fas fa-eye" aria-hidden="true"></i> </a>  
       </td>
      </tr>
     @endforeach
    </tbody>			   
      <tfoot>
      </tfoot>
     </table>
    </div>
   </div>
</div>

   @include('theme_layout/footer')	
			
	
<script>

   var jq = $.noConflict();

     jq(document).ready(function(){
	   
	
             var fromdate = jq('#fromdate').val();
			 var todate = jq('#todate').val();
		
			 //alert(fromdate);
          //  get_datefilter(fromdate,todate);
            
        $('#warehouse_stock1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        	  
	  
		jq("#warehouse_stock1").click(function(){
             var warehouse = jq('#warehouse_stock1').val();
            get_route(warehouse);

        });
		
		
		
		   <!--get_material_price-->
	 function get_route(warehouse)
	     {
			
		 jq.ajax({
		      url: "{{ URL('get_routename_filter/') }}"+"/" +warehouse,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				
				jq('#routename').html(respons);
			}
         
          }
       });
     }
	 
	 
	 
	 
	   
      }
    );
</script>			
    			 

@if(Session::get('user_name')=='')
    @php
        header("Location: " . URL::to('/'), true, 302);
        exit();
    @endphp
   @endif

<!doctype html>
<html lang="en">
<body>
<head>
	
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Newman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no"
    />
    <meta name="description" content="Examples of just how powerful ArchitectUI really is!">

    <!-- Disable tap highlight on IE -->
    <meta name="msapplication-tap-highlight" content="no">
	
<link src="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">	

<!--<link href="https://cdn.fancygrid.com/fancy.min.css" rel="stylesheet">-->

<link href="{{ url('../public/js/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ url('../public/js/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet">

<link href="{{ url('../public/css/fancy.min.css') }}" rel="stylesheet">

<link href="{{ url('../public/css/sweetalert2.css') }}" rel="stylesheet">
<link href="{{ url('../public/css/sweetalert2.css') }}" rel="stylesheet">
<link href="{{ url('../public/css/lightbox.css') }}" rel="stylesheet">
<link href="{{ url('../public/css/lightbox2.css') }}" rel="stylesheet">
<link href="{{ url('../public/css/dist/yearpicker.css') }}" rel="stylesheet">

<link href="{{ url('../public/css/sumoselect.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.0.0/magnific-popup.min.css"/>
<link href="{{ url('../public/css/app.css') }}" rel="stylesheet">
<link href="{{ url('../public/css/custom.css') }}" rel="stylesheet">
<link href="{{ url('../public/css/hummingbird-treeview.css') }}" rel="stylesheet">
 

</head>
<body> 

<div class="app-container app-theme-white body-tabs-shadow fixed-header fixed-sidebar">
 <div class="app-header header-text-light">
  <div class="app-header__logo">
   <div class="logo-src"> 
	@if(Session::has('NotPermission')) 
	 <input id="universalnot_permission" type="hidden" value="{{ Session::get('NotPermission') }}">		  
    @endif 

	@if(Session::has('system-cache-clear')) 
	 <input id="universalcache_cleared" type="hidden" value="{{ Session::get('system-cache-clear') }}">		  
    @endif 
	 <img src="{{asset('/public/images/logos/logo-dark.svg')}}" class="" alt="" width="150" height="35"> 
	 
   </div>
   
   <div class="header__pane ml-auto">
    <div>
     <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
       <span class="hamburger-box">
           <span class="hamburger-inner"></span>
       </span>
      </button>
    </div>
   </div>    <!--header__pane ml-auto-->
  </div>    <!--app-header__logo-->
  
  <div class="app-header__mobile-menu">
   <div>
    <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
     <span class="hamburger-box">
       <span class="hamburger-inner"></span>
     </span>
    </button>
   </div>
  </div>
  
  <div class="app-header__menu">
    <span>
     <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
       <span class="btn-icon-wrapper">
       <i class="fa fa-ellipsis-v fa-w-6"></i>
       </span>
     </button>
    </span>
  </div> 
  
  <div class="app-header__content">
   <div class="app-header-left">
      <ul class="header-megamenu nav">
      <li class="nav-item">
      <a href="javascript:void(0);" data-placement="bottom" rel="popover-focus" data-offset="300" data-toggle="popover-custom" class="nav-link">
	  <i class="nav-link-icon pe-7s-gift"> </i>
		   Favourite
	  <i class="fa fa-angle-down ml-2"></i>
	  </a>
	  
	<div class="rm-max-width">
	 <div class="d-none popover-custom-content">
	  <div class="dropdown-mega-menu">
	   <div class="grid-menu grid-menu-3col">
		<div class="no-gutters row">
		 <div class="col-sm-6 col-xl-4">
			<ul class="nav flex-column">
			<li class="nav-item-header nav-item">
				Overview
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">
			<i class="nav-link-icon lnr-inbox">
			</i>
			<span>
				Contacts
			</span>
			</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">
			<i class="nav-link-icon lnr-book">
			</i>
			<span>
				Incidents
			</span>
		  
		  <div class="ml-auto badge badge-pill badge-danger">5
		  </div>
			</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">
			<i class="nav-link-icon lnr-picture">
			</i>
			<span>
				Companies
			</span>
			</a>
			</li>
			<li class="nav-item">
			<a disabled="" href="javascript:void(0);" class="nav-link disabled">
			<i class="nav-link-icon lnr-file-empty">
			</i>
			<span>
				Dashboards
			</span>
			</a>
			</li>
			</ul>
		 </div>
		 
		 <div class="col-sm-6 col-xl-4">
			<ul class="nav flex-column">
			<li class="nav-item-header nav-item">
				Favourites
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">
				Reports Conversions
			</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">
				Quick Start
			<div class="ml-auto badge badge-success">New</div>
			</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">Users &amp; Groups</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">Proprieties</a>
			</li>
			</ul>
		 </div>
		 
		 <div class="col-sm-6 col-xl-4">
			<ul class="nav flex-column">
			<li class="nav-item-header nav-item">Sales &amp; Marketing
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">Queues
			</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">Resource Groups
			</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">Goal Metrics
			<div class="ml-auto badge badge-warning">3</div>
			</a>
			</li>
			<li class="nav-item">
			<a href="javascript:void(0);" class="nav-link">Campaigns
			</a>
			</li>
			</ul>
		 </div>
		 
		</div>    <!--no-gutters row-->
	   </div>    <!--grid-menu grid-menu-3col-->
	  </div>    <!--dropdown-mega-menu-->
	 </div>    <!--d-none popover-custom-content-->
	</div>    <!--rm-max-width-->
            
			</li> 
			</ul>  
			
   </div>    <!--app-header-left-->
   @php 
   $role=login_role_info();
    $notifications = sendNotification(); 
    $notificationCount = count($notifications);
@endphp 
@php 
	$notificationdelivery = sendNotificationDelivery(); 
	$notificationdeliveryCount = count($notificationdelivery);
@endphp 
 
   <div class="app-header-right">
    <div class="header-dots">
     <div class="dropdown">
        <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="p-0 mr-2 btn btn-link">
        <span class="icon-wrapper icon-wrapper-alt rounded-circle">
        <span class="icon-wrapper-bg"></span>
        <i class="icon ion-android-notifications"></i>
        <span class="badge badge-dot badge-dot-sm badge-danger">Notifications</span>
        </span>
        </button>
      <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right">
       <div class="dropdown-menu-header mb-0">
        <div class="dropdown-menu-header-inner bg-deep-blue">
          <div class="menu-header-image opacity-1" style="background-image: url('assets/images/dropdown-header/city3.jpg');">
		  </div>
		  @php
		  $totalCount = 0; 
		  $totalCount = $notificationCount + $notificationdeliveryCount;
		  @endphp 
		 <div class="menu-header-content text-dark">
			<h5 class="menu-header-title">Notifications</h5>
			@if($role->user_id==56) 
			<h6 class="menu-header-subtitle">You have <b>{{ $totalCount }}</b> total messages</h6>
			@else
			<h6 class="menu-header-subtitle">You have <b>0</b> total messages</h6>
			@endif
		 </div>
		</div>
	   </div>
	   
			<ul class="tabs-animated-shadow tabs-animated nav nav-justified tabs-shadow-bordered p-3">
			<li class="nav-item">
			<a role="tab" class="nav-link active" data-toggle="tab" href="#tab-messages-header">
				<span>Order</span>
			</a>
			</li>
			
			<li class="nav-item">
			<a role="tab" class="nav-link" data-toggle="tab" href="#tab-events-header">
				<span>Delivery</span>
			</a>
			</li>
			<li class="nav-item">
			<a role="tab" class="nav-link" data-toggle="tab" href="#tab-errors-header">
				<span>System Errors</span>
			</a>
			</li>
			</ul>
							
       <div class="tab-content">
		<div class="tab-pane active" id="tab-messages-header" role="tabpanel">
		 <div class="scroll-area-sm">
		  <div class="scrollbar-container">
		   <div class="p-3">
			<div class="notifications-box">
			 <div class="vertical-time-simple vertical-without-time vertical-timeline vertical-timeline--one-column">
			   
			@if($role->user_id==56)  
				@foreach($notifications as $notification)             
					<div class="vertical-timeline-item dot-warning vertical-timeline-element">               
						<div>
						<a href="{{ route('route_order_view',['id' => $notification->id]) }}" target="_blank">
								<span class="vertical-timeline-element-icon bounce-in"></span>              
								<div class="vertical-timeline-element-content bounce-in">
								<p><b> Pending For Delivery Order No. -: </b>{{ $notification->order_number }}</p>
									<span class="vertical-timeline-element-date"></span>
								</div>
							</a> <!-- Add this line -->
						</div>
					</div> 
					{{-- <div class="vertical-timeline-item dot-primary vertical-timeline-element">
							
						<div> 
								<span class="vertical-timeline-element-icon bounce-in"></span>              
								<div class="vertical-timeline-element-content bounce-in">
								
									<span class="vertical-timeline-element-date"></span>
								</div>
						
						</div>
					</div>  --}}
				@endforeach
			@endif
			  
			  
		     </div>    <!--vertical-time-simple vertical-without-time vertical-timeline vertical-timeline--one-column-->
		    </div>    <!--notifications-box-->
           </div>    <!--p-3-->
          </div>    <!--scrollbar-container-->
         </div>    <!--scroll-area-sm-->
        </div>    <!--tab-pane active-->
								
        <div class="tab-pane" id="tab-events-header" role="tabpanel">
		 <div class="scroll-area-sm">
		  <div class="scrollbar-container">
		   <div class="p-3">
			<div class="vertical-without-time vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
			
		@if($role->user_id==56)  
			@foreach($notificationdelivery as $notificationdeliverys)             
			

				<div class="vertical-timeline-item vertical-timeline-element">
			  <div>
			  <a href="{{ route('route_delivery_view',['id' => $notificationdeliverys->id]) }}" target="_blank">

			   <span class="vertical-timeline-element-icon bounce-in">
			    <i class="badge badge-dot badge-dot-xl badge-warning"> </i></span>
				
				<div class="vertical-timeline-element-content bounce-in">
				  <p><b> Pending For Invoice Delivery No. -: </b>{{ $notificationdeliverys->route_delivery_number }}</p>
				 
				  <span class="vertical-timeline-element-date"></span>
				</div>
				</a>
			  </div>
			 </div>
			 
			 {{-- <div class="vertical-timeline-item vertical-timeline-element">
              <div>
			    <span class="vertical-timeline-element-icon bounce-in">
				 <i class="badge badge-dot badge-dot-xl badge-danger"> </i></span>
				
				<div class="vertical-timeline-element-content bounce-in">
			   	 <span class="vertical-timeline-element-date"></span>
				</div>
			  </div>
			 </div> --}}  
			@endforeach
			  @endif
			</div>    <!--vertical-without-time vertical-timeline vertical-timeline--animate vertical-timeline--one-column-->
		   </div>    <!--p-3-->
		  </div>    <!--scrollbar-container-->
         </div>    <!--scroll-area-sm-->
        </div>    <!--tab-pane-->
								
		<div class="tab-pane" id="tab-errors-header" role="tabpanel">
		 <div class="scroll-area-sm">
		  <div class="scrollbar-container">
		   <div class="no-results pt-3 pb-0">
			<div class="swal2-icon swal2-success swal2-animate-success-icon">
			 
			 <div class="swal2-success-circular-line-left" style="background-color: rgb(255, 255, 255);"></div>
				<span class="swal2-success-line-tip"></span>
				<span class="swal2-success-line-long"></span>
			 <div class="swal2-success-ring"></div>
			 <div class="swal2-success-fix" style="background-color: rgb(255, 255, 255);"></div>
			 <div class="swal2-success-circular-line-right" style="background-color: rgb(255, 255, 255);"></div>
			 
			</div>
			 
			 <div class="results-subtitle">All caught up!</div>
			 <div class="results-title">There are no system errors!</div>
		   
		   </div>
		  </div>
		 </div>
		</div>
		
	   </div>    <!--tab-content-->
				
            <ul class="nav flex-column">
			<li class="nav-item-divider nav-item"></li>
			<li class="nav-item-btn text-center nav-item">
			<button class="btn-shadow btn-wide btn-pill btn btn-focus btn-sm">View Latest Changes</button>
			</li>
			</ul>
			
	  </div>    <!--dropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
     </div>    <!--dropdown-->
                    
     <div class="dropdown">
     
			<button type="button" aria-haspopup="true" data-toggle="dropdown" aria-expanded="false" class="p-0 btn btn-link dd-chart-btn">
            <span class="icon-wrapper icon-wrapper-alt rounded-circle">
			<span class="icon-wrapper-bg"></span>
			<i class="icon ion-ios-analytics"></i>
			</span>
			</button>
      
	  <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right">
	   <div class="dropdown-menu-header">
		<div class="dropdown-menu-header-inner bg-premium-dark">
		    <div class="menu-header-image" style="background-image: url('public/assets/images/dropdown-header/abstract4.jpg');"></div>
            
		 <div class="menu-header-content text-white">
			<h5 class="menu-header-title">Users Online
			</h5>
			<h6 class="menu-header-subtitle">Recent Account Activity Overview
			</h6>
		 </div>
        </div>
		
			<ul class="nav nav-pills nav-fill">
			<li class="nav-item">
			<a data-toggle="tab" href="#salesman" class="active nav-link">Salesman</a></li>
			<li class="nav-item">
			<a data-toggle="tab" href="#system_user" class="nav-link">System User</a></li>
            </ul>
       </div>
	   
	   <div class="tab-content">
		<div class="tab-pane active" id="salesman" role="tabpanel">
		 <div class="widget-chart">
		  <div class="tab-content">
		   <div class="widget-chart-content">
			<div class="icon-wrapper rounded-circle">
			 <div class="icon-wrapper-bg opacity-9 bg-focus"></div>
				<i class="lnr-users text-white"></i>
			</div>
														  
			<div class="widget-numbers">
				<span>344k</span>
			</div>
														  
			<div class="widget-subheading pt-2">
				Salesman
            </div>
														   
		    <div class="widget-description text-danger">
			  <span class="pr-1">
			  <span>176%</span>
			  </span>
			  <i class="fa fa-arrow-left"></i>
		    </div>
		   </div>
		  </div>
		 </div>
		</div>
         
		<div class="tab-pane" id="system_user" role="tabpanel">
		 <div class="widget-chart">
		  <div class="tab-content">
		   <div class="widget-chart-content">
			<div class="icon-wrapper rounded-circle">
			 <div class="icon-wrapper-bg opacity-9 bg-focus"></div>
				<i class="lnr-users text-white"></i>
			</div>
				  
			<div class="widget-numbers">
			   <span>344k</span>
			</div>
				  
			<div class="widget-subheading pt-2">
				System User
			</div>
				   
			<div class="widget-description text-danger">
			    <span class="pr-1">
			    <span>176%</span>
				</span>
				<i class="fa fa-arrow-left"></i>
			</div>
		   </div>
		  </div>
		 </div> 
		</div> 
		
	   </div>    <!--tab-content-->
							
			<ul class="nav flex-column">
			<li class="nav-item-divider mt-0 nav-item">
			</li>
			<li class="nav-item-btn text-center nav-item">
			<button class="btn-shine btn-wide btn-pill btn btn-warning btn-sm">
			<i class="fa fa-cog fa-spin mr-2">
			</i>
				View Details
			</button>
			</li>
			</ul>
			
      </div>    <!--dropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
     </div>    <!--dropdown-->
    </div>    <!--header-dots-->
                
	<div class="header-btn-lg pr-0">
	 <div class="widget-content p-0">
	  <div class="widget-content-wrapper">
	   <div class="widget-content-left">
	    <div class="btn-group">
          <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">
          <img width="50" height="50" class="rounded-circle" src="{{asset('storage/app/'.Session::get('user_profile'))}}" alt="">
          <i class="fa fa-angle-down ml-2"></i>
          </a>
         
		 <div tabindex="-1" role="menu" aria-hidden="true" class="rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right">
          
		  <div class="dropdown-menu-header">
		   <div style="background:#224481" class="dropdown-menu-header-inner text-white">
			 <div class="menu-header-image" style=""></div>
			<div class="menu-header-content text-left">
			 <div class="widget-content p-0">
			  <div class="widget-content-wrapper">
			   <div class="widget-content-left mr-3">
				<img width="50" height="50" class="rounded-circle" src="{{asset('storage/app/'.Session::get('user_profile'))}}" alt="">
			   </div>
               
			   <div class="widget-content-left">
				<div class="widget-heading text-white">
				 @php
				 $user = Session::get('user_name');
				 echo $user;
				 @endphp
				</div>
               </div>
               
			   <div class="widget-content-right mr-2">
                <a href="{{route('logout')}}" class="mb-3 mr-3 btn btn-dark active">Logout</a>
			   </div>
              </div>
             </div>
            </div>
           </div>
          </div>
          
		  <div class="scroll-area-xs" style="height: 150px;">
           <div class="scrollbar-container">
				<ul class="nav flex-column">
				<li class="nav-item-header nav-item">My Account
				</li>
				<li class="nav-item">
				<a href="{{ route('profile') }}" class="nav-link">Profile
				
                </a>
                </li>
				<li class="nav-item">
					<a href="javascript:void(0);" class="nav-link">Recover Password
					</a>
				</li>
				
				
				<li class="nav-item">
				<a href="javascript:void(0);" class="nav-link">Messages
					<div class="ml-auto badge badge-warning">512
					</div>
				</a>
				</li>
				
				<li class="nav-item">
					<a href="javascript:void(0);" class="nav-link">Logs
					</a>
				</li>
				</ul>
				
           </div>    <!--scrollbar-container-->
          </div>    <!--scroll-area-xs-->
         </div>    <!--rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right-->
        </div>    <!--btn-group-->
       </div>    <!--widget-content-left-->
							
	   <div class="widget-content-left  ml-3 header-user-info">
		<div class="widget-heading">
		   @php
			$user = Session::get('user_name');
			echo $user;
		   @endphp
		</div> 
	   </div>
							
	    
	   
      </div>    <!--widget-content-wrapper-->
     </div>    <!--widget-content p-0-->
    </div>    <!--header-btn-lg pr-0-->
    
	<div class="header-btn-lg"></div>
	
   </div>    <!--app-header-right-->
  </div>    <!--app-header__content-->
 </div>      <!--app-header header-shadow bg-night-sky header-text-light-->

 <div class="ui-theme-settings"> 
  <div class="theme-settings__inner">
   <div class="scrollbar-container">
    <div class="theme-settings__options-wrapper">
        <h3 class="themeoptions-heading">Layout Options</h3>
     <div class="p-3">
        <ul class="list-group">
        <li class="list-group-item">
      <div class="widget-content p-0">
       <div class="widget-content-wrapper">
        <div class="widget-content-left mr-3">
         <div class="switch has-switch switch-container-class" data-class="fixed-header">
          <div class="switch-animate switch-on">
           <input type="checkbox" checked data-toggle="toggle" data-onstyle="success">
          </div>
         </div>
        </div>
        
		<div class="widget-content-left">
		 <div class="widget-heading">Fixed Header
		 </div>
		 <div class="widget-subheading">Makes the header top fixed, always visible!
		 </div>
        </div>
       </div>
      </div>
	  
        </li>
        <li class="list-group-item">
      
	  <div class="widget-content p-0">
       <div class="widget-content-wrapper">
        <div class="widget-content-left mr-3">
         <div class="switch has-switch switch-container-class" data-class="fixed-sidebar">
          <div class="switch-animate switch-on">
           <input type="checkbox" checked data-toggle="toggle" data-onstyle="success">
          </div>
         </div>
        </div>
		
		<div class="widget-content-left">
			<div class="widget-heading">Fixed Sidebar
			</div>
			<div class="widget-subheading">Makes the sidebar left fixed, always visible!
			</div>
		</div>
       </div>
      </div>
        </li>
		<li class="list-group-item">
      <div class="widget-content p-0">
	   <div class="widget-content-wrapper">
		<div class="widget-content-left mr-3">
		 <div class="switch has-switch switch-container-class" data-class="fixed-footer">
		  <div class="switch-animate switch-off">
			<input type="checkbox" data-toggle="toggle" data-onstyle="success">
		  </div>
		 </div>
		</div>
		
		<div class="widget-content-left">
			<div class="widget-heading">Fixed Footer
			</div>
			<div class="widget-subheading">Makes the app footer bottom fixed, always visible!
			</div>
		</div>
       </div>
      </div>
	  
        </li>
        </ul>
		
     </div>    <!--p-3-->
        
	 
     </div>      <!--theme-settings__options-wrapper-->
    </div>      <!--scrollbar-container-->
   </div>      <!--theme-settings__inner-->  
  </div>      <!--ui-theme-settings--> 
  
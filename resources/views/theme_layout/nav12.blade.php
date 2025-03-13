@php
$current_page = $_SERVER['REQUEST_URI'];
$host = $_SERVER['HTTP_HOST'];
$current_url = Route::current()->getName();
@endphp   
                                 
<?php
      $current_page1 = explode('/', str_replace('?', '/',$current_page));
	  $user = Session::get('user_id');
        if($user==1) 
		{
            $menu_sql = DB::select("SELECT * FROM `tbl_menu` ORDER BY `order_menu` ASC");
		    $menu_sub_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s  WHERE s.visible_menu = 1");
		    $sub_menu_level_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s  WHERE s.sub_menu_level = 1 ORDER BY `sub_menu_order` ASC ");
		}
		else
		{
			if($user!=1)
			 {
				$user_role = DB::select("SELECT user_role FROM tbl_user where id ='".$user."'");

				$menu_sql = DB::select("SELECT m.* FROM tbl_menu as m LEFT JOIN tbl_user_permission u ON u.parent_menu_id = m.id WHERE  u.user_role ='".$user_role[0]->user_role."' AND( u.allow_view = 1 OR  u.allow_create = 1 OR u.allow_edit = 1) GROUP BY m.id ORDER BY m.order_menu ASC");
				
				$menu_sub_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s  LEFT JOIN tbl_user_permission u ON u.sub_menu_id = s.id WHERE s.visible_menu = 1  AND u.user_role = '".$user_role[0]->user_role."' AND( u.allow_view = 1 OR  u.allow_create = 1 OR u.allow_edit = 1)");

				$sub_menu_level_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s  WHERE s.sub_menu_level = 1");
		
			 }
		}
		
	//getting current url menu id	
	$menu_sub_sql1 = DB::select("SELECT s.menu_id,parent_sub_menu_level  FROM tbl_sub_menu as s  WHERE s.sub_menu_url='".$current_page1[3]."'");	
?>

<div class="app-main">
 <div class="app-sidebar sidebar-shadow bg-night-sky sidebar-text-light">
  <div class="app-header__logo">
   <div class="logo-src"></div>
	<div class="header__pane ml-auto">
	
	<div>
	 <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
		<span class="hamburger-box">
		<span class="hamburger-inner"></span>
		</span>
	 </button>
	</div>

	</div>     <!--header__pane ml-auto-->
   </div>     <!--app-header__logo-->

   <div class="app-header__mobile-menu">
	<div>
	 <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
		<span class="hamburger-box">
		<span class="hamburger-inner"></span>
		</span>
	 </button>
	</div>
  </div>    <!--app-header__mobile-menu-->
   <div class="app-header__menu">
   <span>
	 <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
		<span class="btn-icon-wrapper">
	 <i class="fa fa-ellipsis-v fa-w-6"></i>
		</span>
	 </button>
	</span>

   </div>    <!--app-header__menu-->
   
   <div class="scrollbar-sidebar">
	<div class="app-sidebar__inner">
	 <ul class="vertical-nav-menu">
	 <li class="app-sidebar__heading">Menu</li>
		@foreach($menu_sql as $key=> $menu_details)
	 <li class ="
		@if(!empty($menu_sub_sql1))
		@if($menu_sub_sql1[0]->menu_id!='')
		@if($menu_sub_sql1[0]->menu_id==$menu_sql[$key]->id)
		 @php
		  echo 'mm-active'; 
		 @endphp 
		@endif
		@endif
		@endif
		" >
	 <a href="#">
	 <i class="metismenu-icon  {{$menu_sql[$key]->menu_icon}}"></i>
		{{$menu_sql[$key]->menu_name }}
	 <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
	 </a>
	 <ul class ="
		@if(!empty($menu_sub_sql1))
		@if($menu_sub_sql1[0]->menu_id!='')
		@if($menu_sub_sql1[0]->menu_id==$menu_sql[$key]->id)
		 @php
		  echo 'mm-show'; 
		 @endphp 
		@endif
		@endif

		@endif "
		>
		<?php $sub_menu_level_sql = DB::select("SELECT s.* FROM tbl_sub_menu as s  WHERE s.sub_menu_level = 1 AND menu_id=".$menu_sql[$key]->id." ");
		$count=count($sub_menu_level_sql);
		?>
				@if($count>0)
					@foreach($sub_menu_level_sql as $key1=> $sub_menu_level_sql) 
					@if($sub_menu_level_sql->menu_id==$menu_sql[$key]->id)
					 <li> 
					 <a href="#">
					 <i class="metismenu-icon">
					 </i>{{$sub_menu_level_sql->sub_menu_name}}
					 <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
					 </a>
					    <ul class ="
							@if(!empty($menu_sub_sql1))
							@if($menu_sub_sql1[0]->menu_id!='')
					        @if($menu_sub_sql1[0]->parent_sub_menu_level==$sub_menu_level_sql->id)
							 @php
							  echo 'mm-show'; 
							 @endphp 
							@endif
							@endif
                            @endif "
							>
							@foreach($menu_sub_sql as $key1=> $sub_menu_details) 
							@if($sub_menu_details->parent_sub_menu_level==$sub_menu_level_sql->id)
						    <li> 
							 <a href="{{ env('APP_URL').    $sub_menu_details->sub_menu_url}}">
							 <i class="metismenu-icon">
							 </i>{{$sub_menu_details->sub_menu_name}}
							 </a>
							 </li>
							@endif
							@endforeach
						 </ul>
					 </li>
					@endif
					@endforeach
				@else
                    @foreach($menu_sub_sql as $key1=> $sub_menu_details) 
					 @if($sub_menu_details->menu_id==$menu_sql[$key]->id)
					 <li> 
						 <a href="{{ env('APP_URL').    $sub_menu_details->sub_menu_url}}">
						 <i class="metismenu-icon">
						 </i>{{$sub_menu_details->sub_menu_name}}
						 </a>
					 </li>
					@endif
					@endforeach
				@endif		
	 </ul>
	 </li>
		@endforeach
	 </li>
	 </ul>
	 </ul> 
	     
	</div>     <!--app-sidebar__inner-->
  </div>     <!--scrollbar-sidebar-->
 </div>     <!--app-sidebar sidebar-shadow bg-night-sky sidebar-text-light-->


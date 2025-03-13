<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\LoginDetailsModels;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
class LoginRolePermisson
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        
        $current_page = $_SERVER['REQUEST_URI'];
        $current_page1 = explode('/', str_replace('?', '/',$current_page));
        $user = Session::get('user_id');
         if($user)
         { /* IF USER LOGIN */
            $role= login_role_info();
            
            if($user==1){ /* IF THE SUPERUSER ALL PERMISSION GRANTED */
                return $next($request);
               
            }else{ /* RESTRICT DATA ACCORDING ROLE */
                
              
              $menu_sub_sql1 = DB::table('tbl_sub_menu')->select('tbl_sub_menu.*')->where('sub_menu_url',$current_page1[3])->get()->first();
               if($menu_sub_sql1){ /* IF GETTING URL FROM SUBMENU TABLE */

                    if($menu_sub_sql1->menu_action==1){
                         /* CHECKING LIST PERMISSION */
                        $permission_data = DB::table('tbl_user_permission')->select('tbl_user_permission.*')->where('user_role',$role->user_role_id)->where('parent_menu_id',$menu_sub_sql1->menu_id)->where('sub_menu_id',$menu_sub_sql1->id)->get()->first();

                        if($permission_data){
                                if($permission_data->allow_create==1 || $permission_data->allow_edit==1 ||$permission_data->allow_view==1){
                                    return $next($request);
                                }else{
                                    return redirect()->back()->with('NotPermission', 'Access Denied, Please Contact To System Admin !!');
                                }
                        }
                    }

                    if($menu_sub_sql1->menu_action==2){
                         /* CHECKING ADD PERMISSION */
                        $permission_data = DB::table('tbl_user_permission')->select('tbl_user_permission.*')->where('user_role',$role->user_role_id)->where('parent_menu_id',$menu_sub_sql1->menu_id)->where('sub_menu_id',$menu_sub_sql1->parent_sub_menu)->where('allow_create',1)->get()->first();

                            if($permission_data){
                                return $next($request);
                                }else{
                                    return redirect()->back()->with('NotPermission', 'Access Denied, Please Contact To System Admin !!');
                             }

                    }else if($menu_sub_sql1->menu_action==3){
                        /* CHECKING EDIT PERMISSION */
                        $permission_data = DB::table('tbl_user_permission')->select('tbl_user_permission.*')->where('user_role',$role->user_role_id)->where('parent_menu_id',$menu_sub_sql1->menu_id)->where('sub_menu_id',$menu_sub_sql1->parent_sub_menu)->where('allow_edit',1)->get()->first();

                        if($permission_data){
                            return $next($request);
                        }else{
                            return redirect()->back()->with('NotPermission', 'Access Denied, Please Contact To System Admin !!');
                        }
                    

                    }else if($menu_sub_sql1->menu_action==4){
                        /* CHECKING VIEW PERMISSION */
                        $permission_data = DB::table('tbl_user_permission')->select('tbl_user_permission.*')->where('user_role',$role->user_role_id)->where('parent_menu_id',$menu_sub_sql1->menu_id)->where('sub_menu_id',$menu_sub_sql1->parent_sub_menu)->where('allow_view',1)->get()->first();

                        if($permission_data){
                            return $next($request);
                            }else{
                                return redirect()->back()->with('NotPermission', 'Access Denied, Please Contact To System Admin !!');
                        }

                    }else {
                           /* HAVING  PERMISSION */
                           return $next($request);

                    }

               } else { 
                /* IF NOT GETTING URL FROM SUBMENU TABLE IT MEANS ITS AJAX BASED SO NO NEED TO CHECK    PERMISSION*/
                  return $next($request);
                } 
                   
            /*END RESTRICT DATA ACCORDING ROLE */
            } 

         
         }else{
            return redirect(route('login'));
         }
       
    }
}

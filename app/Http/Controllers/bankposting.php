<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Socialite;
class SocialController extends Controller
 {
   dd("Adasd");
   public function redirect($provider)
    {
      return Socialite::driver($provider)->redirect();
    }
   public function Callback($provider)
	{
	  $userSocial =   Socialite::driver($provider)->user();
	}
 } 
<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
   
    public function cards(){
        return view('admin.temp-components.cards-basic');
    }
     public function Login(){
        return view('admin.temp-components.auth-login-basic');
    }
     public function Register(){
        return view('admin.temp-components.auth-register-basic');
    }
     public function ForgotPass(){
        return view('admin.temp-components.auth-forgot-password-basic');
    }
     public function textDivider(){
        return view('admin.temp-components.extended-ui-text-divider');
    }
     public function formLayoutHorizontal(){
        return view('admin.temp-components.form-layouts-horizontal');
    }
    public function formLayoutVertical(){
        return view('admin.temp-components.form-layouts-vertical');
    }
    public function formBasicInput(){
        return view('admin.temp-components.forms-basic-inputs');
    }
     public function formInputGrp(){
        return view('admin.temp-components.forms-input-groups');
    }
     public function Icons(){
        return view('admin.temp-components.icons-boxicons');
    }
    public function Account(){
        return view('admin.temp-components.pages-account-settings-account');
    }
     public function Connections(){
        return view('admin.temp-components.pages-account-settings-connections');
    }
     public function Notifications(){
        return view('admin.temp-components.pages-account-settings-notifications');
    }
     public function Tables(){
        return view('admin.temp-components.tables-basic');
    }
}

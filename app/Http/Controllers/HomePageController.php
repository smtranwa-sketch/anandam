<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function homePage(){
        return view('HomePage.home');
    }
    public function aboutUs(){
        return view('HomePage.aboutUs');
    }
    public function project(){
        return view('HomePage.project');
    }
    public function portfolioDetailPage(){
        return view('HomePage.portfolioDetailPage');
    }
    public function blogs(){
        return view('HomePage.blogs');
    }
    public function blogDetail(){
        return view('HomePage.blogDetail');
    }
    public function contact(){
        return view('HomePage.contact');
    }
    public function brandPage(){
        return view('HomePage.brandPage');
    }
    public function solarPanel(){
        return view('HomePage.solarPanel');
    }
    public function serviceDetail(){
        return view('HomePage.serviceDetail');
    }
public function companyFormation(){
    return view('HomePage.companyFormation');
}
public function investment(){
    return view('HomePage.investment');
}public function businessManagement(){
    return view('HomePage.businessManagement');
}public function virtualOffice(){
    return view('HomePage.virtualOffice');
}
public function exclusiveDeals(){
    return view('HomePage.exclusiveDeals');
}
public function businessValue(){
    return view('HomePage.businessValue');
}
public function hvacPage(){
    return view('HomePage.hvacPage');
}
public function heatPump(){
    return view('HomePage.heatPump');
}
}

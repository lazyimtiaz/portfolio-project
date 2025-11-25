<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller

{

    private function findUser($url_name) {
        return User::where('url_name', $url_name)->firstOrFail();
    }
    public function index( $url_name){
        $user = $this->findUser($url_name);

        $services = Service::where('is_active', true)
                ->latest()
                ->take(4)
                ->get();
        $projects = Project::where('is_active', true)
            ->latest()
            ->take(4)
            ->get();
        $experiences = Experience::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();
        $testimonials = Testimonial::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();
    return view('pages.home', compact('user','services','projects','experiences','testimonials'));
    }
    public function about($url_name) {
        $user = $this->findUser($url_name);
        $abouts = About::where('is_active', true)->get();
        $projects = Project::where('is_active', true)
            ->latest()
            ->take(4)
            ->get();
        return view('pages.about',compact('user','abouts','projects'));
    }
     
     public function service($url_name){
        $user = $this->findUser($url_name);
        $services = Service::where('is_active', true)
                ->latest()
                ->get();

        return view('pages.services', compact('user','services'));
    
    }
}

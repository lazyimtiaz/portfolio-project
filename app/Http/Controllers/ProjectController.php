<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
     private function findUser($url_name) {
        return User::where('url_name', $url_name)->firstOrFail();
    }
     public function index($url_name){
        $user = $this->findUser($url_name);
        $projects = Project::where('is_active', 1)->get();
        return view('projects.projects',compact('user','projects'));
    }
     public function project( $url_name, $id, $slug ){
         $user = $this->findUser($url_name);
         $project = Project::findOrFail($id);

            $relatedProjects = Project::where('is_active', 1)
                ->where('id', '!=', $id)
                ->take(3)
                ->get();
        return view('projects.project', compact('user','project', 'relatedProjects'));
    }
}

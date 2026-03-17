<?php

namespace App\Controllers;
use App\Models\HeroModel;
use App\Models\ProjectModel;
use App\Models\ExperienceModel;
use App\Models\SkillModel;
use App\Models\AboutModel;
use App\Models\ContactModel;

class Portfolio extends BaseController
{
    public function index()
    {
        $heroModel = new \App\Models\HeroModel();
        $experienceModel = new \App\Models\ExperienceModel();
        $skillModel = new \App\Models\SkillModel();
        $projectModel = new \App\Models\ProjectModel();
        $aboutModel = new \App\Models\AboutModel();

        $data['hero'] = $heroModel->find(1);
        $data['experience'] = $experienceModel->orderBy('id', 'ASC')->findAll();
        $data['skills'] = $skillModel->orderBy('id', 'ASC')->findAll();
        $data['projects'] = $projectModel->findAll();
        $data['about'] = $aboutModel->first();

        // Fetch social links
        $db = \Config\Database::connect();
        $socialLinks = $db->table('social_links')->get()->getResultArray();

        $socialMap = [];
        foreach ($socialLinks as $s) {
            $socialMap[$s['platform']] = $s['url'];
        }
        $data['socialMap'] = $socialMap;

        // Only one return!
        return view('home', $data);
    }

    public function about()
    {
        $experienceModel = new ExperienceModel();
        $skillModel = new SkillModel();
        $aboutModel = new AboutModel();

        // Fetch the About data too
        $data['about'] = $aboutModel->first();

        $data['experience'] = $experienceModel
            ->orderBy('id', 'ASC')
            ->findAll();
        $data['skills'] = $skillModel->orderBy('id', 'ASC')->findAll();

        return view('about', $data);
    }

    public function projects()
    {
        $projectModel = new ProjectModel();
        $projects = $projectModel->findAll();

        return view('projects', [
            'projects' => $projects
        ]);
    }



    public function contact()
    {
        $contactModel = new ContactModel();
        $data['contacts'] = $contactModel->orderBy('id', 'ASC')->findAll();

        return view('contact', $data); // <-- pass $data here
    }

    function login()
    {
        return view('login');
    }
    public function admin_home()
    {
        return view('admin_home');
    }
}


<?php

namespace App\Controllers;

use App\Models\HeroModel;
use App\Models\ProjectModel;
use App\Models\ExperienceModel;
use App\Models\AboutModel;
use App\Models\ContactModel;
use App\Models\SkillModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    public function index()
    {
        $data = [];

        // Fetch Hero data
        // Hero Section
        $heroModel = new HeroModel();
        $hero = $heroModel->find(1);

        // About Section
        $aboutModel = new AboutModel();
        $about = $aboutModel->first();

        // Projects
        $projectModel = new ProjectModel();
        $projects = $projectModel->orderBy('id', 'ASC')->findAll(); // fetch all projects

        // Skills
        $skillModel = new SkillModel();
        $skills = $skillModel->orderBy('id', 'ASC')->findAll();

        // Experience
        $experienceModel = new ExperienceModel();
        $experiences = $experienceModel->orderBy('id', 'ASC')->findAll();

        // Contacts
        $contactModel = new ContactModel();
        $contacts = $contactModel->orderBy('id', 'ASC')->findAll();

        // Pass all data to admin_home view
        return view('admin_home', [
            'hero' => $hero,
            'about' => $about,
            'projects' => $projects,
            'skills' => $skills,
            'experiences' => $experiences,
            'contacts' => $contacts
        ]);
    }

    public function saveAbout()
    {
        $model = new AboutModel();
        $content = $this->request->getPost('content');
        $image = null;

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            if (!is_dir(FCPATH . 'uploads'))
                mkdir(FCPATH . 'uploads', 0755, true);
            $file->move(FCPATH . 'uploads', $newName);
            $image = $newName;
        }

        $about = $model->first();
        if ($about) {
            $data = ['content' => $content];
            if ($image)
                $data['image'] = $image;
            $model->update($about['id'], $data);
        } else {
            $model->insert(['content' => $content, 'image' => $image]);
        }

        return $this->response->setJSON(['success' => true, 'image' => $image]);
    }

    public function saveHero()
    {
        $data = $this->request->getJSON(true);
        $heroModel = new \App\Models\HeroModel();

        $existing = $heroModel->find(1);

        if ($existing) {
            // update
            $heroModel->update(1, [
                'name' => $data['name'],
                'role' => $data['role'],
                'description' => $data['description']
            ]);
        } else {
            // insert
            $heroModel->insert([
                'id' => 1,
                'name' => $data['name'],
                'role' => $data['role'],
                'description' => $data['description']
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Hero section saved!'
        ]);
    }

    public function saveSkills()
    {
        $data = $this->request->getJSON(true);
        $skillModel = new \App\Models\SkillModel();

        foreach ($data as $skill) {
            if (isset($skill['id'])) {
                // Update existing skill
                $skillModel->update($skill['id'], [
                    'name' => $skill['name'],
                    'percent' => $skill['percent']
                ]);
            } else {
                // Insert new skill
                $skillModel->insert([
                    'name' => $skill['name'],
                    'percent' => $skill['percent']
                ]);
            }
        }

        return $this->response->setJSON(['success' => true]);
    }

    public function admin_home()
    {
        // Hero Section
        $heroModel = new HeroModel();
        $hero = $heroModel->find(1);

        // About Section
        $aboutModel = new AboutModel();
        $about = $aboutModel->first();

        // Projects
        $projectModel = new ProjectModel();
        $projects = $projectModel->orderBy('id', 'ASC')->findAll(); // fetch all projects

        // Skills
        $skillModel = new SkillModel();
        $skills = $skillModel->orderBy('id', 'ASC')->findAll();

        // Experience
        $experienceModel = new ExperienceModel();
        $experiences = $experienceModel->orderBy('id', 'ASC')->findAll();

        // Contacts
        $contactModel = new ContactModel();
        $contacts = $contactModel->orderBy('id', 'ASC')->findAll();

        // Pass all data to admin_home view
        return view('admin_home', [
            'hero' => $hero,
            'about' => $about,
            'projects' => $projects,
            'skills' => $skills,
            'experiences' => $experiences,
            'contacts' => $contacts
        ]);
    }

    // Save/update a project via AJAX
    public function saveProject()
    {
        $data = $this->request->getJSON(true);
        $projectModel = new ProjectModel();

        $saveData = [
            'title' => $data['title'],
            'description' => $data['description'],
            'link' => $data['link'],
            'features' => json_encode($data['features']), // convert features array to JSON
            'group_label' => $data['group_label'],
            'is_major' => !empty($data['is_major']) ? 1 : 0,
        ];

        if (!empty($data['id'])) {
            // Update existing project
            $projectModel->update($data['id'], $saveData);
        } else {
            // Insert new project
            $projectModel->insert($saveData);
        }

        return $this->response->setJSON(['success' => true]);
    }

    public function addProject()
    {
        $projectModel = new \App\Models\ProjectModel();

        try {
            // Detect JSON
            $data = $this->request->getJSON(true);

            if (!$data) {
                // Fall back to regular form POST
                $data = [
                    'title' => $this->request->getPost('title'),
                    'description' => $this->request->getPost('description'),
                    'features' => $this->request->getPost('features'),
                    'link' => $this->request->getPost('link'),
                    'group_label' => $this->request->getPost('group_label'),
                    'is_major' => $this->request->getPost('is_major') ? 1 : 0
                ];
            }

            // Handle image upload
            $img = $this->request->getFile('image');
            if ($img && $img->isValid() && !$img->hasMoved()) {
                $newName = $img->getRandomName();
                $img->move(FCPATH . 'uploads', $newName);
                $data['image'] = $newName;
            }

            $projectModel->insert($data);

            // Return JSON if AJAX
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Project saved!']);
            }

            // Otherwise, redirect back
            return redirect()->back()->with('success', 'Project saved!');

        } catch (\Exception $e) {
            // Log the error
            log_message('error', 'Add Project Error: ' . $e->getMessage());

            // Return JSON for AJAX
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'error' => $e->getMessage()]);
            }

            // For normal request, redirect with error
            return redirect()->back()->with('error', 'Failed to save project: ' . $e->getMessage());
        }
    }
    // Delete a project
    public function deleteProject($id)
    {
        $projectModel = new ProjectModel();
        $projectModel->delete($id);

        return $this->response->setJSON(['success' => true]);
    }
    public function getProjects()
    {
        $projects = (new ProjectModel())->findAll();
        return $this->response->setJSON($projects);
    }

    public function saveExperience()
    {


        $experienceModel = new \App\Models\ExperienceModel();

        // Decode JSON from JS
        $data = json_decode($this->request->getBody(), true);

        if (!$data) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No data received'
            ]);
        }

        // Trim values
        $data = array_map('trim', $data);

        // Map JS 'name' key to DB 'title'
        if (isset($data['name'])) {
            $data['title'] = $data['name'];
            unset($data['name']);
        }

        // Insert into DB
        if ($experienceModel->insert($data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Experience saved successfully!'
            ]);
        } else {
            log_message('error', 'Experience insert failed: ' . json_encode($experienceModel->errors()));
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save experience.',
                'errors' => $experienceModel->errors()
            ]);
        }
    }
    public function experience()
    {
        $model = new ExperienceModel();
        $data['experience'] = $model->orderBy('id', 'ASC')->findAll(); // get all experiences
        return view('experience_view', $data);
    }
    public function saveSkill()
    {
        $model = new \App\Models\SkillModel();
        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');
        $percent = $this->request->getPost('percent');

        try {
            if ($id) {
                $model->update($id, ['name' => $name, 'percent' => $percent]);
                return $this->response->setJSON(['success' => true]);
            } else {
                $model->insert(['name' => $name, 'percent' => $percent]);
                return $this->response->setJSON(['success' => true, 'id' => $model->getInsertID()]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function deleteSkill($id)
    {
        $model = new \App\Models\SkillModel();
        $model->delete($id);
        return $this->response->setJSON(['success' => true]);
    }

    public function saveSocial()
    {
        $socialPlatforms = ['instagram', 'linkedin', 'github'];
        $db = \Config\Database::connect();
        $builder = $db->table('social_links');

        foreach ($socialPlatforms as $platform) {
            $url = $this->request->getPost('social_' . $platform);

            // Check if record exists
            $existing = $builder->where('platform', $platform)->get()->getRowArray();
            if ($existing) {
                // Update
                $builder->where('platform', $platform)->update(['url' => $url]);
            } else {
                // Insert
                $builder->insert(['platform' => $platform, 'url' => $url]);
            }
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Social links saved!']);
    }

    public function contacts()
    {
        $contactModel = new ContactModel();
        $data['contacts'] = $contactModel->orderBy('id', 'ASC')->findAll();

        return view('admin/section_contact', $data);
    }

    public function saveContacts()
    {
        $contactModel = new ContactModel();
        $request = $this->request->getJSON(true); // expects JSON {contacts: [...]}

        if (!isset($request['contacts'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'No contacts provided'])->setStatusCode(400);
        }

        // Optional: clear all contacts and re-insert (simplest for dynamic list)
        $contactModel->truncate();

        foreach ($request['contacts'] as $c) {
            $contactModel->insert([
                'platform' => $c['platform'],
                'url' => $c['url'],
                'icon' => $this->getIcon($c['platform'])
            ]);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Contacts saved successfully']);
    }

    private function getIcon($platform)
    {
        $map = [
            'email' => 'bi-envelope',
            'phone' => 'bi-telephone',
            'instagram' => 'bi-instagram',
            'facebook' => 'bi-facebook',
            'linkedin' => 'bi-linkedin',
            'twitter' => 'bi-twitter'
        ];
        return $map[strtolower($platform)] ?? 'bi-link-45deg';
    }

    public function login()
{
    $session = session();
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $userModel = new UserModel();
    $user = $userModel->where('username', $username)->first();

    if ($user && $password === $user['password']) {
        $session->set([
            'isLoggedIn' => true,
            'user_id' => $user['id'],
            'username' => $user['username']
        ]);
        return redirect()->to('/admin_home');
    } else {
        $session->setFlashdata('error', 'Invalid username or password.');
        return redirect()->back();
    }
}


}




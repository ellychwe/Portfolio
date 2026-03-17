<?php

namespace App\Models;
use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title', 'description', 'image', 'link', 'features', 'group_label', 'is_major'
    ];
    protected $useTimestamps = true;
}
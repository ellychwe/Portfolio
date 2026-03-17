<?php
namespace App\Models;

use CodeIgniter\Model;

class ExperienceModel extends Model
{
    protected $table = 'experience';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'role', 'start_date', 'end_date', 'details'];
    protected $useTimestamps = true; // optional, if you have created_at/updated_at columns
}
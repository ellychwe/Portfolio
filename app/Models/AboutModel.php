<?php
namespace App\Models;
use CodeIgniter\Model;


class AboutModel extends Model {
    protected $table = 'about';
    protected $primaryKey = 'id';
    protected $allowedFields = ['content', 'image'];
    protected $useTimestamps = false;
}

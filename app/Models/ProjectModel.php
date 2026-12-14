<?php

namespace App\Models;

use App\Contracts\PortfolioItemInterface;
use App\Entities\Project;
use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table            = 'projects';
    protected $primaryKey       = 'id';
    protected $returnType       = Project::class;
    protected $useAutoIncrement = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'slug',
        'description',
        'technologies',
        'contributor',
    ];

    protected $validationRules = [
        'title'        => 'required|max_length[150]',
        'slug'         => 'required|alpha_dash|max_length[160]|is_unique[projects.slug,id,{id}]',
        'description'  => 'required',
        'technologies' => 'required',
        'contributor'  => 'required|max_length[150]',
    ];

    /**
     * @return list<PortfolioItemInterface>
     */
    public function findPortfolioItems(): array
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }
}

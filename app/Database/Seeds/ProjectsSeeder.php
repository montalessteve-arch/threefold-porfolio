<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProjectsSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('projects')->insertBatch([
            [
                'title'        => 'Community Hub',
                'slug'         => 'community-hub',
                'description'  => 'Sample project: a welcoming space for local groups to share updates and coordinate events.',
                'technologies' => '["PHP","CodeIgniter","MySQL"]',
                'contributor'  => 'Steve Johnsen M. Montales',
            ],
            [
                'title'        => 'Care, Made Clear',
                'slug'         => 'care-made-clear',
                'description'  => 'Sample project: a calm, easy-to-navigate service experience for finding and managing care.',
                'technologies' => '["User research","Figma","Prototyping"]',
                'contributor'  => 'Chartel Mae O. Santero',
            ],
            [
                'title'        => 'Fieldnote Dashboard',
                'slug'         => 'fieldnote-dashboard',
                'description'  => 'Sample project: a practical dashboard that helps small teams organize field notes and spot useful trends.',
                'technologies' => '["HTML & CSS","JavaScript","Accessibility"]',
                'contributor'  => 'Rosa Mae Q. Ignacio',
            ],
        ]);
    }
}

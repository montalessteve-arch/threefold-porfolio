<?php

use App\Entities\Project;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ProjectEntityTest extends CIUnitTestCase
{
    public function testEncapsulatesProjectFieldsAndCastsTechnologies(): void
    {
        $project = new Project([
            'title'        => 'Portfolio',
            'slug'         => 'portfolio',
            'description'  => 'A sample project.',
            'technologies' => '["PHP","CodeIgniter"]',
            'contributor'  => 'Team member',
        ]);

        $this->assertSame('Portfolio', $project->getTitle());
        $this->assertSame('portfolio', $project->getSlug());
        $this->assertSame('A sample project.', $project->getDescription());
        $this->assertSame(['PHP', 'CodeIgniter'], $project->getTechnologies());
        $this->assertSame('Team member', $project->getContributor());

        $project->setTitle('Updated Portfolio')
            ->setTechnologies(['PHP', 'MySQL']);

        $this->assertSame('Updated Portfolio', $project->getTitle());
        $this->assertSame(['PHP', 'MySQL'], $project->getTechnologies());
    }
}

<?php

namespace App\Models;

class MemberDirectory
{
    /**
     * @return list<array{
     *     slug: string,
     *     name: string,
     *     initials: string,
     *     photo: ?string,
     *     number: string,
     *     role: string,
     *     bio: string,
     *     skills: list<string>,
     *     email: string,
     *     phone: string,
     *     facebook: string,
     *     project: string,
     *     description: string
     * }>
     */
    public function all(): array
    {
        return [
            [
                'slug'        => 'steve-montales',
                'name'        => 'Steve Johnsen M. Montales',
                'initials'    => 'SM',
                'photo'       => 'images/profiles/Steve-Johnsen.jpg',
                'number'      => '01',
                'role'        => 'Full-stack developer',
                'bio'         => 'Sample bio: I build reliable web experiences that make complex tasks feel simple, from the first sketch to the final deployment.',
                'skills'      => ['PHP', 'CodeIgniter', 'MySQL', 'API design'],
                'email'       => 'montalessteve@gmail.com',
                'phone'       => '09703558457',
                'facebook'    => 'Sj Mabansag',
                'project'     => 'Community Hub',
                'description' => 'Sample project: a welcoming space for local groups to share updates and coordinate events.',
            ],
            [
                'slug'        => 'chartel-santero',
                'name'        => 'Chartel Mae O. Santero',
                'initials'    => 'CS',
                'photo'       => 'images/profiles/Chartel-Mae.jpg',
                'number'      => '02',
                'role'        => 'UI/UX designer',
                'bio'         => 'Sample bio: I turn research and ideas into clear, considered interfaces that help people feel confident using digital products.',
                'skills'      => ['User research', 'Figma', 'Prototyping', 'Design systems'],
                'email'       => 'ollasantero@gmail.com',
                'phone'       => '09124747989',
                'facebook'    => 'Chartel Santero',
                'project'     => 'Care, Made Clear',
                'description' => 'Sample project: a calm, easy-to-navigate service experience for finding and managing care.',
            ],
            [
                'slug'        => 'rosa-ignacio',
                'name'        => 'Rosa Mae Q. Ignacio',
                'initials'    => 'RI',
                'photo'       => 'images/profiles/Rosa-Mae.jpg',
                'number'      => '03',
                'role'        => 'Frontend developer',
                'bio'         => 'Sample bio: I bring designs to life with accessible, responsive interfaces and a focus on the details that make products feel polished.',
                'skills'      => ['HTML & CSS', 'JavaScript', 'Accessibility', 'Testing'],
                'email'       => 'osanga@gmail.com',
                'phone'       => '09947241503',
                'facebook'    => 'Rosa Mae Ignacio',
                'project'     => 'Fieldnote Dashboard',
                'description' => 'Sample project: a practical dashboard that helps small teams organize field notes and spot useful trends.',
            ],
        ];
    }
}

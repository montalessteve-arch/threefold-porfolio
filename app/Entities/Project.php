<?php

namespace App\Entities;

use App\Contracts\PortfolioItemInterface;
use CodeIgniter\Entity\Entity;
use UnexpectedValueException;

final class Project extends Entity implements PortfolioItemInterface
{
    protected $casts = [
        'id' => 'integer',
    ];

    public function getTitle(): string
    {
        return (string) $this->attributes['title'];
    }

    public function setTitle(string $title): self
    {
        $this->attributes['title'] = $title;

        return $this;
    }

    public function getSlug(): string
    {
        return (string) $this->attributes['slug'];
    }

    public function setSlug(string $slug): self
    {
        $this->attributes['slug'] = $slug;

        return $this;
    }

    public function getDescription(): string
    {
        return (string) $this->attributes['description'];
    }

    public function setDescription(string $description): self
    {
        $this->attributes['description'] = $description;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getTechnologies(): array
    {
        $stored       = $this->attributes['technologies'];

        if (! is_string($stored)) {
            throw new UnexpectedValueException('Stored project technologies must be JSON.');
        }

        $technologies = json_decode($stored, true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($technologies) || ! array_is_list($technologies)) {
            throw new UnexpectedValueException('Project technologies must be a JSON array.');
        }

        foreach ($technologies as $technology) {
            if (! is_string($technology)) {
                throw new UnexpectedValueException('Each project technology must be a string.');
            }
        }

        return array_values($technologies);
    }

    /**
     * @param list<string>|string $technologies
     */
    public function setTechnologies(array|string $technologies): self
    {
        if (is_string($technologies)) {
            $technologies = json_decode($technologies, true, 512, JSON_THROW_ON_ERROR);
        }

        if (! is_array($technologies) || ! array_is_list($technologies)) {
            throw new UnexpectedValueException('Project technologies must be an array.');
        }

        foreach ($technologies as $technology) {
            if (! is_string($technology)) {
                throw new UnexpectedValueException('Each project technology must be a string.');
            }
        }

        $this->attributes['technologies'] = json_encode(
            array_values($technologies),
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        );

        return $this;
    }

    public function getContributor(): string
    {
        return (string) $this->attributes['contributor'];
    }

    public function setContributor(string $contributor): self
    {
        $this->attributes['contributor'] = $contributor;

        return $this;
    }
}

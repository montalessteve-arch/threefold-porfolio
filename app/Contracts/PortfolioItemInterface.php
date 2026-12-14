<?php

namespace App\Contracts;

interface PortfolioItemInterface
{
    public function getTitle(): string;

    public function getSlug(): string;

    public function getDescription(): string;

    /**
     * @return list<string>
     */
    public function getTechnologies(): array;

    public function getContributor(): string;
}

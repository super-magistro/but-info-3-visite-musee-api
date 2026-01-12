<?php

namespace App\Entity\Trait;

use App\Entity\Publication;
use Doctrine\ORM\Mapping as ORM;

trait PublicationAwareTrait
{
    #[ORM\ManyToOne(targetEntity: Publication::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Publication $publication = null;

    public function getPublication(): ?Publication
    {
        return $this->publication;
    }

    public function setPublication(?Publication $publication): static
    {
        $this->publication = $publication;
        return $this;
    }
}
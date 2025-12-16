<?php

namespace App\Entity\Trait;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

trait LegacyIdTrait
{
    /**
     * @var string|null $legacyId
     * The string ID from existing data from the JSON file (ex. : "id": "392")
     */
    #[ORM\Column(length: 50, unique: true, nullable: true)]
    #[Groups(['read', 'write'])]
    private ?string $legacyId = null;

    public function getLegacyId(): ?string
    {
        return $this->legacyId;
    }

    public function setLegacyId(string $legacyId): self
    {
        $this->legacyId = $legacyId;
        return $this;
    }
}
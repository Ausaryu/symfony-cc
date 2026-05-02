<?php

namespace App\Entity;

use App\Enum\TouhouVersionEnum;
use App\Repository\CharacterRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CharacterRepository::class)]
class Character
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /**
     * @var Collection<int, Version>
     */
    #[ORM\OneToMany(targetEntity: Version::class, mappedBy: 'character', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $versions;

    #[ORM\Column(enumType: TouhouVersionEnum::class)]
    private ?TouhouVersionEnum $gameVersion = null;

    public function __construct()
    {
        $this->versions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, Version>
     */
    public function getVersions(): Collection
    {
        return $this->versions;
    }

    public function addVersion(Version $version): static
    {
        if (!$this->versions->contains($version)) {
            $this->versions->add($version);
            $version->setCharacter($this);
        }

        return $this;
    }

    public function removeVersion(Version $version): static
    {
        if ($this->versions->removeElement($version)) {
            // set the owning side to null (unless already changed)
            if ($version->getCharacter() === $this) {
                $version->setCharacter(null);
            }
        }

        return $this;
    }

    public function getGameVersion(): ?TouhouVersionEnum
    {
        return $this->gameVersion;
    }

    public function setGameVersion(TouhouVersionEnum $gameVersion): static
    {
        $this->gameVersion = $gameVersion;

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
#[ORM\Table(name: 'category')]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $nomCategory = null;

    #[ORM\OneToMany(mappedBy: 'category', targetEntity: Meubles::class)]
    private Collection $meubles;

    public function __construct()
    {
        $this->meubles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomCategory(): ?string
    {
        return $this->nomCategory;
    }

    public function setNomCategory(string $nomCategory): self
    {
        $this->nomCategory = $nomCategory;
        return $this;
    }

    public function getMeubles(): Collection
    {
        return $this->meubles;
    }

    public function addMeuble(Meubles $meuble): self
    {
        if (!$this->meubles->contains($meuble)) {
            $this->meubles[] = $meuble;
            $meuble->setCategory($this);
        }
        return $this;
    }

    public function removeMeuble(Meubles $meuble): self
    {
        if ($this->meubles->removeElement($meuble)) {
            if ($meuble->getCategory() === $this) {
                $meuble->setCategory(null);
            }
        }
        return $this;
    }
}
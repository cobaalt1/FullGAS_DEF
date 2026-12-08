<?php

namespace App\Entity;

use App\Repository\CarImageRepository;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarImageRepository::class)]
class CarImage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'L\'URL de l\'image est obligatoire.')]
    #[Assert\Url(message: 'L\'URL de l\'image doit être une URL valide.')]
    private ?string $url = null;

    #[ORM\ManyToOne(inversedBy: 'carImages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cars $car = null;

    public function getId(): ?int
    {
        return $this->id; 
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function getCar(): ?Cars
    {
        return $this->car;
    }

    public function setCar(?Cars $car): static
    {
        $this->car = $car;

        return $this;
    }
}

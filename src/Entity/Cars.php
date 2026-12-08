<?php

namespace App\Entity;

use App\Enum\Carburant;
use App\Repository\CarsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarsRepository::class)]
class Cars
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La marque est obligatoire.')]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le modèle est obligatoire.')]
    private ?string $modele = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La couverture est obligatoire.')]
    #[Assert\Url(message: 'La couverture doit être une URL valide.')]
    private ?string $cover = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Les kilomètres sont obligatoires.')]
    #[Assert\PositiveOrZero(message: 'Les kilomètres doivent être un nombre positif ou nul.')]
    private ?int $km = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Le prix est obligatoire.')]
    #[Assert\Positive(message: 'Le prix doit être un nombre positif.')]
    private ?string $prix = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Le nombre de propriétaires est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le nombre de propriétaires doit être un nombre positif ou nul.')]
    private ?int $nbproprio = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Le cylindre est obligatoire.')]
    #[Assert\Positive(message: 'Le cylindre doit être un nombre positif.')]
    private ?int $cylindre = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'La puissance est obligatoire.')]
    #[Assert\Positive(message: 'La puissance doit être un nombre positif.')]
    private ?int $puissance = null;

    #[ORM\Column(enumType: Carburant::class)]
    #[Assert\NotNull(message: 'Le carburant est obligatoire.')]
    private ?Carburant $carburant = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'L\'année est obligatoire.')]
    #[Assert\Positive(message: 'L\'année doit être un nombre positif.')]
    #[Assert\Range(
        min: 1886,
        max: 2100,
        notInRangeMessage: 'L\'année doit être comprise entre {{ min }} et {{ max }}.',
    )]
    private ?int $annee = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La transmission est obligatoire.')]
    private ?string $transmission = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'L\'équipement est obligatoire.')]
    private ?string $equipement = null;

    /**
     * @var Collection<int, CarImage>
     */
    #[ORM\OneToMany(
        targetEntity: CarImage::class,
        mappedBy: 'car',
        cascade: ['persist'],
        orphanRemoval: true
    )]
    private Collection $carImages;

    public function __construct()
    {
        $this->carImages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getCover(): ?string
    {
        return $this->cover;
    }

    public function setCover(string $cover): static
    {
        $this->cover = $cover;

        return $this;
    }

    public function getKm(): ?int
    {
        return $this->km;
    }

    public function setKm(int $km): static
    {
        $this->km = $km;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getNbproprio(): ?int
    {
        return $this->nbproprio;
    }

    public function setNbproprio(int $nbproprio): static
    {
        $this->nbproprio = $nbproprio;

        return $this;
    }

    public function getCylindre(): ?int
    {
        return $this->cylindre;
    }

    public function setCylindre(int $cylindre): static
    {
        $this->cylindre = $cylindre;

        return $this;
    }

    public function getPuissance(): ?int
    {
        return $this->puissance;
    }

    public function setPuissance(int $puissance): static
    {
        $this->puissance = $puissance;

        return $this;
    }

    public function getCarburant(): ?Carburant
    {
        return $this->carburant;
    }

    public function setCarburant(Carburant $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    public function getAnnee(): ?int
    {
        return $this->annee;
    }

    public function setAnnee(int $annee): static
    {
        $this->annee = $annee;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(string $transmission): static
    {
        $this->transmission = $transmission;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getEquipement(): ?string
    {
        return $this->equipement;
    }

    public function setEquipement(string $equipement): static
    {
        $this->equipement = $equipement;

        return $this;
    }

    /**
     * @return Collection<int, CarImage>
     */
    public function getCarImages(): Collection
    {
        return $this->carImages;
    }

    public function addCarImage(CarImage $carImage): static
    {
        if (!$this->carImages->contains($carImage)) {
            $this->carImages->add($carImage);
            $carImage->setCar($this);
        }

        return $this;
    }

    public function removeCarImage(CarImage $carImage): static
    {
        if ($this->carImages->removeElement($carImage)) {
            // set the owning side to null (unless already changed)
            if ($carImage->getCar() === $this) {
                $carImage->setCar(null);
            }
        }

        return $this;
    }
}

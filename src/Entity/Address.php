<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Address
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'addresses')]
    private ?User $user = null;

    #[ORM\Column(length: 100)]
    private ?string $label = null; // Maison, Bureau...

    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255)]
    private ?string $street = null;

    #[ORM\Column(length: 20)]
    private ?string $zipCode = null;

    #[ORM\Column(length: 100)]
    private ?string $city = null;

    #[ORM\Column(length: 100)]
    private ?string $country = 'France';

    #[ORM\Column]
    private bool $isDefault = false;

    public function toArray(): array
    {
        return [
            'firstName' => $this->firstName,
            'lastName'  => $this->lastName,
            'street'    => $this->street,
            'zipCode'   => $this->zipCode,
            'city'      => $this->city,
            'country'   => $this->country,
        ];
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }
    public function getLabel(): ?string { return $this->label; }
    public function setLabel(string $label): static { $this->label = $label; return $this; }
    public function getFirstName(): ?string { return $this->firstName; }
    public function setFirstName(string $v): static { $this->firstName = $v; return $this; }
    public function getLastName(): ?string { return $this->lastName; }
    public function setLastName(string $v): static { $this->lastName = $v; return $this; }
    public function getStreet(): ?string { return $this->street; }
    public function setStreet(string $v): static { $this->street = $v; return $this; }
    public function getZipCode(): ?string { return $this->zipCode; }
    public function setZipCode(string $v): static { $this->zipCode = $v; return $this; }
    public function getCity(): ?string { return $this->city; }
    public function setCity(string $v): static { $this->city = $v; return $this; }
    public function getCountry(): ?string { return $this->country; }
    public function setCountry(string $v): static { $this->country = $v; return $this; }
    public function isDefault(): bool { return $this->isDefault; }
    public function setIsDefault(bool $v): static { $this->isDefault = $v; return $this; }
}

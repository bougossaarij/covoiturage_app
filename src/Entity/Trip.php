<?php
namespace App\Entity;
use App\Repository\TripRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TripRepository::class)]
class Trip
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $ville_depart = null;

    #[ORM\Column(length: 255)]
    private ?string $ville_arrivee = null;

    #[ORM\Column]
    private ?\DateTime $date_heure_depart = null;

    #[ORM\Column]
    private ?float $prix_par_place = null;

    #[ORM\Column]
    private ?int $places_totales = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $infos_vehicule = null;

    #[ORM\ManyToOne(inversedBy: 'trips')]
    private ?User $driver = null;

    /**
     * @var Collection<int, Booking>
     */
    #[ORM\OneToMany(mappedBy: 'trip', targetEntity: Booking::class)]
    private Collection $bookings;

    public function __construct()
    {
        $this->bookings = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getVilleDepart(): ?string
    {
        return $this->ville_depart;
    }

    public function setVilleDepart(string $ville_depart): static
    {
        $this->ville_depart = $ville_depart;

        return $this;
    }

    public function getVilleArrivee(): ?string
    {
        return $this->ville_arrivee;
    }

    public function setVilleArrivee(string $ville_arrivee): static
    {
        $this->ville_arrivee = $ville_arrivee;

        return $this;
    }

    public function getDateHeureDepart(): ?\DateTime
    {
        return $this->date_heure_depart;
    }

    public function setDateHeureDepart(\DateTime $date_heure_depart): static
    {
        $this->date_heure_depart = $date_heure_depart;

        return $this;
    }

    public function getPrixParPlace(): ?float
    {
        return $this->prix_par_place;
    }

    public function setPrixParPlace(float $prix_par_place): static
    {
        $this->prix_par_place = $prix_par_place;

        return $this;
    }

    public function getPlacesTotales(): ?int
    {
        return $this->places_totales;
    }

    public function setPlacesTotales(int $places_totales): static
    {
        $this->places_totales = $places_totales;

        return $this;
    }

    public function getInfosVehicule(): ?string
    {
        return $this->infos_vehicule;
    }

    public function setInfosVehicule(string $infos_vehicule): static
    {
        $this->infos_vehicule = $infos_vehicule;

        return $this;
    }

    public function getDriver(): ?User
    {
        return $this->driver;
    }

    public function setDriver(?User $driver): static
    {
        $this->driver = $driver;

        return $this;
    }

    /**
     * @return Collection<int, Booking>
     */
    public function getBookings(): Collection
    {
        return $this->bookings;
    }

    public function addBooking(Booking $booking): static
    {
        if (!$this->bookings->contains($booking)) {
            $this->bookings->add($booking);
            $booking->setTrip($this);
        }

        return $this;
    }

    public function removeBooking(Booking $booking): static
    {
        if ($this->bookings->removeElement($booking)) {
            // set the owning side to null (unless already changed)
            if ($booking->getTrip() === $this) {
                $booking->setTrip(null);
            }
        }

        return $this;
    }
}

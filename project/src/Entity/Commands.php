<?php

namespace App\Entity;

use App\Repository\CommandsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommandsRepository::class)]
class Commands
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $status = null;

    #[ORM\Column(length: 255)]
    private ?string $purchase_order = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $delivery_wish_date = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $time_slot = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $amount = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $fare_amount = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $commission = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $delivery_mans_part = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $creation_�date = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $effective_deivery_date = null;

    #[ORM\ManyToOne(inversedBy: 'commands')]
    private ?Users $user_id;

    /**
     * @var Collection<int, Drives>
     */
    #[ORM\ManyToMany(targetEntity: Drives::class, inversedBy: 'commands')]
    private Collection $drives;

    /**
     * @var Collection<int, Invoices>
     */
    #[ORM\OneToMany(targetEntity: Invoices::class, mappedBy: 'command')]
    private Collection $invoices;

    public function __construct()
    {
        $this->drives = new ArrayCollection();
        $this->invoices = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getPurchaseOrder(): ?string
    {
        return $this->purchase_order;
    }

    public function setPurchaseOrder(string $purchase_order): static
    {
        $this->purchase_order = $purchase_order;

        return $this;
    }

    public function getDeliveryWishDate(): ?\DateTime
    {
        return $this->delivery_wish_date;
    }

    public function setDeliveryWishDate(\DateTime $delivery_wish_date): static
    {
        $this->delivery_wish_date = $delivery_wish_date;

        return $this;
    }

    public function getTimeSlot(): ?\DateTime
    {
        return $this->time_slot;
    }

    public function setTimeSlot(\DateTime $time_slot): static
    {
        $this->time_slot = $time_slot;

        return $this;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(string $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    public function getFareAmount(): ?string
    {
        return $this->fare_amount;
    }

    public function setFareAmount(string $fare_amount): static
    {
        $this->fare_amount = $fare_amount;

        return $this;
    }

    public function getCommission(): ?string
    {
        return $this->commission;
    }

    public function setCommission(string $commission): static
    {
        $this->commission = $commission;

        return $this;
    }

    public function getDeliveryMansPart(): ?string
    {
        return $this->delivery_mans_part;
    }

    public function setDeliveryMansPart(string $delivery_mans_part): static
    {
        $this->delivery_mans_part = $delivery_mans_part;

        return $this;
    }

    public function getCreation�date(): ?\DateTimeImmutable
    {
        return $this->creation_�date;
    }

    public function setCreation�date(\DateTimeImmutable $creation_�date): static
    {
        $this->creation_�date = $creation_�date;

        return $this;
    }

    public function getEffectiveDeiveryDate(): ?\DateTimeImmutable
    {
        return $this->effective_deivery_date;
    }

    public function setEffectiveDeiveryDate(\DateTimeImmutable $effective_deivery_date): static
    {
        $this->effective_deivery_date = $effective_deivery_date;

        return $this;
    }

    public function getUserId(): ?Users
    {
        return $this->user_id;
    }

    public function setUserId(?Users $user_id): static
    {
        $this->user_id = $user_id;

        return $this;
    }

    /**
     * @return Collection<int, Drives>
     */
    public function getDrives(): Collection
    {
        return $this->drives;
    }

    public function addDrive(Drives $drive): static
    {
        if (!$this->drives->contains($drive)) {
            $this->drives->add($drive);
        }

        return $this;
    }

    public function removeDrive(Drives $drive): static
    {
        $this->drives->removeElement($drive);

        return $this;
    }

    /**
     * @return Collection<int, Invoices>
     */
    public function getInvoices(): Collection
    {
        return $this->invoices;
    }

    public function addInvoice(Invoices $invoice): static
    {
        if (!$this->invoices->contains($invoice)) {
            $this->invoices->add($invoice);
            $invoice->setCommand($this);
        }

        return $this;
    }

    public function removeInvoice(Invoices $invoice): static
    {
        if ($this->invoices->removeElement($invoice)) {
            // set the owning side to null (unless already changed)
            if ($invoice->getCommand() === $this) {
                $invoice->setCommand(null);
            }
        }

        return $this;
    }
}

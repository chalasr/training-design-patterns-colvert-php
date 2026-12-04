<?php

// Démonstration formateur : une Chain of Responsibility pour valider les observations.
// php demos/chain.php

enum Rarity: int
{
    case Common = 1;
    case Rare = 2;
    case VeryRare = 3;
}

final readonly class Sighting
{
    public function __construct(
        public string $species,
        public Rarity $rarity,
    ) {
    }
}

abstract class Reviewer
{
    private ?Reviewer $next = null;

    public function then(Reviewer $next): Reviewer
    {
        $this->next = $next;

        return $next;
    }

    public function review(Sighting $sighting): string
    {
        if ($this->canValidate($sighting)) {
            return "validée par {$this->name()}";
        }
        if (null === $this->next) {
            return 'personne ne peut la valider';
        }

        return $this->next->review($sighting);
    }

    abstract protected function canValidate(Sighting $sighting): bool;

    abstract protected function name(): string;
}

final class Volunteer extends Reviewer
{
    protected function canValidate(Sighting $sighting): bool
    {
        return Rarity::Common === $sighting->rarity;
    }

    protected function name(): string
    {
        return 'le bénévole de garde';
    }
}

final class Ornithologist extends Reviewer
{
    protected function canValidate(Sighting $sighting): bool
    {
        return Rarity::Rare === $sighting->rarity;
    }

    protected function name(): string
    {
        return "l'ornithologue de la réserve";
    }
}

final class NationalCommittee extends Reviewer
{
    protected function canValidate(Sighting $sighting): bool
    {
        return true;
    }

    protected function name(): string
    {
        return "le comité national d'homologation";
    }
}

$chain = new Volunteer();
$chain->then(new Ornithologist())->then(new NationalCommittee());

foreach ([
    new Sighting('Colvert', Rarity::Common),
    new Sighting('Sarcelle marbrée', Rarity::Rare),
    new Sighting('Érismature à tête blanche', Rarity::VeryRare),
] as $sighting) {
    echo "$sighting->species : {$chain->review($sighting)}\n";
}

echo "\nSans comité national :\n";
$short = new Volunteer();
$short->then(new Ornithologist());
echo "Érismature à tête blanche : {$short->review(new Sighting('Érismature à tête blanche', Rarity::VeryRare))}\n";

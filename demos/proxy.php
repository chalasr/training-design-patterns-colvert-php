<?php

// Démonstration formateur : un Proxy de protection devant le poste de baguage.
// php demos/proxy.php

interface RingingStation
{
    public function ring(string $bird): string;

    public function release(string $bird): string;
}

final class FieldStation implements RingingStation
{
    /** @var array<string, string> */
    public private(set) array $rings = [];

    public function ring(string $bird): string
    {
        $ring = sprintf('FR-%04d', count($this->rings) + 1);
        $this->rings[$bird] = $ring;

        return "bague $ring posée sur $bird";
    }

    public function release(string $bird): string
    {
        return "$bird relâché avec la bague {$this->rings[$bird]}";
    }
}

final readonly class Agent
{
    public function __construct(
        public string $name,
        public bool $licensed,
    ) {
    }
}

final class AccessDenied extends RuntimeException
{
}

final class ProtectedStation implements RingingStation
{
    public function __construct(
        private RingingStation $station,
        private Agent $agent,
    ) {
    }

    public function ring(string $bird): string
    {
        $this->checkLicence();

        return $this->station->ring($bird);
    }

    public function release(string $bird): string
    {
        $this->checkLicence();

        return $this->station->release($bird);
    }

    private function checkLicence(): void
    {
        if (!$this->agent->licensed) {
            throw new AccessDenied("{$this->agent->name} n'est pas habilité au baguage");
        }
    }
}

function ringingSession(RingingStation $station, string $bird): void
{
    echo "  {$station->ring($bird)}\n";
    echo "  {$station->release($bird)}\n";
}

$station = new FieldStation();
foreach ([[new Agent('Léa', licensed: true), 'Gaston'], [new Agent('Tom', licensed: false), 'Margot']] as [$agent, $bird]) {
    echo "{$agent->name} bague $bird :\n";
    try {
        ringingSession(new ProtectedStation($station, $agent), $bird);
    } catch (AccessDenied $error) {
        echo "  refusé : {$error->getMessage()}\n";
    }
}
echo 'Bagues posées : '.count($station->rings)."\n";

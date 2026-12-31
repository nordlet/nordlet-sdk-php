<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponse extends JsonSerializableType
{
    /**
     * @var string $issuedOn
     */
    #[JsonProperty('issuedOn')]
    public string $issuedOn;

    /**
     * @var int $taxYear
     */
    #[JsonProperty('taxYear')]
    public int $taxYear;

    /**
     * @var DateTime $terminationDate
     */
    #[JsonProperty('terminationDate'), Date(Date::TYPE_DATE)]
    public DateTime $terminationDate;

    /**
     * @var value-of<HuTerminationCertificatesDeclarationsResponseTerminationType> $terminationType
     */
    #[JsonProperty('terminationType')]
    public string $terminationType;

    /**
     * @var string $terminationGroundLabel
     */
    #[JsonProperty('terminationGroundLabel')]
    public string $terminationGroundLabel;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolas $foglalkoztatasiIgazolas
     */
    #[JsonProperty('foglalkoztatasiIgazolas')]
    public HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolas $foglalkoztatasiIgazolas;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseNavAdatlap $navAdatlap
     */
    #[JsonProperty('navAdatlap')]
    public HuTerminationCertificatesDeclarationsResponseNavAdatlap $navAdatlap;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolas $szabadsagElszamolas
     */
    #[JsonProperty('szabadsagElszamolas')]
    public HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolas $szabadsagElszamolas;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseJarulekIgazolas $jarulekIgazolas
     */
    #[JsonProperty('jarulekIgazolas')]
    public HuTerminationCertificatesDeclarationsResponseJarulekIgazolas $jarulekIgazolas;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolas $letiltasiIgazolas
     */
    #[JsonProperty('letiltasiIgazolas')]
    public HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolas $letiltasiIgazolas;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlap $tartasiKotelezettsegAdatlap
     */
    #[JsonProperty('tartasiKotelezettsegAdatlap')]
    public HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlap $tartasiKotelezettsegAdatlap;

    /**
     * @var ?string $html
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var array<string> $warnings
     */
    #[JsonProperty('warnings'), ArrayType(['string'])]
    public array $warnings;

    /**
     * @var string $source
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @param array{
     *   issuedOn: string,
     *   taxYear: int,
     *   terminationDate: DateTime,
     *   terminationType: value-of<HuTerminationCertificatesDeclarationsResponseTerminationType>,
     *   terminationGroundLabel: string,
     *   foglalkoztatasiIgazolas: HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolas,
     *   navAdatlap: HuTerminationCertificatesDeclarationsResponseNavAdatlap,
     *   szabadsagElszamolas: HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolas,
     *   jarulekIgazolas: HuTerminationCertificatesDeclarationsResponseJarulekIgazolas,
     *   letiltasiIgazolas: HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolas,
     *   tartasiKotelezettsegAdatlap: HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlap,
     *   warnings: array<string>,
     *   source: string,
     *   html?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->issuedOn = $values['issuedOn'];
        $this->taxYear = $values['taxYear'];
        $this->terminationDate = $values['terminationDate'];
        $this->terminationType = $values['terminationType'];
        $this->terminationGroundLabel = $values['terminationGroundLabel'];
        $this->foglalkoztatasiIgazolas = $values['foglalkoztatasiIgazolas'];
        $this->navAdatlap = $values['navAdatlap'];
        $this->szabadsagElszamolas = $values['szabadsagElszamolas'];
        $this->jarulekIgazolas = $values['jarulekIgazolas'];
        $this->letiltasiIgazolas = $values['letiltasiIgazolas'];
        $this->tartasiKotelezettsegAdatlap = $values['tartasiKotelezettsegAdatlap'];
        $this->html = $values['html'] ?? null;
        $this->warnings = $values['warnings'];
        $this->source = $values['source'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

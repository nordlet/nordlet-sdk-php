<?php

namespace Nordlet\Account\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Account\Types\LoginLinkRequestAccountRequestLocale;
use Nordlet\Account\Types\LoginLinkRequestAccountRequestApp;

class LoginLinkRequestAccountRequest extends JsonSerializableType
{
    /**
     * @var string $email
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?value-of<LoginLinkRequestAccountRequestLocale> $locale
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?bool $acceptTerms
     */
    #[JsonProperty('acceptTerms')]
    public ?bool $acceptTerms;

    /**
     * @var ?bool $acceptDpa
     */
    #[JsonProperty('acceptDpa')]
    public ?bool $acceptDpa;

    /**
     * @var ?string $referralCode
     */
    #[JsonProperty('referralCode')]
    public ?string $referralCode;

    /**
     * @var ?string $promoCode
     */
    #[JsonProperty('promoCode')]
    public ?string $promoCode;

    /**
     * @var ?string $utmSource
     */
    #[JsonProperty('utmSource')]
    public ?string $utmSource;

    /**
     * @var ?string $utmMedium
     */
    #[JsonProperty('utmMedium')]
    public ?string $utmMedium;

    /**
     * @var ?string $utmCampaign
     */
    #[JsonProperty('utmCampaign')]
    public ?string $utmCampaign;

    /**
     * @var ?value-of<LoginLinkRequestAccountRequestApp> $app
     */
    #[JsonProperty('app')]
    public ?string $app;

    /**
     * @param array{
     *   email: string,
     *   locale?: ?value-of<LoginLinkRequestAccountRequestLocale>,
     *   acceptTerms?: ?bool,
     *   acceptDpa?: ?bool,
     *   referralCode?: ?string,
     *   promoCode?: ?string,
     *   utmSource?: ?string,
     *   utmMedium?: ?string,
     *   utmCampaign?: ?string,
     *   app?: ?value-of<LoginLinkRequestAccountRequestApp>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
        $this->locale = $values['locale'] ?? null;
        $this->acceptTerms = $values['acceptTerms'] ?? null;
        $this->acceptDpa = $values['acceptDpa'] ?? null;
        $this->referralCode = $values['referralCode'] ?? null;
        $this->promoCode = $values['promoCode'] ?? null;
        $this->utmSource = $values['utmSource'] ?? null;
        $this->utmMedium = $values['utmMedium'] ?? null;
        $this->utmCampaign = $values['utmCampaign'] ?? null;
        $this->app = $values['app'] ?? null;
    }
}

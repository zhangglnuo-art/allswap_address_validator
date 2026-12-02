<?php

declare(strict_types=1);

namespace OCA\AllswapAddressValidator\Controller;

use OCA\AllswapAddressValidator\AppInfo\Application;
use OCA\AllswapAddressValidator\Service\AddressValidator;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\JSONResponse;
use OCP\IRequest;

class ApiController extends Controller
{
    public function __construct(IRequest $request)
    {
        parent::__construct(Application::APP_ID, $request);
    }

    /**
     * @NoAdminRequired
     */
    public function rules(): JSONResponse
    {
        return new JSONResponse(['chains' => AddressValidator::chainRules()]);
    }

    /**
     * @NoAdminRequired
     */
    public function validate(
        string $chain,
        string $address,
        string $memo = '',
        string $trustedAddress = ''
    ): JSONResponse {
        return new JSONResponse(
            AddressValidator::validate($chain, $address, $memo, $trustedAddress)
        );
    }
}

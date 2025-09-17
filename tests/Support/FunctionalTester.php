<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient\Tests\Support;

use Codeception\Actor;
use Symfony\Component\DependencyInjection\ContainerInterface;
use YourVendor\KeycloakApiClient\Tests\Support\Helper\AppTestingKernel;

/**
 * Inherited Methods
 * @method void wantTo($text)
 * @method void wantToTest($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause($vars = [])
 *
 * @SuppressWarnings(PHPMD)
*/
class FunctionalTester extends Actor
{
    use _generated\FunctionalTesterActions;

    /**
     * Define custom actions here
     */

    public function getContainer(): ContainerInterface
    {
        $kernel = new AppTestingKernel('test', true);
        $kernel->boot();
        return $kernel->getContainer();
    }
}

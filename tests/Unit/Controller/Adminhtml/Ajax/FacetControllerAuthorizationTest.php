<?php

declare(strict_types=1);

namespace Tweakwise\Test\Unit\Controller\Adminhtml\Ajax;

use Emico\CodeCept\Test\Unit;
use Magento\Backend\App\AbstractAction;
use Tweakwise\AttributeLandingTweakwise\Controller\Adminhtml\Ajax\FacetAttributes;
use Tweakwise\AttributeLandingTweakwise\Controller\Adminhtml\Ajax\Facets;

class FacetControllerAuthorizationTest extends Unit
{
    /**
     * Admin authentication and ACL checks only apply to controllers extending the backend AbstractAction.
     *
     * @return void
     */
    public function testFacetControllersRequireAdminAuthenticationAndAcl(): void
    {
        foreach ([Facets::class, FacetAttributes::class] as $controller) {
            $this->assertTrue(is_subclass_of($controller, AbstractAction::class), $controller);
            $this->assertSame('Emico_AttributeLanding::page_management', $controller::ADMIN_RESOURCE);
        }
    }
}

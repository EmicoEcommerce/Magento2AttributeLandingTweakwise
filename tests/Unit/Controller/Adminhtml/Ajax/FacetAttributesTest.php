<?php

declare(strict_types=1);

namespace Tweakwise\Test\Unit\Controller\Adminhtml\Ajax;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\TestCase;
use Tweakwise\AttributeLandingTweakwise\ApiClient\BackendApiClient;
use Tweakwise\AttributeLandingTweakwise\Controller\Adminhtml\Ajax\FacetAttributes;
use Tweakwise\AttributeLandingTweakwise\Model\Client\Request\FacetAttributeRequest;
use Tweakwise\AttributeLandingTweakwise\Model\Client\Response\FacetAttributesResponse;
use Tweakwise\AttributeLandingTweakwise\Model\Config;
use Tweakwise\Magento2Tweakwise\Exception\ApiException;
use Tweakwise\Magento2Tweakwise\Model\Client;
use Tweakwise\Magento2Tweakwise\Model\Client\RequestFactory;
use Tweakwise\Magento2TweakwiseExport\Model\Helper;

class FacetAttributesTest extends TestCase
{
    public function testReturnsFacetValuesWhenAnotherStoreReturnsNotFound(): void
    {
        $missingStore = $this->createMock(Store::class);
        $missingStore->method('getId')->willReturn(1);
        $matchingStore = $this->createMock(Store::class);
        $matchingStore->method('getId')->willReturn(2);
        $stores = $this->createMock(StoreManagerInterface::class);
        $stores->method('getStores')->willReturn([$missingStore, $matchingStore]);

        $request = $this->createMock(RequestInterface::class);
        $request->method('getParam')->willReturnMap([
            ['facet_key', null, 'color'],
            ['category_id', null, 2],
        ]);
        $result = $this->createMock(Json::class);
        $result->expects($this->once())->method('setData')->with([
            ['value' => 'Blue', 'label' => 'Blue'],
            ['value' => 'tw_other', 'label' => 'Other (text field)'],
        ])->willReturnSelf();
        $resultFactory = $this->createMock(JsonFactory::class);
        $resultFactory->method('create')->willReturn($result);

        $response = $this->createMock(FacetAttributesResponse::class);
        $response->method('getAttributes')->willReturn([['title' => 'Blue']]);
        $client = $this->createMock(Client::class);
        $client->expects($this->exactly(2))->method('request')->willReturnOnConsecutiveCalls(
            $this->throwException(new ApiException('Not Found', 404)),
            $response,
        );
        $requestFactory = $this->createMock(RequestFactory::class);
        $requestFactory->method('create')->willReturn($this->createMock(FacetAttributeRequest::class));
        $helper = $this->createMock(Helper::class);
        $helper->method('getTweakwiseId')->willReturnMap([
            [1, 2, null, '100012'],
            [2, 2, null, '200012'],
        ]);

        $controller = new FacetAttributes(
            $this->createMock(Config::class),
            $stores,
            $this->createMock(BackendApiClient::class),
            $request,
            $resultFactory,
            $client,
            $requestFactory,
            $helper,
        );

        $this->assertSame($result, $controller->execute());
    }
}

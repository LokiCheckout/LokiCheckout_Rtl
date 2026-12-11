<?php declare(strict_types=1);

namespace LokiCheckout\Rtl\Test\Unit\Observer;

use LokiCheckout\Rtl\Observer\AddDirSupportToHtml;
use Magento\Framework\Event\Observer;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\View\Page\Config as PageConfig;
use PHPUnit\Framework\TestCase;

class AddDirSupportToHtmlTest extends TestCase
{
    public function testRtlLocalesSetDirAttribute(): void
    {
        foreach (['ar_SA', 'he_IL', 'fa_IR', 'khw_PK', 'arc'] as $locale) {
            $pageConfig = $this->createMock(PageConfig::class);
            $pageConfig->expects($this->once())
                ->method('setElementAttribute')
                ->with(PageConfig::ELEMENT_TYPE_HTML, 'dir', 'rtl');

            $this->getObserver($locale, $pageConfig)->execute(new Observer());
        }
    }

    public function testLtrLocalesDoNotSetDirAttribute(): void
    {
        foreach (['en_US', 'nl_NL', 'khmer', 'ark_XX', ''] as $locale) {
            $pageConfig = $this->createMock(PageConfig::class);
            $pageConfig->expects($this->never())->method('setElementAttribute');

            $this->getObserver($locale, $pageConfig)->execute(new Observer());
        }
    }

    private function getObserver(string $locale, PageConfig $pageConfig): AddDirSupportToHtml
    {
        $localeResolver = $this->createStub(ResolverInterface::class);
        $localeResolver->method('getLocale')->willReturn($locale);

        return new AddDirSupportToHtml($localeResolver, $pageConfig);
    }
}

<?php declare(strict_types=1);

namespace LokiCheckout\Rtl\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\View\Page\Config as PageConfig;

class AddDirSupportToHtml implements ObserverInterface
{
    private const RTL_LANGUAGES = ['ar', 'arc', 'dv', 'fa', 'ha', 'he', 'khw', 'ks', 'ku', 'ps', 'ur', 'yi'];

    public function __construct(
        private readonly ResolverInterface $localeResolver,
        private readonly PageConfig $pageConfig
    ) {
    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer)
    {
        $language = strtolower(explode('_', (string)$this->localeResolver->getLocale())[0]);
        if (!in_array($language, self::RTL_LANGUAGES, true)) {
            return;
        }

        $this->pageConfig->setElementAttribute(PageConfig::ELEMENT_TYPE_HTML, 'dir', 'rtl');
    }
}

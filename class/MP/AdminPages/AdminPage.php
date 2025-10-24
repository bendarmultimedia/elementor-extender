<?php

namespace App\MP\AdminPages;

use App\MP\Interface\TranslatedInterface;
use WpOrg\Requests\Exception;

abstract class AdminPage implements TranslatedInterface
{

    protected string $textDomain = '';
    protected array $templates = [];
    public function __construct(string $textDomain)
    {
        $this->setTextDomain($textDomain);
        $this->init();
    }

    abstract public function adminInit();
    abstract public function adminMenu();
    abstract public function getPageTitle(): string;
    abstract public function getMenuTitle(): string;
    abstract public function getCapacity(): string;
    abstract public function getSlug(): string;
    abstract public function getTemplates(): array;

    public function setTextDomain(string $textDomain): void
    {
        $this->textDomain = $textDomain;
    }
    protected function init(): void
    {
        add_action('admin_menu', [$this, 'adminMenu']);
        add_action('admin_init', [$this, 'adminInit']);
    }

    public function renderTemplate($templateName): void
    {
        if (!array_key_exists($templateName, $this->getTemplates())) {
            $this->showMessage(__('No page template defined for', $this->textDomain) . " $templateName");
            return;
        }

        $path = __DIR__ . '/' . $this->getTemplates()[$templateName];

        if (!file_exists($path)) {
            $this->showMessage(__('No page template found.', $this->textDomain));
            return;
        }

        include $path;
    }

    public function showMessage(string $message, $type = 'error'): void
    {
        $noticeClass = 'notice-' . $type;
        printf('<div class="notice %2$s is-dismissible"><p>%1$s</p></div>', $message, $noticeClass);
    }
}

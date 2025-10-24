<?php

namespace App\MP\AdminPages;

class AdminSettingsPage extends AdminPage
{

    protected array $templates = [
        'adminSettingsPage' => 'templates/admin_settings_page.php',
        'adminSearchSettings' => 'templates/forms/admin_search_settings.php',
        'customQueriesSettings' => 'templates/forms/custom_queries_settings.php',
    ];
    public function __construct(string $textDomain)
    {
        parent::__construct($textDomain);
    }

    public function getPageTitle(): string
    {
        return __('Admin settings', $this->textDomain);
    }
    public function getMenuTitle(): string
    {
       return __('MP Elementor Extender', $this->textDomain);
    }
    public function getCapacity(): string
    {
       return 'manage_options';
    }

    public function getSlug(): string
    {
       return 'mp-elementor-extender';
    }

    public function init(): void
    {
        parent::init();
    }



    public function adminInit()
    {
        register_setting(
            'mp_ex_settings', // Option group
            'mp_ex_search_in_title', // Option name
            [$this, 'sanitizeBoolean']
        );

        add_settings_section(
            'mp_ex_admin_settings', // ID
            __('Admin panel settings', $this->textDomain), // Title
            null, // Callback
            $this->getSlug() // Page
        );

        add_settings_field(
            'mp_ex_search_in_title', // ID
            __('Search in title', $this->textDomain), // Title
            [$this, 'searchInTitleInput'], // Callback
            $this->getSlug(), // Page
            'mp_ex_admin_settings' // Section
        );


        register_setting(
            'mp_ex_settings', // Option group
            'mp_ex_query_child_pages', // Option name
            [$this, 'sanitizeUrl']
        );

        register_setting(
            'mp_ex_settings', // Option group
            'mp_ex_query_sub_categories', // Option name
            [$this, 'sanitizeUrl']
        );

        add_settings_section(
            'mp_ex_custom_queries_names', // ID
            __('Custom queries', $this->textDomain), // Title
            null, // Callback
            $this->getSlug() // Page
        );

        add_settings_field(
            'mp_ex_query_child_pages', // ID
            __('Child pages', $this->textDomain), // Title
            [$this, 'childPagesQueryInput'], // Callback
            $this->getSlug(), // Page
            'mp_ex_custom_queries_names' // Section
        );
        add_settings_field(
            'mp_ex_query_sub_categories', // ID
            __('Child categories', $this->textDomain), // Title
            [$this, 'subCategoriesQueryInput'], // Callback
            $this->getSlug(), // Page
            'mp_ex_custom_queries_names' // Section
        );
    }

    public function adminMenu(): void
    {
        $this->addAdminPageToMenu();
    }

    public function createAdminPage(): void
    {
        if (!current_user_can($this->getCapacity())) {
            return;
        }

        $this->renderTemplate('adminSettingsPage');
    }
    public function searchInTitleInput(): void
    {
        $option = get_option('mp_ex_search_in_title');
        printf(
            '<input type="checkbox" id="mp_ex_search_in_title" value="1" name="mp_ex_search_in_title" %s />',
            checked(1, $option, false)
        );
        ?>
        <br>
        <br>
        <?php
        _e("Check this option if you want search pages only by titles for better precision.", $this->textDomain);

    }

    public function childPagesQueryInput() {
        $option = get_option('mp_ex_query_child_pages');
        printf(
            '<input type="text" id="mp_ex_query_child_pages" name="mp_ex_query_child_pages" value="%s" />',
            strlen($option) > 0 ? esc_attr($option) : 'child-pages'
        );
        ?>
        <br>
        <br>
        <?php
        _e("The ID of query for related child pages or posts.", $this->textDomain);
        ?><br><?php
        _e("You can type it in query ID in Elementor archive widgets.", $this->textDomain);
    }
    public function subCategoriesQueryInput() {
        $option = get_option('mp_ex_query_sub_categories');
        printf(
            '<input type="text" id="mp_ex_query_sub_categories" name="mp_ex_query_sub_categories" value="%s" />',
            strlen($option) > 0 ? esc_attr($option) : 'subcategories'
        );
        ?>
        <br>
        <br>
        <?php
        _e("The ID of query for related child categories of category.", $this->textDomain);
        ?><br><?php
        _e("You can type it in query ID in Elementor archive widgets.", $this->textDomain);
    }

    public function sanitizeBoolean($input)
    {
        return $input ? 1 : 0;
    }
    public function sanitizeUrl($input)
    {
        return str_replace('http://', '', esc_url($input));
    }

    public function addAdminPageToMenu()
    {
        add_options_page(
            $this->getPageTitle(),
            $this->getMenuTitle(),
            $this->getCapacity(),
            $this->getSlug(),
            [$this, 'createAdminPage']
        );
    }

    public function getTemplates(): array
    {
        return $this->templates;
    }
}

<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

class KdpSeoHealth extends Module
{
    public function __construct()
    {
        $this->name = 'kdpseohealth';
        $this->tab = 'seo';
        $this->version = '1.0.0';
        $this->author = 'KDP Infusion';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('KDP SEO Health Checker');
        $this->description = $this->l('Audit product SEO, schema health, and missing merchant fields without duplicating existing schema.');

        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => '9.9.99',
        ];

        $this->tabs = [
            [
                'name' => [
                    'en' => 'KDP SEO Health',
                    'fr' => 'KDP SEO Health',
                ],
                'class_name' => 'AdminKdpSeoHealth',
                'parent_class_name' => 'AdminParentCatalog',
                'wording' => 'KDP SEO Health',
                'wording_domain' => 'Modules.Kdpseohealth.Admin',
            ],
        ];
    }

    public function install(): bool
    {
        return parent::install();
    }

    public function uninstall(): bool
    {
        return parent::uninstall();
    }

    public function getContent()
    {
        Tools::redirectAdmin(
            $this->context->link->getAdminLink('AdminKdpSeoHealth')
        );
    }
}
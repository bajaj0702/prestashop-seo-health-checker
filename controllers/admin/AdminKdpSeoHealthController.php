<?php

class AdminKdpSeoHealthController extends ModuleAdminController
{
    public function __construct()
    {
        $this->bootstrap = true;
        parent::__construct();
    }

    public function initContent()
    {
        parent::initContent();

        $idLang = (int) $this->context->language->id;
        $idShop = (int) $this->context->shop->id;

        $filter = Tools::getValue('filter', 'all');
        $sort = Tools::getValue('sort', 'default');

        $page = max(1, (int) Tools::getValue('page_num', 1));
        $limit = 100;
        $offset = ($page - 1) * $limit;

        $totalProducts = $this->getTotalProducts($idLang, $idShop);
        $totalPages = max(1, (int) ceil($totalProducts / $limit));

        if (Tools::getValue('export') === 'csv') {
            $limit = 100000;
            $offset = 0;
        }

        $products = $this->getProductSeoReport($idLang, $idShop, $limit, $offset);

        if ($sort !== 'default') {
            $products = $this->sortProducts($products, $sort);
        }

        if (Tools::getValue('export') === 'csv') {
            $this->exportCsv($products);
        }

        
        if ($filter !== 'all') {
            $products = $this->filterProducts($products, $filter);
        }
            
        
                
        $summary = $this->buildSummary($products);
        $this->context->smarty->assign([
            'products' => $products,
            'summary' => $summary,
            'current_filter' => $filter,
            'current_url' => $this->context->link->getAdminLink('AdminKdpSeoHealth'),
            'page_num' => $page,
            'total_pages' => $totalPages,
            'total_products_all' => $totalProducts,
            'current_sort' => $sort,
            'token' => Tools::getAdminTokenLite('AdminKdpSeoHealth'),
        ]);

        $this->setTemplate('report.tpl');
    }

    private function sortProducts(array $products, string $sort): array
    {
        usort($products, function ($a, $b) use ($sort) {
            if ($sort === 'seo_low') {
                return $a['score'] <=> $b['score'];
            }

            if ($sort === 'seo_high') {
                return $b['score'] <=> $a['score'];
            }

            if ($sort === 'merchant_low') {
                return $a['merchant_score'] <=> $b['merchant_score'];
            }

            if ($sort === 'issues_high') {
                return $b['issue_count'] <=> $a['issue_count'];
            }

            return 0;
        });

        return $products;
    }

    private function getTotalProducts(int $idLang, int $idShop): int
    {
        $sql = '
            SELECT COUNT(DISTINCT p.id_product)
            FROM ' . _DB_PREFIX_ . 'product p
            INNER JOIN ' . _DB_PREFIX_ . 'product_lang pl
                ON p.id_product = pl.id_product
                AND pl.id_lang = ' . (int) $idLang . '
                AND pl.id_shop = ' . (int) $idShop;

        return (int) Db::getInstance()->getValue($sql);
    }

    private function exportCsv(array $products): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=kdp-seo-health-report.csv');

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'ID',
            'Product',
            'SEO Score',
            'Merchant Score',
            'Priority',
            'Reference',
            'EAN / GTIN',
            'Brand',
            'Image ALT',
            'Issues',
            'Edit URL',
            'View URL',
        ]);

        foreach ($products as $product) {
            fputcsv($output, [
                $product['id_product'],
                $product['name'],
                $product['score'] . '%',
                $product['merchant_score'] . '%',
                $product['priority'],
                $product['reference'],
                $product['ean13'],
                $product['manufacturer_name'],
                $product['image_alt'],
                implode(', ', $product['issues']),
                $product['edit_link'],
                $product['front_link'],
            ]);
        }

        exit;
    }

    private function buildSummary(array $products): array
    {
        $summary = [
            'total_products' => count($products),
            'missing_meta' => 0,
            'missing_gtin' => 0,
            'missing_brand' => 0,
            'missing_image' => 0,
            'missing_sku' => 0,
            'missing_mpn' => 0,
            'merchant_score' => 0,
            'top_problems' => [],
        ];

        $totalMerchantScore = 0;

        foreach ($products as $product) {
            $issues = $product['issues'];

            if (in_array('Missing meta title', $issues, true) || in_array('Missing meta description', $issues, true)) {
                $summary['missing_meta']++;
            }

            if (in_array('Missing SKU / Reference', $issues, true)) {
                $summary['missing_sku']++;
            }

            if (in_array('Missing EAN / GTIN', $issues, true)) {
                $summary['missing_gtin']++;
            }

            if (in_array('Missing MPN', $issues, true)) {
                $summary['missing_mpn']++;
            }

            if (in_array('Missing brand / manufacturer', $issues, true)) {
                $summary['missing_brand']++;
            }

            if (in_array('Missing product image', $issues, true)) {
                $summary['missing_image']++;
            }

            $totalMerchantScore += $this->calculateMerchantScore($issues);
        }

        if (count($products) > 0) {
            $summary['merchant_score'] = round($totalMerchantScore / count($products));
        }

        $summary['top_problems'] = [
            'Missing Meta' => $summary['missing_meta'],
            'Missing GTIN' => $summary['missing_gtin'],
            'Missing Brand' => $summary['missing_brand'],
            'Missing Image' => $summary['missing_image'],
            'Missing SKU' => $summary['missing_sku'],
            'Missing MPN' => $summary['missing_mpn'],
        ];

        arsort($summary['top_problems']);

        return $summary;
    }

    private function calculateMerchantScore(array $issues): int
    {
        $checks = [
            'Missing SKU / Reference',
            'Missing EAN / GTIN',
            'Missing MPN',
            'Missing brand / manufacturer',
            'Missing product image',
        ];

        $failed = 0;

        foreach ($checks as $check) {
            if (in_array($check, $issues, true)) {
                $failed++;
            }
        }

        return max(0, round(((count($checks) - $failed) / count($checks)) * 100));
    }

    private function filterProducts(array $products, string $filter): array
    {
        return array_filter($products, function ($product) use ($filter) {
            $issues = $product['issues'];

            if ($filter === 'missing_meta') {
                return in_array('Missing meta title', $issues, true) || in_array('Missing meta description', $issues, true);
            }

            if ($filter === 'missing_gtin') {
                return in_array('Missing EAN / GTIN', $issues, true);
            }

            if ($filter === 'missing_brand') {
                return in_array('Missing brand / manufacturer', $issues, true);
            }

            if ($filter === 'missing_image') {
                return in_array('Missing product image', $issues, true);
            }

            return true;
        });
    }

    private function getProductSeoReport($idLang, $idShop, int $limit = 100, int $offset = 0)
    {

        $sql = '
            SELECT 
                p.id_product,
                p.reference,
                p.ean13,
                p.mpn,
                p.active,
                pl.name,
                pl.meta_title,
                pl.meta_description,
                m.name AS manufacturer_name,
                i.id_image,
                il.legend AS image_alt
            FROM ' . _DB_PREFIX_ . 'product p
            INNER JOIN ' . _DB_PREFIX_ . 'product_lang pl 
                ON p.id_product = pl.id_product
                AND pl.id_lang = ' . (int) $idLang . '
                AND pl.id_shop = ' . (int) $idShop . '
            LEFT JOIN ' . _DB_PREFIX_ . 'manufacturer m 
                ON p.id_manufacturer = m.id_manufacturer
            LEFT JOIN ' . _DB_PREFIX_ . 'image i 
                ON p.id_product = i.id_product
                AND i.cover = 1
            LEFT JOIN ' . _DB_PREFIX_ . 'image_lang il
                ON i.id_image = il.id_image
                AND il.id_lang = ' . (int) $idLang . '
            ORDER BY p.id_product DESC
            LIMIT ' . (int)$offset . ', ' . (int)$limit.'
        ';

        $rows = Db::getInstance()->executeS($sql);

        $duplicateTitles = $this->getDuplicateValues($rows, 'meta_title');
        $duplicateDescriptions = $this->getDuplicateValues($rows, 'meta_description');

        foreach ($rows as &$row) {
            $issues = [];

            if (!empty($row['meta_title']) && in_array($row['meta_title'], $duplicateTitles, true)) {
                $issues[] = 'Duplicate meta title';
            }

            if (!empty($row['meta_description']) && in_array($row['meta_description'], $duplicateDescriptions, true)) {
                $issues[] = 'Duplicate meta description';
            }

            if (empty($row['meta_title'])) {
                $issues[] = 'Missing meta title';
            }

            if (empty($row['meta_description'])) {
                $issues[] = 'Missing meta description';
            }

            if (empty($row['reference'])) {
                $issues[] = 'Missing SKU / Reference';
            }

            if (empty($row['ean13'])) {
                $issues[] = 'Missing EAN / GTIN';
            }

            if (empty($row['mpn'])) {
                $issues[] = 'Missing MPN';
            }

            if (empty($row['manufacturer_name'])) {
                $issues[] = 'Missing brand / manufacturer';
            }

            if (empty($row['id_image'])) {
                $issues[] = 'Missing product image';
            }

            if (!empty($row['id_image']) && empty($row['image_alt'])) {
                $issues[] = 'Missing image ALT';
            }

            $row['issues'] = $issues;
            $row['issue_count'] = count($issues);
            $row['score'] = $this->calculateScore($issues);
            $row['merchant_score'] = $this->calculateMerchantScore($issues);
            $row['priority'] = $this->getFixPriority((int) $row['score']);

            $row['edit_link'] = $this->context->link->getAdminLink(
                'AdminProducts',
                true,
                [
                    'id_product' => (int)$row['id_product'],
                    'updateproduct' => 1,
                ]
            );

            $productObj = new Product(
                (int) $row['id_product'],
                false,
                $idLang,
                $idShop
            );

            $row['front_link'] = $this->context->link->getProductLink($productObj);
        }

        return $rows;
    }

    private function getDuplicateValues(array $rows, string $field): array
    {   
        $values = [];

        foreach ($rows as $row) {
            $value = trim((string) ($row[$field] ?? ''));

            if ($value === '') {
                continue;
            }

            if (!isset($values[$value])) {
                $values[$value] = 0;
            }

            $values[$value]++;
        }

        return array_keys(array_filter($values, function ($count) {
            return $count > 1;
        }));
    }

    private function getFixPriority(int $score): string
    {
        if ($score <= 50) {
            return 'High';
        }

        if ($score <= 80) {
            return 'Medium';
        }

        return 'Low';
    }

    private function calculateScore($issues)
    {
        $totalChecks = 8;
        $failed = count($issues);

        return max(0, round((($totalChecks - $failed) / $totalChecks) * 100));
    }
}

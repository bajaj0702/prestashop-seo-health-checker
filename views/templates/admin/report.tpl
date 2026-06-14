
<div class="panel">
    <h3>
        <i class="icon-search"></i>
        KDP SEO Health Checker
    </h3>

    <p>
        Audit product SEO and merchant readiness without creating duplicate Product schema.
    </p>
</div>
<div class="panel">
    <h3>
        <i class="icon-shopping-cart"></i>
        Google Merchant Readiness
    </h3>

    <div class="row">
        <div class="col-lg-3">
            <div class="well text-center">
                <h1>{$summary.merchant_score}%</h1>
                <p>Merchant Center Score</p>
            </div>
        </div>

        <div class="col-lg-9">
            <table class="table">
                <tr>
                    <td>SKU / Reference</td>
                    <td>
                        {if $summary.missing_sku == 0}
                            <span class="badge badge-success">Good</span>
                        {else}
                            <span class="badge badge-danger">{$summary.missing_sku} missing</span>
                        {/if}
                    </td>
                </tr>

                <tr>
                    <td>EAN / GTIN</td>
                    <td>
                        {if $summary.missing_gtin == 0}
                            <span class="badge badge-success">Good</span>
                        {else}
                            <span class="badge badge-danger">{$summary.missing_gtin} missing</span>
                        {/if}
                    </td>
                </tr>

                <tr>
                    <td>MPN</td>
                    <td>
                        {if $summary.missing_mpn == 0}
                            <span class="badge badge-success">Good</span>
                        {else}
                            <span class="badge badge-danger">{$summary.missing_mpn} missing</span>
                        {/if}
                    </td>
                </tr>

                <tr>
                    <td>Brand / Manufacturer</td>
                    <td>
                        {if $summary.missing_brand == 0}
                            <span class="badge badge-success">Good</span>
                        {else}
                            <span class="badge badge-danger">{$summary.missing_brand} missing</span>
                        {/if}
                    </td>
                </tr>

                <tr>
                    <td>Product Image</td>
                    <td>
                        {if $summary.missing_image == 0}
                            <span class="badge badge-success">Good</span>
                        {else}
                            <span class="badge badge-danger">{$summary.missing_image} missing</span>
                        {/if}
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
<div class="panel">
    <h3>
        <i class="icon-warning-sign"></i>
        Top SEO Problems
    </h3>

    <table class="table">
        {foreach from=$summary.top_problems key=problem item=count}
            <tr>
                <td>{$problem|escape:'html':'UTF-8'}</td>
                <td>
                    {if $count > 0}
                        <span class="badge badge-danger">{$count}</span>
                    {else}
                        <span class="badge badge-success">0</span>
                    {/if}
                </td>
            </tr>
        {/foreach}
    </table>
</div>
<div class="row">
    <div class="col-lg-3">
        <div class="panel text-center">
            <h2>{$summary.total_products}</h2>
            <p>Total Products</p>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="panel text-center">
            <h2>{$summary.missing_meta}</h2>
            <p>Missing Meta</p>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="panel text-center">
            <h2>{$summary.missing_gtin}</h2>
            <p>Missing GTIN</p>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="panel text-center">
            <h2>{$summary.missing_brand}</h2>
            <p>Missing Brand</p>
        </div>
    </div>
</div>

<div class="panel">
    <a href="{$current_url|escape:'html':'UTF-8'}&export=csv&filter={$current_filter|escape:'html':'UTF-8'}&sort={$current_sort|escape:'html':'UTF-8'}"
    class="btn btn-success">
        <i class="icon-download"></i>
        Export CSV
    </a>
    <a href="{$current_url|escape:'html':'UTF-8'}&filter=all&page_num=1" class="btn {if $current_filter == 'all'}btn-primary{else}btn-default{/if}">
        All
    </a>

    <a href="{$current_url|escape:'html':'UTF-8'}&filter=missing_meta&page_num=1" class="btn {if $current_filter == 'missing_meta'}btn-primary{else}btn-default{/if}">
        Missing Meta
    </a>

    <a href="{$current_url|escape:'html':'UTF-8'}&filter=missing_gtin&page_num=1" class="btn {if $current_filter == 'missing_gtin'}btn-primary{else}btn-default{/if}">
        Missing GTIN
    </a>

    <a href="{$current_url|escape:'html':'UTF-8'}&filter=missing_brand&page_num=1" class="btn {if $current_filter == 'missing_brand'}btn-primary{else}btn-default{/if}">
        Missing Brand
    </a>

    <a href="{$current_url|escape:'html':'UTF-8'}&filter=missing_image&page_num=1" class="btn {if $current_filter == 'missing_image'}btn-primary{else}btn-default{/if}">
        Missing Image
    </a>
</div>
<div class="panel">
    <form method="get" class="form-inline" style="margin-bottom:15px;">
        <input type="hidden" name="controller" value="AdminKdpSeoHealth">
        <input type="hidden" name="token" value="{$token|escape:'html':'UTF-8'}">
        <input type="hidden" name="filter" value="{$current_filter|escape:'html':'UTF-8'}">
        <input type="hidden" name="page_num" value="1">

        <label>Sort:</label>

        <select name="sort" class="form-control" onchange="this.form.submit()">
            <option value="default" {if $current_sort == 'default'}selected{/if}>Default</option>
            <option value="seo_low" {if $current_sort == 'seo_low'}selected{/if}>Lowest SEO Score First</option>
            <option value="seo_high" {if $current_sort == 'seo_high'}selected{/if}>Highest SEO Score First</option>
            <option value="merchant_low" {if $current_sort == 'merchant_low'}selected{/if}>Lowest Merchant Score First</option>
            <option value="issues_high" {if $current_sort == 'issues_high'}selected{/if}>Most Issues First</option>
        </select>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>SEO Score</th>
                <th>Merchant Score</th>
                <th>Priority</th>
                <th>Issue Count</th>
                <th>Reference</th>
                <th>EAN / GTIN</th>
                <th>Image ALT</th>
                <th>Brand</th>
                <th>Issues</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            {foreach from=$products item=product}
                <tr>
                    <td>{$product.id_product}</td>
                    <td>{$product.name|escape:'html':'UTF-8'}</td>

                    <td>
                        {if $product.score >= 80}
                            <span class="badge badge-success">{$product.score}%</span>
                        {elseif $product.score >= 50}
                            <span class="badge badge-warning">{$product.score}%</span>
                        {else}
                            <span class="badge badge-danger">{$product.score}%</span>
                        {/if}
                    </td>
                    <td>
                        {if $product.merchant_score >= 80}
                            <span class="badge badge-success">{$product.merchant_score}%</span>
                        {elseif $product.merchant_score >= 50}
                            <span class="badge badge-warning">{$product.merchant_score}%</span>
                        {else}
                            <span class="badge badge-danger">{$product.merchant_score}%</span>
                        {/if}
                    </td>
                    <td>
                        {if $product.priority == 'High'}
                            <span class="badge badge-danger">High</span>
                        {elseif $product.priority == 'Medium'}
                            <span class="badge badge-warning">Medium</span>
                        {else}
                            <span class="badge badge-success">Low</span>
                        {/if}
                    </td>
                    <td>
                        {if $product.issue_count > 0}
                            <span class="badge badge-danger">{$product.issue_count}</span>
                        {else}
                            <span class="badge badge-success">0</span>
                        {/if}
                    </td>

                    <td>{$product.reference|default:'-'}</td>
                    <td>{$product.ean13|default:'-'}</td>
                    <td>
                        {if $product.id_image && $product.image_alt}
                            <span class="badge badge-success">Present</span>
                        {elseif $product.id_image}
                            <span class="badge badge-danger">Missing</span>
                        {else}
                            <span class="badge badge-warning">No Image</span>
                        {/if}
                    </td>
                    <td>{$product.manufacturer_name|default:'-'}</td>

                    <td>
                        {if $product.issues|count > 0}
                            <ul style="margin:0; padding-left:18px;">
                                {foreach from=$product.issues item=issue}
                                    <li>{$issue|escape:'html':'UTF-8'}</li>
                                {/foreach}
                            </ul>
                        {else}
                            <span class="badge badge-success">Good</span>
                        {/if}
                    </td>
                    <td nowrap>

                        <a href="{$product.edit_link|escape:'html':'UTF-8'}"
                        class="btn btn-primary"
                        target="_blank"
                        title="Edit">

                            <i class="icon-pencil"></i>
                        </a>

                        <a href="{$product.front_link|escape:'html':'UTF-8'}"
                        class="btn btn-success"
                        target="_blank"
                        title="View">

                            <i class="icon-external-link"></i>
                        </a>

                    </td>
                </tr>
            {/foreach}
            
        </tbody>
    </table>
    <div class="panel text-center">

        <p>
            Showing page <strong>{$page_num}</strong> of <strong>{$total_pages}</strong>
            — Total products: <strong>{$total_products_all}</strong>
        </p>

        {if $page_num > 1}
            <a href="{$current_url|escape:'html':'UTF-8'}&page_num={$page_num-1}&filter={$current_filter|escape:'html':'UTF-8'}&sort={$current_sort|escape:'html':'UTF-8'}"
            class="btn btn-default">
                <i class="icon-chevron-left"></i>
                Previous
            </a>
        {/if}

        {if $page_num < $total_pages}
            <a href="{$current_url|escape:'html':'UTF-8'}&page_num={$page_num+1}&filter={$current_filter|escape:'html':'UTF-8'}&sort={$current_sort|escape:'html':'UTF-8'}"
            class="btn btn-default">
                Next
                <i class="icon-chevron-right"></i>
            </a>
        {/if}

    </div>
</div>

<div class="text-center" style="margin:20px 0;color:#777;">
    <small>
        KDP SEO Health Checker v1.0.0 —
        Free Open Source PrestaShop SEO Audit Module by
        <a href="https://kdpinfusion.com/" target="_blank">KDP Infusion</a>
    </small>
</div>
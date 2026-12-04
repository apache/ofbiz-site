<?php
/*
 * arguments:
 *   $page_name
 */
?>
<!-- header -->
<header id="mainHeader" class="clearfix">
  <div class="navbar navbar-fixed-top">
    <div class="navbar-inner">
      <div class="container"> <a href="<?= $base_url ?>index.html" class="brand"><img src="<?= $base_url ?>images/ofbiz_logo.png" alt="Apache OFBiz Logo"/></a>
        <nav id="mainMenu" class="clearfix">
          <ul>
            <li><a href="<?= $base_url ?>index.html" class="firstLevel<?php if (basename($page_name) == 'index.tpl.php'):?> active<?php endif;?>">Home</a></li>
            <li><a href="#" class="firstLevel<?php if (in_array(basename($page_name), ['order-management.tpl.php', 'inventory-management.tpl.php', 'warehouse-management.tpl.php', 'manufacturing.tpl.php', 'catalog-management.tpl.php', 'ecommerce.tpl.php', 'crm.tpl.php', 'accounting.tpl.php', 'human-resources.tpl.php'])):?> active<?php endif;?>">Modules</a>
              <ul>
                <li><a href="<?= $base_url ?>order-management.html" class="">Order Management</a></li>
                <li><a href="<?= $base_url ?>inventory-management.html" class="">Inventory Management</a></li>
                <li><a href="<?= $base_url ?>warehouse-management.html" class="">Warehouse Management</a></li>
                <li><a href="<?= $base_url ?>manufacturing.html" class="">Manufacturing</a></li>
                <li><a href="<?= $base_url ?>catalog-management.html" class="">Catalog Management</a></li>
                <li><a href="<?= $base_url ?>ecommerce.html" class="">e-Commerce</a></li>
                <li><a href="<?= $base_url ?>crm.html" class="">CRM</a></li>
                <li><a href="<?= $base_url ?>accounting.html" class="">Accounting</a></li>
                <li><a href="<?= $base_url ?>human-resources.html" class="">Human Resources</a></li>
                <li><a href="<?= $base_url ?>business-users.html#UsrModules" class="last">All Modules</a></li>
              </ul>
            </li>
            <li><a href="#" class="firstLevel<?php if (in_array(basename($page_name), ['developers.tpl.php', 'business-users.tpl.php'])):?> active<?php endif;?>">Getting Started</a>
              <ul>
                <li><a href="<?= $base_url ?>developers.html" class="">Developers</a></li>
                <li><a href="<?= $base_url ?>business-users.html" class="last">Business Users</a></li>
              </ul>
            </li>
            <li><a href="#" class="firstLevel<?php if (basename($page_name) == 'documentation.tpl.php'):?> active<?php endif;?>">Resources</a>
              <ul>
                <li><a href="//cwiki.apache.org/confluence/display/OFBENDUSER/OFBiz+End+User+Docs+Home" target="external" class="">User Documentation</a></li>
                <li><a href="//cwiki.apache.org/confluence/display/OFBIZ/Technical+Documentation" target="external" class="">Technical Documentation</a></li>
                <li><a href="//cwiki.apache.org/confluence/display/OFBIZ/Home" target="external" class="">Wiki</a></li>
                <li><a href="#" class="firstLevel">API Reference</a>
                  <ul>
                    <li title="Trunk API">
                      <a href="https://nightlies.apache.org/ofbiz/trunk/javadoc/" target="external">Trunk API</a>
                    </li>
                    <li title="Stable release  API">
                      <a href="https://nightlies.apache.org/ofbiz/stable/javadoc/" target="external">Stable Release API</a>
                    </li>
                    <li title="Next release API">
                      <a href="https://nightlies.apache.org/ofbiz/next/javadoc/" target="external">Next Release API</a>
                    </li>
                  </ul>
                </li>
              </ul>
            </li>
            <li><a href="#" class="firstLevel<?php if (in_array(basename($page_name), ['getting-involved.tpl.php', 'mailing-lists.tpl.php', 'source-repositories.tpl.php', 'cloud-marketplaces.tpl.php', 'faqs.tpl.php'])):?> active<?php endif;?>">Community</a>
              <ul>
                <li><a href="<?= $base_url ?>getting-involved.html">Getting Involved</a></li>
                <li><a href="<?= $base_url ?>mailing-lists.html">Mailing Lists</a></li>
                <li><a href="<?= $base_url ?>source-repositories.html">Source Repository</a></li>
                <li><a href="<?= $base_url ?>download.html">Downloads</a></li>
                <li><a href="https://s.apache.org/dsj2p" target="external" >Issue Tracker</a></li>
                <li><a href="<?= $base_url ?>cloud-marketplaces.html">Cloud Marketplaces</a></li>
                <li><a href="<?= $base_url ?>faqs.html" class="last">FAQ</a></li>
              </ul>
            </li>
            <li><a href="<?= $base_url ?>ofbiz-demos.html" class="firstLevel<?php if (basename($page_name) == 'ofbiz-demos.tpl.php'):?> active<?php endif;?>">Demos</a></li>
            <li><a href="<?= $base_url ?>download.html" class="firstLevel<?php if (basename($page_name) == 'download.tpl.php'):?> active<?php endif;?>">Download</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</header>
<!-- header -->

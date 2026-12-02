<?php //Variable declarations for region templates
  $head_title = '<title>The Apache OFBiz&reg; Project - Frequently Asked Questions</title>';
?>

  <!-- page content -->
  <section id="content" class="faq">
    <header class="headerPage">
      <div class="container clearfix">
        <div class="row">
          <h1 class="span8"><span>Frequently Asked </span>Questions</h1>
          <div class="span4" id="navTrail"> <a href="<?= $base_url ?>index.html" class="homeLink">home</a><span>/</span><a href="">community</a><span>/</span><span class="current">faq</span> </div>
        </div>
      </div>
    </header>
    <div class="slice clearfix">
      <div class="container">
        <div class="row">
          <aside class="span4" id="sidebar">
            <section id="widgetArea">
              <h3>Answers to common questions <br />
                about Apache OFBiz</h3>
              <p>Please take a look at our FAQs</p>
            </section>
          </aside>
          <div class="span8">
            <div class="accordion" id="accordionFaq">
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq1"> <i class="icon-down-circle"></i> What is Apache OFBiz used for? </a> </div>
                <div id="faq1" class="accordion-body collapse in">
                  <div class="accordion-inner">
                    <p>Apache OFBiz is free, open source ERP software. Businesses use it to run orders, inventory, warehouses, purchasing, manufacturing, CRM and online stores in one system. Developers can also use it as a Java framework to build their own business applications.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq2"> <i class="icon-right-circle"></i> Is Apache OFBiz free? </a> </div>
                <div id="faq2" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Yes. It is open source under the <a href="https://www.apache.org/licenses/">Apache License 2.0</a>. You can use it, change it and run it at no cost, also for commercial work. There is no paid edition.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq3"> <i class="icon-right-circle"></i> How does OFBiz compare with other open source ERPs? </a> </div>
                <div id="faq3" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>OFBiz uses the Apache License, so you may change it and keep your changes private. Every feature is free, with no paid edition. It is run by a volunteer community at the Apache Software Foundation, not by one company. To compare features, try the <a href="<?= $base_url ?>ofbiz-demos.html">online demo</a> with your own business tasks.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq4"> <i class="icon-right-circle"></i> Is there a demo I can try? </a> </div>
                <div id="faq4" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Yes. The <a href="<?= $base_url ?>ofbiz-demos.html">Demos page</a> has a demo for the stable release 24.09 and one for trunk. Log in as admin with the password ofbiz.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq5"> <i class="icon-right-circle"></i> How do I install OFBiz? </a> </div>
                <div id="faq5" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p><a href="<?= $base_url ?>download.html">Download a release</a>, or get the source from Git. Install the Java Development Kit: version 17 for release 24.09, or version 25 for trunk. Then run <code>./gradlew cleanAll loadAll</code> to load the demo data, and <code>./gradlew ofbiz</code> to start. Open https://localhost:8443/ordermgr and log in as admin with the password ofbiz.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq6"> <i class="icon-right-circle"></i> Can OFBiz run manufacturing and MRP? </a> </div>
                <div id="faq6" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Yes. It handles bills of material, routings, production runs and MRP. MRP (material requirements planning) works out what to make or buy, and when. See the <a href="<?= $base_url ?>manufacturing.html">Manufacturing page</a> and its step-by-step guides.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq7"> <i class="icon-right-circle"></i> Does OFBiz support stock counts? </a> </div>
                <div id="faq7" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Yes. You count the stock in a location and enter the real quantity. OFBiz records the difference and the reason. Guide: <a href="https://cwiki.apache.org/confluence/pages/viewpage.action?pageId=467436231">Count Stock and Adjust Quantities</a>.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq8"> <i class="icon-right-circle"></i> Can OFBiz handle different units of measure? </a> </div>
                <div id="faq8" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Each product is stocked in one unit, such as pieces. A supplier's price can use its own unit, such as boxes. Converting stock between units is limited today, and the user list discussed this in 2026.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq9"> <i class="icon-right-circle"></i> Does OFBiz have a REST API? </a> </div>
                <div id="faq9" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Yes. The rest-api plugin is part of release 24.09 and trunk. It publishes OFBiz services as REST endpoints. OFBiz can also expose services through SOAP.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq10"> <i class="icon-right-circle"></i> Which databases does OFBiz support? </a> </div>
                <div id="faq10" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>OFBiz comes with an embedded database for trying it out. For real use, most people choose PostgreSQL or MySQL. Settings for Oracle, Microsoft SQL Server and others are also included.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq11"> <i class="icon-right-circle"></i> How many users can OFBiz handle? </a> </div>
                <div id="faq11" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>There is no fixed limit, and the project publishes no benchmark. The number depends on your server, your database and your changes. Several OFBiz servers can share one database. A setting called distributed cache clear keeps their caches in step.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq12"> <i class="icon-right-circle"></i> How do I move my data into OFBiz? </a> </div>
                <div id="faq12" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Prepare your data as XML files. Then load them from the Webtools application, or from the command line with <code>--load-data file=&lt;path&gt;</code>. For stock you already hold, receive it into a warehouse without a purchase order.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq13"> <i class="icon-right-circle"></i> Does OFBiz support several companies in one installation? </a> </div>
                <div id="faq13" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Yes. Multi-tenant mode gives each tenant its own database. It is off by default (<code>multitenant=N</code> in <code>general.properties</code>).</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq14"> <i class="icon-right-circle"></i> How does OFBiz handle security problems? </a> </div>
                <div id="faq14" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Report a security problem privately to security@ofbiz.apache.org, not on public lists. The project fixes it, releases a new version, and publishes a CVE notice. CVE is the public ID for a known security problem. The <a href="<?= $base_url ?>security.html">Security page</a> lists past notices.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq15"> <i class="icon-right-circle"></i> Who owns Apache OFBiz? </a> </div>
                <div id="faq15" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Apache OFBiz is a project that is part of the Apache Software Foundation (ASF). The ASF is a charitable foundation that produces software for the public good.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq16"> <i class="icon-right-circle"></i> Who maintains and updates Apache OFBiz? </a> </div>
                <div id="faq16" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>Apache OFBiz is maintained by its community. The community works together to identify and resolve any bugs or issues found. The changes are updated and if required backported to previous releases.</p>
                  </div>
                </div>
              </div>
              <div class="accordion-group">
                <div class="accordion-heading"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionFaq" href="#faq17"> <i class="icon-right-circle"></i> How do I hire Apache OFBiz developers? </a> </div>
                <div id="faq17" class="accordion-body collapse">
                  <div class="accordion-inner">
                    <p>The <a href="https://cwiki.apache.org/confluence/display/OFBIZ/Apache+OFBiz+Service+Providers">service providers list</a> names companies and people who build, set up and support OFBiz. You can also ask on the <a href="<?= $base_url ?>mailing-lists.html">user mailing list</a>.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- page content -->


 


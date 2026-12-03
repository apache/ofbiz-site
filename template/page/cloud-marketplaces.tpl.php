<?php //Variable declarations for region templates
  $head_title = '<title>Apache OFBiz on Cloud Marketplaces: A Guide for Providers</title>';
  $head_description = 'How OFBiz developers and service providers can offer Apache OFBiz on AWS Marketplace and other cloud marketplaces.';
?>

  <section id="content" class="fullWidth">
    <header class="headerPage">
      <div class="container clearfix">
        <div class="row">
          <h1 class="span8">Apache OFBiz on Cloud Marketplaces: A Guide for Providers</h1>
          <div class="span4" id="navTrail"> <a href="<?= $base_url ?>index.html" class="homeLink">home</a><span>/</span><a href="">Community</a><span>/</span><span class="current">Cloud Marketplaces</span> </div>
        </div>
      </div>
    </header>
    <section class="slice clearfix">
      <div class="container">
        <div class="row">
          <div class="span10">
            <p>Cloud marketplaces are online stores run by cloud companies. Businesses use them to find software and start it in their own cloud account.</p>
            <p>This page shows OFBiz developers and service providers how to offer Apache OFBiz there. Individuals and companies can both use it.</p>
            <p>The Apache OFBiz project does not sell OFBiz and does not endorse any listing. It does not favor any cloud company. Each listing belongs to the person or company who creates it.</p>

            <h2>What you can offer</h2>
            <div class="divider"><span></span></div>
            <table class="table table-bordered">
              <thead><tr><th>What you offer</th><th>Name you may use</th><th>Example</th></tr></thead>
              <tbody>
                <tr><td>The official OFBiz container image, unchanged</td><td>Apache OFBiz</td><td>Apache OFBiz 24.09.09</td></tr>
                <tr><td>Your own product built on OFBiz</td><td>Your own name, plus "Powered by Apache OFBiz"</td><td>"Acme Retail Suite, Powered by Apache OFBiz"</td></tr>
                <tr><td>Services</td><td>Your own name, plus "for Apache OFBiz"</td><td>"Setup and support services for Apache OFBiz"</td></tr>
              </tbody>
            </table>
            <p>Rules for every listing, from the <a href="https://www.apache.org/foundation/marks/">Apache trademark policy</a>:</p>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> Always write "Apache OFBiz" in full the first time.</li>
              <li><i class="icon-pin"></i> Link "Apache OFBiz" to <a href="https://ofbiz.apache.org">https://ofbiz.apache.org</a>.</li>
              <li><i class="icon-pin"></i> Add this line on the same page: "Apache OFBiz, Apache and the OFBiz logo are trademarks of The Apache Software Foundation."</li>
              <li><i class="icon-pin"></i> Do not suggest that the ASF or the OFBiz project endorses you.</li>
              <li><i class="icon-pin"></i> A changed version of OFBiz needs your own product name. The name "Apache OFBiz" is for unchanged releases only. See the <a href="https://www.apache.org/foundation/marks/downstream.html">Downstream Distribution Branding Policy</a>.</li>
            </ul>

            <h2>The official container images</h2>
            <div class="divider"><span></span></div>
            <p>A container image is a ready-to-run package of OFBiz. The project publishes one for each release at <code>ghcr.io/apache/ofbiz</code>.</p>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> <code>24.09.09</code> is the plain release.</li>
              <li><i class="icon-pin"></i> <code>24.09.09-plugins</code> includes the official plugins.</li>
              <li><i class="icon-pin"></i> <code>24.09.09-preloaddemo</code> includes demo data. Use it for demos only.</li>
            </ul>
            <p>Before you list an image, check two things:</p>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> Set the admin password at launch with <code>OFBIZ_ADMIN_PASSWORD</code>. If it is not set, the image uses the default password "ofbiz".</li>
              <li><i class="icon-pin"></i> Do not list the demo data image for real use. Its demo users have known passwords.</li>
            </ul>

            <h2>Cloud marketplaces</h2>
            <div class="divider"><span></span></div>
            <table class="table table-bordered">
              <thead><tr><th>Marketplace</th><th>Guide</th></tr></thead>
              <tbody>
                <tr><td>AWS Marketplace</td><td><a href="#aws">See below</a></td></tr>
                <tr><td>Microsoft Azure Marketplace</td><td>Not written yet</td></tr>
                <tr><td>Google Cloud Marketplace</td><td>Not written yet</td></tr>
                <tr><td>Oracle Cloud Marketplace</td><td>Not written yet</td></tr>
                <tr><td>DigitalOcean Marketplace</td><td>Not written yet</td></tr>
                <tr><td>Akamai (Linode) Marketplace</td><td>Not written yet</td></tr>
              </tbody>
            </table>
            <p>Want to write a guide for another marketplace? Post on the <a href="<?= $base_url ?>mailing-lists.html">dev mailing list</a>.</p>

            <h2 id="aws">AWS Marketplace</h2>
            <div class="divider"><span></span></div>
            <h3>1. Register as a seller</h3>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> Use an AWS account and sign in to AWS Partner Central.</li>
              <li><i class="icon-pin"></i> Individuals, consultants and companies can all register.</li>
              <li><i class="icon-pin"></i> A free listing needs only a public seller profile.</li>
              <li><i class="icon-pin"></i> A paid listing also needs tax details, bank details and bank checks.</li>
              <li><i class="icon-pin"></i> See <a href="https://docs.aws.amazon.com/marketplace/latest/userguide/seller-registration-process.html">Registering as a seller</a>.</li>
            </ul>
            <h3>2. Create the product</h3>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> In Partner Central, open Products and services, and choose Create product.</li>
              <li><i class="icon-pin"></i> Choose Software, then Container, then AWS Marketplace Containers.</li>
              <li><i class="icon-pin"></i> Enter the product name. Follow the naming rules above.</li>
            </ul>
            <h3>3. Add the listing details</h3>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> Write a short description, add the categories, and link the usage instructions.</li>
              <li><i class="icon-pin"></i> Good categories for OFBiz are ERP, inventory, order management and e-commerce.</li>
            </ul>
            <h3>4. Upload the image</h3>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> AWS creates image repositories for your product. You must deliver the image from those repositories.</li>
              <li><i class="icon-pin"></i> Pull the official OFBiz image. Push it to your AWS repository with the AWS command line tool and Docker.</li>
              <li><i class="icon-pin"></i> Add it as the first version, with a template that starts it on Amazon ECS or Amazon EKS.</li>
              <li><i class="icon-pin"></i> The template must ask the buyer for the admin password.</li>
            </ul>
            <h3>5. Set the price</h3>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> Choose free, bring your own license, or paid.</li>
              <li><i class="icon-pin"></i> A free listing, with paid support offered separately, is a common choice.</li>
            </ul>
            <h3>6. Test and publish</h3>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> The product starts as Limited. Only you and your test accounts can see it.</li>
              <li><i class="icon-pin"></i> Test it, then choose Publish and Submit for review.</li>
              <li><i class="icon-pin"></i> AWS says the review usually takes 3 to 5 business days.</li>
            </ul>
            <h3>AWS rules to know</h3>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> AWS scans the image. It must have no known security problems and no software past its end of life.</li>
              <li><i class="icon-pin"></i> It must not contain fixed passwords. This is why the admin password is set at launch.</li>
              <li><i class="icon-pin"></i> AWS prefers images that do not run as the root user. The official OFBiz image already runs as the user <code>ofbiz</code>.</li>
              <li><i class="icon-pin"></i> See <a href="https://docs.aws.amazon.com/marketplace/latest/userguide/container-product-policies.html">Container product requirements</a>.</li>
            </ul>

            <h2>Keep your listing current</h2>
            <div class="divider"><span></span></div>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> Add a new version for each OFBiz release. Act fast on security releases.</li>
              <li><i class="icon-pin"></i> Follow the <a href="<?= $base_url ?>security.html">OFBiz security page</a> and the announce mailing list.</li>
            </ul>

            <h2>Tell the community</h2>
            <div class="divider"><span></span></div>
            <ul class="iconsList">
              <li><i class="icon-pin"></i> Add your company to the <a href="https://cwiki.apache.org/confluence/display/OFBIZ/Apache+OFBiz+Service+Providers">service providers list</a>.</li>
              <li><i class="icon-pin"></i> Share what you learn on the dev mailing list, and help improve this guide.</li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </section>

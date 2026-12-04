<?php //Variable declarations for region templates
  $head_title = '<title>The Apache OFBiz&reg; Project - Release Notes 24.09.09</title>';
?>
 <!-- page content -->
 <section id="content" class="fullWidth">
    <header class="headerPage">
      <div class="container clearfix">
        <div class="row">
          <h1 class="span8">Release Notes 24.09.09</h1>
           <div class="span4" id="navTrail">
               <a href="<?= $base_url ?>index.html" class="homeLink">home</a>
               <span>/</span>
               <a href="<?= $base_url ?>download.html">Download</a>
               <span>/</span><span class="current">Release Notes 24.09.09</span>
           </div>
      </div>
      </div>
    </header>
  <section id="content" class="features" >
  <div class="slice clearfix">
      <div class="container">
<div class="row">
  <div>
  <p>Apache OFBiz&reg; 24.09.09, released in December 2026, is the ninth release of the 24.09 series, which has been feature-frozen since September 2024, receiving only bug fixes.</p>

<h2>Security fixes</h2>
<ul>
<li>Fixed: Check condition field names even when no delegator is passed in <a href="https://github.com/apache/ofbiz-framework/pull/2549">#2549</a></li>
<li>Improved: Check condition field names in null comparisons too in <a href="https://github.com/apache/ofbiz-framework/pull/2664">#2664</a></li>
<li>Fixed: Missing permission checks on catalog image uploads in <a href="https://github.com/apache/ofbiz-framework/pull/2598">#2598</a></li>
<li>Fixed: Missing permission checks on timesheet and time entry services in <a href="https://github.com/apache/ofbiz-framework/pull/2600">#2600</a></li>
<li>Improved: Give the project admin group WORKEFFORTMGR create, update and delete in <a href="https://github.com/apache/ofbiz-plugins/pull/512">#512</a></li>
<li>Fixed: Missing permission checks on return adjustment update services in <a href="https://github.com/apache/ofbiz-framework/pull/2590">#2590</a></li>
<li>Fixed: Portal page values evaluated as expressions in menus, and missing ownership check on updatePortalPage in <a href="https://github.com/apache/ofbiz-framework/pull/2596">#2596</a></li>
<li>Improved: Reject compile-time annotations and dynamic-dispatch escapes in sandboxed Groovy in <a href="https://github.com/apache/ofbiz-framework/pull/2666">#2666</a></li>
<li>Fixed: Restore the delete permission check in deleteWorkEffort and duplicateWorkEffort in <a href="https://github.com/apache/ofbiz-framework/pull/2601">#2601</a></li>
<li>Fixed: Missing permission checks on payment authorize, capture, release and refund services in <a href="https://github.com/apache/ofbiz-framework/pull/2604">#2604</a></li>
<li>Fixed: Missing permission check and path validation in the image frame services in <a href="https://github.com/apache/ofbiz-framework/pull/2608">#2608</a></li>
<li>Fixed: Missing permission check on createServiceCredit and createFinAccountAndCredit in <a href="https://github.com/apache/ofbiz-framework/pull/2611">#2611</a></li>
<li>Improved: Validate widget screen locations before they are resolved and rendered in <a href="https://github.com/apache/ofbiz-framework/pull/2683">#2683</a></li>
<li>Improved: Validate the survey template location before it is resolved and rendered in <a href="https://github.com/apache/ofbiz-framework/pull/2689">#2689</a></li>
<li>Fixed: Ecommerce demo surveys no longer render since the survey template location check (OFBIZ-13888) in <a href="https://github.com/apache/ofbiz-plugins/pull/562">#562</a></li>
<li>Improved: Read the training approval status as data in the approvals form and require permissions on the training services in <a href="https://github.com/apache/ofbiz-framework/pull/2692">#2692</a></li>
<li>Improved: Read use-when context values directly in widget conditions (OFBIZ-13869) in <a href="https://github.com/apache/ofbiz-framework/pull/2697">#2697</a></li>
<li>Improved: Read use-when context values directly in widget conditions (OFBIZ-13869) in <a href="https://github.com/apache/ofbiz-plugins/pull/547">#547</a></li>
<li>Improved: Restrict management and loading of mime type HTML templates in <a href="https://github.com/apache/ofbiz-framework/pull/2699">#2699</a></li>
<li>Improved: Require a permission to change product features and store descriptions as data in <a href="https://github.com/apache/ofbiz-framework/pull/2701">#2701</a></li>
<li>Improved: Verify the single sign-on user before completing a Tomcat SSO login in <a href="https://github.com/apache/ofbiz-framework/pull/2703">#2703</a></li>
<li>Improved: Ignore view parameters that do not fit in one path segment in <a href="https://github.com/apache/ofbiz-framework/pull/2711">#2711</a></li>
<li>Improved: Render ecommerce forum and blog content only from its forum or blog in <a href="https://github.com/apache/ofbiz-plugins/pull/552">#552</a></li>
<li>Improved: Verify payment method, financial account and billing account ownership during checkout in <a href="https://github.com/apache/ofbiz-framework/pull/2724">#2724</a></li>
<li>Improved: Require image management permissions for the image management services in <a href="https://github.com/apache/ofbiz-framework/pull/2734">#2734</a></li>
<li>Improved: Check image management permission in setDefaultImage in <a href="https://github.com/apache/ofbiz-framework/pull/2660">#2660</a></li>
<li>Improved: Require the general ledger permission on the party GL account services in <a href="https://github.com/apache/ofbiz-framework/pull/2739">#2739</a></li>
<li>Improved: Require the general ledger permission to create GL account mappings in <a href="https://github.com/apache/ofbiz-framework/pull/2740">#2740</a></li>
<li>Improved: Require the financial account permission to update or delete financial account roles in <a href="https://github.com/apache/ofbiz-framework/pull/2741">#2741</a></li>
<li>Improved: Require the financial account permission to expire a financial account authorization in <a href="https://github.com/apache/ofbiz-framework/pull/2742">#2742</a></li>
<li>Improved: Verify WorldPay notifications before updating the order in <a href="https://github.com/apache/ofbiz-framework/pull/2770">#2770</a></li>
<li>Improved: Verify PayPal notifications before updating the order in <a href="https://github.com/apache/ofbiz-framework/pull/2774">#2774</a></li>
<li>Improved: Check payment method and address ownership when setting a payment method address in <a href="https://github.com/apache/ofbiz-framework/pull/2766">#2766</a></li>
<li>Improved: Require the customer request permission on more customer request services in <a href="https://github.com/apache/ofbiz-framework/pull/2763">#2763</a></li>
<li>Improved: Check permissions when updating, approving or deleting a requirement in <a href="https://github.com/apache/ofbiz-framework/pull/2784">#2784</a></li>
<li>Improved: Check manufacturing permissions on production run services in <a href="https://github.com/apache/ofbiz-framework/pull/2788">#2788</a></li>
<li>Improved: Check both work efforts when authorizing a work effort association in <a href="https://github.com/apache/ofbiz-framework/pull/2782">#2782</a></li>
<li>Improved: Keep password-reset sessions on the reset requests' own views in <a href="https://github.com/apache/ofbiz-framework/pull/2793">#2793</a></li>
<li>Improved: Require the send-confirmation permission to email order confirmations in <a href="https://github.com/apache/ofbiz-framework/pull/2796">#2796</a></li>
</ul>

<h2>Security hardening</h2>
<ul>
<li>Improved: Match SVG link attributes by local name in SecuredUpload in <a href="https://github.com/apache/ofbiz-framework/pull/2545">#2545</a></li>
</ul>

<h2>Bug fixes</h2>
<ul>
<li>Fixed: java.util.logging output bypasses Log4j 2 (OFBIZ-13722) in <a href="https://github.com/apache/ofbiz-framework/pull/2415">#2415</a></li>
<li>Fixed: Apply the SVG content check to all upload file types in SecuredUpload (OFBIZ-13724) in <a href="https://github.com/apache/ofbiz-framework/pull/2419">#2419</a></li>
<li>Fixed: Add missing permission checks to order ship-group and return-adjustment services (OFBIZ-13710) in <a href="https://github.com/apache/ofbiz-framework/pull/2438">#2438</a></li>
<li>Fixed: Add a missing permission check to the party-linking service (OFBIZ-13711) in <a href="https://github.com/apache/ofbiz-framework/pull/2439">#2439</a></li>
<li>Fixed: Add missing permission checks to GL account mapping, invoice and payment-group services (OFBIZ-13713) in <a href="https://github.com/apache/ofbiz-framework/pull/2440">#2440</a></li>
<li>Fixed: Add missing permission checks to product costing, catalog and shipment-method services (OFBIZ-13715) in <a href="https://github.com/apache/ofbiz-framework/pull/2441">#2441</a></li>
<li>Fixed: Add missing permission checks to order CustRequest, Quote and Requirement services (OFBIZ-13718) in <a href="https://github.com/apache/ofbiz-framework/pull/2442">#2442</a></li>
<li>Fixed: Run internal createCustRequestItem calls as the system user (OFBIZ-13718) in <a href="https://github.com/apache/ofbiz-framework/pull/2459">#2459</a></li>
<li>Fixed: Regressions in ShipmentReceiptServices.groovy and ProductFeatureServicesScript.groovy (OFBIZ-13703) in <a href="https://github.com/apache/ofbiz-framework/pull/2451">#2451</a></li>
<li>Fixed: getPartyAccountingPreferences lets parent organizations override child values; createFuturePeriod misses an import (OFBIZ-13704) in <a href="https://github.com/apache/ofbiz-framework/pull/2452">#2452</a></li>
<li>Fixed: Multiple regressions in FixedAssetServices.groovy (maintenance and depreciation services) (OFBIZ-13705) in <a href="https://github.com/apache/ofbiz-framework/pull/2453">#2453</a></li>
<li>Fixed: Party invitation permission and status handling and the createLead phone extension (OFBIZ-13706) in <a href="https://github.com/apache/ofbiz-framework/pull/2454">#2454</a></li>
<li>Fixed: Regressions in CheckoutServices, RequirementServicesScript and OrderDeliveryServices (OFBIZ-13707) in <a href="https://github.com/apache/ofbiz-framework/pull/2455">#2455</a></li>
<li>Fixed: attachUploadToDataResource wipes DataResource.mimeTypeId when the upload has no content type (OFBIZ-13708) in <a href="https://github.com/apache/ofbiz-framework/pull/2456">#2456</a></li>
<li>Fixed: getSystemInfoStatus counts completed communication event roles as open (OFBIZ-13709) in <a href="https://github.com/apache/ofbiz-framework/pull/2457">#2457</a></li>
<li>Fixed: Blob fields cannot be stored or read on PostgreSQL (OFBIZ-13741) in <a href="https://github.com/apache/ofbiz-framework/pull/2466">#2466</a></li>
<li>Fixed: Pull requests whose body is edited right after they are opened get no labels (OFBIZ-13696) in <a href="https://github.com/apache/ofbiz-framework/pull/2473">#2473</a></li>
<li>Fixed: Grid or form extending a missing parent in the same file fails with a NullPointerException (OFBIZ-13765) in <a href="https://github.com/apache/ofbiz-framework/pull/2481">#2481</a></li>
<li>Fixed: Field groups inherited through form extends still render with the parent form (OFBIZ-13766) in <a href="https://github.com/apache/ofbiz-framework/pull/2484">#2484</a></li>
<li>Fixed: Menu items inherited through menu extends are renamed, so they can't be overridden or selected (OFBIZ-13767) in <a href="https://github.com/apache/ofbiz-framework/pull/2488">#2488</a></li>
<li>Fixed: Menu-item actions are never loaded (OFBIZ-13768) in <a href="https://github.com/apache/ofbiz-framework/pull/2490">#2490</a></li>
<li>Fixed: Form fields inherited through form extends lose their ignore-when (OFBIZ-13769) in <a href="https://github.com/apache/ofbiz-framework/pull/2492">#2492</a></li>
<li>Fixed: RecordIterator leaves the URL stream open when it cannot be created, and drops the cause (OFBIZ-13770) in <a href="https://github.com/apache/ofbiz-framework/pull/2495">#2495</a></li>
<li>Fixed: FlexibleServletAccessor.hashCode throws a NullPointerException when the name is null (OFBIZ-13771) in <a href="https://github.com/apache/ofbiz-framework/pull/2497">#2497</a></li>
<li>Fixed: Artifact Info graph loses or corrupts references when artifacts are loaded in parallel (OFBIZ-13772) in <a href="https://github.com/apache/ofbiz-framework/pull/2501">#2501</a></li>
<li>Fixed: Configurable product selections leak between shopping carts through the product config cache (OFBIZ-13773) in <a href="https://github.com/apache/ofbiz-framework/pull/2503">#2503</a></li>
<li>Fixed: ProductConfigWrapper fails with a NullPointerException after the session is restored (OFBIZ-13774) in <a href="https://github.com/apache/ofbiz-framework/pull/2506">#2506</a></li>
<li>Fixed: Copying a deserialized GenericValue fails with "observable cannot be null" (OFBIZ-13775) in <a href="https://github.com/apache/ofbiz-framework/pull/2508">#2508</a></li>
<li>Fixed: JmsListenerFactory.getInstance starts a second loader thread when two dispatchers are created concurrently (OFBIZ-13777) in <a href="https://github.com/apache/ofbiz-framework/pull/2512">#2512</a></li>
<li>Fixed: TemporalExpression.compareTo drops members of a Union or Intersection that share a sequence (OFBIZ-13778) in <a href="https://github.com/apache/ofbiz-framework/pull/2515">#2515</a></li>
<li>Fixed: TemporalExpressionWorker overflows the stack on a cycle in TemporalExpressionAssoc (OFBIZ-13779) in <a href="https://github.com/apache/ofbiz-framework/pull/2516">#2516</a></li>
<li>Fixed: DispatchContext without a dispatcher caches an empty service map (OFBIZ-13780) in <a href="https://github.com/apache/ofbiz-framework/pull/2527">#2527</a></li>
<li>Fixed: ModelService copy constructor shares the cached service's parameter map and drops required-permissions and notifications (OFBIZ-13781) in <a href="https://github.com/apache/ofbiz-framework/pull/2529">#2529</a></li>
<li>Fixed: ModelParam copy constructor drops nested attributes and shares the validator list (OFBIZ-13782) in <a href="https://github.com/apache/ofbiz-framework/pull/2530">#2530</a></li>
<li>Fixed: performFind with a dynamicViewEntity fails on a tenant delegator (OFBIZ-13783) in <a href="https://github.com/apache/ofbiz-framework/pull/2534">#2534</a></li>
<li>Fixed: ModelGroupReader publishes its entity-group map before it is filled (OFBIZ-13784) in <a href="https://github.com/apache/ofbiz-framework/pull/2539">#2539</a></li>
<li>Fixed: Saving portlet attributes fails because setPortalPortletAttributes also stores request and servlet attributes (OFBIZ-13802) in <a href="https://github.com/apache/ofbiz-framework/pull/2564">#2564</a></li>
<li>Fixed: Docker images keep a stale JDK because Dependabot never refreshes the eclipse-temurin digest (OFBIZ-13804) in <a href="https://github.com/apache/ofbiz-framework/pull/2568">#2568</a></li>
<li>Fixed: Ecommerce pages fail to render links when OFBiz runs with a port offset (OFBIZ-13806) in <a href="https://github.com/apache/ofbiz-framework/pull/2576">#2576</a></li>
<li>Fixed: One JobSandbox row with sub-millisecond runTime stalls the whole job poller (OFBIZ-13808) in <a href="https://github.com/apache/ofbiz-framework/pull/2579">#2579</a></li>
<li>Fixed: ListProductTag updates every row regardless of the select checkbox (OFBIZ-13810) in <a href="https://github.com/apache/ofbiz-framework/pull/2582">#2582</a></li>
<li>Fixed: SecuredUpload.isValidFile throws instead of rejecting a malformed CSV file (OFBIZ-13813) in <a href="https://github.com/apache/ofbiz-framework/pull/2594">#2594</a></li>
<li>Fixed: Check the entity sync permission in the offline and store sync services (OFBIZ-13822) in <a href="https://github.com/apache/ofbiz-framework/pull/2614">#2614</a></li>
<li>Fixed: SecuredUpload rejects some allowed audio and video formats because their detected MIME types are missing (OFBIZ-13830) in <a href="https://github.com/apache/ofbiz-framework/pull/2628">#2628</a></li>
<li>Fixed: Cross-subdomain sessions do not set the session cookie domain (OFBIZ-13836) in <a href="https://github.com/apache/ofbiz-framework/pull/2641">#2641</a></li>
<li>Fixed: Restrict FORM_COMBINED data resource rendering to deployed form definitions (OFBIZ-13839) in <a href="https://github.com/apache/ofbiz-framework/pull/2644">#2644</a></li>
<li>Fixed: Do not trust the RMI certificate for all outbound TLS connections (OFBIZ-13844) in <a href="https://github.com/apache/ofbiz-framework/pull/2649">#2649</a></li>
<li>Fixed: RecurrenceRule throws NullPointerException when the interval is empty (OFBIZ-13849) in <a href="https://github.com/apache/ofbiz-framework/pull/2654">#2654</a></li>
<li>Fixed: Uploads whose MIME type has no file extension mapping are checked as .tmp files (OFBIZ-13847) in <a href="https://github.com/apache/ofbiz-framework/pull/2657">#2657</a></li>
<li>Fixed: sendTelecomMessage never stores the gateway response (OFBIZ-13848) in <a href="https://github.com/apache/ofbiz-framework/pull/2658">#2658</a></li>
<li>Fixed: Persisted job stays SERVICE_RUNNING forever when its next run cannot be computed (OFBIZ-13850) in <a href="https://github.com/apache/ofbiz-framework/pull/2662">#2662</a></li>
<li>Fixed: Answer CMS publish points that have nothing to render as not found (OFBIZ-13859) in <a href="https://github.com/apache/ofbiz-framework/pull/2675">#2675</a></li>
<li>Fixed: Item group numbering when loading an order into a cart (OFBIZ-13861) in <a href="https://github.com/apache/ofbiz-framework/pull/2679">#2679</a></li>
<li>Fixed: SecuredUpload validators deleting files they did not create in <a href="https://github.com/apache/ofbiz-framework/pull/2677">#2677</a></li>
<li>Fixed: JMS listeners fail to close cleanly and keep reconnecting after shutdown (OFBIZ-13864) in <a href="https://github.com/apache/ofbiz-framework/pull/2686">#2686</a></li>
<li>Fixed: Remove error after test rollback (OFBIZ-13172) in <a href="https://github.com/apache/ofbiz-framework/pull/2687">#2687</a></li>
<li>Fixed: Receiving the last item of a return without a shipment fails with a NullPointerException (OFBIZ-13868) in <a href="https://github.com/apache/ofbiz-framework/pull/2696">#2696</a></li>
<li>Fixed: Configurable product page in order entry shows an error instead of the question description (OFBIZ-13877) in <a href="https://github.com/apache/ofbiz-framework/pull/2721">#2721</a></li>
<li>Fixed: Broken includes and links of the generated documentation (OFBIZ-13879) in <a href="https://github.com/apache/ofbiz-framework/pull/2728">#2728</a></li>
<li>Fixed: Content templates stored as text fail to render (OFBIZ-13878) in <a href="https://github.com/apache/ofbiz-framework/pull/2730">#2730</a></li>
<li>Fixed: Fields with allow-html="safe" reject plain text containing =, +, &amp; or similar characters (OFBIZ-13882) in <a href="https://github.com/apache/ofbiz-framework/pull/2754">#2754</a></li>
<li>Fixed: Recurring jobs whose start time has milliseconds can run twice at the start (OFBIZ-13885) in <a href="https://github.com/apache/ofbiz-framework/pull/2757">#2757</a></li>
<li>Fixed: Correct the LICENSE entries for the input mask and timezones files (OFBIZ-13887) in <a href="https://github.com/apache/ofbiz-framework/pull/2760">#2760</a></li>
<li>Fixed: Show the images of the manuals in their PDF version (OFBIZ-13894) in <a href="https://github.com/apache/ofbiz-framework/pull/2779">#2779</a></li>
<li>Fixed: Link public images through the img request where the webapp has one (OFBIZ-13896) in <a href="https://github.com/apache/ofbiz-framework/pull/2798">#2798</a></li>
<li>Fixed: Allow the ADMIN and APPROVE actions on permission services (OFBIZ-13901) in <a href="https://github.com/apache/ofbiz-framework/pull/2806">#2806</a></li>
<li>Fixed: Stop logging the user login when creating a customer (OFBIZ-13903) in <a href="https://github.com/apache/ofbiz-framework/pull/2808">#2808</a></li>
<li>Fixed: Guest auto-save cart fails because the shopping list services need a userLogin (OFBIZ-13907) in <a href="https://github.com/apache/ofbiz-framework/pull/2812">#2812</a></li>
<li>Fixed: Keep the JobPoller running when polling throws an unexpected exception (OFBIZ-9507) in <a href="https://github.com/apache/ofbiz-framework/pull/2818">#2818</a></li>
<li>Fixed: Remove the unreachable restlet Maven repository from the build in <a href="https://github.com/apache/ofbiz-framework/pull/2822">#2822</a></li>
<li>Fixed: Scrum billing test relies on a copied service skipping its required permissions (OFBIZ-13781) in <a href="https://github.com/apache/ofbiz-plugins/pull/488">#488</a></li>
<li>Fixed: Ecommerce content search never finds anything because the Lucene content index has wrong site terms (OFBIZ-13805) in <a href="https://github.com/apache/ofbiz-plugins/pull/508">#508</a></li>
<li>Fixed: Content search feature filter never matches most product feature ids (OFBIZ-13811) in <a href="https://github.com/apache/ofbiz-plugins/pull/510">#510</a></li>
<li>Fixed: Stop giving LDAP users full admin rights by default (OFBIZ-13835) in <a href="https://github.com/apache/ofbiz-plugins/pull/532">#532</a></li>
<li>Fixed: Harden the passport GitHub login (OFBIZ-13837) in <a href="https://github.com/apache/ofbiz-plugins/pull/534">#534</a></li>
<li>Fixed: Keep the data resource of the demo store policies content (OFBIZ-13859) in <a href="https://github.com/apache/ofbiz-plugins/pull/543">#543</a></li>
<li>Fixed: Plugin documentation includes unresolved in the user manual (OFBIZ-13879) in <a href="https://github.com/apache/ofbiz-plugins/pull/555">#555</a></li>
<li>Fixed: Correct the LICENSE entries for removed and bundled files (OFBIZ-13887) in <a href="https://github.com/apache/ofbiz-plugins/pull/560">#560</a></li>
<li>Fixed: Show the images of the plugins manuals in their PDF version (OFBIZ-13894) in <a href="https://github.com/apache/ofbiz-plugins/pull/565">#565</a></li>
<li>Fixed: Stop logging passwords and user logins in the customer events (OFBIZ-13903) in <a href="https://github.com/apache/ofbiz-plugins/pull/572">#572</a></li>
<li>Fixed: Send the webapp path with the contact list forms on the profile page (OFBIZ-10386) in <a href="https://github.com/apache/ofbiz-plugins/pull/576">#576</a></li>
</ul>

<h2>Improvements</h2>
<ul>
<li>Improved: Finetune GitHub actions to spare some execution time in <a href="https://github.com/apache/ofbiz-framework/pull/2393">#2393</a></li>
<li>Improved: Remove OFBizDynamicThresholdFilter (OFBIZ-13726) in <a href="https://github.com/apache/ofbiz-framework/pull/2427">#2427</a></li>
<li>Improved: Remove the Solr leftovers from the Docker example and the runtime indexes (OFBIZ-13729) in <a href="https://github.com/apache/ofbiz-framework/pull/2432">#2432</a></li>
<li>Improved: Backport various optimizations for GitHub Actions in <a href="https://github.com/apache/ofbiz-framework/pull/2443">#2443</a></li>
<li>Improved: Check the stored communication event in partyCommunicationEventPermissionCheck in <a href="https://github.com/apache/ofbiz-framework/pull/2592">#2592</a></li>
<li>Improved: Remove legacy webtools developer pages (OFBIZ-13817) in <a href="https://github.com/apache/ofbiz-framework/pull/2652">#2652</a></li>
<li>Improved: Require the marketing permission to remove a contact list in <a href="https://github.com/apache/ofbiz-framework/pull/2745">#2745</a></li>
<li>Improved: Require permissions on more accounting and catalog services in <a href="https://github.com/apache/ofbiz-framework/pull/2746">#2746</a></li>
<li>Improved: Check permissions on party, contact list and quote note updates in <a href="https://github.com/apache/ofbiz-framework/pull/2759">#2759</a></li>
<li>Improved: Check permissions when adding an order note or updating a work effort note in <a href="https://github.com/apache/ofbiz-framework/pull/2768">#2768</a></li>
<li>Improved: Keep product tags added from the store front pending moderation in <a href="https://github.com/apache/ofbiz-framework/pull/2777">#2777</a></li>
<li>Improved: Stop accepting JWTs of disabled accounts for single sign-on in <a href="https://github.com/apache/ofbiz-framework/pull/2786">#2786</a></li>
<li>Improved: Filter decorator overrides out of saved view parameters in <a href="https://github.com/apache/ofbiz-framework/pull/2791">#2791</a></li>
<li>Improved: Limit the asset maintenance party and catalog permission fallback to view (OFBIZ-13841) in <a href="https://github.com/apache/ofbiz-plugins/pull/536">#536</a></li>
<li>Improved: Stop accepting REST access tokens of disabled accounts in <a href="https://github.com/apache/ofbiz-plugins/pull/566">#566</a></li>
</ul>

<h2>Other changes</h2>
<ul>
<li>Improved: Prevent RFQ creation from an empty shopping list. (OFBIZ-11224) in <a href="https://github.com/apache/ofbiz-framework/pull/2253">#2253</a></li>
<li>Fixed: Log only the headers of REST requests and responses in verbose mode (OFBIZ-13722) in <a href="https://github.com/apache/ofbiz-plugins/pull/464">#464</a></li>
<li>Improved: Remove the solr plugin files left over after its move to the Attic (OFBIZ-13729) in <a href="https://github.com/apache/ofbiz-plugins/pull/469">#469</a></li>
<li>Fixed: Let scrum and projectmgr users keep working with customer requests (OFBIZ-13718) in <a href="https://github.com/apache/ofbiz-plugins/pull/479">#479</a></li>
<li>Add configuration for GitHub release notes generation in <a href="https://github.com/apache/ofbiz-plugins/pull/493">#493</a></li>
</ul>

</div>
</div>
</div>
</div>
</section>
</section>

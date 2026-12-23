# Plandalf for SPIP

Add a Buy button, inline Checkout or Deadline timer in an article. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/spip

Extract the [1.0.0 release ZIP](https://github.com/plandalf/spip-plandalf/releases/download/v1.0.0/plandalf-1.0.0.zip) into plugins/ so you have plugins/plandalf/paquet.xml. Activate Plandalf in SPIP plugin management. Requires PHP 8 or newer. Tested on SPIP 4.4.34 with PHP 8.4.19 and SQLite.

As webmaster, open ecrire/?exec=configurer_plandalf. Replace admin.plandalf.dev with your shop host ending in .plandalf.dev for Deadline timers. Live is the default. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

In the article editor, put the cursor in the body, expand Plandalf in the sidebar, choose an element, paste your Checkout link or slug or enter your Timer slug and click Insert. Save and publish. The last path segment of a link identifies the Checkout. You can also put a model on its own line.

    <plandalf_checkout|link=course|label=Join now|frame=modal|size=standard|align=center>
    <plandalf_embed|link=course>
    <plandalf_timer|timer=spring|frame=inline>

Invalid syntax can hide the element. Verify that the slug exists in your shop. The plugin makes no server requests. Visitors load https://HOST/js/plandalf-sdk.js asynchronously once on pages with elements or everywhere if enabled. For custom security policies see https://plandalf.com/docs/help/troubleshooting#csp.

Deactivate before deleting the folder. Clear SPIP's cache and remove unused models from article source. Settings remain for reuse. GPL-3.0-or-later. Run php84 tests/run.php and ./package.sh from the repository.

=== Surferfriends – Surf, Don't Scroll ===
Contributors: bonlifeschweiz
Tags: woocommerce, sales, engagement, animation, product showcase
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Surf, don't scroll! Animated characters fly over your products or videos automatically, made to keep visitors browsing longer.

== Description ==

For over 20 years we have been talking about surfing the internet, but really we search and scroll. Surferfriends brings back real surfing: easy and automatic. Characters fly over your products or videos, one after another. Visitors sit back and press ENTER when they like something.

This plugin connects your WordPress or WooCommerce shop to the Surferfriends service. You enter your licence key once, and the plugin adds the Surferfriends script to the public pages of your shop. It works with any theme.

**Features**

* Characters fly over the products of any shop page, automatically detected
* Also works on video galleries made of linked preview pictures (not on embedded video players)
* Visitors press ENTER to open the product or video shown
* You choose which characters your visitors see
* Your own logo can fly along as a character
* Available in 40+ languages
* No ads, no tracking cookies

**Requires a Surferfriends Shop Pro licence key.** Surferfriends is a paid online service (CHF 99 per year, one shop). You receive the licence key by e-mail after your purchase at [surferfriends.com](https://surferfriends.com/). Without a licence key the plugin does nothing.

== External services ==

This plugin loads a JavaScript file from the Surferfriends service and uses the service to check your licence. The animations and all of the product detection run in that script, which is provided and updated by the service.

**What is loaded:** `https://surferfriends.com/surferfriends.js`, on the public pages of your site, only when a licence key is entered in the plugin settings.

**What is sent, and when:** each time a visitor opens a page (at most about every 12 hours per visitor, the result is cached in the visitor's browser), the visitor's browser sends your licence key and your shop's domain name to `https://surferfriends.com/api/check.php` to check that the licence is valid. As with any web request, the visitor's IP address reaches the server and is stored briefly in the hosting provider's server logs. No names, e-mail addresses or visited products are sent.

**Stored in the visitor's browser (local storage):** the chosen character, products already seen and the last position. This stays in the browser and is not sent to the service.

The service is provided by Bonlife Schweiz, St. Gallen, Switzerland.

* Privacy policy: [https://surferfriends.com/privacy-en.html](https://surferfriends.com/privacy-en.html)
* Terms of service: [https://surferfriends.com/terms-en.html](https://surferfriends.com/terms-en.html)

As the shop operator, please mention Surferfriends in your own privacy policy.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the plugin through the Plugins screen in WordPress.
2. Activate the plugin.
3. Go to Settings > Surferfriends and enter your licence key (SF-XXXX-XXXX-XXXX-XXXX).
4. Optional: choose your characters and your logo at [surferfriends.com/einrichter.html](https://surferfriends.com/einrichter.html) and paste the code it shows into the licence key field. The plugin picks out your key and your figures.

== Frequently Asked Questions ==

= Where do I get a licence key? =

At [surferfriends.com](https://surferfriends.com/). You receive the key by e-mail after your purchase.

= Does the plugin work without a key? =

No. Without a licence key nothing is loaded on your site.

= Does it work with my theme? =

Yes. The script detects the product list on the page by itself, with any theme and with WooCommerce.

= How do I switch it off? =

Empty the licence key field in Settings > Surferfriends, or deactivate the plugin.

= How do I cancel my licence? =

Use the cancellation page at [surferfriends.com/kuendigung.html](https://surferfriends.com/kuendigung.html).

== Screenshots ==

1. Illustration: a character flies from product to product, ENTER opens the product shown.
2. Some of the characters your visitors can choose from.

== Changelog ==

= 1.0.1 =
* New name line and description. No functional changes.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.0.1 =
New name line and description only.

= 1.0.0 =
First release.

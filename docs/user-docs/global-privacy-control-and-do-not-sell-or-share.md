# Global Privacy Control and the Do Not Sell or Share link

Slug: `global-privacy-control-and-do-not-sell-or-share-link`. New page, in the Compliance section next to the California guide.

US state privacy laws give visitors the right to refuse the sale or sharing of their personal data. They can say so in two ways: by clicking a "Do Not Sell or Share My Personal Information" link on your site, or by turning on Global Privacy Control in their browser, which then tells every site they visit. DigiConsent handles both, from version 1.2.0.

## What is Global Privacy Control?

Global Privacy Control (GPC) is a setting of the browser. When a visitor turns it on, the browser sends the header `Sec-GPC: 1` with every request and exposes `navigator.globalPrivacyControl` to the scripts of the page, as the W3C specification describes. Some browsers and privacy extensions offer it today, and California's Opt Me Out Act asks every browser to offer it by January 1, 2027.

In December 2026, twelve states require sites to honor such a signal: California, Colorado, Connecticut, Delaware, Maryland, Minnesota, Montana, Nebraska, New Hampshire, New Jersey, Oregon and Texas. Sources disagree on how strict Maryland's rule is, so DigiConsent counts it with the others.

## What does DigiConsent do when a visitor sends the signal?

The categories marked as selling or sharing personal data stay off without a question, and by default only Marketing is marked. For those categories, DigiConsent makes sure that:

- their scripts never run, even when the visitor clicks Accept all, and even when the visitor had accepted them before turning the signal on;
- the cookie settings panel shows their switch off and locked, with a line saying the opt out preference signal of the browser was honored, which California's rules ask for;
- with Google Consent Mode on, Google tags start with `ad_storage`, `ad_user_data` and `ad_personalization` denied;
- the answer of the visitor is kept in the consent log with a GPC mark beside it.

The other categories work as before, so a visitor with the signal can still accept analytics.

## How do I turn it on or off?

The setting is on by default, as the switch Honor Global Privacy Control in DigiConsent, Settings, General, section Do Not Sell or Share. Turning it off makes DigiConsent ignore the signal.

## Which categories count as selling or sharing?

Each cookie category has a switch named Sells or shares personal data, in DigiConsent, Settings, then the tab of the category. US laws count as sharing the use of personal data for ads that follow visitors from site to site, which is why Marketing is marked by default. Mark Analytics too if you send your analytics data to an advertising network, and save the tab.

## Can I limit the signal to the states that require it? (Pro)

Yes, with DigiConsent Pro and its visitor location turned on in the Advanced tab. In General, a section named Global Privacy Control by state appears under Do Not Sell or Share:

- Everywhere, the default, honors the signal for every visitor;
- US states honors it only for visitors located in the states of the list below the choice, filled with the twelve states above.

Edit the list when a new law takes effect, with two letter codes separated by commas. When the location of a visitor is unknown, the signal is honored anyway. Without the visitor location of Pro, the signal counts everywhere.

## How do I add the Do Not Sell or Share link?

Three ways, and you can use several at once.

1. In General, section Do Not Sell or Share, turn on Link at the bottom of every page. The field beside the switch holds the text of the link.
2. Paste the shortcode `[digiconsent_do_not_sell]` in a page, a widget or a footer. Give it its own text with `[digiconsent_do_not_sell text="Your Privacy Choices"]`.
3. In the block editor, add the block named Do Not Sell or Share and type its text in place. It takes the font size and link color settings of the editor.

A click on the link turns off the categories that sell or share personal data at once, keeps the rest of the visitor's choice, and records the answer in the consent log as Refused sale or sharing. The cookie settings panel then opens to show the result, after a reload of the page when those scripts were already running. You can also add `#digiconsent-do-not-sell` at the end of any link, a menu item for instance, to get the same result.

## Does a refusal still count in notice only mode?

Yes, even though notice only mode normally loads every script whatever the visitor says. A visitor who refused the categories that sell or share personal data, through the link or the panel, gets those scripts blocked on every page from then on.

## Does it work with page caching?

Yes, because a cached page can't know whether the browser sends the signal. The scripts of the categories that sell or share wait for the banner script, which checks the signal in the browser and starts them when they are allowed. Visitors without the signal see no difference apart from those scripts starting a moment later.

<!-- CANONICAL SOURCE — never edit an injected copy.
     This file lives in .local/help/en/ and is distributed to each extension at
     build time (INJECT_DOCS_COMMONS). Any change made elsewhere will be overwritten
     without conflict or warning. French source: .local/help/fr/composants-partages.md -->

# 11. Shared components

This page is shared by all extensions. It describes a discreet but useful mechanism to know
about: the **bundle of shared components** that the extension installs in your gallery, where it
comes from, what happens when it is missing, and what you can do in that case.

## Contents
- [11. Shared components](#11-shared-components)
  - [What is it?](#what-is-it)
  - [When and how is the bundle installed?](#when-and-how-is-the-bundle-installed)
  - [What happens if the bundle is missing?](#what-happens-if-the-bundle-is-missing)
  - [My gallery has no Internet access](#my-gallery-has-no-internet-access)
  - [The help images](#the-help-images)
  - [Can I delete this folder?](#can-i-delete-this-folder)
  - [Update checks](#update-checks)

---

## What is it?

Several extensions by the same author share the same display building blocks: online help,
diagrams, maps, fonts… Rather than shipping a copy of these blocks in every ZIP, they are
installed **once** in your gallery, in the `local/jm-commons/` folder, and all the extensions draw
from it.

This bundle contains only **free libraries** from third-party publishers, along with their
licenses. It contains no code specific to an extension, no data from your gallery, and it is not
tied to any paid license: the free editions use it exactly as the Pro editions do.

## When and how is the bundle installed?

The bundle is installed **automatically**, with nothing to do on your part. It is downloaded from
the author's site [pro.julien-moreau.fr](https://pro.julien-moreau.fr) in only three cases:

- **when the extension is activated**;
- **on each of its updates**;
- **on your request**, when you click “Retry installation” in the alert described
  below.

The extension does not contact this site for the bundle while your gallery pages load: once the
bundle is installed, it simply reads the files already present on your server.

This download is **verified** before being written. If this verification fails, nothing is
installed and the extension keeps working (see below). This download transmits neither key, nor
your site's address, nor any data from your gallery: only the Piwigo version, in the technical
header of the request. As with any connection to an Internet site, your server's network address
is simply visible to the author's site.

If several extensions by the author are installed, the most recent one upgrades the bundle for
all the others. A bundle newer than the expected one is never downgraded.

## What happens if the bundle is missing?

The bundle may be missing, for example if your server could not reach the author's site at the
time of installation. The extension remains usable, but these third-party components are **very
important** to the quality of the experience: without them, it runs in degraded mode.

**First, a public delivery service steps in.** As long as the bundle is missing, the browser
fetches those same components from [jsDelivr](https://www.jsdelivr.com), a public delivery network
(CDN) that hosts free libraries. It is the **only external service** the extension uses for
these components, and it also serves the help images (see below). Data services specific to some
extensions (map backgrounds, for example) are a separate matter, covered in their own help.

- loading happens **directly from the browser** of the administrator or visitor, not from your
  server: jsDelivr therefore sees that browser's network address, as with any Internet site one
  visits;
- it is **automatic** and no setting disables it: the only way to avoid it is for the bundle to be
  installed.

**If this service is also unreachable** (a gallery without Internet access, for example), and as
long as the bundle has not been dropped in by hand (see below), the experience degrades in concrete
ways:

- the **built-in help** does not open, and its screenshots and diagrams do not appear;
- everything drawn on screen, such as the **maps**, the **charts**, the **panorama viewer** or the
  **QR code**, is missing;
- formatted texts are displayed as **plain text**, and code input areas lose their colors;
- the **original fonts** are not available: a font from your system replaces them.

When the bundle is missing, the **administration reports it** with an alert, visible only to the
webmaster, on the administration pages. It states the probable cause in plain language and
offers:

- a **“Retry installation”** button, which restarts the download immediately (this is one of the
  three cases in which the extension contacts the author's site);
- a link to the FAQ's **manual procedure** (“Install the bundle manually (FAQ procedure)”);
- a **“Hide for this session”** button, which hides the alert until the end of your session.
  If the cause changes, the alert reappears.

The most frequent causes: a gallery without outbound Internet access, a host lacking a required
PHP function (`zip`, `curl`, or `sodium` for the authenticity check), or a `local/` folder the
server is not allowed to write to. In the last two cases, you need to contact your host.

## My gallery has no Internet access

Without Internet access, the bundle cannot install itself, and jsDelivr is out of reach as well:
until the bundle is in place, the experience is the one described above for that case. The
**built-in help does not open**, the **maps** and **charts** are missing, and formatted texts
are displayed as plain text.

The bundle is then dropped in **by hand**, from a connected computer: download it, then unzip its
contents into `local/jm-commons/` in your gallery. The full procedure lives in the **site FAQ**,
which is its single source:
[pro.julien-moreau.fr/legal/faq.php](https://pro.julien-moreau.fr/legal/faq.php) — section
*Software licenses*, question *“My gallery has no Internet access”*.

## The help images

The **images** (screenshots, illustrations) of the built-in help are **not** part of the bundle:
they would make the extension file too heavy. They are always loaded from jsDelivr by the
browser, **even when the bundle is installed**.

Without Internet access, the help therefore remains readable once the bundle is in place, but
**without its images**: only their caption is shown. There is no way to make them available
offline.

## Can I delete this folder?

Yes, safely: it contains nothing of yours. At the next activation or update of one of the author's
extensions, it will be reinstalled if the gallery has Internet access. But beware:

- **on a gallery without Internet access**, deleting it **disables the features that depend on
  it** (built-in help, maps, charts…) until you drop it in again by hand;
- **on a connected gallery**, as long as it is absent, the components are loaded from jsDelivr
  (see above), and the alert described above may appear in the administration.

Uninstalling all of the author's extensions does not delete it automatically: it is up to you to
remove `local/jm-commons/` if you want a complete cleanup.

## Update checks

Free editions that display the “Re-check for updates” button ask the author's site whether a new
version exists. This happens when their administration panel is opened, at most once every 24 h
(every hour if the site did not respond), or when you click this button. Never while browsing the
gallery's pages. No setting disables this check.

The request transmits the extension's name and the Piwigo version. It transmits neither key, nor
your site's address, nor any data from your gallery or its visitors. As with any connection, your
server's network address is visible to the author's site. If the site does not respond or offers
nothing, an extension listed on piwigo.org also checks its updates there. Nothing is installed
without your confirmation.

[Details and retention period](https://pro.julien-moreau.fr/legal/confidentialite.php?lang=en#extensions-gratuites)

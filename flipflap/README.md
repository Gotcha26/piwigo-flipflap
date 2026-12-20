[Read the FR version 🇫🇷](LISEZMOI.md)
![Banner](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/flipflap-banner.en.webp)

# flipflap

flipflap is an emergency kill switch for your Piwigo gallery's plugins: it remembers which
plugins were active, turns them all off, and knows how to turn them back on.  
It's the tool you open when the gallery goes haywire and you need to isolate a culprit.

![flipflap in action: one click on the admin tile turns every plugin off, a second click turns them all back on](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/flipflap-demo.gif)

---

## What it does, and why

A plugin update goes wrong, a theme conflict whites out the admin panel, a gallery becomes
unreachable — and the usual fix is disabling plugins one by one from a page that may itself
be broken. ***flipflap*** exists for that moment: one page, one button, every other plugin off.

Any admin can turn everything off from the core Plugins page. The hard part is turning it back
on *correctly*, without remembering by hand what was running five minutes ago. flipflap keeps
that list for you.

```
 active plugins ──▶ [ Turn off ] ──▶ list saved, plugins off
                                            │
                                            ▼
 plugins back on ◀── [ Switch back on ] ◀── you isolate the culprit
```

## What you get

- **Turn off / switch back on** in one click, from the flipflap page — the list is saved
  *before* anything is switched off, so even a cut that fails halfway stays recoverable.
- **An emergency STOP tile** on the admin home, for when the flipflap page is hard to reach.
- **A gallery lock** that shows visitors Piwigo's unavailability page while you keep admin access.
- **A safe restore**: plugins re-enabled by hand or deleted in the meantime are reported, and
  restoring never turns anything off.
- **"Do not wake"**: a plugin you consider suspect can be excluded from the restore — it stays off
  and leaves flipflap's list.
- **Never disables itself** — the one page that can undo the shutdown always stays up.

## Installation

1. From **Administration → Plugins → Add a plugin**, search for *flipflap* and install it.  
   **Or**, by hand: copy the folder into `plugins/` on your Piwigo installation.
2. Activate it from **Administration → Plugins → List → Deactivated**.
3. Open its page once to check that it displays — then forget about it until something else breaks.

Nothing to configure before an emergency: that is deliberate.

**Outbound connection:** from its administration page, the plugin checks for its updates with pro.julien-moreau.fr. On activation and on update, it also downloads its bundle of shared components from there (`/commons/`); if that bundle is missing, the browser loads the components it lacks from jsDelivr. [What is transmitted](https://pro.julien-moreau.fr/legal/confidentialite.php?lang=en#extensions-gratuites)

## Further reading

The full documentation ships **inside the plugin**: open its administration page and click the
**?** button in the header. The same pages are readable online on the
[project wiki](https://github.com/Gotcha26/piwigo-flipflap/wiki/Getting-Started).

---

##### Quick links:
| Resource | Link |
|---|---|
| Official page | https://pro.julien-moreau.fr/products/flipflap/ |
| Project | https://github.com/Gotcha26/piwigo-flipflap |
| Documentation | https://github.com/Gotcha26/piwigo-flipflap/wiki/Getting-Started |
| Piwigo page | https://fr.piwigo.org/ext/index.php?eid=1108 |
| Author | Gotcha (Julien Moreau) — https://julien-moreau.fr |

<!-- jm-conformite-lot-commun -->

---

## Network & privacy

This extension uses a **shared components bundle** — display libraries and fonts, all free and open source — which is not included in this archive.

- **On activation and on every update**, the extension downloads it from `https://pro.julien-moreau.fr/commons/`, verifies its cryptographic signature (Ed25519) and its SHA-256 digest, then installs it into `local/jm-commons/` in your gallery — **outside the extension's own folder**, because it is shared by all our extensions and is therefore downloaded only once.
- **No data is submitted** during that download: the request is anonymous, with no identifier, no domain name and no parameter. As with any download, our server sees your gallery's **public IP address** and the time of the request.
- **That bundle is requested at those two moments only**: no periodic check concerns it, and downloading it feeds no audience measurement.
- **Without Internet access** the extension still works: missing components fall back to a simplified version. The bundle can also be installed by hand — see the FAQ: <https://pro.julien-moreau.fr/legal/faq.php>

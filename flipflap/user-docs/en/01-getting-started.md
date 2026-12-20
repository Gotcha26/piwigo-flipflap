# 01. Getting started with flipflap

> *"The switch you install when everything is fine, for the day when nothing is."*

## Table of Contents

- [01. Getting started with flipflap](#01-getting-started-with-flipflap)
  - [What flipflap is for](#what-flipflap-is-for)
  - [What flipflap does not do](#what-flipflap-does-not-do)
  - [Installation](#installation)
  - [Access and management](#access-and-management)
  - [Where to find it](#where-to-find-it)

---

![flipflap tile on the first page of the administration panel|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/tuile-admin.webp)

## What flipflap is for

A plugin update goes wrong, a theme conflict turns the administration panel white, the gallery
becomes unreachable. The usual reflex is to turn the plugins off one by one — from a page that
may itself be broken, and without keeping any record of what was running before.

***flipflap*** exists for that moment: **one page, one button, every other plugin turned off**.

Turning off is not the point. Any administrator can do that from the core **Plugins** page. The
point is to **switch everything back on correctly afterwards**, without having to remember what
was running five minutes earlier. flipflap keeps that list for you.

```
        Gallery down
               │
               ▼
     ┌───────────────────┐
     │  flipflap SAVES   │   the list of active plugins is written to the database
     │  then TURNS OFF   │   BEFORE the first one is turned off
     └───────────────────┘
               │
               ▼
        You investigate
        (bare gallery, admin intact)
               │
               ▼
     ┌───────────────────┐
     │  flipflap SWITCHES│   the same list, in order, flagging
     │  BACK ON what it  │   everything that changed in the meantime
     │  noted            │
     └───────────────────┘
```

You will find it in the administration **Plugins** menu, and as an **emergency stop tile** on the
administration home (see [The emergency stop tile](Emergency-Stop)). It works as soon as it is
activated, with no prior setup.

## What flipflap does not do

Better to say it right away, to avoid unpleasant surprises on the day it matters:

| flipflap … | Detail |
| --- | --- |
| does not repair any plugin | It turns them off and back on. The diagnosis remains yours. |
| never turns itself off | It would lose the page able to switch everything back on. See [The turn-off / restore cycle](Turn-Off-And-Restore#flipflap-never-turns-itself-off). |
| never turns off a plugin it has not noted | Switching back on does not undo what you activated on purpose since the shutdown. |
| never reopens the gallery on its own | The lock is lifted by hand, and only by hand. See [Locking the gallery](Locking-The-Gallery). |
| does not touch themes or the core | Its scope stops at plugins. |

## Installation

1. From **Administration → Plugins → Add a plugin**, search for *flipflap* and install it.
   **Or**, by hand: unzip the ZIP archive and put the *root* folder into the
   `plugins/` directory of your Piwigo installation (over FTP or with your host's file manager).
2. Activate it from **Administration → Plugins → List → Inactive**, like any other plugin.
3. Open its page once to check that it displays — then forget about it until the day something
   else breaks.

> 💡 **Install it before you need it.** An emergency switch available right from your gallery's
> administration screen is still 100 times more convenient than getting lost in the database and
> risking some serious blunders there!

## Access and management

flipflap is reserved for the **webmaster**, and for the webmaster alone. It cannot be shared with
the other administrators: a regular administrator sees neither its menu entry nor the emergency
stop tile, and its page is refused to them.

This follows the same principle as the Piwigo core, which reserves turning plugins on and off for
the webmaster. See also [FAQ and troubleshooting](Faq#this-action-is-reserved-for-the-webmaster).

## Where to find it

| Resource | Link |
|---|---|
| Official page | https://pro.julien-moreau.fr/products/flipflap/ |
| Project | https://github.com/Gotcha26/piwigo-flipflap |
| Documentation | https://github.com/Gotcha26/piwigo-flipflap/wiki/Getting-Started |
| Piwigo page | https://fr.piwigo.org/ext/index.php?eid=1108 |
| Author | Gotcha (Julien Moreau) — https://julien-moreau.fr |

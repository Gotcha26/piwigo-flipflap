# 06. FAQ and troubleshooting

> *"The questions you ask yourself at 2 a.m., filed in advance."*

## Table of Contents

- [06. FAQ and troubleshooting](#06-faq-and-troubleshooting)
  - [A plugin raised a fatal error](#a-plugin-raised-a-fatal-error)
  - [A plugin did not answer properly](#a-plugin-did-not-answer-properly)
  - [What happens to failed plugins](#what-happens-to-failed-plugins)
  - [I can no longer reach my administration at all](#i-can-no-longer-reach-my-administration-at-all)
  - [Will switching back on turn off what I installed since](#will-switching-back-on-turn-off-what-i-installed-since)
  - [A plugin on the list has disappeared from the disk](#a-plugin-on-the-list-has-disappeared-from-the-disk)
  - [How to avoid switching a suspect plugin back on](#how-to-avoid-switching-a-suspect-plugin-back-on)
  - [Can I turn off flipflap itself](#can-i-turn-off-flipflap-itself)
  - [My gallery stayed closed to the public](#my-gallery-stayed-closed-to-the-public)
  - [How to collapse the page sections](#how-to-collapse-the-page-sections)
  - [This action is reserved for the webmaster](#this-action-is-reserved-for-the-webmaster)
  - [The safe mode switch is greyed out](#the-safe-mode-switch-is-greyed-out)

---

## A plugin raised a fatal error

**Symptom.** The report contains *"X raised a fatal error and was skipped."*

**What it means.** The code this plugin runs when it is activated or deactivated (its
`maintain.class.php`) crashed. The error comes from the plugin itself, not from flipflap.

**What flipflap did.** It noted the failure and **carried on with the next ones**. This is
precisely why each plugin is processed in its own request: a fatal error kills only its own. The
failed plugin stays active, but its name is already recorded in the saved list (see [What happens
to failed plugins](#what-happens-to-failed-plugins)).

**What to do.** You probably have your culprit. Look at what this plugin does, update it, or
delete its folder from `plugins/` if you no longer need it. Then run the operation again:
flipflap will retry whatever is still recorded.

## A plugin did not answer properly

**Symptom.** The report contains *"X did not answer properly. The likeliest cause is an error in
the plugin itself; a network incident is still possible. There is no way to tell: in production,
PHP does not display its fatal errors."*

**What it means.** flipflap cannot decide, and it tells you so rather than inventing an answer.
In production, PHP is configured **not to display its fatal errors** (`display_errors` set to
`Off`): when a plugin crashes, the response comes back empty or replaced by a server error page.
Nothing then tells a faulty plugin from a dropped connection.

**What to do.** Reload the page to see the real state, then try again. If the same plugin fails
again at the same point, it is almost certainly the culprit. If failures are random and change
from plugin to plugin, look at the network or at the host's execution time limits.

## What happens to failed plugins

It depends on which action failed.

**Failure while switching back on.** The plugin **stays in the saved list**. The report says so
explicitly: *"The state is kept for 2 failed plugins."* Run **"Switch everything back on"**
again: only the plugins still recorded are retried.

**Failure while turning off.** The plugin **stays active**, but its name is already recorded —
recording always comes before the shutdown. Running the shutdown again retries it. If you run
**"Switch everything back on"** instead, there is nothing to switch back on for it, since it is
still running: it appears in the **Already switched on by hand** category of the discrepancies
screen, and is simply removed from the list.

This is the plugin's invariant: **as long as a plugin has not returned to its expected state, its
name stays recorded**. You can therefore run the operation again as many times as needed, and
whatever already succeeded is not processed again.

## I can no longer reach my administration at all

This is the scenario that gave birth to flipflap — and the only one where it cannot help you, if
it was not already installed.

**If flipflap is installed and the administration home still responds**, use the **emergency stop
tile (STOP)**: it is the shortest path, and it does not require loading a plugin's page. See [The
emergency stop tile](Emergency-Stop).

**If nothing responds any more**, there are out-of-application means left, in order from least
risky to most radical:

1. **Rename the suspect plugin's folder** inside `plugins/` (over FTP or with your host's file
   manager). Piwigo stops loading it.
2. **Rename the whole `plugins/` folder** to `plugins_off/`: no plugin loads any more, flipflap
   included. You get a bare but working administration.
3. **Go through the database** (phpMyAdmin or equivalent) and **deactivate** the plugins — and
   above all do not delete the table's rows, which would amount to uninstalling them, flipflap
   included. First note down the list of those that are active:

   ```sql
   SELECT id FROM piwigo_plugins WHERE state = 'active';
   ```

   then deactivate them all, except flipflap:

   ```sql
   UPDATE piwigo_plugins SET state = 'inactive' WHERE state = 'active' AND id <> 'flipflap';
   ```

   `piwigo_` is the default prefix; yours may differ — it is the value of `$prefixeTable` in
   `local/config/database.inc.php`. flipflap stays active so that you can get back to its page,
   but **it will not be able to switch these plugins back on**: it did not save them itself. The
   list you noted down beforehand is what you will use to reactivate them.

If the administration still responds but a plugin brings it down intermittently, [safe
mode](Safe-Mode) makes all plugins ineffective without changing anything in the database.

Once the administration is back, put the folders back and let flipflap sort things out. And
remember the main lesson: **install it before you need it**.

## Will switching back on turn off what I installed since

No. **Never.**

flipflap only turns a plugin off when you explicitly ask it to. A plugin activated *after* the
shutdown, and therefore absent from the saved list, is not touched — it is simply mentioned in
the report (*"Activated since the shutdown, left alone: …"*) so that you know it was seen, not
ignored.

Restoring, in flipflap, means "switch back on what I turned off", never "put the gallery back in
yesterday's exact state".

## A plugin on the list has disappeared from the disk

It appears in the **Not found — folder removed, nothing to switch on** category of the
discrepancies screen, then in the report (*"Not found: …"*).

flipflap can still **name** it because it recorded its readable name at the time of the shutdown,
not just its folder identifier. A missing entry is reported, never swept under the rug, then
removed from the list: there is nothing left to switch back on for it.

**This is not an error.** If you deleted a plugin during the shutdown, switching back on shows no
failure message: the *"Things changed since the shutdown"* screen asks for your agreement, the
other plugins are switched back on, and the deleted plugin is simply removed from the list. It is
not counted among the failures.

## How to avoid switching a suspect plugin back on

**Symptom.** You turned your plugins off, spotted the one causing trouble, and you are afraid
**"Switch everything back on"** will wake it along with the others.

**What to do.** On that plugin's card, in the **Switch back on** section, click the red
**"Do not wake"** button. The card turns red and the button becomes **"Undo"**. On the next
**"Switch everything back on"**, that plugin stays off and leaves flipflap's list: it is then an
ordinary plugin, installed and inactive, whose fate is yours to decide. See
[Not waking a plugin](Turn-Off-And-Restore#not-waking-a-plugin).

If you would rather delete its folder before switching back on, that works too: it will show up as
*not found* (see the previous question), with no error.

## Can I turn off flipflap itself

Not from flipflap. Its card is shown greyed out, without a checkbox, with the reason written
underneath: *"flipflap cannot turn itself off: it would lose access to this page."*

If you really want to turn it off, do it like any plugin, from **Administration →
Plugins**. Just remember to switch back on whatever is pending **first** — a saved state
without flipflap to read it helps nobody.

## My gallery stayed closed to the public

This is the classic trap of the maintenance lock, and flipflap is built to get you out of it: as
long as the gallery is locked, it shows a warning on **every administration page**, with an
**Unlock it now** link.

If you do not see this warning but your visitors complain, first check that it really is the lock:
the **Maintenance & advanced options** section of the flipflap page always states the real state,
read again on every display. See [Locking the gallery](Locking-The-Gallery).

A useful reminder: **switching the plugins back on never reopens the gallery**. The two gestures
are independent, on purpose.

## How to collapse the page sections

The **Switch back on** and **Turn plugins off** sections are always open: they are the ones you
come to read. The two sections at the bottom — **Maintenance & advanced options** and **Help &
support** — collapse with a click on their title.

Their behaviour is set in **Maintenance & advanced options → Accordion behaviour**, in three
modes: **Single accordion** (opening a section closes the others), **Keep open** (each section
keeps its own state) or **Expand all**. The preference is stored in your browser; it concerns
only you.

## This action is reserved for the webmaster

**Symptom.** A click on the flipflap page fails: the request is refused with an access error
(code 403, `forbidden_access_level`). flipflap's access-level lock refuses it before the action
is even attempted; the message *"This action is reserved for the webmaster."* is no longer shown
to a non-webmaster, it only remains as a last-resort guard.

**What it means.** Your account is an administrator account, but not the webmaster's — or your
session switched accounts since the page was opened. The Piwigo core reserves activating and
deactivating plugins for the webmaster, and flipflap as a whole follows the same rule (lock, safe
mode): a regular administrator sees neither its menu entry
nor the STOP tile on the home page, and its page is refused to them.

**What to do.** Log in with the gallery's webmaster account.

## The safe mode switch is greyed out

**Symptom.** In **Maintenance & advanced options**, the **Safe mode for plugins** switch is
greyed out, with the note *"Requires a patch to the Piwigo core, which this installation does not
have."*

**What it means.** Safe mode relies on a patch to the Piwigo core that a stock Piwigo does not
have. Without it, the file flipflap would create would have no effect: rather than letting you
believe your plugins are neutralised, flipflap greys out the switch, and also refuses activation
on the server side.

**Exception.** If the file is already in place while the patch is missing, the switch stays
active: its only use is then to **remove** it. See [Safe mode for
plugins](Safe-Mode#a-core-patch-is-required).

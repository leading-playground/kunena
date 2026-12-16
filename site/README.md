# How to publish a white-label Kunena demo

[Launch Forum Lab](https://kunena.leading.name/) · [Try focus mode](https://kunena.leading.name/?toolbar=0) · [Inspect the example](https://github.com/leading-playground/kunena/tree/main/site) · [See the workflow](https://github.com/leading-playground/kunena/actions/workflows/fork-pages.yml)

Follow these steps to create your own version. The reference repository is [leading-playground/kunena](https://github.com/leading-playground/kunena). The tutorial uses `kunena-demo` as the name of **your** fork. The custom domain is optional. You can finish the demo on the free GitHub Pages address.

## Try it in two minutes

1. Open the [demo](https://kunena.leading.name/) and watch the animated Joomla logo. Allow the runtime to download on first use. Joomla may reload once to activate the service worker.
2. Look for **Kunena Forum: Dashboard**. Joomla may ask about statistics. Open **Categories** to see the main section and two sample categories.
3. Click the **Site** globe in the Playground toolbar. Open **Welcome Mat → Welcome to Kunena!** to read the first discussion. Try **Recent Topics** or **Search**.
4. Use **Admin** to return to Joomla administration. Click **Forum Lab** in the footer to return to this guide. In the [focused view](https://kunena.leading.name/?toolbar=0), use an edge tab to restore the bars first.

[![The public forum reached through Site, with the welcome discussion and two categories](screenshots/forum.png)](https://kunena.leading.name/)

This is a browser-local sandbox. Use sample data. A saved session may reopen on the next visit. Select **Reset site** beside **Admin** and confirm to replace your local files and database with a fresh demo. Other visitors keep their own copies.

## 1. Make a fork and enable publishing

1. Sign in to GitHub. Open [joomengine/playground](https://github.com/joomengine/playground/fork), choose your account, name the repository `kunena-demo` and create the fork. Keep `main` as the default branch.
2. In the fork, open **Actions** and enable workflows if prompted. Select **Publish fork playground** and click **Enable workflow** if GitHub has disabled this scheduled workflow separately.
3. In **Settings → Pages → Build and deployment**, select **GitHub Actions** as the source. The fork already includes [the workflow](../.github/workflows/fork-pages.yml).
4. Under **Settings → Secrets and variables → Actions → Variables**, choose **New repository variable**. Enter `PLAYGROUND_FORK_PAGES` and set the value to `manual` for this tutorial. Use `true` for automatic publishing on site changes and scheduled checks for new engine builds every four hours.

## 2. Copy the six site files

The six files are the runnable example. This folder also contains the guide, screenshots and installer source. The recipe already points to an immutable installer ZIP. Leave the root README and upstream documentation unchanged.

In your new fork, click **Code → HTTPS** and copy the clone URL. Open Bash or Git Bash and run the following commands. Paste the URL when prompted.

```bash
read -r -p "HTTPS URL of your kunena-demo fork: " fork_url
git clone "$fork_url" kunena-demo
cd kunena-demo
mkdir -p site/assets site/deploys
source_url=https://raw.githubusercontent.com/leading-playground/kunena/main/site
for file in playground.json theme.css assets/logo.png assets/joomla-loader.svg deploys/catalog.json deploys/kunena.json; do
  curl --fail --location --show-error --silent "$source_url/$file" --output "site/$file" || break
done
find site -type f | sort
```

Compare the list with the [six runtime files in this fork](./). These commands are for a fresh checkout. If you already have a customized `site/` directory, compare the files before replacing anything. To start with the upstream Field Notes example instead, follow the [fork reference](../docs/fork-playground.md#publish-the-working-example).

## 3. Choose the logo, footer and controls

Open [site/playground.json](./playground.json) in your editor. **Remove the entire `publicUrl` line** when copying this example to your own fork. GitHub Pages will supply your address automatically. The reference fork sets this field to `https://kunena.leading.name/` to keep its canonical address on HTTPS.

Change `brand.name`, `title`, `description` and `productLabel`. Set `brand.footer.company`, `credit` and `url` to your own publisher name, credit and documentation link. Change `configuration.siteName` and `configuration.template.params.siteTitle` in [the recipe](./deploys/kunena.json) to match.

Replace [site/assets/logo.png](./assets/logo.png) with a PNG you can publish. [site/theme.css](./theme.css) gives a square logo a 44 px box. Adjust its width for a wordmark. The sample uses `kunena/images/icons/kunena-logo-110.png` from the media archive inside the [Kunena release package](https://github.com/Kunena/Kunena-Forum/releases/tag/7.1.2).

In `features`, `editor: false` and `database: false` hide the editor and database viewer. Joomla still uses MariaDB. The default profile keeps the header, footer, theme switch, navigation and About. Omitted switches are on. See [every supported switch](../docs/fork-playground.md#configure-the-visitor-interface).

[Focus mode](https://kunena.leading.name/?toolbar=0) hides the bars temporarily. To hide both bars permanently, merge these properties into the existing `features` object, keeping all its other entries.

```json
{
  "header": false,
  "footer": false,
  "focusMode": false,
  "activity": false,
  "launchMedia": false
}
```

About remains available. The build rejects `"credits": false`.

### Use the animated Joomla logo and skip the countdown

The profile sets `features.launchMedia` to `false` to hide the rocket. The stylesheet displays [Joomla’s animated SVG](./assets/joomla-loader.svg) from Joomla 6.2.2 and uses the static logo for visitors who prefer reduced motion. Keep the header, navigation, lifecycle and automatic launch enabled for the main demo.

Keep the upstream publishing workflow unchanged. In [site/playground.json](./playground.json), use the existing `defaults` object. This example keeps PHP 8.4.

```json
{
  "defaults": {
    "phpVersion": "8.4",
    "immediate": true,
    "toolbarReset": true
  }
}
```

With automatic launch enabled, `immediate` skips the countdown. The first visit still downloads the runtime. Append `?start=0` to inspect the launch screen or `?immediate=0` to restore the countdown for one visit.

`toolbarReset` places **Reset site** beside **Admin**. Keep `header`, `navigation` and `lifecycle` enabled for that control. Reset asks for confirmation before replacing the visitor’s local files and database.

## 4. Configure the dashboard and the forum

[The catalog](./deploys/catalog.json) selects the `kunena` recipe for Joomla 6. The matching [recipe](./deploys/kunena.json) sets `prebuild` to `true`, so the build installs Kunena and verifies a restored copy. It sets `initialPath` to `/administrator/index.php?option=com_kunena`. Visitors reach Kunena's dashboard inside Joomla while the browser address stays on the demo domain.

![The Kunena Forum dashboard after the optional Joomla statistics prompt](screenshots/dashboard.png)

The administrator launch path and the public home page are independent. The excerpt below shows the menu settings inside `configuration`. Open the [complete recipe](./deploys/kunena.json) and find `configuration.menus`. Its first entry makes **Forum** the Joomla home page. Its second entry repurposes the original **Home** link in the main menu as **Recent Topics**.

```json
{
  "menus": [
    {
      "key": "forum", "title": "Forum", "alias": "forum",
      "menuType": "kunenamenu", "component": "com_kunena",
      "view": "home", "query": { "defaultmenu": 0 }, "home": true
    },
    {
      "key": "topics", "title": "Recent Topics", "alias": "home",
      "component": "com_kunena", "view": "topics", "query": { "mode": "replies" }
    }
  ]
}
```

Keep both entries in `configuration.extensions` in order. First the build installs Kunena. The [second package](installer/) runs Kunena’s sample installer and creates the built-in forum menu. It also restores two missing sample categories in 7.1.2. The recipe then assigns the **Forum** menu item as the site home. With `defaultmenu` set to `0`, Kunena resolves its own index without hard-coding a Joomla menu ID. The copied recipe already references both ZIPs and their checksums.

### Updating the installer

For a manual upgrade, download the installable package from [Kunena releases](https://github.com/Kunena/Kunena-Forum/releases). Use the asset beginning with `pkg_kunena_v`. The source archives are for developers. For the original 7.1.2 example, run this in the download folder.

```bash
sha256sum pkg_kunena_v7.1.2_2026-12-08.zip
```

Compare the output with the release digest and the first extension’s `sha256`. Update the URL and SHA-256 together. If you use automatic refresh, also set the matching version in `site/updates.json`. Check the sample installer against the new version before publishing. For another component, remove the Kunena sample installer and replace the Kunena menus, catalog entry, recipe ID, filename, supported Joomla versions and landing path.

## 5. Publish and test

From your fork's root, make sure that `origin` points to your account. Review the six site files before publishing.

```bash
git remote -v
git add site
git status --short
git commit -m "Launch Kunena"
git push origin main
```

Go to **Actions → Publish fork playground → Run workflow**. Choose `main` and click **Run workflow**. If you chose `true`, the push may already have started the run. Wait for **compose** and **deploy** to pass. Open **Settings → Pages → Visit site** in a fresh browser profile.

Select **Kunena Forum → Categories**. Look for **Main Forum**, **Welcome Mat** and **Suggestion Box**. Check that **Code** and **DB** are hidden. The footer should take you to your own guide.

![The Categories screen in the example build](screenshots/categories.png)

Click the **Site** globe on the top toolbar. You should see the forum index. Open **Welcome Mat**, select **Welcome to Kunena!** and read the discussion. Try **Recent Topics** and **Search**. Use **Admin** to return to Joomla administration.

![The public Kunena index reached through Site](screenshots/forum.png)

Publishing a snapshot preserves visitors’ local sites. To start fresh, click **Reset site** beside **Admin**. Choose **Cancel** to keep changes, or confirm **Reset site** to replace the local files and database and reopen the dashboard. You can leave the rest of your browser data alone.

![The confirmation offers Cancel and Reset site](screenshots/confirm.png)

### How automatic updates work

With `PLAYGROUND_FORK_PAGES=true`, pushes to `site/` trigger a build. Every four hours the [fork workflow](../.github/workflows/fork-pages.yml) also checks for a newly published engine. It verifies the official build and uses matching tools to apply your site files. Compare `upstreamEngine.buildId` in the [demo manifest](https://kunena.leading.name/assets/manifest.json) with `id` in the [official build](https://playground.joomengine.org/build.json).

To opt in alongside the six runtime files, copy [site/updates.json](updates.json) and [site/acceptance.json](acceptance.json). With `PLAYGROUND_FORK_PAGES=true`, enable **Refresh fork extensions** and **Sync fork with Playground** once those upstream workflows reach your fork.

The validated baseline is in [packages/](packages/). Builds check the SHA-256 of each archived ZIP and reuse matching demo ZIPs in `site/installer/`. Refresh runs check Kunena’s `pkg_kunena_v` release ZIP on GitHub daily for stable updates. A temporary checkout must restore the demo, show **Kunena Forum: Dashboard** in Admin and **Welcome Mat** on Site, then return to Admin after Reset. Only passing changes reach `main` and trigger publication. A failed candidate leaves the working version in place.

With `"sync": true`, the fork checks upstream `main` every four hours and preserves `site/`. Set `PLAYGROUND_FORK_SYNC=false` to stop scheduled merges. For workflow changes, sync manually or supply the `PLAYGROUND_SYNC_TOKEN` secret with Contents and Workflows write access.

## 6. Connect your domain

The demo uses [kunena.leading.name](https://kunena.leading.name/). For your own fork, use a domain you control and your own GitHub owner name.

1. [Verify domain ownership](https://docs.github.com/en/pages/configuring-a-custom-domain-for-your-github-pages-site/verifying-your-custom-domain-for-github-pages) in the GitHub account or organization. In the repository, enter the full hostname under **Settings → Pages → Custom domain** and save it.
2. At the DNS provider for `leading.name`, the example record is `kunena` of type `CNAME` pointing to `leading-playground.github.io`. Use the owner hostname alone, without a scheme or repository path. In Cloudflare, use **DNS only** while GitHub validates the record and issues its certificate.
3. Once available, select **Enforce HTTPS**. Run **Publish fork playground** again. The workflow reads the address from Pages unless you supply your own HTTPS `publicUrl`. The upstream root `CNAME` belongs to source builds. Leave it unchanged. The fork builds its own output from Pages settings.
4. Open the [branded demo](https://kunena.leading.name/) and [focused view](https://kunena.leading.name/?toolbar=0) in fresh sessions. The profile skips the countdown automatically. The browser still needs to download and start the runtime.

If the job is skipped, check the variable and the default branch. If the wrong demo opens, verify the committed `site/` folder and use **Reset site**. See [fork troubleshooting](../docs/fork-playground.md#verify-and-troubleshoot-a-fork) and [GitHub's custom domain guide](https://docs.github.com/en/pages/configuring-a-custom-domain-for-your-github-pages-site/managing-a-custom-domain-for-your-github-pages-site).

[Try Store Lab](https://phocacart.leading.name/) · [Compare the Phoca Cart guide](https://github.com/leading-playground/phocacart/tree/main/site#readme)

[Return to the demo repository](../) · [Kunena project](https://github.com/Kunena/Kunena-Forum) · [JoomEngine Playground](https://github.com/joomengine/playground)

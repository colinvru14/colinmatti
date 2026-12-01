# colinmatti

Repo holding the code for my professional portfolio site, [colinmatti.com](https://www.colinmatti.com).

## How it deploys

Everything in `public_html/` is the live site. Pushing to `main` runs
[`.github/workflows/deploy.yml`](.github/workflows/deploy.yml), which checks the PHP
syntax, uploads any changed files to SiteGround over SSH with `rsync`, and then
flushes SiteGround's page cache (`site-tools-client domain update ... flush_cache=1`).
You can also start a deploy by hand from the **Actions** tab ("Run workflow").

- Files deleted from the repo are **not** deleted from the server; remove those by hand.
- To flush the cache by hand: **Site Tools → Speed → Caching → Flush Cache**, or over SSH:
  `site-tools-client -j domain update id=colinmatti.com flush_cache=1`.

### Secrets (Settings → Secrets and variables → Actions)

| Name | What |
| --- | --- |
| `SG_SSH_KEY` | Private deploy key whose public half is imported in SiteGround's SSH Keys Manager |
| `SG_SSH_USER` | SiteGround SSH username (Site Tools → Devs → SSH Keys Manager → SSH Credentials) |

## Layout

```
public_html/
  index.php            page
  contact_submit.php   contact form handler (mail())
  styles/index.css
  images/
  work-with-me.html
  public_assets/
```

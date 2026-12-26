# Rashidul Portfolio — WordPress theme

An editorial WordPress theme adapted from the [HTML portfolio](https://mrashidul.github.io/personal-portfolio/). It starts in **light mode** for new visitors, with a saved light/dark preference thereafter. The supplied portrait, resume PDF, animations and responsive layouts are included.

## Requirements

- WordPress 6.4+ and PHP 8.0+
- [Advanced Custom Fields](https://www.advancedcustomfields.com/) (free edition) for editable field groups. The theme renders verified fallback content without ACF.
- Standard WordPress hosting with PHP and a database. GitHub Pages cannot execute this theme.

## Install

1. Download `rashidul-portfolio-theme.zip` from this repository and upload it in **Appearance → Themes → Add New → Upload Theme**. Activate **Rashidul Portfolio**.
2. Install and activate **Advanced Custom Fields**.
3. Create a page called **Home**, then set it as the static homepage in **Settings → Reading**. The home page's ACF panel edits the hero, portrait, about text, research introduction and contact details.
4. Create a **Research** page with slug `research` and assign the **Research** page template. Its ACF panel edits the study title, overview, methodology and status.
5. Create a **Resume** page with slug `resume` and assign the **Resume** page template. It displays the supplied printable résumé and downloadable PDF.
6. Create a **Blog** page and select it as the posts page in **Settings → Reading**. Standard WordPress posts then appear as articles.
7. Create a **Privacy** page and assign it under **Settings → Privacy**. Review and write your actual policy for your hosting, plugins, analytics and form service.
8. Visit **Settings → Permalinks** and save once so the `/projects/` archive works.

## Edit content

- **Projects → Add New:** title, excerpt, body, featured image, category, status, technology, case study sections and verified links.
- **Experience → Add New:** role title, company, dates, location, work type, technologies, responsibilities and achievements. Use **Order** to set timeline order.
- **Posts:** publish blog articles using normal WordPress editing.

Until project and experience posts are published, the theme shows the supplied portfolio examples and career history as clearly labelled fallback content. Case study details for those examples remain marked as unverified. Adding posts replaces the corresponding fallback cards.

The contact form prepares an email by default and never claims it was sent. To send directly, enter a working HTTPS form-service endpoint in the Home page's ACF fields. The endpoint must accept browser `POST` requests and allow the site's origin. Test delivery before announcing it publicly.

## Files

- `front-page.php`: portfolio homepage
- `archive-portfolio_project.php`, `single-portfolio_project.php`: projects
- `home.php`, `single.php`: blog
- `page-research.php`, `page-resume.php`, `page-privacy.php`: supporting pages
- `inc/acf-fields.php`: ACF Free field groups
- `assets/`: CSS, JavaScript, portrait and PDF

No Node build step is required. The ZIP contains a ready-to-install theme. The project and role post types live in the theme; if you later switch themes, their content remains in WordPress but the admin menus will need those post types registered elsewhere.

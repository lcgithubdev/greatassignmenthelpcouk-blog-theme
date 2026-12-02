GREAT ASSIGNMENT HELP – WORDPRESS THEME
=======================================

INSTALLATION
1. In WordPress, go to Appearance > Themes > Add New > Upload Theme.
2. Upload greatassignmenthelp.zip and activate it.
3. Go to Appearance > Menus and assign menus to Primary Navigation and Footer Navigation.
4. Go to Appearance > Customize > Great Assignment Help to set your login URL, order URL, blog heading and intro.
5. Set a featured image, excerpt, category and author for each post.

BLOG PAGE
- Create a WordPress page named Blog.
- Select the "Blog Listing" page template.
- Publish it and set it as the Posts page only if you prefer WordPress's default posts index instead. WordPress does not allow assigning a page template to the designated Posts page; in that case the theme's home.php is used automatically.
- If using a static front page and a separate posts page, set that under Settings > Reading.

AUTHOR PROFILES
- Author archive URLs are native WordPress URLs, normally /author/username/.
- Add the author's biography and website in Users > Profile.
- Optional social profile fields supported by this theme: linkedin, x_url, youtube (user meta keys). These can be added by your user-profile plugin or custom code.
- Author avatars use the WordPress/Gravatar avatar system.

THEME AUTO-UPDATES (GITHUB RELEASES)
1. Create a public GitHub repository for this theme.
2. Upload the theme files with the directory name "greatassignmenthelp".
3. Create a GitHub Release with a semantic version tag, e.g. v1.0.1.
4. Attach a ZIP named "greatassignmenthelp.zip". The ZIP must contain the top-level directory greatassignmenthelp/ and the theme files inside it. Do not attach GitHub's automatically generated Source code ZIP as the release asset.
5. In WordPress, open Appearance > Theme Updates.
6. Enter owner/repository, save, then visit Dashboard > Updates and click Check Again.

The update checker uses GitHub's public Releases API and checks for a matching release ZIP asset. No GitHub token is required for a public repository. For a private repository, this implementation needs authenticated API/download support and should not be used as-is.

NOTES
- Designed to run on PHP 7.4+ and WordPress 6.0+.
- Bootstrap 5.3.3 and Google Fonts are loaded from their CDNs.
- WordPress core and SEO plugins should manage canonical URLs, sitemap, Open Graph and structured data. The theme intentionally does not duplicate SEO plugin output.
- Test updates and backups on staging before updating production.

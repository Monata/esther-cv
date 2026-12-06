# Esther Hyhlíková’s WordPress CV

[Open the CV in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/Monata/esther-cv/wordpress-conversion/blueprint.json). You can open **Pages** in the demo dashboard and edit either page.

## Install on your WordPress site

1. Download the [theme ZIP](https://raw.githubusercontent.com/Monata/esther-cv/wordpress-conversion/downloads/esther-cv.zip). In **Appearance → Themes → Add New → Upload Theme**, upload the ZIP and activate it.
2. Extract **esther-cv.xml** from the ZIP. In **Tools → Import → WordPress**, run the importer, choose the XML file, and assign the content to your existing account.
3. Open **Pages → CV** and **Pages → Portfolio**. Both import as drafts. Review them and publish when ready. To use the CV as the front page, select it under **Settings → Reading → A static page**.

The page editor lets you change roles, dates, project descriptions, links, and contact details. Select an email button and edit its `mailto:` link to change the address. Navigation follows the imported pages when their slugs change. The WordPress demo publishes its own copies of the pages so you can follow the links immediately.

The theme shares its layout and email script with the original HTML site. Local font files include their [license](fonts/OFL.txt). The ZIP contains the theme and the WordPress content export. To rebuild it after committing theme changes, run `git archive --prefix=esther-cv/ -o downloads/esther-cv.zip HEAD`.

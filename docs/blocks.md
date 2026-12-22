# Website blocks: content and support guide

Updated December 16, 2026 · Archdiocese of Baltimore

Use this guide to choose and edit the website's reusable content sections. It is intended for content editors, support staff and client reviewers. You do not need to know PHP or CSS.

## Getting started

1. Open the page in WordPress and select **Edit**.
2. In the block editor, use the **+** inserter and search for a block by name. You can also browse the Baltimore patterns.
3. Select the block and use its settings to fill in content. Some blocks show an editing form; others can be edited directly in the page.
4. Use the drag handles to reorder repeating items, and select images or files from the Media Library.
5. Preview the page on desktop and mobile. Save as a draft or update/publish according to your editorial process.

An **eyebrow** is the small label above a heading. A **CTA** (call to action) is a link or button encouraging a visitor to take a next step. A **featured image** is the image assigned to a page or record in WordPress. A **pattern** is a ready-made arrangement of ordinary editable blocks.

## Block library

There are 12 theme-supported custom blocks, including one legacy block kept for existing pages. Eleven are available for new content; the Contact & Form pattern replaces the legacy block for new sections.

| Need | Block | Best for |
| --- | --- | --- |
| Opening section | [Hero](blocks/hero.md) | Create the large opening section of a landing page. Choose a video or a rotating set of images with text and links. |
| Promotion | [Featured Content Slider](blocks/featured-content-slider.md) | Feature a small collection of important campaigns, initiatives or announcements in a full-width image slider. |
| Navigation | [Navigate / Feature Grid](blocks/feature-grid.md) | Present important destinations as clickable icon cards. |
| Navigation | [Image CTA Grid](blocks/image-cta-grid.md) | Create a visually prominent set of four linked image cards with an introductory panel. |
| Promotion | [Image & Text Banner](blocks/image-text-banner.md) | Combine a strong image with a short message and optional calls to action. |
| Impact | [Stats / Impact](blocks/stats.md) | Show important numbers with short descriptions. |
| Media | [Media Center](blocks/media-center.md) | Display recent media items in a tabbed section. |
| News | [RSS News](blocks/rss-news.md) | Display the latest news from an external publisher automatically. |
| Cards | [Content Card Grid](blocks/content-card-grid.md) | Create a flexible collection of linked content cards, manually or from existing WordPress records. |
| Resources | [Resource Directory](blocks/resource-directory.md) | Organize files and links into a page-based directory with category navigation. |
| People | [Staff Grid](blocks/staff-grid.md) | Display staff portraits, names and roles in a team section. |
| Contact | [Contact & Form (legacy / pattern)](blocks/contact-form.md) | Present contact information alongside a form. |

## Native WordPress blocks and patterns

Use ordinary Heading, Paragraph, List, Image, Gallery, Quote, Table, Buttons and other native blocks for editorial content. They inherit the site's typography and colors.

- **Paragraph styles:** select Eyebrow for a small introductory label, or Lead for introductory text.
- **Accordion:** use the native Accordion block for FAQs or collapsible details. The theme adds optional eyebrow, heading and alignment settings; edit the individual titles and contents directly.
- **Media & Text Section pattern:** a wide image/text layout with editable eyebrow, heading, lead, paragraphs and buttons. Replace the sample text and image.
- **Contact & Form pattern:** the recommended way to add a contact section. See the [Contact & Form guide](blocks/contact-form.md).

The old Pillars and Community Slider blocks are no longer part of this site's supported library. Use Feature Grid, Content Card Grid or Featured Content Slider as appropriate. Use RSS News rather than the basic RSS block.

## Pages that generate their own content

| Page / section | Where to edit |
| --- | --- |
| Regular interior pages | Pages → Edit. Set a featured image for the hero, optionally customize the hero title/eyebrow and add section links in the page settings. For jump links, give a destination block an HTML Anchor and link to it using #anchor-name. |
| Media Center | Edit the page using the Media Center template to change its title, featured image and available page settings. It shows a saved frontend preview rather than the standard content editor. Add media in their respective WordPress menus; the page automatically shows up to seven recent entries per category. Filters work without a reload. |
| Policy Library | Edit the landing page's Content Card Grid for the directory introduction and category selection. Edit policy records and their categories separately. The category and document navigation is generated automatically. |
| Ministries & Offices | Add or edit Ministries in WordPress and assign Ministry Groups where appropriate. Ungrouped ministries link directly; groups expand to list their members. Single ministry pages use ordinary editorial blocks and generated navigation. The archive hero is in Theme Settings → Ministries. |
| Staff | Edit central Staff records for reusable names, roles and portraits. Choose these records in a Staff Grid. |

## Publishing checklist

- Use approved copy, accurate contact details and current statistics. Replace demo notices and placeholder text only with verified content.
- Use descriptive links, meaningful image alternative text where appropriate and properly ordered headings. Avoid placing important text only in images.
- Preview mobile and desktop; check image crops, long titles, buttons and file links.
- For dynamic lists, check that source records are published and correctly categorized. For forms, verify the intended form and test delivery.
- Use the existing Styles / Block Showcase page, if configured on the site, to compare examples. It is an editorial reference, not a source of official content.

## Support

If a block or field is missing, note the page URL, the block name, the settings you chose and what you expected to see. Include a screenshot if useful. Some controls depend on the chosen style or content source. A missing feature may require a site configuration change rather than a new block.

This guide documents the implemented theme settings, not a live audit of every page. Site-specific content, form configuration and media integrations should be verified before launch.

### External media sources
Podcasts use Captivate players configured in Appearance → Customize → Podcast Settings. Videos use the latest three uploads from the channel configured in Video Settings; the Media Center page shows seven. Select Videos (YouTube) or Podcasts (Captivate) in the block tabs. No individual WordPress video or podcast posts are required.

# Course Catalog System (ACF)

ACF-powered course catalog with **client-side** filters (AND across taxonomies, OR within), hierarchical sub-term priority, accessible off-canvas sidebar, and optional pagination — no AJAX required.

**Author:** Brady Candell  
**Text Domain:** `bdc-ccs`

## Features
- Two ACF blocks: **Course Catalog Sidebar** and **Course Catalog Loop**
- Mobile-first off-canvas sidebar → static on desktop
- AND/OR filter logic, sub-term > main term
- Deterministic sorting: **Grade → Subject → Title**
- Basic client-side pagination (configurable)

## Install
1. Ensure **ACF Pro** is active.
2. Drop this folder into `wp-content/plugins/` and activate **Course Catalog System**.
3. Add the two blocks to a page.

## Markup & Classes
Each course card should include classes like `term-<slug>` / `subterm-<slug>` (e.g., `term-math subterm-algebra`). The sidebar checkboxes must share taxonomy `name` attributes.

## Dev Notes
- PHP functions are prefixed (`bdc_ccs_`) and magic numbers replaced with constants.
- Templates escape output and use translatable strings.
- JS wrapped in an IIFE; pagination defaults to 12 per page.
- Add/extend your own ACF-driven filter groups in `templates/course-catalog-sidebar.php`.

## License
GPL-2.0-or-later

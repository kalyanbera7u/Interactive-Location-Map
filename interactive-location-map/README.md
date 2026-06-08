# Interactive Location Map for Elementor

**Author:** Kalyan Bera  
**Author URI:** https://github.com/kalyanbera7u  
**Version:** 1.0.10  
**Requires:** WordPress 6.0+, PHP 7.4+, Elementor

Interactive Location Map for Elementor is a custom Elementor addon widget for building flexible Leaflet/OpenStreetMap location maps without Google Maps or a paid API key.

## Features

- Elementor widget: **Interactive Location Map**
- Custom Elementor category: **Custom Map Widgets**
- Leaflet.js and OpenStreetMap map rendering
- No Google Maps and no paid API key required
- Locations are managed as a normal public WordPress CPT: **Map Locations**
- Location markers with popups
- Default marker, custom marker image, Elementor icon marker, and sanitized SVG marker support
- Location categories are managed through the **Location Categories** taxonomy
- Listing inside the map or outside the map
- Outside listing positions: left, right, above, below
- Inside listing overlay positions: top left, top center, top right, middle left, middle right, bottom left, bottom center, bottom right
- Vertical or horizontal listing direction
- Listing alignment controls
- Responsive width, gap, and column ratio controls
- Mobile layout controls
- Grid/list or Owl Carousel listing mode
- Owl Carousel fallback if Owl is not available
- Elementor icon, custom SVG, and image carousel arrows
- Live search with instant marker/list filtering
- Category filters as button row or dropdown
- Combined search + category filtering
- Auto-fit map bounds after filtering
- Popup content visibility controls
- Location card content visibility controls
- Map tile presets and custom tile URL support
- CSS map filter controls for opacity, brightness, contrast, saturation, grayscale, and hue rotate
- Multiple widget instances on the same page
- Basic accessibility for search, filters, cards, links, and carousel arrows

## Installation

1. Download the plugin ZIP file.
2. In WordPress admin, go to **Plugins > Add New > Upload Plugin**.
3. Upload `interactive-location-map.zip`.
4. Activate **Interactive Location Map for Elementor**.
5. Make sure Elementor is active.

## How to Use the Widget

1. Edit a page with Elementor.
2. Open the **Custom Map Widgets** category.
3. Drag **Interactive Location Map** into the page.
4. Configure map settings, listing layout, search, filters, marker style, popup style, and card style. Locations are loaded from **Map Locations** in the dashboard.

## How to Add Locations

Go to **Map Locations > Add New**. Each location is a real WordPress post, so the post title is the location name and the editor content can be used for a full location detail page. Because the CPT is public and supports the editor, thumbnail, excerpt, revisions, custom fields, and Elementor support, you can design single location pages with Elementor or with a normal theme template.

Default fields are available in the **Location Details** meta box:

- Address
- Latitude
- Longitude
- Phone
- Email
- Website URL
- Button text and button URL
- Short description
- Marker image URL

Assign terms from **Location Categories** to use category filtering on the map. Only published locations with valid numeric latitude and longitude values are rendered as markers.

## Listing Layouts

Under **Listing Display Controls**, choose:

- **Inside Map** to show cards as a map overlay
- **Outside Map** to show cards outside the map

Outside positions include left, right, above, and below. Inside positions include top, middle, and bottom overlay placements.

## Carousel Mode

Set **Listing View Mode** to **Carousel** to use Owl Carousel for the location cards.

The plugin does not enqueue Owl Carousel by itself because many Elementor themes already include it. If Owl Carousel is missing, the plugin gracefully falls back to a horizontal list and safe fallback arrows.

## Category Filters

Enable **Show Category Filter** and choose a layout:

- **Button Row**: displays categories as clickable buttons.
- **Dropdown**: displays categories in a select field.

Categories are generated dynamically from the Location Categories taxonomy assigned to Map Location posts.

## Live Search

Enable **Show Search Box**. Search filters instantly while typing across:

- Title
- Address
- Category
- Description
- Phone
- Email

Search and category filters work together. Dynamic fields created in **Map Locations → Field Builder** are included in the live search when they are visible in the widget.

## Search Placement

The search box has simplified placement controls. Outside-map search supports Top Left and Top Right. Inside-map search supports Top, Right, Bottom, and Left.

## Marker Customization

Marker type options:

- Default Leaflet marker
- Custom image
- Elementor icon
- Custom SVG

Custom SVG values are sanitized with a strict allow-list. Script tags, event handlers, iframes, and unsafe attributes are removed.

## Map Color and Tile Presets

Tile presets include:

- Default OpenStreetMap
- Light Map
- Dark Map
- Gray Scale Map
- Humanitarian Map
- Custom Tile URL

You can also adjust map visual style using CSS filters without changing tile provider.

## OpenStreetMap Tile Usage Note

OpenStreetMap public tiles are suitable for light usage. For high-traffic or commercial websites, use a dedicated tile provider or the widget's custom tile URL option to avoid usage-limit or availability issues.

## Security Notes

- PHP files include ABSPATH checks.
- Frontend output is escaped.
- CPT location field values are sanitized before saving and before frontend output.
- Latitude and longitude are validated.
- URLs, emails, phone numbers, categories, and descriptions are sanitized.
- Custom SVG is sanitized through a strict allowed tag and attribute list.
- Frontend data is encoded through `wp_json_encode()`.
- No AJAX/REST endpoint is added because it is not required.
- No Google Maps API is used.
- No Swiper is used.
- No `@ini_set()`, `eval()`, or executable `base64_decode()` is used.


## Location Field Builder

Go to **Map Locations > Field Builder** to create ACF-style custom fields. After saving fields there, they automatically appear inside the **Location Details** meta box on every Map Location edit screen. Each field can be controlled independently for:

- Show in frontend card
- Show in marker popup
- Include in live search

Supported field types include Text, Textarea, WYSIWYG Editor, Number, Email, URL, Image URL, and Date. Core map fields such as title, address, latitude, and longitude are preserved so the map can keep working correctly.

## v1.0.5 Update
- Removed the Elementor repeater as the location data source.
- Added the Map Locations CPT, Location Categories taxonomy, and Field Builder.
- Widget loads published Map Location posts automatically.

## v1.0.10 Update
- Made Map Locations a public CPT with archive/single pages and normal WordPress template support.
- Added editor, excerpt, thumbnail, revisions, custom fields, page attributes, and Elementor post type support for location detail pages.
- Improved the field builder so created fields work like ACF-style fields and appear inside each Location edit screen.
- Added optional single-location detail page links for card buttons and card titles.

## Future Improvements

- ACF repeater support
- Additional custom post type source support
- AJAX filtering
- Marker clustering
- Radius search
- CSV import/export
- GeoJSON support
- Service area polygon drawing
- Multiple tile provider presets
- Dynamic Elementor query support
- WooCommerce store location support


## v1.0.3 Update
- Removed Default Latitude and Default Longitude controls from the Elementor widget.
- Removed Default Zoom, Minimum Zoom, and Maximum Zoom controls. The map now initializes from the first valid marker and supports normal interactive zoom using Leaflet zoom buttons, mouse wheel/trackpad, double click, keyboard, and touch gestures.
- Improved listing scroll behavior: vertical listings match the map height and scroll vertically; horizontal listings use a single row and scroll horizontally when there are more cards than available width.


## v1.0.4 Update
- Simplified search placement controls. Outside-map search now supports Top Left and Top Right only. Inside-map search now supports Top, Right, Bottom, and Left only.
- Fixed listing height when category filters are placed above or inside the listing so the listing wrapper stays equal to the map height and the cards scroll inside the available space.

## Version 1.0.10 Notes

- Removed the separate Elementor **Field Builder Fields** section.
- Backend Field Builder fields now appear directly inside **Location Card Controls** and **Popup Controls**.
- Added card and popup single-location-page link options: no link, title link, button, or title plus button.
- Replaced raw custom SVG marker input with an SVG upload control.
- Constrained Elementor marker icon sizing so icons cannot break the map layout.
- Fixed inside-map search placement with four clean options: Top Left, Top Right, Bottom Left, Bottom Right.


## v1.0.10 Update
- Fixed Elementor icon marker rendering with tighter icon markup sanitization and CSS constraints.
- Added one unified Button Controls section with optional Elementor icon before/after the text.
- Added one unified Button Style Controls section for card, popup, single-page, and direction buttons.

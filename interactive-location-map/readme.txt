=== Interactive Location Map for Elementor ===
Contributors: kalyanbera7u
Tags: elementor, map, leaflet, openstreetmap, locations, store locator
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.10
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A custom Elementor widget for displaying interactive location maps using Leaflet and OpenStreetMap with flexible listing layouts, filters, live search, popups, carousel listings, and custom markers.

== Description ==

Interactive Location Map for Elementor adds a production-ready Elementor widget named Interactive Location Map under the Custom Map Widgets category.

The widget uses Leaflet.js and OpenStreetMap. It does not use Google Maps and does not require a paid API key.

Features include a public Map Locations custom post type with single/archive pages, Location Categories taxonomy, ACF-style backend field manager, custom markers, map popups, live search, category filters as buttons or dropdown, inside/outside listing layouts, Owl Carousel listing mode, responsive layout controls, and map styling controls.

OpenStreetMap public tiles are suitable for light usage. High-traffic commercial websites should use a dedicated tile provider or the custom tile URL option.

== Installation ==

1. Upload the plugin ZIP from Plugins > Add New > Upload Plugin.
2. Activate the plugin.
3. Ensure Elementor is installed and active.
4. Edit a page with Elementor.
5. Add the Interactive Location Map widget from Custom Map Widgets.

== Frequently Asked Questions ==


= How do I add locations? =

Go to Map Locations > Add New, use the post title as the location name, add normal content for the single/detail page, fill the Location Details fields, assign Location Categories, and publish. The Elementor widget automatically uses published Map Location posts.

= Can I add/remove fields? =

Yes. Go to Map Locations > Field Builder. You can add ACF-style fields using simple Label / Key / Type rows. After saving, those fields automatically appear under each Map Location edit screen. The WordPress title is used as the Location Name, and latitude/longitude fields are needed for markers to show on the map.

= What happens when the plugin is deactivated? =

The Elementor widget stops rendering, but the Map Location posts and categories remain stored in the database.

= Does this use Google Maps? =

No. It uses Leaflet.js and OpenStreetMap.

= Does it need a paid API key? =

No paid API key is required by default.

= Does it use Swiper? =

No. Carousel mode uses Owl Carousel only when Owl Carousel is available.

= Does it support multiple maps on one page? =

Yes. Each widget instance initializes independently.

= What happens if Owl Carousel is not available? =

The listing gracefully falls back to a horizontal/list layout with safe fallback arrows.

== Changelog ==

= 1.0.10 =
* Made Map Locations a public CPT with archive/single pages and normal template support.
* Added editor, excerpt, thumbnail, revisions, custom-fields, page-attributes, and Elementor post type support.
* Improved ACF-style field builder fields inside each Location edit screen.
* Added optional single-location page links for card buttons and card titles.

= 1.0.5 =
* Replaced Elementor location repeater with a Map Locations custom post type.
* Added Location Categories taxonomy.
* Added backend Field Builder for adding/removing ACF-style fields that appear under each location post.
* Preserved location posts/categories on deactivation and uninstall.

= 1.0.4 =
* Simplified search placement controls.
* Fixed listing height when category filters are above or inside the listing.

= 1.0.3 =
* Removed default latitude/longitude and min/default/max zoom controls.
* Added automatic marker-based map center/zoom initialization with normal interactive zoom behavior.
* Added equal-height vertical listing scroll and horizontal listing scroll behavior.

= 1.0.1 =
* Initial release.


## v1.0.3 Update
- Removed Default Latitude and Default Longitude controls from the Elementor widget.
- Removed Default Zoom, Minimum Zoom, and Maximum Zoom controls. The map now initializes from the first valid marker and supports normal interactive zoom using Leaflet zoom buttons, mouse wheel/trackpad, double click, keyboard, and touch gestures.
- Improved listing scroll behavior: vertical listings match the map height and scroll vertically; horizontal listings use a single row and scroll horizontally when there are more cards than available width.


## v1.0.4 Update
- Simplified search placement controls. Outside-map search now supports Top Left and Top Right only. Inside-map search now supports Top, Right, Bottom, and Left only.
- Fixed listing height when category filters are placed above or inside the listing so the listing wrapper stays equal to the map height and the cards scroll inside the available space.


## v1.0.5 Update
- Locations now come from the Map Locations custom post type instead of an Elementor repeater.
- Admins can manage fields from Map Locations > Field Builder.
- Category filtering uses the Location Categories taxonomy.


## v1.0.10 Update
- Map Locations are now public posts with detail pages.
- Location posts can be edited with Elementor or a normal theme template.
- Created fields from Map Locations > Field Builder show under each location post.

= 1.0.10 =
* Removed separate Field Builder Fields widget panel.
* Backend fields now appear in Location Card Controls and Popup Controls.
* Added single Location page title/button link options for cards and popups.
* Replaced marker custom SVG textarea with media upload.
* Fixed Elementor icon marker sizing and inside-map search overlay positions.


## v1.0.10 Update
- Fixed Elementor icon marker rendering with tighter icon markup sanitization and CSS constraints.
- Added one unified Button Controls section with optional Elementor icon before/after the text.
- Added one unified Button Style Controls section for card, popup, single-page, and direction buttons.

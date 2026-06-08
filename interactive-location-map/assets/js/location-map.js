(function ($) {
  'use strict';

  var instances = {};

  function escapeHtml(value) {
    return String(value || '').replace(/[&<>'"]/g, function (char) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' })[char];
    });
  }

  function safeUrl(value) {
    var url = String(value || '');
    if (!url) {
      return '';
    }
    if (/^(https?:|mailto:|tel:)/i.test(url)) {
      return url;
    }
    return '';
  }


  function fieldVisible(location, key, context) {
    if (!location || !location.fields || !location.fields[key]) {
      return true;
    }
    var field = location.fields[key];
    return context === 'popup' ? field.showPopup !== false : field.showCard !== false;
  }

  function popupFieldHtml(field) {
    if (!field || !field.value || field.showPopup === false) {
      return '';
    }
    var key = escapeHtml(field.key || 'custom');
    var label = escapeHtml(field.label || '');
    var value = String(field.value || '');
    var html = '<div class="ilm-popup-field ilm-popup-field-' + key + '">';
    if (label) {
      html += '<span class="ilm-popup-field-label">' + label + ':</span> ';
    }
    if (field.type === 'url' && safeUrl(value)) {
      html += '<a href="' + escapeHtml(value) + '" target="_blank" rel="noopener noreferrer">' + escapeHtml(value) + '</a>';
    } else if (field.type === 'email') {
      html += '<a href="mailto:' + escapeHtml(value) + '">' + escapeHtml(value) + '</a>';
    } else if (field.type === 'image' && safeUrl(value)) {
      html += '<img src="' + escapeHtml(value) + '" alt="' + label + '" loading="lazy" />';
    } else if (field.type === 'textarea' || field.type === 'wysiwyg') {
      html += String(value);
    } else {
      html += '<span>' + escapeHtml(value) + '</span>';
    }
    html += '</div>';
    return html;
  }

  function InteractiveLocationMap(element) {
    this.el = element;
    this.$el = $(element);
    this.config = this.getConfig();
    this.id = this.config.id || this.el.id || Math.random().toString(36).slice(2);
    this.mapEl = this.$el.find('.ilm-map').get(0);
    this.listEl = this.$el.find('.ilm-listing-items').get(0);
    this.$list = $(this.listEl);
    this.searchInput = this.$el.find('.ilm-search-input').get(0);
    this.filterButtons = this.$el.find('.ilm-filter-button');
    this.filterSelect = this.$el.find('.ilm-filter-select').get(0);
    this.noResults = this.$el.find('.ilm-no-results').get(0);
    this.map = null;
    this.markers = {};
    this.visibleIds = [];
    this.activeId = null;
    this.carouselReady = false;
    this.initialized = false;

    this.init();
  }

  InteractiveLocationMap.prototype.getConfig = function () {
    var raw = this.$el.attr('data-ilm-config') || '{}';
    try {
      return JSON.parse(raw);
    } catch (error) {
      return {};
    }
  };

  InteractiveLocationMap.prototype.init = function () {
    if (this.initialized) {
      return;
    }

    if (!window.L || !this.mapEl) {
      this.$el.find('.ilm-map-loading').text('Leaflet is required for the map.');
      return;
    }

    this.initMap();
    this.bindEvents();
    this.applyFilters();
    this.initCarousel();
    this.initialized = true;
  };

  InteractiveLocationMap.prototype.initMap = function () {
    var mapConfig = this.config.map || {};
    var center = [Number(mapConfig.lat || 0), Number(mapConfig.lng || 0)];

    var initialZoom = Math.max(1, Math.min(20, Number(mapConfig.initialZoom || 10)));

    this.map = window.L.map(this.mapEl, {
      center: center,
      zoom: initialZoom,
      scrollWheelZoom: Boolean(mapConfig.scrollWheelZoom),
      dragging: Boolean(mapConfig.dragging),
      zoomControl: Boolean(mapConfig.zoomControl),
      doubleClickZoom: true,
      touchZoom: true,
      boxZoom: true,
      keyboard: true
    });

    window.L.tileLayer(mapConfig.tileUrl || 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: mapConfig.attribution || '&copy; OpenStreetMap contributors'
    }).addTo(this.map);

    this.$el.find('.ilm-map-loading').hide();
    this.addMarkers();

    var self = this;
    setTimeout(function () {
      if (self.map) {
        self.map.invalidateSize();
        self.fitVisibleBounds();
      }
    }, 150);
  };

  InteractiveLocationMap.prototype.addMarkers = function () {
    var self = this;
    var locations = this.config.locations || [];

    locations.forEach(function (location) {
      if (typeof location.lat === 'undefined' || typeof location.lng === 'undefined') {
        return;
      }

      var markerOptions = {};
      var icon = self.createMarkerIcon(location);
      if (icon) {
        markerOptions.icon = icon;
      }

      var marker = window.L.marker([Number(location.lat), Number(location.lng)], markerOptions);
      marker.bindPopup(self.buildPopupHtml(location));
      marker.on('click', function () {
        self.activateLocation(location.id, true);
      });

      self.markers[location.id] = marker;
      marker.addTo(self.map);
    });
  };

  InteractiveLocationMap.prototype.createMarkerIcon = function (location) {
    var markerConfig = this.config.marker || {};
    var locationMarker = location.marker || {};
    var type = locationMarker.type || markerConfig.type || 'default';
    var width = Number(markerConfig.width || 34);
    var height = Number(markerConfig.height || 42);
    var anchor = markerConfig.anchor || [Math.round(width / 2), height];
    var popupAnchor = markerConfig.popupAnchor || [0, -height];
    var image = locationMarker.image || markerConfig.image || '';
    var html = locationMarker.html || markerConfig.html || '';

    if (type === 'custom_image' && image) {
      return window.L.icon({
        iconUrl: image,
        iconSize: [width, height],
        iconAnchor: anchor,
        popupAnchor: popupAnchor
      });
    }

    if ((type === 'elementor_icon' || type === 'custom_svg') && html) {
      var fontSize = Math.max(12, Math.round(Math.min(width, height) * 0.46));
      return window.L.divIcon({
        html: '<span class="ilm-div-marker-inner" style="width:' + width + 'px;height:' + height + 'px;--ilm-marker-icon-size:' + fontSize + 'px;line-height:1;overflow:hidden;"><span class="ilm-marker-icon-content">' + html + '</span></span>',
        className: 'ilm-div-marker ilm-marker-' + escapeHtml(location.id),
        iconSize: [width, height],
        iconAnchor: anchor,
        popupAnchor: popupAnchor
      });
    }

    return null;
  };

  InteractiveLocationMap.prototype.buildButtonContent = function (text) {
    var button = this.config.button || {};
    var label = '<span class="ilm-button-text">' + escapeHtml(text || '') + '</span>';
    var icon = button.iconHtml || '';
    var position = button.iconPosition === 'after' ? 'after' : 'before';

    if (!icon) {
      return label;
    }

    var iconHtml = '<span class="ilm-button-icon ilm-button-icon-' + position + '" aria-hidden="true">' + icon + '</span>';
    return position === 'after' ? label + iconHtml : iconHtml + label;
  };

  InteractiveLocationMap.prototype.buildPopupHtml = function (location) {
    var popup = this.config.popup || {};
    var html = '<div class="ilm-popup">';

    var singlePageMode = popup.singlePageLink || 'none';
    var canLinkSingle = location.permalink && (singlePageMode === 'title' || singlePageMode === 'title_button');
    if (popup.showTitle && fieldVisible(location, 'title', 'popup') && location.title) {
      if (canLinkSingle && safeUrl(location.permalink)) {
        html += '<h3 class="ilm-popup-title"><a href="' + escapeHtml(location.permalink) + '">' + escapeHtml(location.title) + '</a></h3>';
      } else {
        html += '<h3 class="ilm-popup-title">' + escapeHtml(location.title) + '</h3>';
      }
    }
    if (popup.showAddress && fieldVisible(location, 'address', 'popup') && location.address) {
      html += '<div class="ilm-popup-address">' + escapeHtml(location.address) + '</div>';
    }
    if (popup.showDescription && fieldVisible(location, 'description', 'popup') && location.description) {
      html += '<div class="ilm-popup-description">' + String(location.description) + '</div>';
    }

    if (location.fields) {
      Object.keys(location.fields).forEach(function (fieldKey) {
        if (['title', 'address', 'latitude', 'longitude', 'phone', 'email', 'website_url', 'button_text', 'button_url', 'description', 'marker_image'].indexOf(fieldKey) !== -1) {
          return;
        }
        html += popupFieldHtml(location.fields[fieldKey]);
      });
    }

    if (popup.showPhone && fieldVisible(location, 'phone', 'popup') && location.phone) {
      var phoneUrl = String(location.phone).replace(/[^0-9+]/g, '');
      html += '<a class="ilm-popup-link" href="tel:' + escapeHtml(phoneUrl) + '">' + escapeHtml(location.phone) + '</a>';
    }
    if (popup.showEmail && fieldVisible(location, 'email', 'popup') && location.email) {
      html += '<a class="ilm-popup-link" href="mailto:' + escapeHtml(location.email) + '">' + escapeHtml(location.email) + '</a>';
    }
    if (popup.showWebsite && fieldVisible(location, 'website_url', 'popup') && safeUrl(location.website_url)) {
      html += '<a class="ilm-popup-link" href="' + escapeHtml(location.website_url) + '" target="_blank" rel="noopener noreferrer">Website</a>';
    }
    if (location.permalink && (singlePageMode === 'button' || singlePageMode === 'title_button') && safeUrl(location.permalink)) {
      html += '<a class="ilm-popup-directions ilm-popup-single-link ilm-map-button" href="' + escapeHtml(location.permalink) + '">' + this.buildButtonContent(popup.singlePageText || 'View Details') + '</a>';
    }
    if (popup.showDirections) {
      var directionUrl = 'https://www.openstreetmap.org/directions?route=;' + encodeURIComponent(location.lat + ',' + location.lng) + '#map=17/' + encodeURIComponent(location.lat) + '/' + encodeURIComponent(location.lng);
      html += '<a class="ilm-popup-directions ilm-map-button" href="' + directionUrl + '" target="_blank" rel="noopener noreferrer">' + this.buildButtonContent(popup.directionsText || 'Get Directions') + '</a>';
    }

    html += '</div>';
    return html;
  };

  InteractiveLocationMap.prototype.bindEvents = function () {
    var self = this;

    this.$el.on('click', '.ilm-location-card', function (event) {
      if ($(event.target).closest('a').length) {
        return;
      }
      self.activateLocation($(this).attr('data-location-id'), false);
    });

    this.$el.on('keydown', '.ilm-location-card', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        self.activateLocation($(this).attr('data-location-id'), false);
      }
    });

    if (this.searchInput) {
      $(this.searchInput).on('input', function () {
        self.applyFilters();
      });
    }

    this.filterButtons.on('click', function () {
      self.filterButtons.removeClass('is-active').attr('aria-pressed', 'false');
      $(this).addClass('is-active').attr('aria-pressed', 'true');
      if (self.filterSelect) {
        self.filterSelect.value = $(this).attr('data-category') || 'all';
      }
      self.applyFilters();
    });

    if (this.filterSelect) {
      $(this.filterSelect).on('change', function () {
        var selected = this.value || 'all';
        self.filterButtons.removeClass('is-active').attr('aria-pressed', 'false');
        self.filterButtons.filter('[data-category="' + selected + '"]').addClass('is-active').attr('aria-pressed', 'true');
        self.applyFilters();
      });
    }

    $(window).on('resize.ilm-' + this.id, function () {
      if (self.map) {
        self.map.invalidateSize();
      }
    });
  };

  InteractiveLocationMap.prototype.getSelectedCategory = function () {
    if (this.filterSelect) {
      return this.filterSelect.value || 'all';
    }

    var active = this.$el.find('.ilm-filter-button.is-active').attr('data-category');
    return active || 'all';
  };

  InteractiveLocationMap.prototype.applyFilters = function () {
    var self = this;
    var search = this.searchInput ? String(this.searchInput.value || '').toLowerCase().trim() : '';
    var category = this.getSelectedCategory();
    var visibleIds = [];

    this.destroyCarousel();

    this.$el.find('.ilm-location-card').each(function () {
      var $card = $(this);
      var cardCategory = $card.attr('data-category') || '';
      var cardCategories = String($card.attr('data-categories') || cardCategory).split('|');
      var cardSearch = ($card.attr('data-search') || '').toLowerCase();
      var matchCategory = category === 'all' || cardCategory === category || cardCategories.indexOf(category) !== -1;
      var matchSearch = !search || cardSearch.indexOf(search) !== -1;
      var visible = matchCategory && matchSearch;
      var id = $card.attr('data-location-id');

      $card.toggle(visible);
      $card.attr('aria-hidden', visible ? 'false' : 'true');

      if (self.markers[id]) {
        if (visible) {
          if (!self.map.hasLayer(self.markers[id])) {
            self.markers[id].addTo(self.map);
          }
          visibleIds.push(id);
        } else if (self.map.hasLayer(self.markers[id])) {
          self.map.removeLayer(self.markers[id]);
        }
      }
    });

    this.visibleIds = visibleIds;

    if (this.noResults) {
      this.noResults.hidden = visibleIds.length > 0;
    }

    this.fitVisibleBounds();
    this.initCarousel();
  };

  InteractiveLocationMap.prototype.fitVisibleBounds = function () {
    var self = this;
    var mapConfig = this.config.map || {};

    if (!this.map || !mapConfig.autoFit || !this.visibleIds.length) {
      return;
    }

    var points = this.visibleIds.map(function (id) {
      return self.markers[id] ? self.markers[id].getLatLng() : null;
    }).filter(Boolean);

    if (!points.length) {
      return;
    }

    var preferredZoom = Math.max(1, Math.min(20, Number(mapConfig.singleMarkerZoom || mapConfig.initialZoom || 10)));

    if (points.length === 1) {
      this.map.setView(points[0], preferredZoom);
      return;
    }

    this.map.fitBounds(window.L.latLngBounds(points), { padding: [30, 30], maxZoom: preferredZoom });
  };

  InteractiveLocationMap.prototype.activateLocation = function (id, fromMarker) {
    var marker = this.markers[id];
    var markerConfig = this.config.marker || {};
    if (!marker || !this.map) {
      return;
    }

    this.activeId = id;
    this.$el.find('.ilm-location-card').removeClass('is-active').attr('aria-current', 'false');
    var $card = this.$el.find('.ilm-location-card[data-location-id="' + id + '"]');
    $card.addClass('is-active').attr('aria-current', 'true');

    Object.keys(this.markers).forEach(function (markerId) {
      var markerEl = this.markers[markerId].getElement && this.markers[markerId].getElement();
      if (markerEl) {
        markerEl.style.transform = markerEl.style.transform.replace(/ scale\([^)]*\)/, '');
      }
    }, this);

    var activeMarkerEl = marker.getElement && marker.getElement();
    if (activeMarkerEl && markerConfig.activeScale) {
      activeMarkerEl.style.transform += ' scale(' + Number(markerConfig.activeScale) + ')';
    }

    if (!fromMarker) {
      this.map.panTo(marker.getLatLng());
      marker.openPopup();
    }

    this.goToCarouselCard($card);
  };

  InteractiveLocationMap.prototype.initCarousel = function () {
    var listing = this.config.listing || {};
    var carousel = this.config.carousel || {};
    var mobileOnly = listing.mobileLayout === 'carousel_mobile_only';
    var shouldCarousel = listing.viewMode === 'carousel' || (mobileOnly && window.matchMedia('(max-width: 767px)').matches);

    if (!shouldCarousel || !this.$list.length) {
      return;
    }

    if (!$.fn.owlCarousel) {
      if (this.config.isAdmin && window.console && console.warn) {
        console.warn('Interactive Location Map: Owl Carousel is not available. Falling back to list layout.');
      }
      this.addFallbackArrows();
      return;
    }

    this.$list.addClass('owl-carousel');
    this.$list.owlCarousel({
      items: Number(carousel.itemsDesktop || 3),
      margin: Number(carousel.margin || 16),
      smartSpeed: Number(carousel.speed || 500),
      autoplay: Boolean(carousel.autoplay),
      autoplayTimeout: Number(carousel.autoplaySpeed || 3000),
      autoplayHoverPause: Boolean(carousel.pauseHover),
      loop: Boolean(carousel.loop),
      dots: Boolean(carousel.dots),
      nav: Boolean(carousel.arrows),
      center: Boolean(carousel.center),
      navText: [carousel.prevHtml || '‹', carousel.nextHtml || '›'],
      responsive: {
        0: { items: Number(carousel.itemsMobile || 1) },
        768: { items: Number(carousel.itemsTablet || 2) },
        1025: { items: Number(carousel.itemsDesktop || 3) }
      }
    });

    this.$list.closest('.ilm-listing-wrap').addClass('is-owl-ready ilm-arrow-' + (carousel.arrowPosition || 'inside_carousel'));
    this.carouselReady = true;
  };

  InteractiveLocationMap.prototype.destroyCarousel = function () {
    if (this.carouselReady && $.fn.owlCarousel && this.$list.hasClass('owl-loaded')) {
      this.$list.trigger('destroy.owl.carousel');
      this.$list.removeClass('owl-carousel owl-loaded');
      this.$list.find('.owl-stage-outer').children().unwrap();
    }
    this.$el.find('.ilm-carousel-fallback-nav').remove();
    this.carouselReady = false;
  };

  InteractiveLocationMap.prototype.refreshCarousel = function () {
    this.destroyCarousel();
    this.initCarousel();
  };

  InteractiveLocationMap.prototype.goToCarouselCard = function ($card) {
    if (!this.carouselReady || !$.fn.owlCarousel || !$card.length) {
      return;
    }
    var index = this.$list.find('.ilm-location-card:visible').index($card);
    if (index >= 0) {
      this.$list.trigger('to.owl.carousel', [index, 300, true]);
    }
  };

  InteractiveLocationMap.prototype.addFallbackArrows = function () {
    var self = this;
    var carousel = this.config.carousel || {};
    var $wrap = this.$list.closest('.ilm-listing-wrap');
    if (!carousel.arrows || $wrap.find('.ilm-carousel-fallback-nav').length) {
      return;
    }
    var $nav = $('<div class="ilm-carousel-fallback-nav" aria-label="Carousel navigation"></div>');
    var $prev = $('<button type="button" class="ilm-carousel-fallback-arrow ilm-prev" aria-label="Previous location"></button>').html(carousel.prevHtml || '‹');
    var $next = $('<button type="button" class="ilm-carousel-fallback-arrow ilm-next" aria-label="Next location"></button>').html(carousel.nextHtml || '›');
    $prev.on('click', function () { self.listEl.scrollBy({ left: -260, behavior: 'smooth' }); });
    $next.on('click', function () { self.listEl.scrollBy({ left: 260, behavior: 'smooth' }); });
    $nav.append($prev, $next);
    $wrap.append($nav).addClass('ilm-arrow-' + (carousel.arrowPosition || 'inside_carousel'));
  };

  InteractiveLocationMap.prototype.destroy = function () {
    this.destroyCarousel();
    if (this.map) {
      this.map.remove();
    }
    $(window).off('resize.ilm-' + this.id);
    this.$el.removeData('ilm-initialized');
  };

  function initScope($scope) {
    $scope.find('.ilm-widget').addBack('.ilm-widget').each(function () {
      var $el = $(this);
      var id = $el.attr('id') || Math.random().toString(36).slice(2);

      if ($el.data('ilm-initialized')) {
        if (instances[id] && window.elementorFrontend && window.elementorFrontend.isEditMode()) {
          instances[id].destroy();
        } else {
          return;
        }
      }

      $el.data('ilm-initialized', true);
      instances[id] = new InteractiveLocationMap(this);
    });
  }

  $(window).on('elementor/frontend/init', function () {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction('frontend/element_ready/interactive_location_map.default', function ($scope) {
        initScope($scope);
      });
    }
  });

  $(function () {
    initScope($(document));
  });
})(jQuery);

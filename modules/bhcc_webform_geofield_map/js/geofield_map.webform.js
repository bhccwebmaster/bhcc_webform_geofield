(function($, Drupal) {

  /**
   * Reset map.
   *
   * @param  {jQuery} geofield_map_element
   *   The webform geofield_map_element.
   */
  function resetMap(geofield_map_element) {

    // Get the map element and leaflet map object.
    var map_element = geofield_map_element.find('.geofield-map-widget.leaflet-container');
    var map_id = map_element.attr('id');
    var geofield_map_data = Drupal.geoFieldMap.map_data[map_id];

    if (typeof geofield_map_data == 'undefined') {
      return;
    }
    var map = geofield_map_data.map;
    // Trigger the resize event to get the map to display correctly.
    // This happens if the geofield map is hidden by states in the webform.
    map._onResize();

    if (typeof geofield_map_data.bhcc_webform_geofield_map_initilised === 'undefined') {
      // Zoom the map out.
      map.setZoom(12);
      //map.setView(50.827778, -0.152778);
      var position = {lat: 50.827778, lng: -0.152778};
      map.panTo(position, {animate: false});
      // Fix the markers attribute.
      var marker = map_element.find('.leaflet-marker-icon');
      marker.attr('src', '/modules/contrib/leaflet/js/leaflet/dist/images/marker-icon-2x.png');
      // Set the map to have been initialised so it isn't reset.
      geofield_map_data.bhcc_webform_geofield_map_initilised = true;
    }
  }

  /**
   * Clear search.
   *
   * @param  {jQuery} geofield_map_element
   *   The webform geofield_map_element.
   */
  function clearSearch(geofield_map_element) {
    var geocode_search_input = geofield_map_element.find('.geofield-map-search');
    var lat_input = geofield_map_element.find('.geofield-lat');
    var lon_input = geofield_map_element.find('.geofield-lon');

    // Clear search when lat / lon change or map clicked
    var clear_geocode_search = function() {
      geocode_search_input.val('');
    }
    lat_input.on('change', clear_geocode_search);
    lon_input.on('change', clear_geocode_search);
    window.setTimeout(function() {
      var map_element = geofield_map_element.find('.geofield-map-widget.leaflet-container');
      map_element.on('click', clear_geocode_search);
    }, 100);
  }

  Drupal.behaviors.bhcc_webform_geofield_map = {
    attach: function(context, settings) {
      $('.js-webform-type-bhcc-geofield-map', context).once('bhcc_webform_geofield_map').each(function() {

        // The map element.
        var geofield_map_element = $(this);

        // Initialise the map first time for an element.
        if (geofield_map_element.is(':visible')) {
          resetMap(geofield_map_element);
          clearSearch(geofield_map_element);
        }

        // Check if the element has states applied, if it does,
        // reinitilise on the change event.
        var states = $(this).data('drupal-states');
        if (typeof states !== 'undefined' && typeof states.visible !== 'undefined') {
          var visible = states.visible;
          for (var element in visible) {
            $(element).on('change', function() {
              if (geofield_map_element.is(':visible')) {
                resetMap(geofield_map_element);
                clearSearch(geofield_map_element);
              }
            });
          }
        }
      });

      // React on geofieldMapInit event.
       $(document).on('geofieldMapInit', function (e, mapid) {
        var map = Drupal.geoFieldMap.map_data[mapid].map;
        var position = {lat: 50.827778, lng: -0.152778};
        map.panTo(position, {animate: false});
      });

/*       $('.js-webform-type-bhcc-geofield-map').on('geofieldMapInit', function (e, mapid) {
        var map = Drupal.geoFieldMap.map_data[mapid].map;
        var position = {lat: 50.827778, lng: -0.152778};
        map.panTo(position, {animate: false});
      }); */

/*       $(geofield-map-widget).on('geofieldMapInit', function (e, mapid) {
        var map = Drupal.geoFieldMap.map_data[mapid].map;
        var position = {lat: 50.827778, lng: -0.152778};
        map.panTo(position, {animate: false});
      }); */

    }
  }

}) (jQuery, Drupal);

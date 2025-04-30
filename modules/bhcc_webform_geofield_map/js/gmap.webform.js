(function($, Drupal) {

  Drupal.behaviors.bhcc_webform_geofield_map_gmap = {
    attach: function(context, settings) {
      $(once('bhcc_webform_geofield_map_gmap', '.js-webform-type-bhcc-geofield-map', context)).each(function() {

        // React on geofieldMapInit event.
        $(document).on('geofieldMapInit', function (e, mapid) {

          // Only move maps that are part of a bhcc_webform_geofield_map.
          if ($('#' + mapid).closest('.js-webform-type-bhcc-geofield-map').length > 0) {
            const map = Drupal.geoFieldMap.map_data[mapid].map;

            // Default to center of Brighton.
            let position = {lat: 50.827778, lng: -0.152778};

            // Check if there is an existing lat / lon value.
            const latValue = parseFloat($('#' + drupalSettings.geofield_map[mapid].latid).val());
            const lngValue = parseFloat($('#' + drupalSettings.geofield_map[mapid].lngid).val());
            if (!isNaN(latValue) && !isNaN(lngValue)) {
              
              // Reset the map position and trigger a map update.
              position = {lat: latValue, lng: lngValue};
              $('#' + drupalSettings.geofield_map[mapid].latid).change();
            }
            map.panTo(position, {animate: false});
          }
        });

      })
    }
  }

}) (jQuery, Drupal);

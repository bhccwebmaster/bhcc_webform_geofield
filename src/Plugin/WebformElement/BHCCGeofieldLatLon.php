<?php

namespace Drupal\bhcc_webform_geofield\Plugin\WebformElement;

use Drupal\webform\Plugin\WebformElementBase;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Provides a 'Geofield Lat Lon' element.
 *
 * @WebformElement(
 *   id = "bhcc_geofield_lat_lon",
 *   label = @Translation("BHCC Geofield Latitude and Longitude"),
 *   description = @Translation("Geofield lat / lon for Webform."),
 *   category = @Translation("BHCC"),
 * )
 */
class BHCCGeofieldLatLon extends WebformElementBase {

  /**
   * {@inheritdoc}
   */
  public function prepare(array &$element, ?WebformSubmissionInterface $webform_submission = NULL) {
    $original_element = $element;
    // $class = get_class($this);
    $element = [
      '#type' => 'geofield_latlon',
    ] + $original_element;

    parent::prepare($element, $webform_submission);
  }

}

<?php

namespace Drupal\bhcc_webform_geofield\Plugin\WebformElement;

use Drupal\webform\Plugin\WebformElementBase;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Provides a 'Geofield Bounds' element.
 *
 * @WebformElement(
 *   id = "bhcc_geofield_bounds",
 *   label = @Translation("BHCC Geofield Bounds"),
 *   description = @Translation("Geofield bounds for Webform."),
 *   category = @Translation("BHCC"),
 * )
 */
class BHCCGeofieldBounds extends WebformElementBase {

  /**
   * {@inheritdoc}
   */
  public function prepare(array &$element, ?WebformSubmissionInterface $webform_submission = NULL) {
    $original_element = $element;
    // $class = get_class($this);
    $element = [
      '#type' => 'geofield_bounds',
    ] + $original_element;

    parent::prepare($element, $webform_submission);
  }

}

<?php

namespace Drupal\spotify_embed\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Plugin implementation of the 'spotify_embed' formatter.
 *
 * @FieldFormatter(
 *   id = "spotify_embed_formatter",
 *   label = @Translation("Spotify Embed Player"),
 *   field_types = {
 *     "link",
 *     "string",
 *     "string_long"
 *   }
 * )
 */
class SpotifyEmbedFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public static function defaultSettings() {
    return [
      'width' => '100%',
      'height' => '380',
    ] + parent::defaultSettings();
  }

  /**
   * {@inheritdoc}
   */
  public function settingsForm(array $form, FormStateInterface $form_state) {
    $elements = parent::settingsForm($form, $form_state);

    $elements['width'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Width'),
      '#default_value' => $this->getSetting('width'),
      '#description' => $this->t('Width of the Spotify player (e.g., 100%, 300px)'),
    ];

    $elements['height'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Height'),
      '#default_value' => $this->getSetting('height'),
      '#description' => $this->t('Height of the Spotify player in pixels'),
    ];

    return $elements;
  }

  /**
   * {@inheritdoc}
   */
  public function settingsSummary() {
    $summary = [];
    $summary[] = $this->t('Width: @width', ['@width' => $this->getSetting('width')]);
    $summary[] = $this->t('Height: @height', ['@height' => $this->getSetting('height')]);
    return $summary;
  }

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];
    $width = $this->getSetting('width');
    $height = $this->getSetting('height');

    foreach ($items as $delta => $item) {
      // Get URL from field.
      $url = '';
      if ($item->getFieldDefinition()->getType() === 'link') {
        $url = $item->uri;
      }
      else {
        $url = $item->value;
      }

      // Extract Spotify ID and type from URL.
      $embed_url = $this->convertToEmbedUrl($url);

      if ($embed_url) {
        $elements[$delta] = [
          '#type' => 'html_tag',
          '#tag' => 'iframe',
          '#attributes' => [
            'src' => $embed_url,
            'width' => $width,
            'height' => $height,
            'frameborder' => '0',
            'allow' => 'encrypted-media',
            'loading' => 'lazy',
          ],
        ];
      }
      else {
        $elements[$delta] = [
          '#markup' => $this->t('Invalid Spotify URL: @url', ['@url' => $url]),
        ];
      }
    }

    return $elements;
  }

  /**
   * Convert Spotify URL to embed URL.
   */
  private function convertToEmbedUrl($url) {
    // Match Spotify URLs like:
    // - https://open.spotify.com/track/6rqhFgbbKwnb9MLmUQDhG6
    // - https://open.spotify.com/playlist/37i9dQZF1DXcBWIGoYBM5M
    // - https://open.spotify.com/album/1DFixLWuPkv3KT3TnV35m3
    // - https://open.spotify.com/episode/512ojhOuo1ktJprKbVcKyQ

    $pattern = '/spotify\.com\/(track|album|playlist|episode|show)\/([a-zA-Z0-9]+)/';

    if (preg_match($pattern, $url, $matches)) {
      $type = $matches[1];
      $id = $matches[2];
      return "https://open.spotify.com/embed/$type/$id";
    }

    return NULL;
  }

}

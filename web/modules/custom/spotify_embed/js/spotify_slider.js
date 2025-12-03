(function (Drupal, once) {
  'use strict';

  Drupal.behaviors.spotifySlider = {
    attach: function (context, settings) {
      const elements = once('spotifySlider', '.spotify-items', context);
      elements.forEach(function (element) {
        if (typeof jQuery !== 'undefined' && jQuery(element).slick) {
          jQuery(element).slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            arrows: true,
            infinite: false,
            responsive: [
              { breakpoint: 1024, settings: { slidesToShow: 2 } },
              { breakpoint: 600, settings: { slidesToShow: 1 } }
            ]
          });
        }
      });
    }
  };
})(Drupal, once);

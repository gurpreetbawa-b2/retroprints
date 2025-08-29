
      <!-- eBay Section: Random Archives Widget -->
      <section class="ebay-section" style="max-width: 1240px;    margin: auto;">
        <h2 class="ebay-heading" style="font-size:1.3rem; font-weight:600; margin-bottom:10px; text-align:center;">
          Discover eBay Archives
        </h2>
        <p>
Below is just a sample of the authentic books we have listed on eBay:<p>
<script type="text/javascript" src="//www.auctionnudge.com/feed/item/js/theme/carousel/carousel_scroll/6/carousel_auto/0/carousel_width/140/lang/english/SellerID/mchiggins_place/siteid/0/MaxEntries/100"></script><div id="auction-nudge-items" class="w-100 auction-nudge"></div><p></center>
        <div class="ebay-carousel-container">
          <div class="ebay-carousel">
            <!-- JS will populate items here -->
          </div>
          <div class="ebay-carousel-loading" style="text-align:center; padding:10px; display:none;">Loading...</div>
          <div class="ebay-carousel-error" style="text-align:center; color:red; display:none;">Failed to load archives.</div>
        </div>
      </section>

      <footer class="site-footer">
        <div class="footer-content">
          <div class="footer-left">
            <p>
            © <script>
                  document.write(new Date().getFullYear())
                </script> Copyright by Retro Reprints.<br />All rights reserved.
            </p>
          </div>
          <div class="footer-right">
            <p>Questions?: Read our <a href="#">Terms & Conditions</a>.</p>
          </div>
        </div>
        {!! $seoData->site_footer !!}
      </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
$(document).ready(function () {
  function renderArchiveItem(archive) {
    const imgSrc = archive.coverImage ? `/storage/images/${archive.coverImage}` : '/assets/images/default_cover.png';
    const detailUrl = `${archive.ebay_link}`;
    return `
      <div class="ebay-item" style="padding:10px; text-align:center;">
        <a href="${detailUrl}" style="display:block;">
          <img src="${imgSrc}" alt="${archive.title}" style="width:110px; height:150px; object-fit:cover; border-radius:6px; border:1px solid #ccc; margin:0 auto 8px auto; background:#fff;" onerror="this.src='/assets/images/default_cover.png'">
        </a>
        <div style="font-size:1em; font-weight:500; margin-top:4px;">
          <a href="${detailUrl}" style="color:#333; text-decoration:none;">${archive.title}</a>
        </div>
      </div>
    `;
  }

  function loadRandomArchives() {
    $('.ebay-carousel-loading').show();
    $('.ebay-carousel-error').hide();
    $.ajax({
      url: '/widget/random-archives',
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        $('.ebay-carousel-loading').hide();
        if (Array.isArray(data) && data.length > 0) {
          const itemsHtml = data.map(renderArchiveItem).join('');
          $('.ebay-carousel').html(itemsHtml);
          $('.ebay-carousel').slick({
            slidesToShow: 6,
            slidesToScroll: 1,
            arrows: true,
            dots: false,
            autoplay: false,
            responsive: [
              { breakpoint: 1200, settings: { slidesToShow: 5 } },
              { breakpoint: 992, settings: { slidesToShow: 4 } },
              { breakpoint: 768, settings: { slidesToShow: 2 } },
            ],
          });
        } else {
          $('.ebay-carousel').html('<div style="padding:20px; text-align:center;">No archives found.</div>');
        }
      },
      error: function () {
        $('.ebay-carousel-loading').hide();
        $('.ebay-carousel-error').show();
      }
    });
  }

 // loadRandomArchives();
});
</script>
  </body>
</html>

<? // views/contact/index.php ?>

<? $this->title = 'Contact '. Stonework_Configuration::instance()->site_name; ?>
<? $this->description = '' ?>
<? $this->keywords = '' ?>

<h1>Contact <?= Stonework_Configuration::instance()->site_name; ?></h1>
<div class="col460 colmarg">
    <div class="col formheight colmarg lfloat">
        <?= Stonework_Configuration::instance()->site_name; ?><br/>
        <?= Stonework_Configuration::instance()->site_mailing_address; ?><br/>
        <?= Stonework_Configuration::instance()->site_phone; ?>
    </div>
    <div class="col formheight lfloat">
        <div id="contactform">
            <div class="error_summary">
                <? if ($this->errors): ?>
                    <? foreach ($this->errors as $error): ?>
                        <?= $error ?><br />
                    <? endforeach; ?>
                <? endif; ?>
            </div>
            <?= $this->form ?>
        </div>
    </div>
</div>
<div class="col460 formheight lfloat">
<script src="http://maps.google.com/maps?file=api&v=2&key=<?= Stonework_Configuration::instance()->google_map_key; ?>" type="text/javascript"></script>
<script type="text/javascript">
var point = new GPoint(-79.90138, 43.65654);
      GEvent.addListener(marker, "click", function() {
        marker.openInfoWindowHtml("Some stuff");
      });
      map.addOverlay(marker);
</script>
	
</div>
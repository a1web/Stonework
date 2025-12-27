<? // views/faq.php ?>

<? $this->title = '' ?>
<? $this->description = '' ?>
<? $this->keywords = '' ?>

<? helper('nav') ?>

<div id="breadcrumb">
  <ul>
    <li><?= link_to('A-1 Locksmiths') ?></li>
    <li><?= link_to('FAQ', array('controller' => 'faq')) ?></li>
  </ul>
</div>
<div class="col760 contact">
  <h1>Frequently-Asked Questions</h1>
  <h2><a class="font_12" href="http://www.a-1securitygroup.com/">How Can A-1 Security Customize An Alarm Package To Fulfill Your Needs?</a></h2>
  <h2><a class="font_12" href="http://www.a-1safes.com/">How Can A-1 Safes Help Protect Your Valuables?</a></h2>
  <h2><a class="font_12" href="http://www.a-1securitygroup.com/">How can A-1 Security Give Security To Your Business?</a></h2>
  <h2><a class="font_12" href="/services/">How Can A-1 Locksmiths Assist You?</a></h2>
  <h2><a class="font_12" href="/locations/">Where is A-1 Security Located?</a></h2>
</div>
<div class="col160 lfloat">
  <?//= partial ('sidenav', array('title' => 'Services', 'items' => Service::getAll())) ?>
	<?= side_nav('Services', Service::getAll(), 2) ?>
</div>
<div style="clear: both"></div>

<? // views/about.php ?>
<? $this->title = '' ?>
<? $this->description = '' ?>
<? $this->keywords = '' ?>

<div id="breadcrumb">
  <ul>
    <li><?= link_to('A-1 Locksmiths') ?></li>
    <li><?= link_to('About Us', array('controller' => 'about')) ?></li>
  </ul>
</div>
<div class="col760 contact">
  <h1><?= $site_name ?> Dallas’ Most Respected Locksmith Company</h1>
  <p class="camera">A-1 Locksmiths Safe and Alarm Company has been in business since 1949. With nearly a hundred certified locksmiths positioned across the entire DFW metroplex, A-1 can respond to emergency calls within minutes.</p>
  <div class="col240 contact">
    <h2>Commercial</h2>
    <ul>
      <li>Locks</li>
      <li>Keys</li>
      <li>Safes</li>
      <li>Alarms</li>
      <li>Door Closures</li>
      <li>Video Cameras</li>
      <li>Electronic Access</li>
    </ul>
  </div>
  <div class="col240 contact">
    <h2>Automotive</h2>
    <ul>
      <li>Door Locks</li>
      <li>Keyless Entry</li>
      <li>Locked Out</li>
      <li>Car Alarms</li>
      <li>Road-side Service</li>
      <li>Electronic Remotes</li>
    </ul>
  </div>
  <div class="col240 lfloat">
    <h2>Residential</h2>
    <ul>
      <li>Locks</li>
      <li>Replaced</li>
      <li>Rekeyed</li>
      <li>Repaired</li>
      <li>Unlocked</li>
    </ul>
  </div>
</div>
<div class="col160 lfloat">
  <h2>Header 2</h2>
  <?= partial ('sidenav', null) ?>
</div>
<div style="clear: both"></div>

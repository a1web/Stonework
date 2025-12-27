<? // views/index.php ?>
<? $this->title = 'Texas Drafting Company - ' ?>
<? $this->description = 'Texas Drafting Company is the only onsite drafting company in north texas, complete with floor plans.  Complete mobile draftsman for immediate results on location' ?>
<? $this->keywords = 'drafting,drafting in dallas,floorplans,custom floor plans,onsite drafting' ?>

<div id="banner">
    <div id="banner-1" class="tab1"> </div>
</div>
<script type="text/javascript">
<!--
	$(document).ready(function(){		
		$('#banner').innerfade({
			speed: 'slow',
			timeout: 4000,
			type: 'sequence',
			containerheight: '208px'
		});
	});
//-->
</script>
<div id="features">
    <div class="col300 alpha colmarg"> 
    	<a href="#">Floor Plans</a> 
    </div>
    <div class="col300 beta colmarg"> 
        <a href="#">Onsite Drafting</a>
    </div>
	<div class="col300 omega lfloat"> 
    	<a href="#">Elevations</a> 
    </div>
</div>
<div id="description">
  	<h1 class="hidden"><?= Stonework_Configuration::instance()->site_name; ?></h1>
  	<div class="alpha">
  		<h2>About <?= Stonework_Configuration::instance()->site_name; ?></h2>
  		<p>Lorem Ipsum  un testo segnaposto utilizzato nel settore della tipografia e della stampa. Lorem Ipsum  considerato il testo segnaposto standard sin dal sedicesimo secolo, quando un anonimo tipografo prese una cassetta di caratteri e li assembl per preparare un testo campione.</p>
    </div>
    <div class="beta">
    	<h2>Floor Plans</h2>
        <p>Lorem Ipsum  un testo segnaposto utilizzato nel settore della tipografia e della stampa. Lorem Ipsum  considerato il testo segnaposto standard sin dal sedicesimo secolo, quando un anonimo tipografo prese una cassetta di caratteri e li assembl per preparare un testo campione.</p>
    </div>
    <div class="gamma">
    	<h2>Onsite Drafting</h2>
        <p>Lorem Ipsum  un testo segnaposto utilizzato nel settore della tipografia e della stampa. Lorem Ipsum  considerato il testo segnaposto standard sin dal sedicesimo secolo, quando un anonimo tipografo prese una cassetta di caratteri e li assembl per preparare un testo campione.</p>
    </div>
    <div class="omega">
    	<h2>Elevations</h2>
        <p>Lorem Ipsum  un testo segnaposto utilizzato nel settore della tipografia e della stampa. Lorem Ipsum  considerato il testo segnaposto standard sin dal sedicesimo secolo, quando un anonimo tipografo prese una cassetta di caratteri e li assembl per preparare un testo campione.</p>
    </div>
</div>

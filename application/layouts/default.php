<? // layouts/default.php ?>

<? helper('custom_urls') ?>
<? helper('provides_support') ?>
<?= doc_type('transitional') ?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title><?= @$this->view->title ?></title>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<?= meta_keywords(@$this->view->keywords) ?>
		<meta name="description" content="<?= @$this->view->description ?>" />
		<meta name="author" content="<?= '' //$this->registry->config->site->meta->author ?>" />
		<link rel="shortcut icon" href="http://www.a1webconsulting.com/favicon.ico" type="image/x-icon" />
		<?= stylesheet_link_tag('texasdraftingcompany') ?>
		<?= javascript_include_tag('jquery.core') ?>
		<?= javascript_include_tag('jquery.innerfade') ?>
	</head>
	<body>
<div id="wrapper-container">
	<div id="wrapper">
		<div id="header_container">
			<div id="header">
				<?= link_to("Texas Drafting Company", array('title' => 'Home', 'controller' => 'index')) ?>
				<div id="head_nav">
					<ul>
						<li>
							<?= link_to('Contact Us', array('controller' => 'contact', 'title' => 'Contact Texas Drafting Company')) ?>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<div id="content_container">
			<div id="content">
				<?= $this->content ?>
			</div>
		</div>
		<!-- Footer -->
		<div id="footer_container">
			<div id="footer">
				<div id="breadbox">
						<ul>
                        	<li class="contact"><?= link_to('Contact', array('controller' => 'contact')) ?></li>
							<li class="privacy"><?= link_to('Privacy', array('controller' => 'privacy')) ?></li>
			            	<li class="terms"><?= link_to('Terms', array('controller' => 'terms')) ?></li>
			        	</ul>	
			    </div>
				<div id="legal">
					<p>&copy;2009 Texas Drafting Company All Rights Reserved</p>
					<p class="sitecredit"><a href="http://www.a1webconsulting.com/">Website by A1 Web Consulting</a></p>
				</div>
			</div>
			<!-- Google Analytics -->
		</div>
    </div>
</div>
</body>
</html>
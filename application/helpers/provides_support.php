<?php

function provides_support() {
	$output = <<<EOD
	<!-- BEGIN ProvideSupport.com Custom Images Chat Button Code -->
	<div id="ciJXTF" style="z-index:100;position:absolute"></div>
	<div id="scJXTF" style="display:inline"></div>
	<div id="sdJXTF" style="display:none"></div>
	<script type="text/javascript">
		var seJXTF=document.createElement("script");
		seJXTF.type="text/javascript";
		var seJXTFs=(location.protocol.indexOf("https")==0?"https":"http")+"://image.providesupport.com/js/purecreate/safe-standard.js?ps_h=JXTF\u0026ps_t="+new Date().getTime()+"\u0026online-image=http%3A//www.a-1locksmiths.com/assets/images/live-chat.gif\u0026offline-image=http%3A//www.a-1locksmiths.com/assets/images/live-chat.gif";
		setTimeout("seJXTF.src=seJXTFs;document.getElementById('sdJXTF').appendChild(seJXTF)",1);
	</script>
	<noscript>
		<div style="display:inline">
			<a href="http://www.providesupport.com?messenger=purecreate">Customer Service Help Desk</a>
		</div>
	</noscript>
	<!-- END ProvideSupport.com Custom Images Chat Button Code -->
EOD;
	return $output;
}
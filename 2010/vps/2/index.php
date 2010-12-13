<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>

<!--I always forget the HTML comment syntax, so I put this here for quick reference.-->

<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<meta name="Keywords" content="christmas, holiday, christmas tree, arduino, internet tree">
	<meta name="Description" content="The online Arduino-controlled Christmas tree: powered by Christmas spirit and the Internet.">
	<title>Treeduino</title>
	<style>
	body {
		background: #6699FF;
		}
		
	img {
		border-style: none;
		}
		
	img.logo {
		width:800px;
		height:200px;
		}

	table, td {
		border: none;
		text-align: middle;
		vertical-align: middle;
		padding: 0px;
		}
		
	table.rules {
		border: none;
		text-align: middle;
		vertical-align: middle;
		padding: 0px;
		width: 700px;
		}
		
	td.rules {
		border: none;
		text-align: left;
		vertical-align: middle;
		padding: 0px;
		}
		
	th {
		border: none;
		text-align: middle;
		vertical-align: baseline;
		padding: 0px;
		}
		
	p {
		text-align: center;
		font-family: "Arial";
		font-size: 14px;
		color: #FFFFFF;
		margin-top: 0em;
		margin-bottem: 0em;
	}
	
	p.title {
		font-family: "Arial";
		font-size: 22px;
		color: #6600FF;
		margin-top: 0em;
		margin-bottem: 0em;
	}
	
	p.rulenumber {
		font-family: "Arial";
		font-size: 32px;
		color: #6600FF;
		margin-top: 0em;
		margin-bottem: 0em;
	}
	
	h1 {
		font-family: "Arial";
		font-size: 22px;
	}
	
	h1.rule {
		color: #B82E00;
	}
	
	a {
		color: #E8E8E8;
		text-decoration:none
	}
	
	iframe {
		border: 0;
		align: middle;
	}
	</style>

	<script type="text/javascript" src="snowstorm.js"></script>
	
	<script type="text/javascript" language="JavaScript"><!--
function HideContent(d) {
document.getElementById(d).style.display = "none";
}
function ShowContent(d) {
document.getElementById(d).style.display = "block";
}
function ReverseDisplay(d) {
if(document.getElementById(d).style.display == "none") { document.getElementById(d).style.display = "block"; }
else { document.getElementById(d).style.display = "none"; }
}
//--></script>

	
	<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-20100082-2']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

	</script>
</head>

<body>
	<br><br>
	
	<div align="center">
	<img class="logo" src="./images/logo.png" alt="Treeduino">
	</div>
	<br><br>
	
	<div align="center">
	<div>
		<table>
			<tr>
			<th><p class="title">the control panel</p></th>
			<th></th>
			<th><p class="title">the tree</p></th>
			</tr>
			
			<tr>
			<td><p>Set the scene. Make it extra pretty.</p></td>
			<td></td>
			<td><p>Well isn't that just lovely?</p></td>
			</tr>
			
			<tr>
			<td><iframe src ="http://netstore.webhop.org:3223/tree/form" width="100%" height="100%"><p>You silly sleepy head! You need iframes to play with the tree!</p></iframe></td>
			<td><img src="images/arrow.png"></td>
			<td><object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" width="360" height="296" id="utv300252"><param name="flashvars" value="autoplay=false&amp;brand=embed&amp;cid=6425637&amp;v3=1"/><param name="allowfullscreen" value="true"/><param name="allowscriptaccess" value="always"/><param name="movie" value="http://www.ustream.tv/flash/viewer.swf"/><embed flashvars="autoplay=false&amp;brand=embed&amp;cid=6425637&amp;v3=1" width="360" height="296" allowfullscreen="true" allowscriptaccess="always" id="utv300252" name="utv_n_917095" src="http://www.ustream.tv/flash/viewer.swf" type="application/x-shockwave-flash" /></object></td>
			</tr>
		</table>
	</div>
		<h1 class="rule">Take turns and share with others. There's only one tree for all of you.</h1>
	<div id="hidden" style="display:none;">
		<table>
			<tr><td><embed width="712" height="296" type="application/x-shockwave-flash" flashvars="brandId=1&amp;channelId=6425637&amp;channel=%23cross-christmas-tree-2010&amp;server=chat1.ustream.tv&amp;locale=en_US" pluginspage="http://www.adobe.com/go/getflashplayer" src="http://www.ustream.tv/flash/irc.swf" allowfullscreen="true" /></tr></td>
			<tr><td><p>Be nice and keep it clean.</p></td></tr>
		</table>
	</div>
	<h1><a href="javascript:ReverseDisplay('hidden')">toggle chat</a></h1>
	</div>
</body>

</html>
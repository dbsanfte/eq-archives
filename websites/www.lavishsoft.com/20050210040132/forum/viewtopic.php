<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html dir="ltr">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Content-Style-Type" content="text/css">

<link rel="top" href="./index.php?sid=9a3d46d69bda14a8e4b7693e241ee393" title="Lavish Software Forum Index" />
<link rel="search" href="./search.php?sid=9a3d46d69bda14a8e4b7693e241ee393" title="Search" />
<link rel="help" href="./faq.php?sid=9a3d46d69bda14a8e4b7693e241ee393" title="FAQ" />
<link rel="author" href="./memberlist.php?sid=9a3d46d69bda14a8e4b7693e241ee393" title="Memberlist" />

<title>Lavish Software :: </title>
<link rel="alternate" title="Lavish Software Public RSS Feed" type="application/rss+xml" href="rss.php" />
<link rel="alternate" title="Lavish Software News RSS Feed" type="application/rss+xml" href="rss.php?f=1" />
<link rel="alternate" type "application/rss+xml" title="Lavish Software Private RSS Feed" href="rss.php?u=-1" />

<link rel="shortcut icon" href="/favicon.ico">
<style type="text/css">
<!--
/*
  The original digitaltwilight Theme for phpBB version 2+
  Created by: Bonedance
  http://www.cosmicdistortion.com

  NOTE: These CSS definitions are stored within the main page body so that you can use the phpBB2
  theme administration centre. When you have finalised your style you could cut the final CSS code
  and place it in an external file, deleting this section to save bandwidth.
*/

/* General page style. The scroll bar colours only visible in IE5.5+ */
body {
	background-color: #000000;

}

/* General font families for common tags */
font,th,td,p { font-family: Verdana, Arial, Helvetica, sans-serif }
a:link,a:active,a:visited { color : #00CC00; }
a:hover		{ text-decoration: none; color : #33FF33; }
hr	{ height: 0px; border: solid #116611 0px; border-top-width: 1px;}

/* This is the border line & background colour round the entire page */
.bodyline	{ background-color: #000000; border: 1px #116611 solid; }

/* This is the outline round the main forum tables */
.forumline	{ background-color: #116611; border: 1px #000000 solid; }

/* Main table cell colours and backgrounds */
td.row1	{ background-color: #000000; }
td.row2	{ background-color: #003300; }
td.row3	{ background-color: #000000; }

/*
  This is for the table cell above the Topics, Post & Last posts on the index.php page
  By default this is the fading out gradiated silver background.
  However, you could replace this with a bitmap specific for each forum
*/
td.rowpic {
		background-color: #111111;
		background-image: url(templates/digitaltwilight-wide/images/);
		background-repeat: repeat-y;
}

/* Header cells - the blue and silver gradient backgrounds */
th	{
	color: #00CC00; font-size: 11px; font-weight : bold;
	background-color: #000000; height: 25px;
	background-image: url(templates/digitaltwilight-wide/images/headbg.gif);
}

td.cat,td.catHead,td.catSides,td.catLeft,td.catRight,td.catBottom {
			background-image: url(templates/digitaltwilight-wide/images/headbg2.gif);
			background-color:#000000; border: #000000; border-style: solid; height: 28px;
}

/*
  Setting additional nice inner borders for the main table cells.
  The names indicate which sides the border will be on.
  Don't worry if you don't understand this, just ignore it :-)
*/
td.cat,td.catHead,td.catBottom {
	height: 29px;
	border-width: 0px 0px 0px 0px;
}
th.thHead,th.thSides,th.thTop,th.thLeft,th.thRight,th.thBottom,th.thCornerL,th.thCornerR {
	font-weight: bold; border: #111111; border-style: solid; height: 28px;
}
td.row3Right,td.spaceRow {
	background-color: #003300; border: #000000; border-style: solid;
}

th.thHead,td.catHead { font-size: 11px; border-width: 0px 0px 0px 0px; }
th.thSides,td.catSides,td.spaceRow	 { border-width: 0px 0px 0px 0px; }
th.thRight,td.catRight,td.row3Right	 { border-width: 0px 0px 0px 0px; }
th.thLeft,td.catLeft	  { border-width: 0px 0px 0px 0px; }
th.thBottom,td.catBottom  { border-width: 0px 0px 0px 0px; }
th.thTop	 { border-width: 0px 0px 0px 0px; }
th.thCornerL { border-width: 0px 0px 0px 0px; }
th.thCornerR { border-width: 0px 1px 0px 0px; }

/* The largest text used in the index page title and toptic title etc. */
.maintitle	{
	font-weight: bold; font-size: 17px; font-family: "Trebuchet MS",Verdana, Arial, Helvetica, sans-serif;
	text-decoration: none; line-height : 120%; color : #FFFFFF;
}

/* General text */
.gen { font-size : 11px; }
.genmed { font-size : 11px; }
.gensmall { font-size : 10px; }
.gen,.genmed,.gensmall { color : #FFFFFF; }
a.gen,a.genmed,a.gensmall { color: #00CC00; text-decoration: none; }
a.gen:hover,a.genmed:hover,a.gensmall:hover	{ color: #33FF33; text-decoration: none; }

/* The register, login, search etc links at the top of the page */
.mainmenu		{ font-size : 11px; color : #FFFFFF }
a.mainmenu		{ text-decoration: none; color : #00CC00;  }
a.mainmenu:hover{ text-decoration: none; color : #33FF33; }

/* Forum category titles */
.cattitle		{ font-weight: bold; font-size: 11px ; letter-spacing: 1px; color : #00CC00}
a.cattitle		{ text-decoration: none; color : #00CC00; }
a.cattitle:hover{ text-decoration: none; }

/* Forum title: Text and link to the forums used in: index.php */
.forumlink		{ font-weight: bold; font-size: 11px; color : #00CC00; }
a.forumlink 	{ text-decoration: none; color : #00CC00; }
a.forumlink:hover{ text-decoration: none; color : #33FF33; }

/* Used for the navigation text, (Page 1,2,3 etc) and the navigation bar when in a forum */
.nav			{ font-weight: bold; font-size: 11px; color : #FFFFFF;}
a.nav			{ text-decoration: none; color : #00CC00; }
a.nav:hover		{ text-decoration: none; }

/* titles for the topics: could specify viewed link colour too */
.topictitle,h1,h2	{ font-weight: bold; font-size: 11px; color : #FFFFFF; }
a.topictitle:link   { text-decoration: none; color : #00CC00; }
a.topictitle:visited { text-decoration: none; color : #00CC00; }
a.topictitle:hover	{ text-decoration: none; color : #33FF33; }

/* Name of poster in viewmsg.php and viewtopic.php and other places */
.name			{ font-size : 11px; color : #FFFFFF;}

/* Location, number of posts, post date etc */
.postdetails		{ font-size : 10px; color : #FFFFFF; }

/* The content of the posts (body of text) */
.postbody { font-size : 11px; line-height: 18px}
a.postlink:link	{ text-decoration: none; color : #00CC00 }
a.postlink:visited { text-decoration: none; color : #00CC00; }
a.postlink:hover { text-decoration: none; color : #33FF33}

/* Quote & Code blocks */
.code {
	font-family: Courier, 'Courier New', sans-serif; font-size: 11px; color: #FFCC00;
	background-color: #003300; border: #116611; border-style: solid;
	border-left-width: 1px; border-top-width: 1px; border-right-width: 1px; border-bottom-width: 1px
}

.quote {
	font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 11px; color: #FFFFFF; line-height: 125%;
	background-color: #003300; border: #116611; border-style: solid;
	border-left-width: 1px; border-top-width: 1px; border-right-width: 1px; border-bottom-width: 1px
}

/* Copyright and bottom info */
.copyright		{ font-size: 10px; font-family: Verdana, Arial, Helvetica, sans-serif; color: #FFFFFF; letter-spacing: -1px;}
a.copyright		{ color: #FFFFFF; text-decoration: none;}
a.copyright:hover { color: #FFFFFF; text-decoration: none;}

/* Form elements */
input,textarea, select {
	color : #BCCBDC;
	font: normal 11px Verdana, Arial, Helvetica, sans-serif;
	border-color : #116611;
}

/* The text input fields background colour */
input.post, textarea.post, select {
	background-color : #000000;
}

input { text-indent : 2px; }

/* The buttons used for bbCode styling in message post */
input.button {
	background-color : #000000;
	color : #FFFFFF;
	font-size: 11px; font-family: Verdana, Arial, Helvetica, sans-serif;
}

/* The main submit button option */
input.mainoption {
	background-color : #000000;
	font-weight : bold;
}

/* None-bold submit button */
input.liteoption {
	background-color : #000000;
	font-weight : normal;
}

/* This is the line in the posting page which shows the rollover
  help line. This is actually a text box, but if set to be the same
  colour as the background no one will know ;)
*/
.helpline { background-color: #003300; border-style: none; }

input, textarea, select {

color: BCCBDC;
background-color : 003300;
border: 116611;
border-style: solid;
border-top-width : 1px;
border-right-width : 1px;
border-bottom-width : 1px;
border-left-width : 1px;
}

input { text-indent : 2px; }

input.button {
border-top-width : 1px;
border-right-width : 1px;
border-bottom-width : 1px;
border-left-width : 1px;
}

.postbody { line-height: 18px}
-->


.menuitem {
        position: relative;
        cursor: default;
        color: #00CC00;
        text-decoration: none;
        margin: 1px;
        background-color: #001F00;
        border: 1px solid #116611;
        padding: 1px;
        font-weight: bold;
	font-family: serif;
}
a.menuitem:hover {
        cursor: default;
        background-color: #116611;
        border: 1px solid #116611;
        text-decoration: none;
        margin: 1px;
        color: white;
}
div.menus {
        position: absolute;
        top:  70px;
        left: 300px;
}
div.logo {
        position: absolute;
        background-color: black;
        border: 0px solid #116611;
        left: 0px;
        top: 0px;
        width: 100%;
        height: 85px;
}


</style>


<body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0"bgcolor="#000000" text="#FFFFFF" link="#00CC00" vlink="#00CC00">

</head>

<body bgcolor="#000000" text="#FFFFFF" link="#00CC00" vlink="#00CC00">
<br />
<table width="95%" cellspacing="0" cellpadding="5" border="0" align="center">
<tr>
<td height="85">
<div class="logo"><img src="http://www.lavishsoft.com/images/lavish_logo.jpg"></div>
<div class="menus">
<a href="http://www.lavishsoft.com/?p=home" class="menuitem">Home</a>
<a href="http://www.lavishsoft.com/?p=news" class="menuitem">News</a>
<a href="http://www.lavishsoft.com/?p=products" class="menuitem">Products</a>
<a href="http://www.lavishsoft.com/?p=faq" class="menuitem">FAQ/Policies</a>
<a href="http://www.lavishsoft.com/?p=research" class="menuitem">Research</a>
<a href="http://www.lavishsoft.com/forum" class="menuitem">Forums</a>
<a href="http://www.lavishsoft.com/?p=about" class="menuitem">About</a>
<a href="http://www.lavishsoft.com/?p=referral" class="menuitem">Refer a friend</a>
<a href="http://www.lavishsoft.com/?p=contact" class="menuitem">Contact</a>
</div>
</td>
</tr>
</table>




<table class="bodyline" width="95%" border="0" cellspacing="0" cellpadding="0" align="center">

        <tr>
        <td height="16" align="center" valign="middle" nowrap="nowrap" style="cursor: default">
        <span class="mainmenu"><a href="faq.php?sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Forum FAQ</a> </span><span class="mainmenu">:: <a href="search.php?sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Search </a>:: <a href="memberlist.php?sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Memberlist </a>:: <a href="groupcp.php?sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Usergroups </a>
						:: <a href="profile.php?mode=register&amp;sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Register </a></span>
        <span class="mainmenu">:: <a href="profile.php?mode=editprofile&amp;sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Profile </a>:: <a href="privmsg.php?folder=inbox&amp;sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Log in to check your private messages </a>:: <a href="login.php?sid=9a3d46d69bda14a8e4b7693e241ee393" class="mainmenu">Log in</a></span>
        </td>
	</tr>
	<tr>
	<td height="12" align="center" valign="middle" nowrap="nowrap" style="cursor: default">
	<span class="mainmenu"><font color="#00CC00">GamingTools Subscription: Not logged in</font></span>
	</td>
        </tr>
      </table>



<table width="95%" cellspacing="0" cellpadding="6" border="0" align="center">
	<tr>
		<td class="bodyline">




<table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
	<tr>
		<td align="left" class="nav"><a href="index.php?sid=9a3d46d69bda14a8e4b7693e241ee393" class="nav">Lavish Software Forum Index</a></td>
	</tr>
</table>

<table class="forumline" width="100%" cellspacing="1" cellpadding="4" border="0">
	<tr>
		<th class="thHead" height="25"><b>Information</b></th>
	</tr>
	<tr>
		<td class="row1"><table width="100%" cellspacing="0" cellpadding="1" border="0">
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td align="center"><span class="gen">The topic or post you requested does not exist</span></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table></td>
	</tr>
</table>

<br clear="all" />

</td>
   </tr>
      </table>

		 </td>
		     </tr>
		        </table>

<br />

<div align="center"><span class="copyright"><br /><br />
<!--
	We request you retain the full copyright notice below including the link to www.phpbb.com.
	This not only gives respect to the large amount of time given freely by the developers
	but also helps build interest, traffic and use of phpBB 2.0. If you cannot (for good
	reason) retain the full copyright we request you at least leave in place the
	Powered by phpBB 2.0.11 line, with phpBB linked to www.phpbb.com. If you refuse
	to include even this then support on our forums may be affected.

	The phpBB Group : 2002
// -->
Powered by <a href="http://www.phpbb.com/" target="_phpbb" class="copyright">phpBB</a> &copy; 2002 phpBB Group<br /><br />
</span></div>


</body>
</html>


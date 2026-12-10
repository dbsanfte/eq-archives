<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html dir="ltr">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Content-Style-Type" content="text/css">

<link rel="top" href="./index.php?sid=0b3b030332477f891841b589db733edf" title="Lavish Software Forum Index" />
<link rel="search" href="./search.php?sid=0b3b030332477f891841b589db733edf" title="Search" />
<link rel="help" href="./faq.php?sid=0b3b030332477f891841b589db733edf" title="FAQ" />
<link rel="author" href="./memberlist.php?sid=0b3b030332477f891841b589db733edf" title="Memberlist" />

<title>Lavish Software :: Index</title>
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
        <span class="mainmenu"><a href="faq.php?sid=0b3b030332477f891841b589db733edf" class="mainmenu">Forum FAQ</a> </span><span class="mainmenu">:: <a href="search.php?sid=0b3b030332477f891841b589db733edf" class="mainmenu">Search </a>:: <a href="memberlist.php?sid=0b3b030332477f891841b589db733edf" class="mainmenu">Memberlist </a>:: <a href="groupcp.php?sid=0b3b030332477f891841b589db733edf" class="mainmenu">Usergroups </a>
						:: <a href="profile.php?mode=register&amp;sid=0b3b030332477f891841b589db733edf" class="mainmenu">Register </a></span>
        <span class="mainmenu">:: <a href="profile.php?mode=editprofile&amp;sid=0b3b030332477f891841b589db733edf" class="mainmenu">Profile </a>:: <a href="privmsg.php?folder=inbox&amp;sid=0b3b030332477f891841b589db733edf" class="mainmenu">Log in to check your private messages </a>:: <a href="login.php?sid=0b3b030332477f891841b589db733edf" class="mainmenu">Log in</a></span>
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



<table width="100%" cellspacing="0" cellpadding="2" border="0" align="center" class="bodyline">
  <tr>
	<td align="left" valign="bottom"><span class="gensmall">
	The time now is Tue Jan 04, 2005 8:34 pm<br /></span><span class="nav"><a href="index.php?sid=0b3b030332477f891841b589db733edf" class="nav">Lavish Software Forum Index</a></span></td>
	<td align="right" valign="bottom" class="gensmall">
		<a href="search.php?search_id=unanswered&amp;sid=0b3b030332477f891841b589db733edf" class="gensmall">View unanswered posts</a></td>
  </tr>
</table>

<table width="100%" cellpadding="2" cellspacing="1" border="0">
<tr><td>

<table width="100%" cellpadding="2" cellspacing="0" border="0">
  <tr>
	<td colspan="6" height="28"><span class="cattitle">:: <a href="index.php?c=1&amp;sid=0b3b030332477f891841b589db733edf" class="cattitle">Lavish Software General Forums </a>::</span></td>
  </tr></table>

<table width="100%" cellpadding="2" cellspacing="1" border="0" class="forumline">
  <tr>
	<th colspan="2" class="thCornerL" height="25" nowrap="nowrap">&nbsp;Forum&nbsp;</th>
	<th width="50" class="thTop" nowrap="nowrap">&nbsp;Topics&nbsp;</th>
	<th width="50" class="thTop" nowrap="nowrap">&nbsp;Posts&nbsp;</th>
	<th class="thTop" nowrap="nowrap">&nbsp;Last Post&nbsp;</th>
  </tr>


  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=1&amp;sid=0b3b030332477f891841b589db733edf" class="forumlink">Announcements</a><br />
	  </span> <span class="genmed">Announcements from the Lavish Software team<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">117</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">120</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Tue Jan 04, 2005 7:14 pm<br /><a href="profile.php?mode=viewprofile&amp;u=2&amp;sid=0b3b030332477f891841b589db733edf">Lax</a> <a href="viewtopic.php?p=5753&amp;sid=0b3b030332477f891841b589db733edf#5753"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=14&amp;sid=0b3b030332477f891841b589db733edf" class="forumlink">General Discussion</a><br />
	  </span> <span class="genmed">General discussions<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">129</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">523</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Mon Jan 03, 2005 2:12 pm<br /><a href="profile.php?mode=viewprofile&amp;u=284&amp;sid=0b3b030332477f891841b589db733edf">eqaussie</a> <a href="viewtopic.php?p=5737&amp;sid=0b3b030332477f891841b589db733edf#5737"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
  <td colspan="6" class="catHead" height=20>&nbsp;</td>
  </tr>

<table width="100%" cellpadding="2" cellspacing="0" border="0">
  <tr>
	<td colspan="6" height="28"><span class="cattitle">:: <a href="index.php?c=3&amp;sid=0b3b030332477f891841b589db733edf" class="cattitle">GamingTools Public </a>::</span></td>
  </tr></table>

<table width="100%" cellpadding="2" cellspacing="1" border="0" class="forumline">
  <tr>
	<th colspan="2" class="thCornerL" height="25" nowrap="nowrap">&nbsp;Forum&nbsp;</th>
	<th width="50" class="thTop" nowrap="nowrap">&nbsp;Topics&nbsp;</th>
	<th width="50" class="thTop" nowrap="nowrap">&nbsp;Posts&nbsp;</th>
	<th class="thTop" nowrap="nowrap">&nbsp;Last Post&nbsp;</th>
  </tr>


  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=2&amp;sid=0b3b030332477f891841b589db733edf" class="forumlink">GamingTools Public::EQPlayNice Lite</a><br />
	  </span> <span class="genmed">EQPlayNice Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">85</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">458</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Tue Jan 04, 2005 5:22 pm<br /><a href="profile.php?mode=viewprofile&amp;u=2&amp;sid=0b3b030332477f891841b589db733edf">Lax</a> <a href="viewtopic.php?p=5750&amp;sid=0b3b030332477f891841b589db733edf#5750"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=3&amp;sid=0b3b030332477f891841b589db733edf" class="forumlink">GamingTools Public::WinEQ 1.x Lite</a><br />
	  </span> <span class="genmed">WinEQ 1.x Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">169</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">887</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Tue Dec 21, 2004 2:17 pm<br /><a href="profile.php?mode=viewprofile&amp;u=2&amp;sid=0b3b030332477f891841b589db733edf">Lax</a> <a href="viewtopic.php?p=5485&amp;sid=0b3b030332477f891841b589db733edf#5485"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=18&amp;sid=0b3b030332477f891841b589db733edf" class="forumlink">GamingTools Public::WinEQ 2.0 Lite</a><br />
	  </span> <span class="genmed">WinEQ 2.0 Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">61</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">297</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Tue Jan 04, 2005 8:15 pm<br /><a href="profile.php?mode=viewprofile&amp;u=16367&amp;sid=0b3b030332477f891841b589db733edf">cultureofgreed</a> <a href="viewtopic.php?p=5756&amp;sid=0b3b030332477f891841b589db733edf#5756"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=12&amp;sid=0b3b030332477f891841b589db733edf" class="forumlink">GamingTools Public::Fury Lite</a><br />
	  </span> <span class="genmed">Fury Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">4</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">34</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Mon Dec 27, 2004 4:59 am<br /><a href="profile.php?mode=viewprofile&amp;u=16069&amp;sid=0b3b030332477f891841b589db733edf">Akku</a> <a href="viewtopic.php?p=5630&amp;sid=0b3b030332477f891841b589db733edf#5630"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
  <td colspan="6" class="catHead" height=20>&nbsp;</td>
  </tr>
</table>
</tr></td></table>
<table width="100%" cellspacing="0" border="0" align="center" cellpadding="2">
  <tr>
	<td align="left"><span class="gensmall"><a href="index.php?mark=forums&amp;sid=0b3b030332477f891841b589db733edf" class="gensmall">Mark all forums read</a></span></td>
	<td align="right"><span class="gensmall">All times are GMT - 5 Hours</span></td>
  </tr>
</table>

<table width="100%" cellpadding="3" cellspacing="1" border="0" class="forumline">
  <tr>
	<td class="catHead" colspan="2" height="28"><span class="cattitle"><a href="viewonline.php?sid=0b3b030332477f891841b589db733edf" class="cattitle">Who is Online</a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" rowspan="2"><img src="templates/digitaltwilight-wide/images/whosonline.gif" alt="Who is Online" /></td>
	<td class="row1" align="left" width="100%"><span class="gensmall">Our users have posted a total of <b>5392</b> articles<br />We have <b>16375</b> registered users<br />The newest registered user is <b><a href="profile.php?mode=viewprofile&amp;u=16381&amp;sid=0b3b030332477f891841b589db733edf">Aanelar</a></b></span>
	</td>
  </tr>
  <tr>
	<td class="row1" align="left"><span class="gensmall">In total there are <b>4</b> users online :: 2 Registered, 0 Hidden and 2 Guests &nbsp; [ <span style="color:#FF9900">Administrator</span> ] &nbsp; [ <span style="color:#FFCC00">Moderator</span> ]<br />Most users ever online was <b>56</b> on Wed Jul 14, 2004 2:23 pm<br />Registered Users: <a href="profile.php?mode=viewprofile&amp;u=12&amp;sid=0b3b030332477f891841b589db733edf">ieatacid</a>, <a href="profile.php?mode=viewprofile&amp;u=2&amp;sid=0b3b030332477f891841b589db733edf"style="color:#FF9900"><b>Lax</b></a></span></td>
  </tr>
</table>

<table width="100%" cellpadding="1" cellspacing="1" border="0">
	<td align="left" valign="top"><span class="gensmall">This data is based on users active over the past five minutes</span></td>
</table>

<form method="post" action="login.php?sid=0b3b030332477f891841b589db733edf">
  <table width="100%" cellpadding="3" cellspacing="1" border="0" class="forumline">
	<tr>
	  <td class="catHead" height="28"><a name="login"></a><span class="cattitle">Log in</span></td>
	</tr>
	<tr>
	  <td class="row1" align="center" valign="middle" height="28"><span class="gensmall">Username:
		<input class="post" type="text" name="username" size="10" />
		&nbsp;&nbsp;&nbsp;Password:
		<input class="post" type="password" name="password" size="10" />
		&nbsp;&nbsp; &nbsp;&nbsp;Log me on automatically each visit
		<input class="text" type="checkbox" name="autologin" />
		&nbsp;&nbsp;&nbsp;
		<input type="submit" class="mainoption" name="login" value="Log in" />
		</span> </td>
	</tr>
  </table>
</form>

<br clear="all" />

<table cellspacing="3" border="0" align="center" cellpadding="0">
  <tr>
	<td width="20" align="center"><img src="templates/digitaltwilight-wide/images/folder_new.gif" alt="New posts"/></td>
	<td><span class="gensmall">New posts</span></td>
	<td>&nbsp;&nbsp;</td>
	<td width="20" align="center"><img src="templates/digitaltwilight-wide/images/folder.gif" alt="No new posts" /></td>
	<td><span class="gensmall">No new posts</span></td>
	<td>&nbsp;&nbsp;</td>
	<td width="20" align="center"><img src="templates/digitaltwilight-wide/images/folder_lock.gif" alt="Forum is locked" /></td>
	<td><span class="gensmall">Forum is locked</span></td>
  </tr>
</table>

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


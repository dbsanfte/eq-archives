<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html dir="ltr">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Content-Style-Type" content="text/css">

<link rel="top" href="./index.php?sid=5187f96d9502da49355f835c0b916289" title="Lavish Software Forum Index" />
<link rel="search" href="./search.php?sid=5187f96d9502da49355f835c0b916289" title="Search" />
<link rel="help" href="./faq.php?sid=5187f96d9502da49355f835c0b916289" title="FAQ" />
<link rel="author" href="./memberlist.php?sid=5187f96d9502da49355f835c0b916289" title="Memberlist" />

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
a.noborder {
	color: black;
}
td.logo {
	font-size: 9px;
}
</style>


<body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0"bgcolor="#000000" text="#FFFFFF" link="#00CC00" vlink="#00CC00">

</head>

<body bgcolor="#000000" text="#FFFFFF" link="#00CC00" vlink="#00CC00">
<br />
<table cellspacing="0" cellpadding="5" border="0">
<tr>
<td class="logo" width="280">
<a class="noborder" href="http://www.lavishsoft.com"><img src="http://www.lavishsoft.com/images/lavish_logo.jpg"></a><br />
<center>Click to return to lavishsoft.com</center>
</td>
</tr>
</table>




<table class="bodyline" width="95%" border="0" cellspacing="0" cellpadding="0" align="center">

        <tr>
        <td height="16" align="center" valign="middle" nowrap="nowrap" style="cursor: default">
        <span class="mainmenu"><a href="http://www.lavishsoft.com/wiki" class="mainmenu">Wiki</a> </span><span class="mainmenu">:: <a href="search.php?sid=5187f96d9502da49355f835c0b916289" class="mainmenu">Search </a>:: <a href="memberlist.php?sid=5187f96d9502da49355f835c0b916289" class="mainmenu">Memberlist </a>:: <a href="groupcp.php?sid=5187f96d9502da49355f835c0b916289" class="mainmenu">Usergroups </a>
						:: <a href="http://www.lavishsoft.com/account/register.php" class="mainmenu">Register </a></span>
        <span class="mainmenu">:: <a href="profile.php?mode=editprofile&amp;sid=5187f96d9502da49355f835c0b916289" class="mainmenu">Profile </a>:: <a href="privmsg.php?folder=inbox&amp;sid=5187f96d9502da49355f835c0b916289" class="mainmenu">Log in to check your private messages </a>:: <a href="login.php?sid=5187f96d9502da49355f835c0b916289" class="mainmenu">Log in</a></span>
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
	The time now is Mon Nov 13, 2006 10:41 am<br /></span><span class="nav"><a href="index.php?sid=5187f96d9502da49355f835c0b916289" class="nav">Lavish Software Forum Index</a></span></td>
	<td align="right" valign="bottom" class="gensmall">
		<a href="search.php?search_id=unanswered&amp;sid=5187f96d9502da49355f835c0b916289" class="gensmall">View unanswered posts</a></td>
  </tr>
</table>

<table width="100%" cellpadding="2" cellspacing="1" border="0">
<tr><td>

<table width="100%" cellpadding="2" cellspacing="0" border="0">
  <tr>
	<td colspan="6" height="28"><span class="cattitle">:: <a href="index.php?c=1&amp;sid=5187f96d9502da49355f835c0b916289" class="cattitle">Lavish Software General Forums </a>::</span></td>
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
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=1&amp;sid=5187f96d9502da49355f835c0b916289" class="forumlink">Announcements</a><br />
	  </span> <span class="genmed">Announcements from the Lavish Software team<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">164</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">167</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Tue Sep 26, 2006 5:44 am<br /><a href="profile.php?mode=viewprofile&amp;u=2&amp;sid=5187f96d9502da49355f835c0b916289">Lax</a> <a href="viewtopic.php?p=12486&amp;sid=5187f96d9502da49355f835c0b916289#12486"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_locked_big.gif" width="20" height="20" alt="This forum is locked: you cannot post, reply to, or edit topics." title="This forum is locked: you cannot post, reply to, or edit topics." /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=14&amp;sid=5187f96d9502da49355f835c0b916289" class="forumlink">General Discussion</a><br />
	  </span> <span class="genmed">General discussions<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">134</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">564</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Fri Jan 28, 2005 11:32 pm<br /><a href="profile.php?mode=viewprofile&amp;u=9&amp;sid=5187f96d9502da49355f835c0b916289">Aalwein</a> <a href="viewtopic.php?p=6147&amp;sid=5187f96d9502da49355f835c0b916289#6147"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
  <td colspan="6" class="catHead" height=20>&nbsp;</td>
  </tr>

<table width="100%" cellpadding="2" cellspacing="0" border="0">
  <tr>
	<td colspan="6" height="28"><span class="cattitle">:: <a href="index.php?c=3&amp;sid=5187f96d9502da49355f835c0b916289" class="cattitle">GamingTools Public </a>::</span></td>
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
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=2&amp;sid=5187f96d9502da49355f835c0b916289" class="forumlink">GamingTools Public::EQPlayNice Lite</a><br />
	  </span> <span class="genmed">EQPlayNice Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">127</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">614</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Fri Oct 13, 2006 5:34 pm<br /><a href="profile.php?mode=viewprofile&amp;u=38938&amp;sid=5187f96d9502da49355f835c0b916289">Dranikos</a> <a href="viewtopic.php?p=12570&amp;sid=5187f96d9502da49355f835c0b916289#12570"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=3&amp;sid=5187f96d9502da49355f835c0b916289" class="forumlink">GamingTools Public::WinEQ 1.x Lite</a><br />
	  </span> <span class="genmed">WinEQ 1.x Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">202</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">1026</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Mon Sep 11, 2006 9:30 am<br /><a href="profile.php?mode=viewprofile&amp;u=41876&amp;sid=5187f96d9502da49355f835c0b916289">Espli</a> <a href="viewtopic.php?p=12398&amp;sid=5187f96d9502da49355f835c0b916289#12398"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=18&amp;sid=5187f96d9502da49355f835c0b916289" class="forumlink">GamingTools Public::WinEQ 2.0 Lite</a><br />
	  </span> <span class="genmed">WinEQ 2.0 Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">466</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">1956</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Thu Nov 02, 2006 9:39 am<br /><a href="profile.php?mode=viewprofile&amp;u=24608&amp;sid=5187f96d9502da49355f835c0b916289">Antemannen</a> <a href="viewtopic.php?p=12670&amp;sid=5187f96d9502da49355f835c0b916289#12670"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=12&amp;sid=5187f96d9502da49355f835c0b916289" class="forumlink">GamingTools Public::Fury Lite</a><br />
	  </span> <span class="genmed">Fury Lite discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">12</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">65</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Tue Jun 06, 2006 2:06 pm<br /><a href="profile.php?mode=viewprofile&amp;u=2126&amp;sid=5187f96d9502da49355f835c0b916289">Xarrais</a> <a href="viewtopic.php?p=11801&amp;sid=5187f96d9502da49355f835c0b916289#11801"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
	<td class="row1" align="center" valign="middle" height="40"><img src="templates/digitaltwilight-wide/images/folder_big.gif" width="20" height="20" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" height="40"><span class="forumlink"> <a href="viewforum.php?f=20&amp;sid=5187f96d9502da49355f835c0b916289" class="forumlink">GamingTools Public::EQWatcher Evolution</a><br />
	  </span> <span class="genmed">EQWatcher Evolution discussion<br />
	  </span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">14</span></td>
	<td class="row2" align="center" valign="middle" height="40"><span class="gensmall">34</span></td>
	<td class="row2" align="center" valign="middle" height="40" nowrap="nowrap"> <span class="gensmall">Sat Oct 28, 2006 12:39 am<br /><a href="profile.php?mode=viewprofile&amp;u=28700&amp;sid=5187f96d9502da49355f835c0b916289">mrchaos101</a> <a href="viewtopic.php?p=12652&amp;sid=5187f96d9502da49355f835c0b916289#12652"><img src="templates/digitaltwilight-wide/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>

  <tr>
  <td colspan="6" class="catHead" height=20>&nbsp;</td>
  </tr>
</table>
</tr></td></table>
<table width="100%" cellspacing="0" border="0" align="center" cellpadding="2">
  <tr>
 	<td align="left">
 	</td>

	<td align="right"><span class="gensmall">All times are GMT - 5 Hours</span></td>
  </tr>
</table>

<table width="100%" cellpadding="3" cellspacing="1" border="0" class="forumline">
  <tr>
	<td class="catHead" colspan="2" height="28"><span class="cattitle"><a href="viewonline.php?sid=5187f96d9502da49355f835c0b916289" class="cattitle">Who is Online</a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" rowspan="2"><img src="templates/digitaltwilight-wide/images/whosonline.gif" alt="Who is Online" /></td>
	<td class="row1" align="left" width="100%"><span class="gensmall">Our users have posted a total of <b>12323</b> articles<br />We have <b>38939</b> registered users<br />The newest registered user is <b><a href="profile.php?mode=viewprofile&amp;u=43727&amp;sid=5187f96d9502da49355f835c0b916289">UrukHai</a></b></span>
	</td>
  </tr>
  <tr>
	<td class="row1" align="left"><span class="gensmall">In total there are <b>10</b> users online :: 1 Registered, 1 Hidden and 8 Guests &nbsp; [ <span style="color:#FF9900">Administrator</span> ] &nbsp; [ <span style="color:#FFCC00">Moderator</span> ]<br />Most users ever online was <b>140</b> on Mon Sep 12, 2005 2:42 pm<br />Registered Users: <a href="profile.php?mode=viewprofile&amp;u=4761&amp;sid=5187f96d9502da49355f835c0b916289"style="color:#FFCC00"><b>fearless</b></a></span></td>
  </tr>
</table>

<table width="100%" cellpadding="1" cellspacing="1" border="0">
	<td align="left" valign="top"><span class="gensmall">This data is based on users active over the past five minutes</span></td>
</table>

<form method="post" action="login.php?sid=5187f96d9502da49355f835c0b916289">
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
	Powered by phpBB 2.0.18 line, with phpBB linked to www.phpbb.com. If you refuse
	to include even this then support on our forums may be affected.

	The phpBB Group : 2002
// -->
Powered by <a href="http://www.phpbb.com/" target="_phpbb" class="copyright">phpBB</a> &copy; 2002 phpBB Group<br /><br />
</span></div>


</body>
</html>


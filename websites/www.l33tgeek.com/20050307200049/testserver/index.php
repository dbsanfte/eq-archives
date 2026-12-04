<!-- mod : calendar -->
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html dir="ltr">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Content-Style-Type" content="text/css">

<link rel="top" href="./index.php?sid=2b2bfbbee57f1fc6469fb914afb45777" title="EQ Test Registry v2.0 Forum Index" />
<link rel="search" href="./search.php?sid=2b2bfbbee57f1fc6469fb914afb45777" title="Search" />
<link rel="help" href="./faq.php?sid=2b2bfbbee57f1fc6469fb914afb45777" title="FAQ" />
<link rel="author" href="./memberlist.php?sid=2b2bfbbee57f1fc6469fb914afb45777" title="Memberlist" />

<title>EQ Test Registry v2.0 :: Index</title>
<!-- link rel="stylesheet" href="templates/subSilver/subSilver.css" type="text/css" -->
<style type="text/css">
<!--
/*
  The original subSilver Theme for phpBB version 2+
  Created by subBlue design
  http://www.subBlue.com

  NOTE: These CSS definitions are stored within the main page body so that you can use the phpBB2
  theme administration centre. When you have finalised your style you could cut the final CSS code
  and place it in an external file, deleting this section to save bandwidth.
*/

/* General page style. The scroll bar colours only visible in IE5.5+ */
body {
	background-color: #E5E5E5;
	scrollbar-face-color: #DEE3E7;
	scrollbar-highlight-color: #FFFFFF;
	scrollbar-shadow-color: #DEE3E7;
	scrollbar-3dlight-color: #D1D7DC;
	scrollbar-arrow-color:  #006699;
	scrollbar-track-color: #EFEFEF;
	scrollbar-darkshadow-color: #98AAB1;
}

/* General font families for common tags */
font,th,td,p { font-family: Verdana, Arial, Helvetica, sans-serif }
a:link,a:active,a:visited { color : #006699; }
a:hover		{ text-decoration: underline; color : #DD6900; }
hr	{ height: 0px; border: solid #D1D7DC 0px; border-top-width: 1px;}

/* This is the border line & background colour round the entire page */
.bodyline	{ background-color: #FFFFFF; border: 1px #98AAB1 solid; }

/* This is the outline round the main forum tables */
.forumline	{ background-color: #FFFFFF; border: 2px #006699 solid; }

/* Main table cell colours and backgrounds */
td.row1	{ background-color: #EFEFEF; }
td.row2	{ background-color: #DEE3E7; }
td.row3	{ background-color: #D1D7DC; }

/*
  This is for the table cell above the Topics, Post & Last posts on the index.php page
  By default this is the fading out gradiated silver background.
  However, you could replace this with a bitmap specific for each forum
*/
td.rowpic {
		background-color: #FFFFFF;
		background-image: url(templates/subSilver/images/cellpic2.jpg);
		background-repeat: repeat-y;
}

/* Header cells - the blue and silver gradient backgrounds */
th	{
	color: #FFA34F; font-size: 11px; font-weight : bold;
	background-color: #006699; height: 25px;
	background-image: url(templates/subSilver/images/cellpic3.gif);
}

td.cat,td.catHead,td.catSides,td.catLeft,td.catRight,td.catBottom {
			background-image: url(templates/subSilver/images/cellpic1.gif);
			background-color:#D1D7DC; border: #FFFFFF; border-style: solid; height: 28px;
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
	font-weight: bold; border: #FFFFFF; border-style: solid; height: 28px;
}
td.row3Right,td.spaceRow {
	background-color: #D1D7DC; border: #FFFFFF; border-style: solid;
}

th.thHead,td.catHead { font-size: 12px; border-width: 1px 1px 0px 1px; }
th.thSides,td.catSides,td.spaceRow	 { border-width: 0px 1px 0px 1px; }
th.thRight,td.catRight,td.row3Right	 { border-width: 0px 1px 0px 0px; }
th.thLeft,td.catLeft	  { border-width: 0px 0px 0px 1px; }
th.thBottom,td.catBottom  { border-width: 0px 1px 1px 1px; }
th.thTop	 { border-width: 1px 0px 0px 0px; }
th.thCornerL { border-width: 1px 0px 0px 1px; }
th.thCornerR { border-width: 1px 1px 0px 0px; }

/* The largest text used in the index page title and toptic title etc. */
.maintitle	{
	font-weight: bold; font-size: 22px; font-family: "Trebuchet MS",Verdana, Arial, Helvetica, sans-serif;
	text-decoration: none; line-height : 120%; color : #000000;
}

/* General text */
.gen { font-size : 12px; }
.genmed { font-size : 11px; }
.gensmall { font-size : 10px; }
.gen,.genmed,.gensmall { color : #000000; }
a.gen,a.genmed,a.gensmall { color: #006699; text-decoration: none; }
a.gen:hover,a.genmed:hover,a.gensmall:hover	{ color: #DD6900; text-decoration: underline; }

/* The register, login, search etc links at the top of the page */
.mainmenu		{ font-size : 11px; color : #000000 }
a.mainmenu		{ text-decoration: none; color : #006699;  }
a.mainmenu:hover{ text-decoration: underline; color : #DD6900; }

/* Forum category titles */
.cattitle		{ font-weight: bold; font-size: 12px ; letter-spacing: 1px; color : #006699}
a.cattitle		{ text-decoration: none; color : #006699; }
a.cattitle:hover{ text-decoration: underline; }

/* Forum title: Text and link to the forums used in: index.php */
.forumlink		{ font-weight: bold; font-size: 12px; color : #006699; }
a.forumlink 	{ text-decoration: none; color : #006699; }
a.forumlink:hover{ text-decoration: underline; color : #DD6900; }

/* Used for the navigation text, (Page 1,2,3 etc) and the navigation bar when in a forum */
.nav			{ font-weight: bold; font-size: 11px; color : #000000;}
a.nav			{ text-decoration: none; color : #006699; }
a.nav:hover		{ text-decoration: underline; }

/* titles for the topics: could specify viewed link colour too */
.topictitle,h1,h2	{ font-weight: bold; font-size: 11px; color : #000000; }
a.topictitle:link   { text-decoration: none; color : #006699; }
a.topictitle:visited { text-decoration: none; color : #5493B4; }
a.topictitle:hover	{ text-decoration: underline; color : #DD6900; }

/* Name of poster in viewmsg.php and viewtopic.php and other places */
.name			{ font-size : 11px; color : #000000;}

/* Location, number of posts, post date etc */
.postdetails		{ font-size : 10px; color : #000000; }

/* The content of the posts (body of text) */
.postbody { font-size : 12px; line-height: 18px}
a.postlink:link	{ text-decoration: none; color : #006699 }
a.postlink:visited { text-decoration: none; color : #5493B4; }
a.postlink:hover { text-decoration: underline; color : #DD6900}

/* Quote & Code blocks */
.code {
	font-family: Courier, 'Courier New', sans-serif; font-size: 11px; color: #006600;
	background-color: #FAFAFA; border: #D1D7DC; border-style: solid;
	border-left-width: 1px; border-top-width: 1px; border-right-width: 1px; border-bottom-width: 1px
}

.quote {
	font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 11px; color: #444444; line-height: 125%;
	background-color: #FAFAFA; border: #D1D7DC; border-style: solid;
	border-left-width: 1px; border-top-width: 1px; border-right-width: 1px; border-bottom-width: 1px
}

/* Copyright and bottom info */
.copyright		{ font-size: 10px; font-family: Verdana, Arial, Helvetica, sans-serif; color: #444444; letter-spacing: -1px;}
a.copyright		{ color: #444444; text-decoration: none;}
a.copyright:hover { color: #000000; text-decoration: underline;}

/* Form elements */
input,textarea, select {
	color : #000000;
	font: normal 11px Verdana, Arial, Helvetica, sans-serif;
	border-color : #000000;
}

/* The text input fields background colour */
input.post, textarea.post, select {
	background-color : #FFFFFF;
}

input { text-indent : 2px; }

/* The buttons used for bbCode styling in message post */
input.button {
	background-color : #EFEFEF;
	color : #000000;
	font-size: 11px; font-family: Verdana, Arial, Helvetica, sans-serif;
}

/* The main submit button option */
input.mainoption {
	background-color : #FAFAFA;
	font-weight : bold;
}

/* None-bold submit button */
input.liteoption {
	background-color : #FAFAFA;
	font-weight : normal;
}

/* This is the line in the posting page which shows the rollover
  help line. This is actually a text box, but if set to be the same
  colour as the background no one will know ;)
*/
.helpline { background-color: #DEE3E7; border-style: none; }

/* Import the fancy styles for IE only (NS4.x doesn't use the @import function) */
@import url("templates/subSilver/formIE.css");
-->
</style>
<script language="JavaScript" type="text/javascript" src="includes/toggle_display.js"></script>

</head>
<body bgcolor="#E5E5E5" text="#000000" link="#006699" vlink="#5493B4">

<a name="top"></a>

<table width="100%" cellspacing="0" cellpadding="10" border="0" align="center">
	<tr>
		<td class="bodyline"><table width="100%" cellspacing="0" cellpadding="0" border="0">
			<tr>
				<td><a href="index.php?sid=2b2bfbbee57f1fc6469fb914afb45777"><img src="templates/subSilver/images/logo_phpBB.gif" border="0" alt="EQ Test Registry v2.0 Forum Index" vspace="1" /></a></td>
				<td align="center" width="100%" valign="middle"><span class="maintitle">EQ Test Registry v2.0</span><br /><span class="gen">The board will be coming down in...™<br />&nbsp; </span>
				<table cellspacing="0" cellpadding="2" border="0">
					<tr>
						<td align="center" valign="top" nowrap="nowrap"><span class="mainmenu">&nbsp;<a href="calendar.php" class="mainmenu"><img src="templates/subSilver/images/icon_mini_calendar.gif" width="12" height="13" border="0" alt="Calendar" hspace="3" />Calendar</a>&nbsp; &nbsp;<a href="faq.php?sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_faq.gif" width="12" height="13" border="0" alt="FAQ" hspace="3" />FAQ</a></span><span class="mainmenu">&nbsp; &nbsp;<a href="search.php?sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_search.gif" width="12" height="13" border="0" alt="Search" hspace="3" />Search</a>&nbsp; &nbsp;<a href="memberlist.php?sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_members.gif" width="12" height="13" border="0" alt="Memberlist" hspace="3" />Memberlist</a>&nbsp; &nbsp;<a href="groupcp.php?sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_groups.gif" width="12" height="13" border="0" alt="Usergroups" hspace="3" />Usergroups</a>&nbsp;
						&nbsp;<a href="profile.php?mode=register&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_register.gif" width="12" height="13" border="0" alt="Register" hspace="3" />Register</a></span>&nbsp;
						</td>
					</tr>
					<tr>
						<td height="25" align="center" valign="top" nowrap="nowrap"><span class="mainmenu">&nbsp;<a href="profile.php?mode=editprofile&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_profile.gif" width="12" height="13" border="0" alt="Profile" hspace="3" />Profile</a>&nbsp; &nbsp;<a href="privmsg.php?folder=inbox&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_message.gif" width="12" height="13" border="0" alt="Log in to check your private messages" hspace="3" />Log in to check your private messages</a>&nbsp; &nbsp;<a href="login.php?sid=2b2bfbbee57f1fc6469fb914afb45777" class="mainmenu"><img src="templates/subSilver/images/icon_mini_login.gif" width="12" height="13" border="0" alt="Log in" hspace="3" />Log in</a>&nbsp;</span></td>
					</tr>
				</table></td>
			</tr>
		</table>

		<br />
		


<table width="100%" cellspacing="0" cellpadding="2" border="0" align="center">
  <tr>
	<td align="left" valign="bottom"><span class="gensmall">
	The time now is Mon Mar 07, 2005 8:00 pm<br /></span><span class="nav"><a href="index.php?sid=2b2bfbbee57f1fc6469fb914afb45777" class="nav">EQ Test Registry v2.0 Forum Index</a></span></td>
	<td align="right" valign="bottom" class="gensmall">
		<a href="search.php?search_id=unanswered&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="gensmall">View unanswered posts</a></td>
  </tr>
</table>

<table width="100%" cellpadding="2" cellspacing="1" border="0" class="forumline">
  <tr>
	<th colspan="2" class="thCornerL" height="25" nowrap="nowrap">&nbsp;Forum&nbsp;</th>
	<th width="50" class="thTop" nowrap="nowrap">&nbsp;Topics&nbsp;</th>
	<th width="50" class="thTop" nowrap="nowrap">&nbsp;Posts&nbsp;</th>
	<th class="thCornerR" nowrap="nowrap">&nbsp;Last Post&nbsp;</th>
  </tr>
  <tr>
	<td class="catLeft" colspan="2" height="28"><span class="cattitle"><a href="index.php?c=1&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="cattitle">General Discussion</a></span></td>
	<td class="rowpic" colspan="3" align="right">&nbsp;</td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=1&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=1&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">The Hall</a><br />
	  </span> <span class="genmed">General discussion<br />
	  </span><span class="gensmall">Moderator <a href="groupcp.php?g=508&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Moderators</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">1252</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">15027</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Mon Mar 07, 2005 5:43 am<br /><a href="profile.php?mode=viewprofile&amp;u=885&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Cigge</a> <a href="viewtopic.php?p=26641&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26641"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=4&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=4&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">Epics and Other Events</a><br />
	  </span> <span class="genmed">Request help from your fellow test server friends for events, Quests, and epics.  Once you find them, be sure to schedule in the proper forum below if necessary.<br />
	  </span><span class="gensmall">Moderator <a href="groupcp.php?g=508&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Moderators</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">87</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">494</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Fri Nov 12, 2004 3:29 am<br /><a href="profile.php?mode=viewprofile&amp;u=142&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Abhaya</a> <a href="viewtopic.php?p=23856&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#23856"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=5&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=5&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">Trade Skills</a><br />
	  </span> <span class="genmed">Elite Crafters Top 10<br />
	  </span><span class="gensmall">Moderators <a href="profile.php?mode=viewprofile&amp;u=118&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Breaka</a>, <a href="profile.php?mode=viewprofile&amp;u=168&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Tadenea</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">57</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">295</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Sun Feb 27, 2005 2:44 pm<br /><a href="profile.php?mode=viewprofile&amp;u=168&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Tadenea</a> <a href="viewtopic.php?p=26535&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26535"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=6&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=6&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">The Market Place</a><br />
	  </span> <span class="genmed">Buying, Selling, and Trading<br />
	  </span><span class="gensmall">Moderator <a href="groupcp.php?g=508&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Moderators</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">679</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">2568</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Fri Mar 04, 2005 5:47 pm<br /><a href="profile.php?mode=viewprofile&amp;u=254&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Hi I'm Barelorm</a> <a href="viewtopic.php?p=26629&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26629"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=12&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=12&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">Announcements, Requests, & Tech Support</a><br />
	  </span> <span class="genmed">Board modifications, ideas, or additions posted here.  Also, if you have tech problems in game, or on the boards, post them here as well and people can help you.<br />
	  </span><span class="gensmall">Moderator <a href="groupcp.php?g=508&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Moderators</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">109</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">453</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Tue Feb 22, 2005 4:58 pm<br /><a href="profile.php?mode=viewprofile&amp;u=941&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Blayven</a> <a href="viewtopic.php?p=26507&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26507"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="catLeft" colspan="2" height="28"><span class="cattitle"><a href="index.php?c=2&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="cattitle">Booking</a></span></td>
	<td class="rowpic" colspan="3" align="right">&nbsp;</td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=7&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=7&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">Planes of Power</a><br />
	  </span> <span class="genmed">[ <a href="http://www.l33tgeek.com/testserver/calendar.php">Calendar</a> ]<br />
	  </span><span class="gensmall">Moderator <a href="groupcp.php?g=508&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Moderators</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">109</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">160</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Thu Mar 03, 2005 6:48 pm<br /><a href="profile.php?mode=viewprofile&amp;u=492&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">lolanon</a> <a href="viewtopic.php?p=26615&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26615"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=8&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=8&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">Shadows of Luclin</a><br />
	  </span> <span class="genmed">[ <a href="http://www.l33tgeek.com/testserver/calendar.php">Calendar</a> ]<br />
	  </span><span class="gensmall">Moderator <a href="groupcp.php?g=508&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Moderators</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">49</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">61</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Fri Jan 28, 2005 5:24 pm<br /><a href="profile.php?mode=viewprofile&amp;u=100&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Mysterria Mydnight</a> <a href="viewtopic.php?p=26061&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26061"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=21&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=21&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">Omens of War & Gates of Discord</a><br />
	  </span> <span class="genmed">[ <a href="http://www.l33tgeek.com/testserver/calendar.php">Calendar</a> ]<br />
	  </span><span class="gensmall">&nbsp; &nbsp;</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">8</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">8</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Tue Feb 01, 2005 4:29 am<br /><a href="profile.php?mode=viewprofile&amp;u=168&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Tadenea</a> <a href="viewtopic.php?p=26158&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26158"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=22&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=22&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">Old Worlds (Original, Velious, & Kunark)</a><br />
	  </span> <span class="genmed">Includes the planes of Mischief, Growth, Hate, Fear, and Sky.<br />[ <a href="http://www.l33tgeek.com/testserver/calendar.php">Calendar</a> ]<br />
	  </span><span class="gensmall">&nbsp; &nbsp;</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">65</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">82</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Tue Feb 15, 2005 12:35 pm<br /><a href="profile.php?mode=viewprofile&amp;u=100&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Mysterria Mydnight</a> <a href="viewtopic.php?p=26426&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26426"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
  <tr>
	<td class="catLeft" colspan="2" height="28"><span class="cattitle"><a href="index.php?c=4&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="cattitle">Moved Topics</a></span></td>
	<td class="rowpic" colspan="3" align="right">&nbsp;</td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" height="50"><img src="templates/subSilver/images/folder_big.gif" width="46" height="25" alt="No new posts" title="No new posts" /></td>
	<td class="row1" width="100%" onMouseOver="this.style.backgroundColor='#FAFAFA'; this.style.cursor='hand';" onMouseOut=this.style.backgroundColor="#EFEFEF" onclick="window.location.href='viewforum.php?f=13&amp;sid=2b2bfbbee57f1fc6469fb914afb45777'"> <span class="forumlink"> <a href="viewforum.php?f=13&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="forumlink">D is for Drama [Flames & Rants]</a><br />
	  </span> <span class="genmed">If you're just going to stir the pot.  This is the best place to do it.  <br />
	  </span><span class="gensmall">Moderator <a href="groupcp.php?g=508&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Moderators</a></span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">177</span></td>
	<td class="row2" align="center" valign="middle" height="50"><span class="gensmall">3763</span></td>
	<td class="row2" align="center" valign="middle" height="50" nowrap="nowrap"> <span class="gensmall">Mon Mar 07, 2005 4:41 am<br /><a href="profile.php?mode=viewprofile&amp;u=459&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">AdewaleReturns!</a> <a href="viewtopic.php?p=26639&amp;sid=2b2bfbbee57f1fc6469fb914afb45777#26639"><img src="templates/subSilver/images/icon_latest_reply.gif" border="0" alt="View latest post" title="View latest post" /></a></span></td>
  </tr>
</table>

<table width="100%" cellspacing="0" border="0" align="center" cellpadding="2">
  <tr>
	<td align="left"><span class="gensmall"><a href="index.php?mark=forums&amp;sid=2b2bfbbee57f1fc6469fb914afb45777" class="gensmall">Mark all forums read</a></span></td>
	<td align="right"><span class="gensmall">All times are GMT</span></td>
  </tr>
</table>

<table width="100%" cellpadding="3" cellspacing="1" border="0" class="forumline">
  <tr>
	<td class="catHead" colspan="2" height="28"><span class="cattitle"><a href="viewonline.php?sid=2b2bfbbee57f1fc6469fb914afb45777" class="cattitle">Who is Online</a></span></td>
  </tr>
  <tr>
	<td class="row1" align="center" valign="middle" rowspan="2"><img src="templates/subSilver/images/whosonline.gif" alt="Who is Online" /></td>
	<td class="row1" align="left" width="100%"><span class="gensmall">Our users have posted a total of <b>26163</b> articles<br />We have <b>957</b> registered users<br />The newest registered user is <b><a href="profile.php?mode=viewprofile&amp;u=959&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Loviane</a></b></span>
	</td>
  </tr>
  <tr>
	<td class="row1" align="left"><span class="gensmall">In total there are <b>3</b> users online :: 1 Registered, 0 Hidden and 2 Guests &nbsp; [ <span style="color:#FFA34F">Administrator</span> ] &nbsp; [ <span style="color:#006600">Moderator</span> ]<br />Most users ever online was <b>49</b> on Wed Apr 28, 2004 9:13 pm<br />Registered Users: <a href="profile.php?mode=viewprofile&amp;u=137&amp;sid=2b2bfbbee57f1fc6469fb914afb45777">Crazyapple</a></span></td>
  </tr>
</table>

<table width="100%" cellpadding="1" cellspacing="1" border="0">
<tr>
	<td align="left" valign="top"><span class="gensmall">This data is based on users active over the past five minutes</span></td>
</tr>
</table>

<form method="post" action="login.php?sid=2b2bfbbee57f1fc6469fb914afb45777">
  <table width="100%" cellpadding="3" cellspacing="1" border="0" class="forumline">
	<tr>
	  <td class="catHead" height="28"><a name="login"></a><span class="cattitle">Log in</span></td>
	</tr>
	<tr>
	  <td class="row1" align="center" valign="middle" height="28"><span class="gensmall">Username:
		<input class="post" type="text" name="username" size="10" />
		&nbsp;&nbsp;&nbsp;Password:
		<input class="post" type="password" name="password" size="10" maxlength="32" />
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
	<td width="20" align="center"><img src="templates/subSilver/images/folder_new.gif" alt="New posts"/></td>
	<td><span class="gensmall">New posts</span></td>
	<td>&nbsp;&nbsp;</td>
	<td width="20" align="center"><img src="templates/subSilver/images/folder.gif" alt="No new posts" /></td>
	<td><span class="gensmall">No new posts</span></td>
	<td>&nbsp;&nbsp;</td>
	<td width="20" align="center"><img src="templates/subSilver/images/folder_lock.gif" alt="Forum is locked" /></td>
	<td><span class="gensmall">Forum is locked</span></td>
  </tr>
</table>

<center>
<script type="text/javascript"><!--
google_ad_client = "pub-5236852128909096";
google_ad_width = 728;
google_ad_height = 90;
google_ad_format = "728x90_as";
google_ad_channel ="";
google_ad_type = "text_image";
google_color_border = "191933";
google_color_bg = "333366";
google_color_link = "99CC33";
google_color_url = "FFCC00";
google_color_text = "FFFFFF";
//--></script>
<script type="text/javascript"
  src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script>
</center>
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
Powered by <a href="http://www.phpbb.com/" target="_phpbb" class="copyright">phpBB</a> 2.0.11 &copy; 2001, 2002 phpBB Group<br /></span></div>
		</td>
	</tr>
</table>

</body>
</html>


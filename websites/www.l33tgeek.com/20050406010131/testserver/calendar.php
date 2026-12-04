<!-- mod : calendar -->
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html dir="ltr">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="Content-Style-Type" content="text/css">

<link rel="top" href="./index.php?sid=b93633524c5b589b9b97eaf6b3c2a767" title="EQ Test Registry v2.0 Forum Index" />
<link rel="search" href="./search.php?sid=b93633524c5b589b9b97eaf6b3c2a767" title="Search" />
<link rel="help" href="./faq.php?sid=b93633524c5b589b9b97eaf6b3c2a767" title="FAQ" />
<link rel="author" href="./memberlist.php?sid=b93633524c5b589b9b97eaf6b3c2a767" title="Memberlist" />

<title>EQ Test Registry v2.0 :: Calendar</title>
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
				<td><a href="index.php?sid=b93633524c5b589b9b97eaf6b3c2a767"><img src="templates/subSilver/images/logo_phpBB.gif" border="0" alt="EQ Test Registry v2.0 Forum Index" vspace="1" /></a></td>
				<td align="center" width="100%" valign="middle"><span class="maintitle">EQ Test Registry v2.0</span><br /><span class="gen">The board will be coming down in...™<br />&nbsp; </span>
				<table cellspacing="0" cellpadding="2" border="0">
					<tr>
						<td align="center" valign="top" nowrap="nowrap"><span class="mainmenu">&nbsp;<a href="calendar.php" class="mainmenu"><img src="templates/subSilver/images/icon_mini_calendar.gif" width="12" height="13" border="0" alt="Calendar" hspace="3" />Calendar</a>&nbsp; &nbsp;<a href="faq.php?sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_faq.gif" width="12" height="13" border="0" alt="FAQ" hspace="3" />FAQ</a></span><span class="mainmenu">&nbsp; &nbsp;<a href="search.php?sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_search.gif" width="12" height="13" border="0" alt="Search" hspace="3" />Search</a>&nbsp; &nbsp;<a href="memberlist.php?sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_members.gif" width="12" height="13" border="0" alt="Memberlist" hspace="3" />Memberlist</a>&nbsp; &nbsp;<a href="groupcp.php?sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_groups.gif" width="12" height="13" border="0" alt="Usergroups" hspace="3" />Usergroups</a>&nbsp;
						&nbsp;<a href="profile.php?mode=register&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_register.gif" width="12" height="13" border="0" alt="Register" hspace="3" />Register</a></span>&nbsp;
						</td>
					</tr>
					<tr>
						<td height="25" align="center" valign="top" nowrap="nowrap"><span class="mainmenu">&nbsp;<a href="profile.php?mode=editprofile&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_profile.gif" width="12" height="13" border="0" alt="Profile" hspace="3" />Profile</a>&nbsp; &nbsp;<a href="privmsg.php?folder=inbox&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_message.gif" width="12" height="13" border="0" alt="Log in to check your private messages" hspace="3" />Log in to check your private messages</a>&nbsp; &nbsp;<a href="login.php?sid=b93633524c5b589b9b97eaf6b3c2a767" class="mainmenu"><img src="templates/subSilver/images/icon_mini_login.gif" width="12" height="13" border="0" alt="Log in" hspace="3" />Log in</a>&nbsp;</span></td>
					</tr>
				</table></td>
			</tr>
		</table>

		<br />
		


<form name="_calendar" method="post" action="">
<table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
<tr>
	<td align="left" valign="middle" class="nav" width="100%"><span class="nav"><a href="index.php?sid=b93633524c5b589b9b97eaf6b3c2a767" class="nav">EQ Test Registry v2.0 Forum Index</a>&nbsp;->&nbsp;<a href="./calendar.php?sid=b93633524c5b589b9b97eaf6b3c2a767" class="nav">Calendar</a></span></td>
</tr>
</table>

<!-- The javascript presents here comes from MyCalendar 2.2.6 from MojavLinux -->
<script language="Javascript" type="text/javascript">
<!--
var agt = navigator.userAgent.toLowerCase();
var originalFirstChild;

function createTitle(which, string, x, y)
{
    // record the original first child (protection when deleting)
    if (typeof(originalFirstChild) == 'undefined')
	{
        originalFirstChild = document.body.firstChild;
    }

    x = document.all ? (event.clientX + document.body.scrollLeft) : x;
    y = document.all ? (event.clientY + document.body.scrollTop) : y;
    element = document.createElement('div');
    element.style.position = 'absolute';
    element.style.zIndex = 1000;
    element.style.visibility = 'hidden';
    if (document.all)
	{
        element.style.width = '200px';
        excessWidth = 50;
        excessHeight = 20;
    }
    else
	{
        excessWidth = 0;
        excessHeight = 20;
    }
    element.innerHTML = '<div class="bodyline"><table width="300" cellspacing="0" cellpadding="0" border="0"><tr><td><table width="100%"><tr><td><span class="gen">' + string + '</span></td></tr></table></td></tr></table></div>';
    renderedElement = document.body.insertBefore(element, document.body.firstChild);
    renderedWidth = renderedElement.offsetWidth;
    renderedHeight = renderedElement.offsetHeight;
    // fix overflowing off the right side of the screen
    overFlowX = x + renderedWidth + excessWidth - document.body.offsetWidth;
    x = overFlowX > 0 ? x - overFlowX : x;
    // fix overflowing off the bottom of the screen
    overFlowY = y + renderedHeight + excessHeight - window.innerHeight - window.pageYOffset;
    y = overFlowY > 0 ? y - overFlowY : y;
    renderedElement.style.top = (y + 15) + 'px';
    renderedElement.style.left = (x + 15) + 'px';
    // windows versions of mozilla are like too fast here...we have to slow it down
    if (agt.indexOf('gecko') != -1 && agt.indexOf('win') != -1)
	{
        setTimeout("renderedElement.style.visibility = 'visible'", 1);
    }
    else
	{
        renderedElement.style.visibility = 'visible';
    }
}

function destroyTitle()
{
    // make sure we don't delete the actual page contents (javascript can get out of alignment)
    if (document.body.firstChild != originalFirstChild)
	{
        document.body.removeChild(document.body.firstChild);
    }
}
//-->
</script>

<table align="center" cellpadding="0" cellspacing="1" border="0" width="100%" class="forumline">
<tr>
	<td align="center" class="catHead" colspan="7" width="100%">
		<table cellpadding="0" cellspacing="0" border="0">
		<tr>
			<td>&nbsp;</td>
			<td class="quote"><b>&nbsp;<a href="./calendar.php?start=20050301&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" class="gen">&laquo;</a>&nbsp;</b></td>
			<td width="100%" align="center"><select name="start_month" onchange="forms['_calendar'].submit();" }><option value="1">January</option><option value="2">February</option><option value="3">March</option><option value="4" selected="selected">April</option><option value="5">May</option><option value="6">June</option><option value="7">July</option><option value="8">August</option><option value="9">September</option><option value="10">October</option><option value="11">November</option><option value="12">December</option></select><select name="start_year" onchange="forms['_calendar'].submit();"><option value="1971">1971</option><option value="1972">1972</option><option value="1973">1973</option><option value="1974">1974</option><option value="1975">1975</option><option value="1976">1976</option><option value="1977">1977</option><option value="1978">1978</option><option value="1979">1979</option><option value="1980">1980</option><option value="1981">1981</option><option value="1982">1982</option><option value="1983">1983</option><option value="1984">1984</option><option value="1985">1985</option><option value="1986">1986</option><option value="1987">1987</option><option value="1988">1988</option><option value="1989">1989</option><option value="1990">1990</option><option value="1991">1991</option><option value="1992">1992</option><option value="1993">1993</option><option value="1994">1994</option><option value="1995">1995</option><option value="1996">1996</option><option value="1997">1997</option><option value="1998">1998</option><option value="1999">1999</option><option value="2000">2000</option><option value="2001">2001</option><option value="2002">2002</option><option value="2003">2003</option><option value="2004">2004</option><option value="2005" selected="selected">2005</option><option value="2006">2006</option><option value="2007">2007</option><option value="2008">2008</option><option value="2009">2009</option><option value="2010">2010</option><option value="2011">2011</option><option value="2012">2012</option><option value="2013">2013</option><option value="2014">2014</option><option value="2015">2015</option><option value="2016">2016</option><option value="2017">2017</option><option value="2018">2018</option><option value="2019">2019</option><option value="2020">2020</option><option value="2021">2021</option><option value="2022">2022</option><option value="2023">2023</option><option value="2024">2024</option><option value="2025">2025</option><option value="2026">2026</option><option value="2027">2027</option><option value="2028">2028</option><option value="2029">2029</option><option value="2030">2030</option><option value="2031">2031</option><option value="2032">2032</option><option value="2033">2033</option><option value="2034">2034</option><option value="2035">2035</option><option value="2036">2036</option><option value="2037">2037</option><option value="2038">2038</option><option value="2039">2039</option><option value="2040">2040</option><option value="2041">2041</option><option value="2042">2042</option><option value="2043">2043</option><option value="2044">2044</option><option value="2045">2045</option><option value="2046">2046</option><option value="2047">2047</option><option value="2048">2048</option><option value="2049">2049</option><option value="2050">2050</option><option value="2051">2051</option><option value="2052">2052</option><option value="2053">2053</option><option value="2054">2054</option><option value="2055">2055</option><option value="2056">2056</option><option value="2057">2057</option><option value="2058">2058</option><option value="2059">2059</option><option value="2060">2060</option><option value="2061">2061</option><option value="2062">2062</option><option value="2063">2063</option><option value="2064">2064</option><option value="2065">2065</option><option value="2066">2066</option><option value="2067">2067</option><option value="2068">2068</option><option value="2069">2069</option></select>&nbsp;<select name="selected_id" onchange="forms['_calendar'].submit();"><option value="Root" selected="selected">Forum index</option><option value="c1">|--[ General Discussion ]</option><option value="f1">|&nbsp;&nbsp;&nbsp;|--- The Hall</option><option value="f4">|&nbsp;&nbsp;&nbsp;|--- Epics and Other Events</option><option value="f5">|&nbsp;&nbsp;&nbsp;|--- Trade Skills</option><option value="f6">|&nbsp;&nbsp;&nbsp;|--- The Market Place</option><option value="f12">|&nbsp;&nbsp;&nbsp;|--- Announcements, Requests, & Tech Support</option><option value="c2">|--[ Booking ]</option><option value="f7">|&nbsp;&nbsp;&nbsp;|--- Planes of Power</option><option value="f8">|&nbsp;&nbsp;&nbsp;|--- Shadows of Luclin</option><option value="f21">|&nbsp;&nbsp;&nbsp;|--- Omens of War & Gates of Discord</option><option value="f22">|&nbsp;&nbsp;&nbsp;|--- Old Worlds (Original, Velious, & Kunark)</option><option value="c4">|--[ Moved Topics ]</option><option value="f13">|&nbsp;&nbsp;&nbsp;|--- D is for Drama [Flames & Rants]</option></select>&nbsp;<input type="submit" value="Go" class="liteoption" /></td>
			<td class="quote"><b>&nbsp;<a href="./calendar.php?start=20050501&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" class="gen">&raquo;</a>&nbsp;</b></td>
			<td>&nbsp;</td>
		</tr>
		</table>
	</td>
</tr>
<tr>
	<th width="14%" nowrap="nowrap">Monday</th>
	<th width="14%" nowrap="nowrap">Tuesday</th>
	<th width="14%" nowrap="nowrap">Wednesday</th>
	<th width="14%" nowrap="nowrap">Thursday</th>
	<th width="14%" nowrap="nowrap">Friday</th>
	<th width="14%" nowrap="nowrap">Saturday</th>
	<th width="14%" nowrap="nowrap">Sunday</th>
</tr>
<tr>
	<td class="row3" colspan="4" width="14%">&nbsp;</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112338800&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="01 Apr 2005" class="genmed">01 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				<tr>
					<td class="row1" nowrap="nowrap"><span class="genmed"><img src="templates/subSilver/images/icon_tiny_topic.gif" border="0" align="middle" hspace="2" /><a href="././viewtopic.php?t=3623&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" onMouseOver="createTitle(this, '<table cellspacing=&quot;1&quot; cellpadding=&quot;2&quot; border=&quot;0&quot; width=&quot;100%&quot; class=&quot;forumline&quot;><tr>	<td class=&quot;row1&quot; nowrap=&quot;nowrap&quot;>		<span class=&quot;topictitle&quot;>&nbsp;Time:Botsquad:April 1,2,3 and....<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Calendar event:</b>&nbsp;From Thu Mar 31, 2005 11:00 pm to Sun Apr 03, 2005 10:59 pm (included)<br />			<b>Author:</b>&nbsp;lolanon<br />			<b>Date:</b>&nbsp;<br />			<b>Forum:</b>&nbsp;<a href=&quot;././viewforum.php?f=7&amp;sid=b93633524c5b589b9b97eaf6b3c2a767&quot; class=&quot;gensmall&quot;>Planes of Power</a>		</span>	</td></tr><tr>	<td class=&quot;row1&quot;>		<span class=&quot;genmed&quot;>We will also be doing some warm up runs through phase 1 and possibly more durring the week.<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Views:</b>125<br />			<b>Replies:</b>0		</span>	</td></tr></table>', event.pageX, event.pageY);" onMouseOut="destroyTitle();" class="genmed">Time:Botsquad:A...</a></span></td>
					<td></td>
				</tr>
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112425200&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="02 Apr 2005" class="genmed">02 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				<tr>
					<td class="row1" nowrap="nowrap"><span class="genmed"><img src="templates/subSilver/images/icon_tiny_topic.gif" border="0" align="middle" hspace="2" /><a href="././viewtopic.php?t=3623&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" onMouseOver="createTitle(this, '<table cellspacing=&quot;1&quot; cellpadding=&quot;2&quot; border=&quot;0&quot; width=&quot;100%&quot; class=&quot;forumline&quot;><tr>	<td class=&quot;row1&quot; nowrap=&quot;nowrap&quot;>		<span class=&quot;topictitle&quot;>&nbsp;Time:Botsquad:April 1,2,3 and....<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Calendar event:</b>&nbsp;From Thu Mar 31, 2005 11:00 pm to Sun Apr 03, 2005 10:59 pm (included)<br />			<b>Author:</b>&nbsp;lolanon<br />			<b>Date:</b>&nbsp;<br />			<b>Forum:</b>&nbsp;<a href=&quot;././viewforum.php?f=7&amp;sid=b93633524c5b589b9b97eaf6b3c2a767&quot; class=&quot;gensmall&quot;>Planes of Power</a>		</span>	</td></tr><tr>	<td class=&quot;row1&quot;>		<span class=&quot;genmed&quot;>We will also be doing some warm up runs through phase 1 and possibly more durring the week.<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Views:</b>125<br />			<b>Replies:</b>0		</span>	</td></tr></table>', event.pageX, event.pageY);" onMouseOut="destroyTitle();" class="genmed">Time:Botsquad:A...</a></span></td>
					<td></td>
				</tr>
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112511600&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="03 Apr 2005" class="genmed">03 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				<tr>
					<td class="row1" nowrap="nowrap"><span class="genmed"><img src="templates/subSilver/images/icon_tiny_topic.gif" border="0" align="middle" hspace="2" /><a href="././viewtopic.php?t=3623&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" onMouseOver="createTitle(this, '<table cellspacing=&quot;1&quot; cellpadding=&quot;2&quot; border=&quot;0&quot; width=&quot;100%&quot; class=&quot;forumline&quot;><tr>	<td class=&quot;row1&quot; nowrap=&quot;nowrap&quot;>		<span class=&quot;topictitle&quot;>&nbsp;Time:Botsquad:April 1,2,3 and....<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Calendar event:</b>&nbsp;From Thu Mar 31, 2005 11:00 pm to Sun Apr 03, 2005 10:59 pm (included)<br />			<b>Author:</b>&nbsp;lolanon<br />			<b>Date:</b>&nbsp;<br />			<b>Forum:</b>&nbsp;<a href=&quot;././viewforum.php?f=7&amp;sid=b93633524c5b589b9b97eaf6b3c2a767&quot; class=&quot;gensmall&quot;>Planes of Power</a>		</span>	</td></tr><tr>	<td class=&quot;row1&quot;>		<span class=&quot;genmed&quot;>We will also be doing some warm up runs through phase 1 and possibly more durring the week.<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Views:</b>125<br />			<b>Replies:</b>0		</span>	</td></tr></table>', event.pageX, event.pageY);" onMouseOut="destroyTitle();" class="genmed">Time:Botsquad:A...</a></span></td>
					<td></td>
				</tr>
				</table>
			</td>
		</tr>
		</table>
	</td>
</tr>
<tr>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112598000&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="04 Apr 2005" class="genmed">04 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112684400&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="<b>05 Apr 2005</b>" class="genmed"><b>05 Apr 2005</b></a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112770800&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="06 Apr 2005" class="genmed">06 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112857200&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="07 Apr 2005" class="genmed">07 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				<tr>
					<td class="row1" nowrap="nowrap"><span class="genmed"><img src="templates/subSilver/images/icon_tiny_topic.gif" border="0" align="middle" hspace="2" /><a href="././viewtopic.php?t=3633&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" onMouseOver="createTitle(this, '<table cellspacing=&quot;1&quot; cellpadding=&quot;2&quot; border=&quot;0&quot; width=&quot;100%&quot; class=&quot;forumline&quot;><tr>	<td class=&quot;row1&quot; nowrap=&quot;nowrap&quot;>		<span class=&quot;topictitle&quot;>&nbsp;Friday April 8 PoFear 8pm CST<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Calendar event:</b>&nbsp;Thu Apr 07, 2005 10:00 pm<br />			<b>Author:</b>&nbsp;Tadenea<br />			<b>Date:</b>&nbsp;<br />			<b>Forum:</b>&nbsp;<a href=&quot;././viewforum.php?f=22&amp;sid=b93633524c5b589b9b97eaf6b3c2a767&quot; class=&quot;gensmall&quot;>Old Worlds (Original, Velious, & Kunark)</a>		</span>	</td></tr><tr>	<td class=&quot;row1&quot;>		<span class=&quot;genmed&quot;>providing server stays up<hr /></span>		<span class=&quot;gensmall&quot;>			<b>Views:</b>68<br />			<b>Replies:</b>1		</span>	</td></tr></table>', event.pageX, event.pageY);" onMouseOut="destroyTitle();" class="genmed">Friday April 8 ...</a></span></td>
					<td></td>
				</tr>
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1112943600&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="08 Apr 2005" class="genmed">08 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113030000&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="09 Apr 2005" class="genmed">09 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113116400&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="10 Apr 2005" class="genmed">10 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
</tr>
<tr>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113202800&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="11 Apr 2005" class="genmed">11 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113289200&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="12 Apr 2005" class="genmed">12 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113375600&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="13 Apr 2005" class="genmed">13 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113462000&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="14 Apr 2005" class="genmed">14 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113548400&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="15 Apr 2005" class="genmed">15 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113634800&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="16 Apr 2005" class="genmed">16 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113721200&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="17 Apr 2005" class="genmed">17 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
</tr>
<tr>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113807600&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="18 Apr 2005" class="genmed">18 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113894000&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="19 Apr 2005" class="genmed">19 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1113980400&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="20 Apr 2005" class="genmed">20 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114066800&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="21 Apr 2005" class="genmed">21 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114153200&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="22 Apr 2005" class="genmed">22 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114239600&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="23 Apr 2005" class="genmed">23 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114326000&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="24 Apr 2005" class="genmed">24 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
</tr>
<tr>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114412400&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="25 Apr 2005" class="genmed">25 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114498800&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="26 Apr 2005" class="genmed">26 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114585200&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="27 Apr 2005" class="genmed">27 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114671600&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="28 Apr 2005" class="genmed">28 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114758000&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="29 Apr 2005" class="genmed">29 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row1" valign="top" colspan="1" width="14%">
		<table cellspacing="0" cellpadding="2" width="100%" height="94" valign="top">
		<tr>
			<td class="row2" align="center" height="4" nowrap="nowrap"><span class="genmed"><a href="././calendar_scheduler.php?d=1114844400&fid=&amp;sid=b93633524c5b589b9b97eaf6b3c2a767" alt="30 Apr 2005" class="genmed">30 Apr 2005</a></span></td>
		</tr>
		<tr valign="top">
			<td class="row1" nowrap="nowrap">
				<table cellspacing="0" cellpadding="0" width="100%" valign="top">
				</table>
			</td>
		</tr>
		</table>
	</td>
	<td class="row3" colspan="1" width="14%">&nbsp;</td>
</tr>
<tr>
	<td class="catbottom" align="center" colspan="7" width="100%">&nbsp;</td>
</tr>
</table>


</form>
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


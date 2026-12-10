<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN"
    "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Lavish Software</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="author" content="Lax">
<link rel="stylesheet" title="Lavish" href="http://www.lavishsoft.com/style.css" type="text/css">
<link rel="alternate" title="Lavish Software RSS Feed" type="application/rss+xml" href="forum/rss.php">
<link rel="alternate" title="Lavish Software News RSS Feed" type="application/rss+xml" href="forum/rss.php?f=1">
 </head>
 <body text="#000000" >
<span class="leftmenu">
<table class="leftmenu" border="0" cellspacing="0" cellpadding="0" width="130">
<tr>
<td height="85"></td>
</tr>
<tr>
<td valign="top" class="leftmenu" height="327">
<span style="font-size:16px;padding-left:8px;"><a class="topmenu" href="index.php">Inner Space</a></span><br />
&nbsp; <a class="leftmenu" href="index.php">Guided Tour</a><br />
&nbsp; <a class="leftmenu" href="quickref.php">Quick Ref</a><br />
&nbsp; <a class="leftmenu" href="http://www.lavishsoft.com/downloads.php?p=innerspace">Download</a><br />
&nbsp; <a class="leftmenu" href="extensions.php">Extensions</a><br />
<br />
&nbsp; <a class="leftmenu" href="http://www.lavishsoft.com/kb/?c=1">Knowledge<br />
&nbsp;&nbsp;&nbsp; Base</a><br />
<br />
&nbsp; <a class="leftmenu" href="developers.php">Developers</a><br />
</td>
</tr>
</table>
</span>
<table class="header" width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
<tr><td width="4" valign="top" class="header_left"></td>

<!-- Top -->
<td valign="top" height="78">

<table class="features_top" border="0" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td height="78" width="20" class="features_top_left"></td>
<td valign="top" width="600" class="features_top_middle"></td>
<td valign="bottom" class="features_top_right">
<table width="100%">
<tr><td align="right" valign="bottom" class="features_top_right" style="font-size: 9px;">
Not logged in.  <a class="topmenuaccount" href="http://www.lavishsoft.com/account/register.php">Register</a> an account or <a class="topmenuaccount" href="http://www.lavishsoft.com/forum/login.php?redirect=/innerspace/isxdk.php">log in</a></td>
</tr>
<tr><td align="right" valign="bottom" class="features_top_right">
<a class="topmenu" href="http://www.lavishsoft.com/">Home</a> | <a class="topmenu" href="http://www.lavishsoft.com/account">My Account</a> | <a class="topmenu" href="http://www.lavishsoft.com/support.php">Support</a></td></tr>
</table>

</td>
</tr>
</table>

</td>
</tr>
<!-- spacer -->
<tr>
<td colspan="2" class="header_spacer">

<table class="features_top_spacer" border="0" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="features_top_spacer" valign="top">
</td>
<td class="features_top_spacer_right">
</td>
</tr>
</table>

</td>
</tr>

</td>
</tr>
</table>

</td>
</tr>
</table>
<table style="padding-left:135px;" border="0" cellspacing="0" cellpadding="0" width="100%">
<tr>
<!-- Middle -->
<td valign="top">

<table class="maincontent_outer_table" cellspacing="0" cellpadding="0" width="100%">
<tr><td>

<table class="maincontent_header" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_header_left2" valign="top"></td>
<td class="maincontent_header" valign="center" >
<a name="A Guided Tour of Inner Space Extension Development Kit (ISXDK)" ></a>A Guided Tour of Inner Space Extension Development Kit (ISXDK)</td>
</tr>
</table>
</td></tr>
<tr><td>

<table class="maincontent_table" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_left" width="5"></td>
<td class="maincontent" valign="top" height="280">
   <TABLE width="100%" height="100%">
   <TR><TD valign="top" style="font-size:12px;">
    <TABLE width="100%">
    <TR><TD align="left" style="font-size:10px;"></TD><TD align="right" style="font-size:10px;"><a href="?page=2">Next Page</a><br /></TD></TR>
    </TABLE>
<span style="font-size:18px;font-weight: bold;">Introduction: What is ISXDK?</span><br /><br /><span class="newstext">
The Inner Space Extension Development Kit (ISXDK) is a C/C++ library for Visual Studio (.net 2002-2003, and 2005) and set of utilities that allow a developer to extend the functionality of Inner Space.  <br /><br />As with any other library, this does not exclude or change the functionality of the C or C++ language or standard APIs (libc, win32, etc).  I say this because it is common for non-developers to download ISXDK and try to develop an extension without first knowing the language they are using to develop, and they run into problems or think that the Win32 API is simply not available to them.<br /><br />ISXDK contains a utility called mkisx which creates an extension from a template.  This makes it easy to jump into extension development, and this is explained in greater detail later in the tour.<br />
</span>
   </TD><TR>
   <TR><TD valign="bottom">
    <TABLE width="100%">
    <TR><TD align="left" style="font-size:10px;"></TD><TD align="right" style="font-size:10px;"><a href="?page=2">Next Page</a><br /></TD></TR>
    </TABLE>
   </TD></TR>
   </TABLE>
</td></tr>
</table>
</td></tr>
<tr><td>

<table class="maincontent_footer" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_footer_left" valign="top" width="11"></td>
<td class="maincontent_footer_right" valign="top"><img src="http://www.lavishsoft.com/newsite/images/content-bottom.png" /></td>
</tr>
</table>

</td></tr>
</table>
<table class="maincontent_outer_table" cellspacing="0" cellpadding="0" width="100%">
<tr><td>

<table class="maincontent_header" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_header_left" valign="top"></td>
<td class="maincontent_header" valign="center" >
<a name="Table of Contents" ></a>Table of Contents</td>
</tr>
</table>
</td></tr>
<tr><td>

<table class="maincontent_table" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_left" width="5"></td>
<td class="maincontent" valign="top" height="30">
<ul><li><strong>Introduction</strong></li><ol><li><a href="?page=1">What is ISXDK?</a></li><li><a href="?page=2">Installing ISXDK</a></li><li><a href="?page=3">About this tour</a></li><li><a href="?page=4">Frequently Asked Questions</a></li></ol><li><strong>The extension template</strong></li><ol><li><a href="?page=5">Using mkisx.exe to create an extension</a></li><li><strong>The files</strong></li><ol><li><a href="?page=6">ISXMyExtension.cpp</a></li><li><a href="?page=7">ISXMyExtension.h</a></li><li><a href="?page=8">Commands.cpp</a></li><li><a href="?page=9">DataTypes.cpp</a></li><li><a href="?page=10">TopLevelObjects.cpp</a></li><li><a href="?page=11">Services.cpp</a></li><li><a href="?page=12">LGUIMyExtensionFrame.cpp</a></li><li><a href="?page=13">Commands.h</a></li><li><a href="?page=14">DataTypes.h</a></li><li><a href="?page=15">DataTypeList.h</a></li><li><a href="?page=16">TopLevelObjects.h</a></li><li><a href="?page=17">Services.h</a></li><li><a href="?page=18">ISXMyExtensionServices.h</a></li><li><a href="?page=19">LGUIMyExtensionFrame.h</a></li></ol></ol><li><strong>Available API sets</strong></li><ol><li><a href="?page=20">Overview</a></li><li><strong>Interfaces</strong></li><ol><li><a href="?page=21">Automation (LavishScript)</a></li><li><a href="?page=22">Display</a></li><li><a href="?page=23">Graphical User Interface (LavishGUI)</a></li><li><a href="?page=24">Input</a></li><li><a href="?page=25">Inter-Process Communications (Relay)</a></li><li><a href="?page=26">Miscellaneous</a></li><li><a href="?page=27">Navigation (LavishNav)</a></li><li><a href="?page=28">Services</a></li><li><a href="?page=29">Settings/Configuration (LavishSettings)</a></li></ol><li><strong>Services</strong></li><ol><li><a href="?page=30">Console</a></li><li><a href="?page=31">Extensions</a></li><li><a href="?page=32">Files</a></li><li><a href="?page=33">HTTP</a></li><li><a href="?page=34">Memory</a></li><li><a href="?page=35">Modules</a></li><li><a href="?page=36">Pulse</a></li><li><a href="?page=37">Script Engines</a></li><li><a href="?page=38">Scripts</a></li><li><a href="?page=39">Services</a></li><li><a href="?page=40">Software Cursor</a></li><li><a href="?page=41">Triggers</a></li></ol></ol></ul></td></tr>
</table>
</td></tr>
<tr><td>

<table class="maincontent_footer" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_footer_left" valign="top" width="11"></td>
<td class="maincontent_footer_right" valign="top"><img src="http://www.lavishsoft.com/newsite/images/content-bottom.png" /></td>
</tr>
</table>

</td></tr>
</table>
<table class="maincontent_outer_table" cellspacing="0" cellpadding="0" width="100%">
<tr><td>

<table class="maincontent_header" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_header_left" valign="top"></td>
<td class="maincontent_header" valign="center" >
<a name="Other Guided Tours" ></a>Other Guided Tours</td>
</tr>
</table>
</td></tr>
<tr><td>

<table class="maincontent_table" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_left" width="5"></td>
<td class="maincontent" valign="top" height="30">
<strong>Available Now</strong>
<UL>
<li><a href="http://www.lavishsoft.com/innerspace">Inner Space</a></li>
</UL>

<strong>Coming Soon</strong>
<UL>
<li><a href="http://www.lavishsoft.com/innerspace/isxdk.php">Inner Space Extension Development Kit (ISXDK)</a></li>
<li>LavishGUI</li>
<li>LavishScript</li>
<li>LavishScript Module Development Kit (LSModule SDK)</li>
<li>WinEQ 2</li>
</UL>
</td></tr>
</table>
</td></tr>
<tr><td>

<table class="maincontent_footer" cellspacing="0" cellpadding="0" width="100%">
<tr>
<td class="maincontent_footer_left" valign="top" width="11"></td>
<td class="maincontent_footer_right" valign="top"><img src="http://www.lavishsoft.com/newsite/images/content-bottom.png" /></td>
</tr>
</table>

</td></tr>
</table>

</td>
</tr>
</table>
<div align="center">
  <div><font size="-2" color="black">
	<a class="Underlined" href="http://www.lavishsoft.com/about.php">About Lavish Software, LLC</a> | <a class="Underlined" href="http://www.lavishsoft.com/business">Business Opportunities</a> | <a class="Underlined" href="http://www.lavishsoft.com/contact.php">Contact Us</a>
</font></div>
<div align="center">
  <div><font size="-2" color="black">
        Registered Names and Trademarks are the copyright and property of their respective owners.
</font></div>

  <div><font size="-2" color="black">Copyright &copy; 2004-2006 <a class="Underlined" href="http://www.lavishsoft.com">Lavish Software, LLC</a>.  All Rights Reserved. <a class="Underlined" href="http://www.lavishsoft.com/privacy.php">Privacy Policy</a> | <a class="Underlined" href="http://www.lavishsoft.com/termsofuse.php">Terms of Use</a></font></div>
</div>
<br />
</body>
</html>

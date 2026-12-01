<HTML>
<HEAD>
<TITLE>CGIAltajeux Error: Script Execution Failed</TITLE>
<CENTER><H2>CGIAltajeux Error: Script Execution Failed</H2></CENTER>
<HR><p></HEAD><BODY>
CGIAltajeux encountered an error while attempting to execute
this script:

<DL>
<DT>Error Message: Permission denied
<DT>Error Number: 13
</DL>
This message usually indicates there is a problem with the script
itself. Often this indicates either that the #! line of the script
is incorrect, or the script was uploaded in binary mode instead of
ascii mode. Check to make sure that the script does not have
control-M's at the end of every line. That will prevent it from
executing. An easy fix that takes care of this most of the time
is to put '#!/.../perl --' instead of '#!/.../perl' on the first
line of the script.
<P>
If you are not the owner of this script, please forward this error
and the URL that caused it to the script owner. That is often the
component in the URL right after /cgiwrap/.
<P>
<DL>
<DT><B>Server Data:</B>
<P>
<DD><B>Server Administrator/Contact</B>: admin@altajeux.com
<DD><B>Server Name</B>: www.altajeux.com
<DD><B>Server Port</B>: 80
<DD><B>Server Protocol</B>: HTTP/1.0
</DL>
<P>
<DL>
<DT><B>Request Data:</B>
<P>
<DD><B>User Agent/Browser</B>: ia_archiver
<DD><B>Request Method</B>: GET
<DD><B>Remote Address</B>: 209.237.238.163
<DD><B>Remote Port</B>: 54163
<DD><B>Extra Path Info</B>: /index.php
</DL>

</BODY></HTML>

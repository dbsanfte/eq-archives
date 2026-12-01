function _estat(_s, _p, _c){var _S="http://perso.estat.com/m/00/";
var _M=_s+"?";_M+="n="+Math.round(Math.random()*1000000000);_M+=
"&c="+escape(_c);_M+="&p="+escape(_p);var _D=new Date();_M+="&d="
+_D.getTime()+":"+_D.getTimezoneOffset()/60;var _R;(typeof(
top.location.href)=="string")?_R=escape(top.document.referrer):
_R=escape(document.referrer);if (_R=="undefined"||_R=="")_R=
"_bm_";_M+="&r="+_R;if(typeof(screen)=="object"){_M+="&scw="+
screen.width; _M+="&sch="+screen.height;_M+="&scp="+
screen.colorDepth};var _K=(navigator.cookieEnabled?1:0);
_M+="&k="+_K;var _KD=0;_D.setFullYear(_D.getFullYear()+1);
document.cookie="ckd=yes; expires="+_D.toGMTString();_KD=(
document.cookie.indexOf("ckd=yes")!=-1?1:0);if(_KD)document.cookie=
"ckd=; expires=Fri, 02 Jan 1970 00:00:00 GMT";_M+="&kd="+_KD;_M
+="&st=1";_M+="&sjs=1";
document.write('<A HREF="http://www.estat.com/getstats.php?v=3&serial='+_s+
'" TARGET="_blank"><IMG'+' BORDER="0" SRC="'+_S+_M+'"></A>')}
_UJS=1;

function _estat(_s, _p, _c)
{
var _S="http://perso.estat.com/m/00/";var _M=_s+"?";_M+="n="+Math.round(
Math.random()*1000000000);_M+="&c="+escape(_c);_M+="&p="+escape(_p.length?
_p:document.title);var _D=new Date();_M+="&d="+_D.getTime()+":"+
_D.getTimezoneOffset()/60;_M+="&t="+escape(document.title);var _R=escape(
window.document.referrer);if (_R=="undefined"||_R==""){_R="_bm_"};_M+="&r="
+_R;var _BN=escape(navigator.appName);if(_BN.substring(0,9)=="Microsoft")
{_BN="MSIE"}else if(_BN.substring(0,8)=="Netscape"){_BN="NS"};_M+="&bn="+
_BN;var _BV=Math.round(parseFloat(navigator.appVersion)*100);_M+="&bv="+
_BV;var _L=(navigator.appName=="Netscape"?navigator.language:
navigator.userLanguage);if(!_L){_L="_na_"};_M+="&l="+_L;_M+="&o="+escape(
navigator.platform);_M+="&j="+(navigator.javaEnabled()?1:0);if(typeof(
screen)=="object"){_M+="&scw="+screen.width;_M+="&sch="+screen.height;
_M+="&scp="+screen.colorDepth};if(_BN=="NS"){_M+="&pl=";for(var i=0;i<
navigator.plugins.length;i++)_M+=escape(navigator.plugins[i].name)+":"};var
_K=(navigator.cookieEnabled?1:0);_M+="&k="+_K;var _KS=0;document.cookie=
"cks=yes";_KS=(document.cookie.indexOf("cks=yes")!=-1?1:0);if(_KS)
document.cookie="cks=; expires=Fri, 02 Jan 1970 00:00:00 GMT";var _KD=0;
_D.setFullYear(_D.getFullYear()+1);document.cookie="ckd=yes; expires="+
_D.toGMTString();_KD=(document.cookie.indexOf("ckd=yes")!=-1?1:0);if(_KD)
document.cookie="ckd=; expires=Fri, 02 Jan 1970 00:00:00 GMT";_M+="&ks="
+_KS;_M+="&kd="+_KD;_M+="&st=1";_M+="&sjs=1";
document.write('<A HREF="http://www.estat.com/getstats?serial='+_s+
'" TARGET="_blank"><IMG'+' BORDER="0" SRC="'+_S+_M+'"></A>');
}
_UJS=1;

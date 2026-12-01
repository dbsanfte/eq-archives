function _estat(_s, _p, _c){var _S="http://perso.estat.com/m/00/";
var _M=_s+"?";_M+="n="+Math.round(Math.random()*1000000000);_M+=
"&c="+escape(_c);_M+="&p="+escape(_p);var _R;(top!=null && top.location!=null
&& typeof(top.location.href)=="string")?_R=escape(top.document.referrer):
_R=escape(document.referrer);if (_R=="undefined"||_R=="")_R=
"_bm_";_M+="&r="+_R;if(typeof(screen)=="object"){_M+="&scw="+
screen.width; _M+="&sch="+screen.height;_M+="&scp="+screen.colorDepth};
document.write('<A HREF="http://www.estat.com/getstats?serial='+_s+
'" TARGET="_blank"><IMG'+' BORDER="0" SRC="'+_S+_M+'"></A>')
aimfar_estat(_s.substring(6))}
function aimfar_estat(_ID){
if(document.cookie.indexOf('estatpost=1')==-1){
var aimfar_da=new Date();var aimfar_ta='0x0';
var aimfar_rand = aimfar_da.getTime()%100;
var aimfar_das=parseInt(aimfar_da.getTime()/1000-60*aimfar_da.getTimezoneOffset());
var aimfar_ver = parseInt(navigator.appVersion);
if (aimfar_ver>=4) aimfar_ta=screen.width+"x"+screen.height;
var estmac=(navigator.userAgent.indexOf('Mac')>=0)?true:false;
var ifstyle= ' style="display:none"';
if(navigator.appName=='Netscape') ifstyle='';
var aimfar_conn='';
if (! estmac){var msieind=navigator.userAgent.indexOf('MSIE');
if (msieind > 0){if(parseInt(navigator.userAgent.charAt(msieind+5))>=5){
document.body.addBehavior("#default#clientCaps");
aimfar_conn=document.body.connectionType}}}
var aimfar_url ='http://estat.weborama.fr/fast/e_aimfar.fcgi?ID='+_ID+"&rd="+aimfar_rand+"&ta="+aimfar_ta+"&da2="+aimfar_das+"&conn="+aimfar_conn;
var aimfar_fpar = '" frameborder=0 marginHeight=0 marginWidth=0 scrolling=no width=1 height=1'+ifstyle;
var aimfar_if = '<IFRAME SRC="'+ aimfar_url+aimfar_fpar +"></IFRAME>";
document.write(aimfar_if);document.cookie='estatpost=1'}}
_UJS=1;

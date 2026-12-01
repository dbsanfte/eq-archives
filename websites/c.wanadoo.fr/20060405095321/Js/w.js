if (top.frames.length == 0 && (window.name != 'w_contenu' || window.name != 'w_service')){ top.location.href = 'http://www.wanadoo.fr/bin/frame2.cgi?u='+ escape(document.location.href);}

function popcopy()
{
	window.open("http://r.wanadoo.fr/r/Wcopy","","toolbar=0,location=0,directories=0,statfr=no,menubar=0,scrollbars=yes,resizable=yes,width=500,height=400");
	return false;
}

function popcontact()
{
	n_url="http://r.wanadoo.fr/r?url=http://assistance.wanadoo.fr/?ref_url="+escape(window.location.href);
	//n_url="http://w3.r.fr.voila.com/r?url=http://ecriveznous.dev.wanadoo.fr/?ref_url="+escape(window.location.href);
	window.open(n_url,"","toolbar=0,location=0,directories=0,statfr=no,menubar=0,scrollbars=yes,resizable=yes,width=384,height=474");
 	return false;
}

function o_w(F,T,L,D,M,S,R,W,H)
{
	window.open(F,'_blank','toolbar='+T+',location='+L+',directories='+D+',menuBar='+M+',scrollbars='+S+',resizable='+R+',width='+W+',height='+H);
}

/*open window - utilisé par Voila, mais on en a besoin ici aussi*/
function ow(f,w,h)
{
	window.open(f,'_blank','toolbar=0,location=0,directories=0,menuBar=0,scrollbars=0,resizable=0,width='+w+',height='+h);
}


	function get_form(id){
		
		var form=document.createElement("form");
			form.setAttribute("method", "get");

			
		var news=document.createElement("input");
			news.setAttribute("name", "id_news");
			news.setAttribute("type", "text");
			news.setAttribute("value", id);
			

		document.getElementsByTagName("body")[0].appendChild(form);
			form.appendChild(news);
				form.submit();
	}
	
		function get_form2(){
		
		var news=document.getElementsByTagName("input")[0];
		
		if(news.value.length){
		
		var form=document.createElement("form");
			form.setAttribute("method", "get");
			form.setAttribute("action", "index.php");


			
		document.getElementsByTagName("body")[0].appendChild(form);
			form.appendChild(news);
				form.submit();
		}
	}
	
	
	
	
	
	function visibilite(thingId){
		
		var targetElement;
		targetElement = document.getElementById(thingId) ;
		if (targetElement.style.display == "none")
		{
		targetElement.style.display = "" ;
		} else {
		targetElement.style.display = "none" ;
		}
	}
	
	
	
	function before_connx(){
		
		//visibilite('Haut');
		document.querySelector("body").style.overflow="hidden";
		visibilite('shadw');
		
	}
	
	function afetr_connx(){
		
		//visibilite('Haut');
		document.querySelector("body").style.overflow="";
		visibilite('shadw');
		
		
	}
	
	function logout(){
		
		var logt=document.createElement('form');
		logt.setAttribute('method','GET');
		
		var inpt=document.createElement('input');
		inpt.setAttribute('name','logoutbt');
		inpt.setAttribute('type','text');
		inpt.setAttribute('value','1');
		
		
		document.getElementsByTagName('body')[0].appendChild(logt);
			logt.appendChild(inpt);
				logt.submit();
		
		
	}
	
	function articl_upd(id_art){
		
		
		visibilite('anti_add'); visibilite('update_fields');

		document.querySelector("input[id='artcle_title_upd']").value=document.getElementById(id_art).getElementsByTagName('h1')[0].innerHTML;
		document.querySelector('#artcle_resum_upd').innerHTML=document.getElementById(id_art).getElementsByTagName('p')[0].innerHTML;
		document.querySelector('#artcle_cont_upd').innerHTML=document.getElementById(id_art).getElementsByTagName('p')[1].innerHTML;
		document.querySelector("#artcle_id_upd").value=id_art;
		
		
		
	}
	
	function delet_art(id_art){
		
		var del=document.createElement('form');
		del.setAttribute('method','get');
		var del_inp=document.createElement('input');
		del_inp.setAttribute('value',id_art);
		del_inp.setAttribute('name','delete_artcl');
		
		document.getElementsByTagName('body')[0].appendChild(del);
			del.appendChild(del_inp);
			del.submit();
		
	}
	
	function del_msg(subj,mail){
		
		var form=document.createElement('form');
		form.setAttribute('method','get');
		
		var in1=document.createElement('input');
		in1.setAttribute('name','subjt_del');
		in1.setAttribute('value',subj);
		
		var in2=document.createElement('input');
		in2.setAttribute('name','mail_del');
		in2.setAttribute('value',mail);
		
	document.getElementsByTagName('body')[0].appendChild(form);
		form.appendChild(in1);
		form.appendChild(in2);
		
		form.submit();
		
		
		
		
	}
	
	
	function delete_internaute(nom){
		
		var form=document.createElement('form');
		form.setAttribute("method","post");
		form.setAttribute("name","delete_internaute");
		
		var fname=document.createElement('input');
		fname.setAttribute('name','fname');
		fname.setAttribute('value',nom);

		
		document.getElementsByTagName('Body')[0].appendChild(form);

		form.appendChild(fname);
		form.submit();
	
		
	}
	
	function loginl(){
	
	document.getElementsByName('admin_p')[0].login.value=btoa(btoa(btoa(document.getElementsByName('admin_p')[0].login.value)));
	document.getElementsByName('admin_p')[0].passwd.value=btoa(btoa(btoa(document.getElementsByName('admin_p')[0].passwd.value)));
	
	document.getElementsByName('admin_p')[0].submit();
	}
	
	
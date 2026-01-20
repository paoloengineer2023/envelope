<?php
/************************************************
Valider les informations saisies par l'utilisateur						     *
*************************************************/
 function Validate ( $Input )
 {
		   /*switch ($Type)
		   {
				default      : { $SecureValue = $Input;break; }
				case "int"   : { $SecureValue = ($Input!="") ? intval($Input):"";break; }
				case "float" : { $SecureValue = ($Input!="") ? floatval($Input):"";break; }
				case "double": { $SecureValue = ($Input!="") ? "'".doubleval($Input)."'":"";break; }
				case "email" : { if(!eregi("^[a-zA-Z0-9_]+@[a-zA-Z0-9\-]+\.[a-zA-Z0-9\-\.]+$",$Input)) { echo "Please enter a valid email address!!"; };break; }
		   }
		   $SecureInput  = get_magic_quotes_gpc() ? stripslashes($SecureValue ) : $SecureValue;
		   $SecureInput  = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($SecureInput ) : addslashes($SecureInput);*/
		   $SecureInput  = htmlspecialchars(trim($Input));
		   $SecureInput  = strip_tags($SecureInput);
		   //$SecureInput  = escapeshellarg($SecureInput);
		   //$SecureInput  = escapeshellcmd($SecureInput);
		   //$SecureInput  = str_replace("#","",$SecureInput);
		   //$SecureInput  = str_replace(";","",$SecureInput);
		   //$SecureInput  = str_replace("=","",$SecureInput);
		   //$SecureInput  = str_replace("&","",$SecureInput);
		   //$SecureInput  = addcslashes($SecureInput, "# % ' ; _ = &");
		   return $SecureInput;
 }
/*************************************************************************************
* cette fonction fait des tests javascript pour valider les informations saisies    *
/************************************************************************************/
	function GetJsResult($Choix,$FormName=null)
	{
				switch($Choix)
				{
						 // pour entrer seulement des nombres
						 case "1":
						 {          
									return '<script>
											function NumberOnly(Form_InputName)
											 {
											  if(!Form_InputName) Form_InputName='.$FormName.';
											  carac="<>?,./;\'*:/[]{}=+-)(abcdfghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
											  a=carac.length;    b=new Array(a);
											  for(i=0;i<a;i++)   b[i]=carac.charAt(i);
											  Num=eval("document."+Form_InputName+".value;");
											  a1=Num.length;     b1=new Array(a1); t=0;
											  for(i=0;i<a1;i++)  b1[i]=Num.charAt(i);
											  for(i=0;i<a;i++)   for(j=0;j<a1;j++) if(b[i]==b1[j]) { t=1; break; }
											  if(t==1)           {alert("'.N_IL_FAUT_ENTRER_DES_NOMBRES.'");  eval("document."+Form_InputName+".value=\'\';"); }
											 }
											</script>';
									break;
						 }
						 // pour entrer seulement des chiffres
						 case "2":
						 {           
									return '<script>
											function LettersOnly(Form_InputName)
											 {
											  if(!Form_InputName) Form_InputName='.$FormName.';
											  ch=";.,\'{}[]*()+<>@";
											  k=ch.length;      d=new Array(k);
											  for(i=0;i<k;i++)  d[i]=ch.charAt(i);
											  ch2=eval("document."+Form_InputName+".value;");
											  h=ch2.length;     m=new Array(h);    t=0;
											  for(q=0;q<h;q++)  m[q]=ch2.charAt(q);
											  for(w=0;w<k;w++)  for(e=0;e<h;e++)  if(d[w]==m[e]) {t=1;     break;   }
											  if(t==1)          {alert("'.N_IL_FAUT_ENTRER_DES_LETTRES.'");  eval("document."+Form_InputName+".value=\'\';"); }
											 }
											</script>';
									break;
						 }
						 //pour entrer une adresse e_mail valide
						 case "3":
						 {            
									return '<script>
											function CheckEmail()
											 {
												var goodEmail = '.$FormName.'.match(/\b(^(\S+@).+((\.com)|(\.net)|(\.edu)|(\.mil)|(\.gov)|(\.org)|(\..{3,3}))$)\b/gi);
												if (!goodEmail)
												{
												   alert("'.N_CETTE_EMAIL_EST_INVALIDE.'");
												   '.$FormName.'.focus();
												   '.$FormName.'.select();
												}
											 }
											</script>';
									break;
						 }
						 // pour entrer un numéro de téléphone valide
						 case "4":
						 {            
									return '<script>
											function Phone(Form_InputName)
											 {   if(!Form_InputName) Form_InputName='.$FormName.';
												 carac="<>?,.;\'*:[]\{}=)(abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
												 a=carac.length;    b=new Array(a);
												 for(i=0;i<a;i++)   b[i]=carac.charAt(i);
												 Num=eval("document."+Form_InputName+".value;");
												 a1=Num.length;     b1=new Array(a1); t=0;
												 for(i=0;i<a1;i++)  b1[i]=Num.charAt(i);
												 for(i=0;i<a;i++)   for(j=0;j<a1;j++) if(b[i]==b1[j]) { t=1; break; }
												 if(t==1)           {alert("'.N_IL_FAUT_ENTRER_DES_NOMBRES.'");  eval("document."+Form_InputName+".value=\'\';"); }
											 }
											</script>';
									break;
						 }
						 // cette fonction ne permet pas d'ajouter ou de modifier un livre si l'une des infos ci-dessous est vide => elle donne un message d'alerte à chaque passage d'un champ à un autre
						 case "5":
						 {
									return '<script>
											function VideLivre()
											 {
											  if(document.Livre.NumeroEntree.value=="")     {alert("'.N_IL_FAUT_ENTRER.' '.N_NUMERO_ENTREE.'.");document.Livre.NumeroEntree.focus();return;}
											  if(document.Livre.Cote.value=="")             {alert("'.N_IL_FAUT_ENTRER.' '.N_COTE.'.");document.Livre.Cote.focus();return;}
											  if(document.Livre.Titre.value=="")            {alert("'.N_IL_FAUT_ENTRER.' '.N_TITRE.'.");document.Livre.Titre.focus();return;}
											  if(document.Livre.Auteur1.value=="")          {alert("'.N_IL_FAUT_ENTRER.' '.N_AUTEUR.' '.N_1.'.");document.Livre.Auteur1.focus();return;}
											  if(document.Livre.MentionEdition.value=="")   {alert("'.N_IL_FAUT_ENTRER.' '.N_MENTION_EDITION.'.");document.Livre.MentionEdition.focus();return;}
											  if(document.Livre.AnneeEdition.value=="")     {alert("'.N_IL_FAUT_ENTRER.' '.N_ANNEE_EDITION.'.");document.Livre.AnneeEdition.focus();return;}
											  if(document.Livre.NombrePage.value=="")       {alert("'.N_IL_FAUT_ENTRER.' '.N_NOMBRE_PAGES.'.");document.Livre.NombrePage.focus();return;}
											  if(document.Livre.Y.value=="")                {alert("'.N_IL_FAUT_ENTRER.' '.N_Y_CM.'.");document.Livre.Y.focus();return;}
											  if(document.Livre.Langue.value=="")           {alert("'.N_IL_FAUT_ENTRER.' '.N_LANGUE.'.");document.Livre.Langue.focus();return;}
											  document.Livre.submit();
											 }
											</script>';
									break;
						 }
						//pour ouvrir une nouvelle fenêtre HTML
						case "6":
						{
									return '<script>
											function winOpen(FileName)
											 {											  												 						msg=window.open(FileName,"msg","toolbar=no,width=500,height=400,directories=no,status=no,scrollbars=yes,menubar=no,location=no,NORESIZE");
											 }
											</script>';
									break;
						}
						//pour altérer les messages au tête de la page index
						case "7":
						{
									return '<script>
													var message = new Array();
													message[0]  = "";
													message[1]  = "";
													message[2]  = "";
													var reps  = 2;
													var speed = 200;
													//--------------------------------------------------------------
													var p  = message.length;
													var T  = "";
													var C  = 0;
													var mC = 0;
													var s  = 0;
													var sT = null;
													if(reps<1) reps=1;
													//-------------------------------------------------------------
													function doTheThing()
													{
													  T=message[mC];
													  A();
													}
													//-------------------------------------------------------------
													function A()
													{
													 s++;
													 if(s>8) s=1;
													 // you can fiddle with the patterns here...
													 if(s==1) document.title=T;
													 if(s==2) document.title=T;
													 if(C<(8*reps))
													 {
													  sT=setTimeout("A()",speed);
													  C++;
													 }
													 else
													 {
													  C=0;
													  s=0;
													  mC++;
													  if(mC>p-1)mC=0;
													  sT=null;
													  doTheThing();
													 }
													}
												 //---------------------------------------------------------------------
												 doTheThing();
											</script>';
											break;
								  }
				}
	}
?>
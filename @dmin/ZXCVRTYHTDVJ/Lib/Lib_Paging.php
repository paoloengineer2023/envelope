<?php
class BuildPagingBar extends SQLClass
{
		var $limit;
		var $pg=1;
		var $sql_result ="";
		var $total_result="";
		var $num_pages=0;
	  	/*************************************************
		Cette fonction execute la requete SQL										   
		*************************************************/
		function execute( $query, $IsDebug=0, $pg, $sql_params )
        {
					$this->pg = (isset($pg))?$pg:1;
					$this->sql_result   = $this->ExecuteStatment($query, $IsDebug=0, $sql_params);
					$this->total_result = $this->sql_result->rowCount();
					if( isset($this->limit) )
					{
								$query.= " LIMIT ".( ($this->pg-1)*($this->limit) ).",".($this->limit);
								$this->sql_result   = $this->ExecuteStatment($query, $IsDebug=0, $sql_params);
								if ( $IsDebug==1 ) $this->Debuging($query);
								$this->num_pages = ceil($this->total_result/$this->limit);
					}
        }//la fin de la fonction execute
		/************************************************
		Cette fonction genere les liens Prev et Next							        
		***********************************************/
        function show_num_pages( $frew='', $rew='', $ffwd='', $fwd='', $separator='|', $objClass='', $Add_Param=null )
        {
					$AdditionalParameters = "";
					if( is_array($Add_Param) )
					{
							foreach( $Add_Param as $Ind => $Val)
							{
								$AdditionalParameters.= $Val."&";
							}
					}
					if ($this->pg > 5)
					{
								$fgp	= ($this->pg - 5 > 0) ? ($this->pg - 5) : 1;
								$egp= $this->pg + 4;
								if ($egp > $this->num_pages)
								{
									$egp = $this->num_pages;
									$fgp  = ($this->num_pages - 9 > 0) ? ($this->num_pages  - 9)  : 1;
								}
					}
					else 
					{
								$fgp 	= 1;
								$egp 	= ($this->num_pages >= 15) ? 15 : ($this->num_pages);
					}
					
					if($this->num_pages > 1) 
					{
							$this->successivo = $this->pg+1;
							$this->precedente = $this->pg-1;
							if ( !empty($rew) ) 
							{
									$return.= ( $this->pg > 1 ) ? "<a onclick='paging_clicked(\"".$AdditionalParameters."1"."\"); return false;'><img src='".TEMPLATE_PATH."/images/fast_backward.png' height='30px'></a> <a onclick='paging_clicked(\"".$AdditionalParameters.$this->precedente."\"); return false;'><img src='".TEMPLATE_PATH."/images/previous.png' height='30px'></a>" : "<img src='".TEMPLATE_PATH."/images/fast_backward.png' height='30px'> <img src='".TEMPLATE_PATH."/images/previous.png' height='30px'> ";
							}
						/***Afficher les pages******/
						if ($this->show_pages_number || !isset($this->show_pages_number))
						{
									for( $this->a = $fgp; $this->a <= $egp; $this->a++ )
									{
												$this->thefast_forward = $this->a;
												if ($this->thefast_forward != $this->pg)
												{
															$return .= ' <a onclick="paging_clicked(\''.$AdditionalParameters.($this->a).'\'); return false;">'.$this->a.'</a>';
												}
												else 
												{
														$return .= '&nbsp;'.$separator.'&nbsp;<font color="red">'.$this->a."</font>";
														$return .= ($this->a < $this->num_pages) ? " $separator " : " ";
												}
									}//for
									$this->thefast_forward = $this->num_pages;
									if (!empty($fwd)) 
									{
											$return.= ($this->pg < $this->num_pages) ? "<a onclick='paging_clicked(\"".$AdditionalParameters.$this->successivo."\"); return false;'><img src='".TEMPLATE_PATH."/images/next.png' height='30px'></a> <a onclick='paging_clicked(\"".$AdditionalParameters.$this->num_pages."\"); return false;'><img src='".TEMPLATE_PATH."/images/fast_forward.png' height='30px'></a>": "<img src='".TEMPLATE_PATH."/images/next.png' height='30px'> <img src='".TEMPLATE_PATH."/images/fast_forward.png' height='30px'> ";
									}//end if (!empty($fwd)) 
						}
				}//end if($this->num_pages > 1) 
				return $return;
        }//la fin de la fonction show_num_pages
		
		/************************************************
		Cette fonction affiche les informations de l'Offset						   	
		*************************************************/
        function show_info( $_Result="Result" )
        {
				   if($this->pg > $this->num_pages || $this->pg < 0) return false;
					$return.= '['.$this->total_result .']';
					return $return;
        }//la fin de la fonction show_info		   	
		/************************************************/
}//la fin de la classe BuildPagingBar
?>
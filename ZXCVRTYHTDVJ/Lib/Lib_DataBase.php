<?php
class SQLClass
{
	var $db;
	/*************************************************
	Le constructeur de la classe
	*************************************************/
	function __construct() 
	{ 
			$this->db = $this->MakeConnection();
	}
	 /*************************************************
     Le destructeur de la classe
     *************************************************/
    public function __destruct() 
	{
        	$this->db = null;
    }
	/*************************************************
	Cette fonction permet d'ouvrir une connexion a la base de données  			
	*************************************************/
	private function MakeConnection()
    {				
				try 
				{
					$db=new PDO("mysql:host=localhost;dbname=satellite;charset=utf8","root","", array(PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
				}
				catch(PDOException $ex)
				{
					GTL("index.php");
				}
				return $db;

    }
	/************************************************
     Cette fonction permet d'éxécuter une requête sql
    *************************************************/
    function ExecuteStatment( $Statment, $IsDebug=0, $sql_params )
    {
				try 
				{ 
						$Result = $this->db->prepare($Statment);
						$Result->execute($sql_params);
				}
				catch(PDOException $ex)
				{ 
						//echo $Statment."--".$ex.'<br><br>';
				}
				return $Result;
    }
	/*************************************************
	Cette fonction permet de mettre le résultat d'une requête SQL dans un array
    *************************************************/
    function GetResult( $Statment, $IsDebug=0, $OpType = null, $sql_params )
    {
				$Records   = $this->ExecuteStatment( $Statment, $IsDebug, $sql_params );
				$ResultNumber = $Records->rowCount();
				switch( $OpType )
				{
							default: 
							{ 
										/*Retourne les resultats et leur nb*/
										return array( "Records" => $Records, "ResultNumber" => $ResultNumber );
										break;
							}
							case "GetAll": 
							{ 
										/**Retourne les noms des champs, les resultats et leur nb**/
										for ( $i = 0; $i < $Records->columnCount(); $i++ )
										{
												$FieldsReturned[] = @mysql_field_name( $Records, $i );
										}
										return array( "Records" => $Records, "ResultNumber" => $ResultNumber, "FieldsReturned" => $FieldsReturned );
										break;
							}
				}
    }
	/************************************************
	Cette fonction permet d'obtenir un enregistrement à chaque fois	   
	*************************************************/
    function MoveStep( $Result )
    {
				try 
				{
							$Records = $Result->fetch(PDO::FETCH_ASSOC);
				}
				catch(PDOException $ex)
				{
							GTL("index.php");
				}
				return $Records;
    }
	/************************************************
								BuildSet                          							
	*************************************************/
    function BuildSet( $Operation, $FieldsNames, $FieldsValues )
    {
				$NumFields  = count( $FieldsNames );
             	$NumValues = count( $FieldsValues );
				switch( $Operation )
				{
								case "Insert":
								{
											 $X=$Y="";
											 if( $NumFields == $NumValues )
											 {
												 		 for( $i = 0; $i < $NumFields; $i++ )
														 {
																	if( ( $NumFields == 1 ) || ( $i == $NumFields-1 ) ) 
																	{
																			$X.= $FieldsNames[$i];
																			$Y.= "?";
																	}
																	else 
																	{
																			$X.= $FieldsNames[$i].",";
																			$Y.= "?,";
																	}
														 }//for
														 return "(".$X.") VALUES(".$Y.")";
											 }//si le nb des champs est equivalent a celui des valeurs
											 else return 0; //retourne une erreur
											 break;
								}
								case "Update":
								{
											 $X="";
											 if( $NumFields == $NumValues )
											 {
												 		 for( $i = 0; $i < $NumFields; $i++ )
														 {
																	if( ( $NumFields == 1 ) || ( $i == $NumFields-1 ) ) 
																	{
																			$X.= $FieldsNames[$i]."=?";
																	}
																	else 
																	{
																			$X.= $FieldsNames[$i]."=?,";
																	}
														 }//for
														 return " SET ".$X;
											 }//si le nb des champs est equivalent a celui des valeurs
											 else return 0; //retourne une erreur
											 break;
								}
				}
				
    }
    /************************************************
                                SELECT						
	*************************************************/
    function Select( $OpType=null, $SelectedFields, $Tables, $IsWhere=null, $Fields=null, $Operation=null, $Var=null, $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=null, $IsDebug=0, $Limit=null )
	{
			 $Where = ( $IsWhere == 'Y' ) ? " WHERE 1":"";
             if ( $OrderBy ) $ORDER = " ORDER BY $OrderBy";
			 if ( $Limit ) $LIM = " LIMIT $Limit";
			 
			 $sql_params		= array();
             $NumSelFields  = (is_array($SelectedFields))?count($SelectedFields):0;
             $NumTables      = (is_array($Tables))?count($Tables):0;
             $NumFields      	= (is_array($Fields))?count($Fields):0;
             $NumJoinFields= (is_array($JoinLeftCond))?count($JoinLeftCond):0;
             $Statment     		= "SELECT ";

             for( $i=0; $i < $NumSelFields; $i++ )
             {
						if( ( $NumSelFields == 1 ) || ( $i == $NumSelFields-1 ) ) $Statment.= $SelectedFields[$i]." FROM ";
						else $Statment.= $SelectedFields[$i].",";
             }

             for( $j=0; $j < $NumTables; $j++ )
             {
						if( ( $NumTables == 1 ) || ( $j == $NumTables-1 ) ) $Statment.= $Tables[$j].$Where;
						else $Statment.= $Tables[$j].",";
             }

             if( $IsWhere == 'Y' )
             {
							if( $IsJoin == 'Y' && $IsLike <> 'Y' )
							{
										   for( $l=0; $l < $NumJoinFields; $l++)
										   {
													 $Statment.= " AND ".$JoinLeftCond[$l]."=".$JoinRightCond[$l];
										   }
							}

							if( $IsJoin == 'Y' && $IsLike == 'Y ')
							{
									   for( $m=0; $m < $NumJoinFields; $m++ )
									   {
												 $Statment.=" AND ". $JoinLeftCond[$m]."=".$JoinRightCond[$m];
									   }
									   $Statment.=" AND ".$LikeCond." LIKE ? ";
									   $sql_params[] = '%".Validate($Keyword)."%';
							}
							if( $NumFields <> 0 )
							{
										   $n=0;
										   for( $a=0; $a < count($Operation); $a++ )
										   {
													   $arr = explode( "x", $Operation[$a] );
													   for( $b=$n; $b < ($arr[0] + $n); $b++ )
													   {
																 $Statment.=" AND ". $Fields[$b].$arr[1]."?";
																 $sql_params[] = Validate($Var[$b]);
													   }
													   $n=$n+$arr[0];
										   }
							}

							if( $IsJoin <> 'Y' && $IsLike == 'Y' )
							{
							   			$Statment.=" AND ".$LikeCond." LIKE ? ";
										$sql_params[] = '%'.$Keyword.'%';
							}
             }
             $Statment.= $ORDER.$LIM;
             if( $IsDebug ==1 ) $this->Debuging( $Statment );
			 switch( $OpType )
			 {
				 		default: 
						{ 
									$Results	= $this->GetResult( $Statment, $IsDebug, $OpType="", $sql_params );
						 			$Record	= $this->MoveStep( $Results["Records"] );
						 			return $Record;	
									break; 
						}
						case( "GetStatment" ): 
						{ 
									return $Statment;	
									break; 
						}
						case( "GetResult" ): 
						{ 
									$Results	= $this->GetResult( $Statment, $IsDebug, $OpType="", $sql_params );
						 			return $Results;	
									break; 
						}
			 }//switch
	}	
	/*************************************************
	pour verifier si une information existe deja							
	*************************************************/
	 function CheckIfExist( $SelectedFields, $Tables, $Fields, $Operation=null, $Var=null, $IsDebug=0 )
	 {
				$R = $this->Select( $OpType=null, $SelectedFields, $Tables, $IsWhere="Y", $Fields, $Operation, $Var, $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=null, $IsDebug, $Limit=null );
				if(is_array($R) )
				{
					if( count($R) > 0 ) return $R[ $SelectedFields["0"] ];
				}
				else return 0; //retourne une erreur
	 }
	/*************************************************						
								pour ajouter
	*************************************************/
    function Insert( $TableName, $Fields, $Values, $IsDebug=0 )
     {
				$Set = $Statment = "";
				$sql_params=array();
				$NumFields  = count( $Fields );
             	$NumValues = count( $Values );
				if( $NumFields == $NumValues )
				{
							for( $i = 0; $i < $NumFields; $i++ )
							{
									$sql_params[]= $Values[$i];
							}
				}
				
				if( (is_array($sql_params)) && (count($sql_params)==$NumFields) )
				{
						$Set      	  = $this->BuildSet( "Insert", $Fields, $Values );
						$Statment = "INSERT INTO ".$TableName.$Set;
						if( ( $Set <> "0") && ( $Set <> "" ) )
						{
									if ( $IsDebug == 1 ) $this->Debuging( $Statment );
									if($TableName=="products")
									{
											$this->db->exec( "SET FOREIGN_KEY_CHECKS=0;" );
											$this->ExecuteStatment( $Statment, $IsDebug=0, $sql_params );
											$last_id = $this->LastInsertID();
											$this->db->exec( "SET FOREIGN_KEY_CHECKS=1;" );
											return $last_id;
									}	
									else 
									{
											$this->ExecuteStatment( $Statment, $IsDebug=0, $sql_params );
											return $this->LastInsertID();
									}
						}
						else return 0; //retourne une erreur
				}//if array & nb ok
				else return 0; //retourne une erreur
    }
	/*************************************************
	Cette fonction recupere ID de la derniere ligne ajoutee a la base de donnees	
	*************************************************/
    function LastInsertID()
    {
        		return $this->db->lastInsertId();
    }
	/************************************************			
							pour mettre à jour           	   
	*************************************************/
    function Update( $TableName, $Fields, $Values, $TableIDField=null, $ID, $IsDebug=0 )
    {
				$Set = $Statment = "";
				;$sql_params=array();
				$NumFields  = count( $Fields );
             	$NumValues = count( $Values );
				if( $NumFields == $NumValues )
				{
							for( $i = 0; $i < $NumFields; $i++ )
							{
									$sql_params[]= $Values[$i];
							}
				}
				
				if( (is_array($sql_params)) && (count($sql_params)==$NumFields) )
				{
						$Set	 = $this->BuildSet( "Update", $Fields, $Values );
						if( ( $Set <> "0") && ( $Set <> "" ) )
						{
									$TableIDField	= ($TableIDField)?$TableIDField:$TableName."ID";
									$sql_params[] = $ID;
									$Statment 		= "UPDATE ".$TableName.$Set." WHERE ".$TableIDField."=?";
									if ( $IsDebug == 1 ) $this->Debuging( $Statment );
									$Result = $this->ExecuteStatment( $Statment, $IsDebug=0, $sql_params );
									return (!$Result)?"0":"1";
						}
						else return 0; //retourne une erreur
				}//if array & nb ok
				else return 0; //retourne une erreur
    }
	/*************************************************		
						pour supprimer           					
	*************************************************/
    function Delete( $TableName, $TableIDField=null, $ID, $IsDebug=0 )
    {
				$Statment 		= "";
				$sql_params	=	array($ID);
				$TableIDField	= ($TableIDField)?$TableIDField:$TableName."ID";
				$Statment 		= "DELETE FROM ".$TableName." WHERE ".$TableIDField."=?";
				if ( $IsDebug == 1 ) $this->Debuging( $Statment, $IsDebug=0, $sql_params );
				$Result = $this->ExecuteStatment( $Statment );
				return (!$Result)?"0":"1";
    }
}//class
?>
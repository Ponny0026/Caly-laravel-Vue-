<?php
//
// Disabilita l'output buffering per il debug immediato
ob_start();
session_start();

ini_set('max_execution_time', 5000);

$start = microtime(true);

error_reporting( E_ALL );
ini_set( "display_errors", 1 );

//
// classi di gestione
include( "MultiErp_Mago.class.php" );
include( "MultiErp_Mago_ManagementControl.class.php" );
include( "MultiErp_Software.class.php" );

//
// define - valutiamo se mettere in database come configurazione
define( "DARE", 4980736 );
define( "AVERE", 4980737 );
define( "COSTI", "06" );
define( "RICAVI", "07" );

//
// istanza delle classi operative
$mago = new MultiErp_Mago_ManagementControl();
$db = new MultiErp_Software();

//
// apertura database
$connection = $db->connect();

//
// Test della connessione
if (!$connection) {
    die("<h1>Errore: Impossibile connettersi al database</h1><p>Verificare le credenziali del database.</p>");
}

//
// Titolo della pagina
$title = "Test Report Riclassificazione";

//dd( $db );



////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNZIONI
////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// function dd( $var ) {
//     echo "<pre>";
//     var_dump( $var );
//     die();
// }

/**
 * acquisisce il set di dati
 * @param string $Ledger
 * @return number
 */
function get_labels_with_reclassifiedAccounts( $db, $Ledger = '', $ar_dalal ) {
    
    //global $db, $ar_dalal;
    
    $where = '';
    
    //
    // verifica se il ledger è stato passato
    if( trim( $Ledger ) != "" ) {
        $where = " AND labels.Ledger = '". $Ledger ."' ";
    }
    
    //
    // acquisizione elenco sezioni per il ledger (oppure tutte se ledger non specificato)
    $sql = "
        SELECT  
            labels.id,
            labels.`Name` AS SectionName,
            labels.`Description` AS SectionDescription,
            labels.Ledger,
            enums.`Description` AS LedgerDescription
        FROM    
            atk_ManagementControl_ChartOfAccountsReclassifiedLabels AS labels
        LEFT JOIN 
            atk_ManagementControl_Ledgers AS ledger ON ledger.Ledger = labels.Ledger
        LEFT JOIN 
            atk_ManagementControl_enums AS enums ON enums.`Enum` = ledger.Nature
        WHERE   
            1 = 1
            ". $where ."
        AND     
            EXISTS (
                SELECT 1
                FROM 
                    atk_ManagementControl_ChartOfAccountsReclassified AS accounts
                WHERE 
                    accounts.LabelId = labels.id
            )
        ORDER BY 
            labels.`Order` ASC;
    ";
    $ar_labels = $db->select( $sql );
    
    //
    // acquisizione conti riclassificati associati alle sezioni di tipo costo/ricavo
    $ar_labels_accounts = [];
    foreach( $ar_labels as $key => $label ) {
        
        $sql = "
            SELECT 	    
                recl.Account AS AccountName,
            	recl.Description AS AccountDescription,
            	recl.Ledger,
                enums.`Description` AS LedgerDescription
            FROM 		
                atk_ManagementControl_ChartOfAccountsReclassified AS recl
            LEFT JOIN   
                atk_ManagementControl_Ledgers AS ledger ON ledger.Ledger = recl.Ledger
            LEFT JOIN   
                atk_ManagementControl_enums AS enums ON enums.`Enum` = ledger.Nature
            WHERE 	    
                recl.LabelId = ". $label["id"] ."
            AND  		
                recl.Disabled = 0
            ORDER BY    
                recl.Account ASC
        ";
        $Accounts = $db->select( $sql );
        
        //
        // ciclo i conti riclassificati trovati e per ognuno ottengo il totale Amount per differenza dare/avere
        $Amount = 0;
        $SectionAmount = 0;
        foreach( $Accounts as $key_account => $account ) {
            
            //
            // elenco dei mesi per gestione amount progressivo per mese
            $ar_months = get_months( $db, $ar_dalal );
            $ar_month_f = [];
            $AmountMonth = 0;
            /*
            foreach( $ar_months as $month ) {
                
                //
                // acquisizione dare/avere per lo specifico conto riclassificato
                $DareAvereMonth = get_original_account_amount_per_debitCreditSign( $account["AccountName"], $ar_dalal['DataDal'], $month["JEYearMonth"] );
                //echo "DAL: ". $ar_dalal['DataDal'] ." - al: ". $month["JEYearMonth"] ."<br/>";
                //$DareAvereMonth = get_original_account_amount_per_debitCreditSign( $account["AccountName"], $ar_dalal['DataDal'], "2024-05" );
                $AmountMonth = 0;
                //
                // calcolo amount per COSTI
                if( $account["Ledger"] == COSTI ) {
                    $AmountMonth = (float)$DareAvereMonth["dare"];// - (float)$DareAvereMonth["avere"];
                }
                //
                // calcolo amount per RICAVI
                if( $account["Ledger"] == RICAVI ) {
                    $AmountMonth = (float)$DareAvereMonth["avere"];// - (float)$DareAvereMonth["dare"];
                }
                
                $ar_month_DareAvere = array( 
                    "Year" => $month["JEYear"], 
                    "Month" => $month["JEMonth"], 
                    "Dare" => (float)$DareAvereMonth["dare"], 
                    "Avere" => (float)$DareAvereMonth["avere"],
                    "Amount" => $AmountMonth
                );
                $ar_month_f[$month["JEYearMonth"]] = $ar_month_DareAvere; 
                
            }
            */
            
            //
            // acquisizione dare/avere per lo specifico conto riclassificato
            $DareAvere = get_original_account_amount_per_debitCreditSign( $db, $account["AccountName"], $ar_dalal['DataDal'], $ar_dalal['DataAl']);
            $Amount = 0;
            
            //dd( $DareAvere );
            
            //
            // calcolo amount per COSTI
            if( $account["Ledger"] == COSTI ) {
                // se il DebitCreditSign é 4980735 dare, allora passo valore positivo
                // se il DebitCreditSign é 4980737 avere, allora passo valore negativo
                //dd( $DareAvere );
                
                foreach( $DareAvere as $DA ) {
                    if( $DA["sign"] == "DARE" ) {
                        $Amount = $Amount + (float)$DA["TotAmount"];
                    }
                    if( $DA["sign"] == "AVERE" ) {
                        $Amount = $Amount - (float)$DA["TotAmount"];
                    }
                }
                
                //$Amount = (float)$DareAvere["dare"];// - (float)$DareAvere["avere"];
            }
            //
            // calcolo amount per RICAVI
            if( $account["Ledger"] == RICAVI ) {
                // se il DebitCreditSign é 4980737 avere, allora passo valore positivo
                // se il DebitCreditSign é 4980736 dare, allora passo valore negativo
                
                foreach( $DareAvere as $DA ) {
                    if( $DA["sign"] == "AVERE" ) {
                        $Amount = $Amount + (float)$DA["TotAmount"];
                    }
                    if( $DA["sign"] == "DARE" ) {
                        $Amount = $Amount - (float)$DA["TotAmount"];
                    }
                }
                
                //$Amount = (float)$DareAvere["avere"];// - (float)$DareAvere["dare"];
            }
            
            $SectionAmount = (float)$SectionAmount + (float)$Amount; 
            
            //$Accounts[$key_account]["AmountDare"] = (float)$DareAvere["dare"];
            //$Accounts[$key_account]["AmountAvere"] = (float)$DareAvere["avere"];
            $Accounts[$key_account]["Amount"] = $Amount;
            
            //$Accounts[$key_account]["Months"] = $ar_month_f;
            
        }
        
        $ar_labels[$key]["Accounts"] = $Accounts;
        $ar_labels[$key]["Amount"] = $SectionAmount;
        
    }
    //dd( $ar_labels );
    return $ar_labels;
    
}



/**
 * acquisisce l'elenco dei mesi coinvolti nella ricerca e torna o l'elenco o i lconteggio dei mesi
 * @param boolean $count
 * @return unknown
 */
function get_months( $db, $ar_dalal, $count = false ) {
    
    //global $db, $ar_dalal;
    
    //
    // acquisizione conteggio numero massimo di mesi inclusi nel report in base alla selezione
    $sql = "
        SELECT
        	YEAR(PostingDate) AS JEYear,
        	MONTH(PostingDate) AS JEMonth, 
            DATE_FORMAT(PostingDate, '%Y-%m') AS JEYearMonth
        FROM
        	atk_ManagementControl_JournalEntriesGLDetail
        WHERE
        	PostingDate >= '". $ar_dalal['DataDal'] ."'
        AND
        	PostingDate <= '". $ar_dalal['DataAl'] ."'
        GROUP BY
        	YEAR(PostingDate),
        	MONTH(PostingDate), 
            DATE_FORMAT(PostingDate, '%Y-%m')
        ORDER BY
        	YEAR(PostingDate),
        	MONTH(PostingDate)
    ";
    $ar_months = $db->select( $sql );
    
    if( $count ) {
        return count( $ar_months );
    } else {
        return $ar_months;
    }
    
}



/**
 * acquisizione del valore dare/avere di uno specifico conto riclassificato in base ai conti originali associati
 * @param unknown $Account
 * @return unknown|array
 */
function get_original_account_amount_per_debitCreditSign( $db,  $Account, $from, $to ) {
    
    //global $db, $ar_dalal;
    /*
    $sql = "
        SELECT
            CASE 
                WHEN d.DebitCreditSign = 4980736 THEN 'DARE'
                WHEN d.DebitCreditSign = 4980737 THEN 'AVERE' 
                ELSE NULL 
            END AS sign,
            SUM( d.Amount ) AS TotAmount 
        FROM 
            atk_ManagementControl_JournalEntriesGLDetail d LEFT JOIN atk_ManagementControl_JournalEntries e ON e.JournalEntryId = d.JournalEntryId
        WHERE 
            d.`Account` IN (
                SELECT      
                    OriginalAccount
                FROM        
                    atk_ManagementControl_ChartOfAccountReclassification
                WHERE       
                    ReclassifiedAccount = '". $Account ."'
            )
            AND DATE_FORMAT(d.PostingDate, '%Y-%m') BETWEEN '". date( "Y-m", strtotime($from) ) ."' AND '". date( "Y-m", strtotime($to) ) ."'
	        AND e.acctpl IN ( 'FE' )
        GROUP BY d.DebitCreditSign;
    ";
    */
    
    $sql = "
        SELECT 
        	CASE 
        		WHEN d.DebitCreditSign = 4980736 THEN 'DARE' 
        		WHEN d.DebitCreditSign = 4980737 THEN 'AVERE' 
        		ELSE NULL 
        	END AS sign,
            SUM( d.Amount ) AS TotAmount
        FROM 
            atk_ManagementControl_JournalEntriesGLDetail d LEFT JOIN atk_ManagementControl_JournalEntries e ON e.JournalEntryId = d.JournalEntryId
        WHERE 
            d.`Account` IN ( 
                SELECT      
                    OriginalAccount
                FROM        
                    atk_ManagementControl_ChartOfAccountReclassification
                WHERE       
                    ReclassifiedAccount = '". $Account ."'
            )
            AND DATE_FORMAT(d.PostingDate, '%Y-%m') BETWEEN '". date( "Y-m", strtotime($from) ) ."' AND '". date( "Y-m", strtotime($to) ) ."'
        	AND e.AccTpl IN ( 
                SELECT 
                    AccTpl 
                FROM 
                    atk_ManagementControl_ValidAccTpls 
            )
        GROUP BY    
            d.DebitCreditSign
    ";
    
    
    //echo "<hr>". $sql ."<hr>";
    //dd( $sql );
    $DareAvere = $db->select( $sql );
    if( !empty( $DareAvere ) ) {
        return $DareAvere;
    } else {
        return [];
    }
    
}



/**
 * acquisisce l'elenco dei conti originali associati ad un conto riclassificato
 * @param unknown $Account
 * @return unknown
 */
function get_original_accounts_from_reclassifed_account( $db, $Account ) {
    
    //global $db;
    
    $sql = "
        SELECT      
            OriginalAccount
        FROM        
            atk_ManagementControl_ChartOfAccountReclassification
        WHERE       
            ReclassifiedAccount = '". $Account ."'
    ";
    return $db->select( $sql );
    
}




/**
 * acquisisce la data da/a in base alle date minima e massima presenti su DB
 * @return unknown
 */
function get_date_fromto( $db ) {
    
   // return array( "DataDal" => "2024-06-01 00:00:00", "DataAl" => "2024-12-31 00:00:00" );
    
    //global $db;
    
    $sql = "
        SELECT
            MIN(PostingDate) AS DataDal,
            MAX(PostingDate) AS DataAl
        FROM
            atk_ManagementControl_JournalEntriesGLDetail
    ";
    
    $aggregated = $db->select( $sql );
    
    if (empty($aggregated) || !isset($aggregated[0])) {
        return array( "DataDal" => "2024-01-01 00:00:00", "DataAl" => "2024-12-31 00:00:00" );
    }
    
    return $aggregated[0];
    
}


function setRow( $params ) {
    
    if( empty( $params )) {
        die( "Errore :: Params vuota" );
    }
    
    $validRowClasses = [
        "Title", 
        "Datas", 
        "Separator", 
        "Subtotal", 
        "Total"
    ];
    
    // Controllo su "rowClass"
    if (!isset($params["rowClass"]) || !in_array($params["rowClass"], $validRowClasses, true)) {
        die( "Errore :: rowClass non valido. rowClass ammessi: " . implode(", ", $validRowClasses) );
    }
    
    // Valori di default
    $defaults = [
        "rowClass"          => "Datas",
        "rowAccount"        => "&nbsp;",
        "rowPerc1"          => "&nbsp;",
        "rowType1"          => "&nbsp;",
        "rowAmountFirst"    => "&nbsp;",
        "rowAmountFirstIsNegative" => false,
        "rowAmountLast"     => "&nbsp;",
        "rowAmountLastIsNegative" => false,
        "rowPerc2"          => "&nbsp;",
        "rowType2"          => "&nbsp;"
    ];
    
    if( $params["rowClass"] == "Separator" ) {
        $ar_row = [
            "rowClass"          => "Separator",
            "rowAccount"        => "&nbsp;",
            "rowPerc1"          => "&nbsp;",
            "rowType1"          => "&nbsp;",
            "rowAmountFirst"    => "&nbsp;",
            "rowAmountFirstIsNegative" => false,
            "rowAmountLast"     => "&nbsp;",
            "rowAmountLastIsNegative" => false,
            "rowPerc2"          => "&nbsp;",
            "rowType2"          => "&nbsp;"
        ];
    } else {
    
        $ar_row = array_merge($defaults, array_filter($params, function($value) {
            return $value !== null && $value !== "";
        }));
        
    }
    
    $buffer = '
    	<tr class="'. $ar_row["rowClass"] .'">
    		<td class="tRow Account">
    			'. $ar_row["rowAccount"] .'
    		</td>
    		<td class="tRow Perc">
    			'. $ar_row["rowPerc1"] .'
    		</td>
    		<td class="tRow Type">
    			'. $ar_row["rowType1"] .'
    		</td>
    		<td class="tRow Amount First'. (($ar_row["rowAmountFirstIsNegative"] == true) ? " Negative" : "") .'">
    			'. $ar_row["rowAmountFirst"] .'
    		</td>
    		<td class="tRow Amount Last'. (($ar_row["rowAmountLastIsNegative"] == true) ? " Negative" : "") .'">
    			'. $ar_row["rowAmountLast"] .'
    		</td>
    		<td class="tRow Perc">
    			'. $ar_row["rowPerc2"] .'
    		</td>
    		<td class="tRow Type">
    			'. $ar_row["rowType2"] .'
    		</td>
    	</tr>
    ';
    
    
    return $buffer;
    
}




function setHead( $params ) {
    
    if( empty( $params )) {
        die( "Errore :: Params vuota" );
    }
    
    $validRowClasses = [
        "Head"
    ];
    
    // Controllo su "rowClass"
    if (!isset($params["rowClass"]) || !in_array($params["rowClass"], $validRowClasses, true)) {
        die( "Errore :: rowClass non valido. rowClass ammessi: " . implode(", ", $validRowClasses) );
    }
    
    // Valori di default
    $defaults = [
        "rowClass"          => "Head",
        "rowAccount"        => "&nbsp;",
        "rowPerc1"          => "%",
        "rowType1"          => "Tipo",
        "rowAmounts"        => "&nbsp;",
        "rowPerc2"          => "%",
        "rowType2"          => "Tipo"
    ];
    
    $ar_row = array_merge($defaults, array_filter($params, function($value) {
        return $value !== null && $value !== "";
    }));
    
    $buffer = '
    	<tr class="'. $ar_row["rowClass"] .'">
    		<td class="tHead Account">
    			'. $ar_row["rowAccount"] .'
    		</td>
    		<td class="tHead Perc">
    			'. $ar_row["rowPerc1"] .'
    		</td>
    		<td class="tHead Type">
    			'. $ar_row["rowType1"] .'
    		</td>
    		<td class="tHead Amounts" colspan="2">
    			'. $ar_row["rowAmounts"] .'
    		</td>
    		<td class="tHead Perc">
    			'. $ar_row["rowPerc2"] .'
    		</td>
    		<td class="tHead Type">
    			'. $ar_row["rowType2"] .'
    		</td>
    	</tr>
    ';
    
    
    return $buffer;
    
}









// FINE FUNZIONI ---------------------------------------------------------------------------------------------------------------


//
// acquisisce il periodo (per ora corrisponde alla data minima e massima presenti sul DB

$ar_dalal = get_date_fromto( $db );


$buffer = "";


/*---------------- RIGA DI TESTATA -------------------*/
if( date("Y", strtotime($ar_dalal['DataDal']) ) != date("Y", strtotime($ar_dalal['DataAl']) ) ) {
    $AmountsYear = date( "Y", strtotime($ar_dalal['DataDal']) ) ." - ". date( "Y", strtotime($ar_dalal['DataAl']) );
} else {
    $AmountsYear = date( "Y", strtotime($ar_dalal['DataDal']) );
}
$row = array(
    "rowClass" => "Head",
    "rowAccount" => "Costi e Ricavi",
    "rowAmounts" => $AmountsYear
);
$buffer .= setHead( $row );


// ciclo prima le sezioni di ricavo 
$ricavi = get_labels_with_reclassifiedAccounts( $db, RICAVI, $ar_dalal );
//dd( $ricavi );
foreach( $ricavi as $section ) {
    
    $sectionAmount = 0;
    
    $buffer .= setRow( array("rowClass" => "Separator") );
    
    if( !empty( $section["SectionDescription"] ) ) {
        $sectionDescription = strtoupper( $section["SectionDescription"] );
    } else {
        $sectionDescription = "";
    }
    
    $row = array(
        "rowClass" => "Title",
        "rowAccount" => $sectionDescription
    );
    $buffer .= setRow( $row );
    
    
    foreach( $section["Accounts"] as $account ) {
        
        $AmountFirst = (float)$account["Amount"];
        $AmountFirstIsNegative = false;
        if( $AmountFirst < 0 ) {
            $AmountFirstIsNegative = true;
        }
        
        $row = array(
            "rowClass" => "Datas",
            "rowAccount" => $account["AccountDescription"],
            //"rowPerc1" => "0,30",
            //"rowType1" => "IP",
            "rowAmountFirst" => number_format( $AmountFirst, 2, ",", "." ),
            "rowAmountFirstIsNegative" => $AmountFirstIsNegative,
            //"rowPerc2" => "0,22",
            //"rowType2" => "IP"
        );
        $buffer .= setRow( $row );
        
    }
    
    $SectionAmount = number_format( $section["Amount"], 2, ",", "." );
    
    $row = array(
        "rowClass" => "Subtotal",
        "rowAccount" => "TOTALE ". $sectionDescription,
        "rowPerc1" => "100,00",
        "rowAmountLast" => $SectionAmount,
        //"rowPerc2" => "100,00",
    );
    $buffer .= setRow( $row );
    
    
    $buffer .= setRow( array("rowClass" => "Separator") );
    $row = array(
        "rowClass" => "Total",
        "rowAccount" => "TOTALE ". $sectionDescription,
        //"rowPerc1" => "100,00",
        "rowAmountLast" => $SectionAmount,
        //"rowPerc2" => "100,00",
    );
    $buffer .= setRow( $row );
    
    
    
}




// ciclo le sezioni di costo ---------------------------------------------------------------------------------------------------------
$costi = get_labels_with_reclassifiedAccounts( $db,  COSTI, $ar_dalal );
//dd( $ricavi );
foreach( $costi as $section ) {
    
    $sectionAmount = 0;
    
    $buffer .= setRow( array("rowClass" => "Separator") );
    
    $row = array(
        "rowClass" => "Title",
        "rowAccount" => strtoupper( $section["SectionDescription"] )
    );
    $buffer .= setRow( $row );
    
    
    foreach( $section["Accounts"] as $account ) {
        
        $AmountFirst = (float)$account["Amount"];
        $AmountFirstIsNegative = false;
        if( $AmountFirst < 0 ) {
            $AmountFirstIsNegative = true;
        }
        
        $row = array(
            "rowClass" => "Datas",
            "rowAccount" => $account["AccountDescription"],
            //"rowPerc1" => "0,30",
            //"rowType1" => "IP",
            "rowAmountFirst" => number_format( $AmountFirst, 2, ",", "." ),
            "rowAmountFirstIsNegative" => $AmountFirstIsNegative,
            //"rowPerc2" => "0,22",
            //"rowType2" => "IP"
        );
        $buffer .= setRow( $row );
        
    }
    
    $SectionAmount = number_format( $section["Amount"], 2, ",", "." );
    
    $row = array(
        "rowClass" => "Subtotal",
        "rowAccount" => "TOTALE ". strtoupper( $section["SectionDescription"] ),
        "rowPerc1" => "100,00",
        "rowAmountLast" => $SectionAmount,
        //"rowPerc2" => "100,00",
    );
    $buffer .= setRow( $row );
    
    
    $buffer .= setRow( array("rowClass" => "Separator") );
    $row = array(
        "rowClass" => "Total",
        "rowAccount" => "TOTALE ". strtoupper( $section["SectionDescription"] ),
        //"rowPerc1" => "100,00",
        "rowAmountLast" => $SectionAmount,
        //"rowPerc2" => "100,00",
    );
    $buffer .= setRow( $row );


}













/*




//---------------- RIGA TITOLO RICAVI/COSTI -------------------
$buffer .= setRow( array("rowClass" => "Separator") );
$row = array(
    "rowClass" => "Title",
    "rowAccount" => "I miei ricavi"
);
$buffer .= setRow( $row );

//---------------- RIGA DATI RICAVI/COSTI -------------------
$row = array(
    "rowClass" => "Datas",
    "rowAccount" => "VENDITE X",
    "rowPerc1" => "24,90",
    "rowType1" => "PI",
    "rowPerc2" => "27,28",
    "rowType2" => "OO"
);
$buffer .= setRow( $row );

//---------------- RIGA DATI RICAVI/COSTI -------------------
$row = array(
    "rowClass" => "Datas",
    "rowAccount" => "POSA/FORNITURA",
    "rowPerc1" => "0,00",
    "rowType1" => "IP",
    "rowAmountFirst" => "4.482.122,36",
    "rowPerc2" => "99,78",
    "rowType2" => "IP"
);
$buffer .= setRow( $row );

//---------------- RIGA DATI RICAVI/COSTI -------------------
$row = array(
    "rowClass" => "Datas",
    "rowAccount" => "VENDITE CORRISPETTIVI",
    "rowPerc1" => "0,30",
    "rowType1" => "IP",
    "rowAmountFirst" => "7.585,06",
    "rowPerc2" => "0,22",
    "rowType2" => "IP"
);
$buffer .= setRow( $row );

//---------------- RIGA DATI RICAVI/COSTI -------------------
$row = array(
    "rowClass" => "Datas",
    "rowAccount" => "TEST VALORE NEGATIVO",
    "rowPerc1" => "0,00",
    "rowType1" => "IP",
    "rowAmountFirst" => "-7.585,06",
    "rowAmountFirstIsNegative" => true,
    "rowPerc2" => "0,00",
    "rowType2" => "IP"
);
$buffer .= setRow( $row );

//---------------- RIGA DATI SEPARATORE -------------------
$buffer .= setRow( array("rowClass" => "Separator") );


//---------------- SUBTOTALE RIGHE  -------------------
$row = array(
    "rowClass" => "Subtotal",
    "rowAccount" => "TOTALE DEI RICAVI",
    "rowPerc1" => "100,00",
    "rowAmountLast" => "3.489.707,42",
    "rowPerc2" => "100,00",
);
$buffer .= setRow( $row );

$buffer .= setRow( array("rowClass" => "Separator") );

//---------------- TOTALE SEZIONE -------------------
$row = array(
    "rowClass" => "Total",
    "rowAccount" => "SUPERTOTALE DEI RICAVI",
    "rowPerc1" => "100,00",
    "rowAmountLast" => "3.489.707,42",
    "rowPerc2" => "100,00",
);
$buffer .= setRow( $row );
*/

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <!-- <link rel="stylesheet" href="css/report-styles.css"> -->
    
<style type="text/css">

html, body {
    font-family: arial, verdana, sans-serif;
    font-size: 10pt;
}

.report-table {
    border-collapse: collapse;
}

.report-table .tHead, 
.report-table tr.Total .tRow {
    background-color: #5ea0ff;
}

.report-table tr.Head td {
    font-size: 12pt;
    padding: 4px 8px;
    font-weight: bold;
    border-bottom: 2px solid #000
}

.report-table tr.Total td {
    font-size: 12pt;
    padding: 4px 0;
    font-weight: bold;
}

.report-table tr.Head td.Account {
    text-align: center;
    width: 25rem;
}

/*.report-table tr.Head td.Perc,*/ 
/*.report-table tr.Subtotal*/ td.Perc {
    text-align: right;
    width: 3rem;
}

/*.report-table tr.Head td.Type,*/ 
/*.report-table tr.Subtotal*/ td.Type {
    text-align: center;
    width: 1rem;
}

.report-table tr.Head td.Amounts {
    text-align: center;
    width: 25rem;
}

.report-table tr.Title td {
    /*padding-top: 1em;*/
    font-weight: bold;
}

.report-table td.Account {
    border-right: 1px solid #000;
}

.report-table td.Amounts, 
.report-table td.Amount.First {
    border-left: 1px solid #000;
}

.report-table tr.Datas td.Perc,
.report-table tr.Datas td.Amount {
    text-align: right;
}
.report-table tr.Datas td.Amount.First {
    border-bottom: 1px solid #666;
}

.report-table tr.Datas td.Type {
    text-align: center;
}

.report-table tr.Subtotal td {
    /*padding-bottom: 1rem;*/
}

.report-table tr.Subtotal td.Account {
    font-size: 11pt;
    font-weight: bold;
}

.report-table tr.Subtotal td.Amount {
    border-top: 1px solid #000;
    text-align: right;
    font-size: 11pt;
}

.report-table tr.Total td.Amount {
    text-align: right;
    font-size: 11pt;
}

.report-table tr.Total td {
    border-top: 1px solid #000;
    border-bottom: 1px solid #000;
    padding: 4px 0 4px 8px;
}

.Amount.Negative {
    color: #f00;
}

</style>    
    
</head>
<body>

<h1><?php echo $title; ?></h1>
<h4>Periodo: <?php echo date( "m/Y", strtotime($ar_dalal['DataDal']) ) .' - '. date( "m/Y", strtotime($ar_dalal['DataAl']) ); ?></h4>
<table border="0" class="report-table">

	<?php 
	
	   
	   echo $buffer;
	   
	?>
	
	
</table>

</body>
</html>

<?php 

class MultiErp_Mago_ManagementControl extends MultiErp_Mago {
    
    public function getChartsOfAccount() {
        
        
        //
        // eseguo la login e ottengo i ltoken
        $check = $this->Login();
        if( $check ) {
            //
        } else {
            exit( "\n\n\nTOKEN: LOGIN FAIL\n\n\n" );
        }
        
        //
        // preparo la chiamata per acquisire i dati dalla MA_ChartOfAccounts
        $tableName = "MA_ChartOfAccounts";
        $fieldsName = array(
            "Account",
            "Description",
            "DebitCreditSign",
            "Ledger",
            "Disabled"
        );
        $filters = array();
        $pager = array( "recordsPerPage" => 100, "pageNumber" => 1 );
        $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
        
        //
        // eseguo la chiamata per la pagina 1 e ottengo anche il numero di record totali
        $result = $this->getDataTable( $curlopt_postfields );

        //
        // imposto la prima pagina nell'array di ritorno
        $ar_result = $result["responseData"]["records"];
        
        
        //
        // acquisisco i lnumero di record totali
        $totalRecordsNumber = $result["responseData"]["totalRecordsNumber"];
        
        //
        // calcolo il numero di pagine da ciclare
        $totPages = $totalRecordsNumber / 100;
        if( ($totPages - intval( $totPages )) == 0 ) {
            $totPages = intval( $totPages );
        } else {
            $totPages = intval( $totPages ) + 1;
        }
        
        //
        // ciclo le pagine rimanenti (partendo dalla 2)
        for( $page = 2; $page <= $totPages; $page++ ) {
            
            //
            // impostazione del pager in base al numero di pagina da acquisire
            $pager = array( "recordsPerPage" => 100, "pageNumber" => $page );
            $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
            
            //
            // eseguo la chiamata per la pagina
            $result = $this->getDataTable( $curlopt_postfields );
            
            //
            // aggiungo l'esito di chiamata per ogni pagina all'array finale
            $ar_result = array_merge( $ar_result, $result["responseData"]["records"] );
            
        }
        
        //
        // torno array completo di tutte le pagine
        return $ar_result;
        
        
    }
    
    
    
    public function getJournalEntries( array $filterParams = array() ) {
        
        //
        // eseguo la login e ottengo i ltoken
        $check = $this->Login();
        if( $check ) {
            //
        } else {
            exit( "\n\n\nTOKEN: LOGIN FAIL\n\n\n" );
        }
        
        //
        // preparo la chiamata per acquisire i dati dalla MA_ChartOfAccounts
        $tableName = "MA_JournalEntries";
        $fieldsName = array(
            "JournalEntryId", 
            "AccTpl",
            "PostingDate",
            "RefNo", 
            "DocumentDate", 
            "DocNo", 
            "TotalAmount", 
            "CodeType", 
            "Currency", 
            "TransactionType", 
            "Nature"
        );
        $filters[] = array(
            "key" => "PostingDate",
            "value" => $filterParams["PostingDate_from"] ."T00:00:00",
            "operator" => ">="
        );
        $filters[] = array(
            "key" => "PostingDate",
            "value" => $filterParams["PostingDate_to"] ."T23:59:59",
            "operator" => "<="
        );
        $pager = array( "recordsPerPage" => 100, "pageNumber" => 1 );
        $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
        
        //
        // eseguo la chiamata per la pagina 1 e ottengo anche il numero di record totali
        $result = $this->getDataTable( $curlopt_postfields );
        
        //
        // imposto la prima pagina nell'array di ritorno
        $ar_result = $result["responseData"]["records"];
        
        
        //
        // acquisisco i lnumero di record totali
        $totalRecordsNumber = $result["responseData"]["totalRecordsNumber"];
        
        //
        // calcolo il numero di pagine da ciclare
        $totPages = $totalRecordsNumber / 100;
        if( ($totPages - intval( $totPages )) == 0 ) {
            $totPages = intval( $totPages );
        } else {
            $totPages = intval( $totPages ) + 1;
        }
        
        //
        // ciclo le pagine rimanenti (partendo dalla 2)
        for( $page = 2; $page <= $totPages; $page++ ) {
            
            //
            // impostazione del pager in base al numero di pagina da acquisire
            $pager = array( "recordsPerPage" => 100, "pageNumber" => $page );
            $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
            
            //
            // eseguo la chiamata per la pagina
            $result = $this->getDataTable( $curlopt_postfields );
            
            //
            // aggiungo l'esito di chiamata per ogni pagina all'array finale
            $ar_result = array_merge( $ar_result, $result["responseData"]["records"] );
            
        }
        
        //
        // torno array completo di tutte le pagine
        return $ar_result;
        
        
    }
    
    
    
    
    public function getJournalEntriesGLDetail( array $filterParams = array() ) {
        
        //
        // eseguo la login e ottengo i ltoken
        $check = $this->Login();
        if( $check ) {
            //
        } else {
            exit( "\n\n\nTOKEN: LOGIN FAIL\n\n\n" );
        }
        
        //
        // preparo la chiamata per acquisire i dati dalla MA_ChartOfAccounts
        $tableName = "MA_JournalEntriesGLDetail";
        $fieldsName = array(
            "JournalEntryId",
            "Line",
            "AccRsn",
            "PostingDate",
            "AccrualDate",
            "CodeType",
            "Account", 
            "AmountType", 
            "CustSuppType", 
            "CustSupp", 
            "DebitCreditSign", 
            "Amount", 
            "FiscalAmount", 
            "Notes"
        );
        /*$filters[] = array(
            "key" => "JournalEntryId",
            "value" => $filterParams["JournalEntryId"],
            "operator" => "="
        );*/
        $filters[] = array(
            "key" => "PostingDate",
            "value" => $filterParams["PostingDate_from"] ."T00:00:00",
            "operator" => ">="
        );
        $filters[] = array(
            "key" => "PostingDate",
            "value" => $filterParams["PostingDate_to"] ."T23:59:59",
            "operator" => "<="
        );
        $pager = array( "recordsPerPage" => 100, "pageNumber" => 1 );
        $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
        
        //
        // eseguo la chiamata per la pagina 1 e ottengo anche il numero di record totali
        $result = $this->getDataTable( $curlopt_postfields );
        
        
        //
        // imposto la prima pagina nell'array di ritorno
        $ar_result = $result["responseData"]["records"];
        
        
        //
        // acquisisco i lnumero di record totali
        $totalRecordsNumber = $result["responseData"]["totalRecordsNumber"];
        
        //
        // calcolo il numero di pagine da ciclare
        $totPages = $totalRecordsNumber / 100;
        if( ($totPages - intval( $totPages )) == 0 ) {
            $totPages = intval( $totPages );
        } else {
            $totPages = intval( $totPages ) + 1;
        }
        
        //
        // ciclo le pagine rimanenti (partendo dalla 2)
        for( $page = 2; $page <= $totPages; $page++ ) {
            
            //
            // impostazione del pager in base al numero di pagina da acquisire
            $pager = array( "recordsPerPage" => 100, "pageNumber" => $page );
            $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
            
            //
            // eseguo la chiamata per la pagina
            $result = $this->getDataTable( $curlopt_postfields );
            
            //
            // aggiungo l'esito di chiamata per ogni pagina all'array finale
            $ar_result = array_merge( $ar_result, $result["responseData"]["records"] );
            
        }
        
        //
        // torno array completo di tutte le pagine
        return $ar_result;
        
        
    }
    
    
    
    
    public function getLedgers() {
        
        
        //
        // eseguo la login e ottengo i ltoken
        $check = $this->Login();
        if( $check ) {
            //
        } else {
            exit( "\n\n\nTOKEN: LOGIN FAIL\n\n\n" );
        }
        
        //
        // preparo la chiamata per acquisire i dati dalla MA_ChartOfAccounts
        $tableName = "MA_Ledgers";
        $fieldsName = array(
            "Ledger",
            "Nature"
        );
        $filters = array(
            
        );
        $pager = array( "recordsPerPage" => 100, "pageNumber" => 1 );
        $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
        
        //
        // eseguo la chiamata per la pagina 1 e ottengo anche il numero di record totali
        $result = $this->getDataTable( $curlopt_postfields );
        
        //
        // imposto la prima pagina nell'array di ritorno
        $ar_result = $result["responseData"]["records"];
        
        
        //
        // acquisisco i lnumero di record totali
        $totalRecordsNumber = $result["responseData"]["totalRecordsNumber"];
        
        //
        // calcolo il numero di pagine da ciclare
        $totPages = $totalRecordsNumber / 100;
        if( ($totPages - intval( $totPages )) == 0 ) {
            $totPages = intval( $totPages );
        } else {
            $totPages = intval( $totPages ) + 1;
        }
        
        //
        // ciclo le pagine rimanenti (partendo dalla 2)
        for( $page = 2; $page <= $totPages; $page++ ) {
            
            //
            // impostazione del pager in base al numero di pagina da acquisire
            $pager = array( "recordsPerPage" => 100, "pageNumber" => $page );
            $curlopt_postfields = $this->getDataTable_paramsDefine ( $tableName, $fieldsName, $filters, $pager );
            
            //
            // eseguo la chiamata per la pagina
            $result = $this->getDataTable( $curlopt_postfields );
            
            //
            // aggiungo l'esito di chiamata per ogni pagina all'array finale
            $ar_result = array_merge( $ar_result, $result["responseData"]["records"] );
            
        }
        
        //
        // torno array completo di tutte le pagine
        return $ar_result;
        
        
    }
    
    
    
    
    
}



?>
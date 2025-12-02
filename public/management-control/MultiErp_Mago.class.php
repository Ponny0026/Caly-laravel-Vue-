<?php 

class MultiErp_Mago {
    
    //
    // parametri privati
    private $api_baseurl    = "";
    private $api_username   = "";
    private $api_password   = "";
    private $api_company    = "";
    private $api_token      = "";
    
    
    public function __construct() {
        
        $params = array(
            "api_baseurl"   => "http://192.168.99.235/Mago4/ERPServiceProvider/backend",
            "api_username"  => "",
            "api_password"  => "",
            "api_company"   => "",
        );
        $this->api_baseurl  = $params['api_baseurl'];
        $this->api_username = $params['api_username'];
        $this->api_password = $params['api_password'];
        $this->api_company  = $params['api_company'];
        
    }
    
    
    //
    // GESTIONE DI ESECUZIONE DELLE CHIAMATE API VERSO L'ERP
    
    //
    // GESTIONE DI ACQUISIZIONE DELLE CREDENZIALI E PARAMETRI API
    
    //
    // GESTIONE DI LOGIN E ACQUISIZIONE TOKEN

    //
    // GESTIONE PER SALVARE IL TOKEN
    
    //
    // GESTIONE DEGLI ERRORI
    
    // 
    // GESTIONE LOG
    
    //
    // GESTIONE DELLE CHIAMATE DI GET DATA DA MAGO
    
    //
    // GESTIONE DELLE CHIAMATE SPECIFICHE DA INVIARE A MAGO (es.: getChartsOfAccount)
    

    
        
    
    public function Login() {
        
        
        $curlopt_postfields = json_encode(
            array(
                "username" => $this->api_username, 
                "password" => $this->api_password, 
                "company"  => $this->api_company
            )
        );
        
        $endpoint = '/api/account-manager/login';
        
        $method = 'POST';
        
        $curlopt_httpheader = array(
            'Content-Type: application/json'
        );
        
        $params = array(
            "endpoint" => $endpoint, 
            "method" => $method, 
            "curlopt_postfields" => $curlopt_postfields,
            "curlopt_httpheader" => $curlopt_httpheader,
        );
        
        $response = $this->CurlCall( $params );
        
        $ar_response = json_decode( $response, 1 );
        $this->api_token = $ar_response["token"];
        
        return true; 
        
        
    }
    
    
    
    
    public function getDataTable( $curlopt_postfields = "" ) {
        
        
        $endpoint = '/api/magoservices/getDataTable';
        
        $method = 'POST';
        
        $curlopt_httpheader = array(
            'Authorization: '. $this->api_token,
            'Content-Type: application/json'
        );
        
        $params = array(
            "endpoint" => $endpoint,
            "method" => $method,
            "curlopt_postfields" => $curlopt_postfields,
            "curlopt_httpheader" => $curlopt_httpheader,
        );
        
        $response = $this->CurlCall( $params );
        
        $ar_response = json_decode( $response, 1 );
        
        return $ar_response;
        //var_dump( $ar_response );
        
        
    }
    
    
    
    
    public function getDataTable_paramsDefine ( string $tableName, array $fieldsName, array $filters = array(), array $pager = array() ) {
        
        if( trim( $tableName ) == "" ) {
            exit( "TABLE NAME VUOTO" );
        }
        
        if( empty( $fieldsName ) ) {
            exit( "FIELDS NAME VUOTO" );
        }
        
        if( empty( $pager ) ) {
            $pager["recordsPerPage"] = 100;
            $pager["pageNumber"] = 1;
        } else {
            
            if( !array_key_exists( "recordsPerPage", $pager ) ) {
                $pager["recordsPerPage"] = 100;
            }
            if( !array_key_exists( "pageNumber", $pager ) ) {
                $pager["pageNumber"] = 1;
            }
        }
        
        $curlopt_postfields = array(
            
            "tableName" => $tableName, 
            "fieldsName" => $fieldsName,
            "recordsPerPage" => $pager["recordsPerPage"], 
            "pageNumber" => $pager["pageNumber"]
            
        );
        
        if( !empty( $filters ) ) {
            $curlopt_postfields["filters"] = $filters;
        }
        
        return json_encode( $curlopt_postfields );
        
        
        
        
    }
    
    
    
    
    
    function CurlCall( $params = [] ) {
        
        // VERIFICA VALIDITA' PARAMETRI
        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
            CURLOPT_URL             => $this->api_baseurl . $params['endpoint'],
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_ENCODING        => '',
            CURLOPT_MAXREDIRS       => 10,
            CURLOPT_TIMEOUT         => 0,
            CURLOPT_FOLLOWLOCATION  => true,
            CURLOPT_HTTP_VERSION    => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST   => $params['method'],
            CURLOPT_POSTFIELDS      => $params['curlopt_postfields'] ,
            CURLOPT_HTTPHEADER      => $params['curlopt_httpheader'],
        ));
        
        $response = curl_exec($curl);
        
        // GESTIONE DEGLI ERRORI CURL
        
        curl_close($curl);
        
        return $response;
        
        
    }
    
    
    
    
    
    
    
    
}




?>
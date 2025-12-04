<?php

class CurlController{

    static public function request($url,$method,$fields){
        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api-NOMBREDETUDOMINIO.com/'.$url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => $method,
          CURLOPT_POSTFIELDS => $fields,
          CURLOPT_HTTPHEADER => array(
            'Authorization: AADFzdg532kf<sdfAsa44GHYKHBNgda' //return "AADFzdg532kf<sdfAsa44GHYKHBNgda";//TIENE QUE SE LA MISMA PARA CURCONTROLLER
          ),
        ));
        
        $response = curl_exec($curl);
        
        // AÑADE MANEJO DE ERRORES
        if(curl_errno($curl)){
            $error = curl_error($curl);
            curl_close($curl);
            return ['error' => $error];
        }
        
        curl_close($curl);
        
        $response = json_decode($response);
        return $response;
    }

    static public function paypal($url, $method, $fields){
        
        $endpoint = "https://api-m.sandbox.paypal.com/";
        $clientId = "CLIENTE ID DE PayPal";
        $secretClient = "CLAVE SECRETA DE CLIENTE PayPal";
        
        $basic = base64_encode($clientId.":".$secretClient);
        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => $endpoint."v1/oauth2/token",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/x-www-form-urlencoded',
            'Authorization: Basic '.$basic
          ),
        ));
        
        $response = curl_exec($curl);
        
        if(curl_errno($curl)){
            curl_close($curl);
            return ['error' => curl_error($curl)];
        }
        
        curl_close($curl);
        
        $response = json_decode($response);
        
        // VALIDACIÓN IMPORTANTE
        if(!isset($response->access_token)){
            return ['error' => 'No se pudo obtener token de PayPal'];
        }
        
        $token = $response->access_token;
        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => $endpoint.$url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => $method,
          CURLOPT_POSTFIELDS => $fields,
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: Bearer '.$token
          ),
        ));
        
        $response = curl_exec($curl);
        
        if(curl_errno($curl)){
            curl_close($curl);
            return ['error' => curl_error($curl)];
        }
        
        curl_close($curl);
        
        $response = json_decode($response);
        return $response;
    }

    static public function dlocal($url, $method, $fields){
    
    $endpoint = "https://api-sbx.dlocalgo.com/";//SI ESTAS EN ENTORNO DE PRUEBA
    $apiKey = "APYKEY DE dlocalgo";
    $secretKey = "secretKey DE DELOCALGO";
    
    // Formato alternativo de autenticación
    $auth = base64_encode($apiKey . ':' . $secretKey);
    
    $curl = curl_init();
    
    curl_setopt_array($curl, array(
      CURLOPT_URL => $endpoint.$url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => $method,
      CURLOPT_POSTFIELDS => $fields,
      CURLOPT_SSL_VERIFYPEER => true,
      CURLOPT_SSL_VERIFYHOST => 2,
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'Authorization: Basic '.$auth  // Cambio aquí
      ),
    ));
    
    $response = curl_exec($curl);
    
    if(curl_errno($curl)){
        curl_close($curl);
        return (object)['error' => curl_error($curl)];
    }
    
    curl_close($curl);
    
    $response = json_decode($response);
    return $response;
}

    static public function mercadoPago($url, $method, $fields){
        
        $endpoint = "https://api.mercadopago.com/";
        $accessToken = "accessToken DE FACEBOOK";
        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => $endpoint.$url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => $method,
          CURLOPT_POSTFIELDS => $fields,
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: Bearer '.$accessToken
          ),
        ));
        
        $response = curl_exec($curl);
        
        if(curl_errno($curl)){
            curl_close($curl);
            return ['error' => curl_error($curl)];
        }
        
        curl_close($curl);
        
        $response = json_decode($response);
        return $response;
    }
}
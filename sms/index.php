<?php 



        // SEND SMS TO ADMIN

 // Be sure to include the file you've just downloaded
    require_once('AfricasTalkingGateway.php');
    // Specify your login credentials
    $username   = "kevinnganganjoki-----------------";
    $apikey     = "317c6878db125fde6bd5d8471e55397f68149758a49f85e84ef3695e1148ff3b-----------";
    
    // NOTE: If connecting to the sandbox, please use your sandbox login credentials
    // Specify the numbers that you want to send to in a comma-separated list
    // Please ensure you include the country code (+254 for Kenya in this case)
 // $recipients ="+254722334811";
    $recipients ="+254722208086,254721766677";
    // $recipients ="+254704366872";
    // And of course we want our recipients to know what we really do
   // $message    ="Dear CLIENT,Your Internet connection Is due.Please make payments via TILL NO : 5869847 NEW GEN ICT SOLUTIONS";
   $message    ="Dear Esther, Admin has logged in to the system";
    // Create a new instance of our awesome gateway class
    $gateway    = new AfricasTalkingGateway($username, $apikey);
    // NOTE: If connecting to the sandbox, please add the sandbox flag to the constructor:
    /*************************************************************************************
                 ****SANDBOX****
    $gateway    = new AfricasTalkingGateway($username, $apiKey, "sandbox");
    **************************************************************************************/
    // Any gateway error will be captured by our custom Exception class below, 
    // so wrap the call in a try-catch block
    try 
    { 
      // Thats it, hit send and we'll take care of the rest. 
      $results = $gateway->sendMessage($recipients, $message);
                
      foreach($results as $result) {
        // status is either "Success" or "error message" 
       
      }
    }
    catch ( AfricasTalkingGatewayException $e )
    {
      echo "Encountered an error while sending: ".$e->getMessage();
    }

                

// SEND SMS TO ADMIN






?>
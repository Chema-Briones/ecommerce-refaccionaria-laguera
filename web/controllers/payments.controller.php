<?php 

class PaymentsController{

	/*=============================================
	Actualizar datos y pasarelas de pago
	=============================================*/	

	public function payment(){

		if(isset($_POST["optradio"])){

			echo '<script>

				fncMatPreloader("on");
				fncSweetAlert("loading", "procesando para pagar...", "");

			</script>';
			
			/*=============================================
    		Actualizar datos de usario en bd
    		=============================================*/

    		$url = "users?id=".$_SESSION["user"]->id_user."&nameId=id_user&token=".$_SESSION["user"]->token_user."&table=users&suffix=user";
    		$method = "PUT";
    		$fields = "name_user=".TemplateController::capitalize(trim($_POST["name_user"]))."&country_user=".explode("_",$_POST["country_user"])[0]."&department_user=".TemplateController::capitalize(trim($_POST["department_user"]))."&city_user=".TemplateController::capitalize(trim($_POST["city_user"]))."&address_user=".trim(urlencode($_POST["address_user"]))."&phone_user=".str_replace("+","",explode("_",$_POST["country_user"])[1])."_".str_replace("-","",$_POST["phone_user"]); 

    		$updateUser = CurlController::request($url, $method, $fields);

            if($updateUser->status == 200){

            	/*=============================================
				Traemos su carrito de compras
				=============================================*/

				$url = "relations?rel=carts,variants,products&type=cart,variant,product&linkTo=id_user_cart&equalTo=".$_SESSION["user"]->id_user;

				$method = "GET";
				$fields = array();

				$carts = CurlController::request($url,$method,$fields);

				if($carts->status == 200){
					
					$carts = $carts->results;
					$totalCart = 0;

					foreach ($carts as $key => $value) {
						
						if($value->offer_variant == 0){

							$totalCart += $value->price_variant*$value->quantity_cart;	

						}else{

							$totalCart += $value->offer_variant*$value->quantity_cart;	
							

						}

					}

					$ref = TemplateController::genCodec(1000);

					/*=============================================
					Notificación por email al vendedor
					=============================================*/

					$subject = "Recibirá un pago de $".number_format($totalCart,2)." a través de".$_POST["optradio"];
					$email = null;
					$title = "Referencia del pago ".$ref;
					$message = "<h4>¡Recibirá un pago de $".number_format($totalCart,2)."!</4><h5>De ".TemplateController::capitalize(trim($_POST["name_user"])).", celular: ".str_replace("+","",explode("_",$_POST["country_user"])[1])."_".str_replace("-","",$_POST["phone_user"]).", ".TemplateController::capitalize(trim($_POST["city_user"]))." - ".TemplateController::capitalize(trim($_POST["department_user"])).". Del producto: ".$carts[0]->name_product."</h5>";
					$link = TemplateController::path().'thanks?ref='.$ref;

					TemplateController::sendEmail($subject, $email, $title, $message, $link);
					
					/*=============================================
					Pasarela de pagos de PayPal
					=============================================*/

					if($_POST["optradio"] == "paypal"){

						$url = "v2/checkout/orders";
						$method = "POST";
						$fields = '{
						  "intent": "CAPTURE",
						  "purchase_units": [
						    {
						      "reference_id": "'.$ref.'",
						      "amount": {
						        "currency_code": "MXN",
						        "value": "'.$totalCart.'"
						      }
						    }
						  ],
						  "payment_source": {
						    "paypal": {
						      "experience_context": {
						        "payment_method_preference": "IMMEDIATE_PAYMENT_REQUIRED",
						        "user_action": "PAY_NOW",
						        "return_url": "'.TemplateController::path().'thanks?ref='.$ref.'",
						        "cancel_url": "'.TemplateController::path().'checkout"
						      }
						    }
						  }
						}';

						$paypal = CurlController::paypal($url,$method,$fields);
						
						if($paypal->status == "PAYER_ACTION_REQUIRED"){

							$count = 0;

							foreach ($carts as $key => $value) {
								
								$url = "carts?id=".$value->id_cart."&nameId=id_cart&token=".$_SESSION["user"]->token_user."&table=users&suffix=user";
								$method = "PUT";
								$fields = "ref_cart=".$ref."&order_cart=".$paypal->id."&method_cart=".$_POST["optradio"]."&price_cart=".$totalCart;

								$updateCart = CurlController::request($url, $method, $fields);

								$count++;

								if($count == count($carts)){

									echo '<script>

										window.location ="'.$paypal->links[1]->href.'"

									</script>';

								}
							
							}

						}				

					}

					/*=============================================
					Pasarela de pagos de D-Local Go
					=============================================*/

					if($_POST["optradio"] == "dlocal"){

						$url = "v1/payments";
						$method = "POST";
						$fields = '{
						    "amount": '.$totalCart.',
						    "currency" : "MXN",
						    "success_url":"'.TemplateController::path().'thanks?ref='.$ref.'",
						    "back_url": "'.TemplateController::path().'checkout"
						}';

						$dlocal = CurlController::dlocal($url,$method,$fields);

						if($dlocal->status == "PENDING"){

							$count = 0;

							foreach ($carts as $key => $value) {
								
								$url = "carts?id=".$value->id_cart."&nameId=id_cart&token=".$_SESSION["user"]->token_user."&table=users&suffix=user";
								$method = "PUT";
								$fields = "ref_cart=".$ref."&order_cart=".$dlocal->id."&method_cart=".$_POST["optradio"]."&price_cart=".$totalCart;

								$updateCart = CurlController::request($url, $method, $fields);

								$count++;

								if($count == count($carts)){

									echo '<script>

										window.location ="'.$dlocal->redirect_url.'"

									</script>';

								}
							
							}

						}

					}

					/*=============================================
					Pasarela de pagos de Mercado Pago
					=============================================*/
					if ($_POST["optradio"] == "mercado_pago") {
					    
					    if (empty($carts)) {
					        echo '<script>
					            fncSweetAlert("error", "Carrito vacío", "No hay productos para procesar");
					        </script>';
					        exit();
					    }
					    
					    $totalCart = floatval($totalCart);
					    
					    if ($totalCart <= 0) {
					        echo '<script>
					            fncSweetAlert("error", "Precio inválido", "El monto debe ser mayor a 0");
					        </script>';
					        exit();
					    }
					    
					    $basePath = TemplateController::path();
					    
					    if (strpos($basePath, 'http') === false) {
					        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
					        $basePath = $protocol . $_SERVER['HTTP_HOST'] . '/' . ltrim($basePath, '/');
					    }
					    
					    $preference = array(
					        "items" => array(
					            array(
					                "title" => "Orden #" . $ref,
					                "quantity" => 1,
					                "unit_price" => $totalCart,
					                "currency_id" => "MXN"
					            )
					        ),
					        "back_urls" => array(
					            "success" => $basePath . "thanks?ref=" . $ref,
					            "failure" => $basePath . "checkout",
					            "pending" => $basePath . "thanks?ref=" . $ref
					        ),
					        "notification_url" => $basePath . "webhooks/mercadopago.php?ref=" . $ref,
					        "external_reference" => $ref,
					        "auto_return" => "approved"
					    );
					    
					    $fields = json_encode($preference);
					    
					    $url = "checkout/preferences";
					    $method = "POST";
					    $mercadoPago = CurlController::mercadoPago($url, $method, $fields);
					    
					    if (isset($mercadoPago->init_point) && !empty($mercadoPago->init_point)) {
					        
					        foreach ($carts as $key => $value) {
					            $url_cart = "carts?id=" . $value->id_cart . "&nameId=id_cart&token=" . $_SESSION["user"]->token_user . "&table=users&suffix=user";
					            $method_cart = "PUT";
					            $fields_cart = "ref_cart=" . $ref . "&order_cart=" . $mercadoPago->id . "&method_cart=" . $_POST["optradio"]."&price_cart=".$totalCart;
					            
					            CurlController::request($url_cart, $method_cart, $fields_cart);
					        }
					        
					        echo '<script>
					            window.location.href = "' . $mercadoPago->init_point . '";
					        </script>';
					        exit();
					        
					    } else {
					        $errorMsg = "Error desconocido de Mercado Pago";
					        
					        if (isset($mercadoPago->message)) {
					            $errorMsg = $mercadoPago->message;
					        }
					        
					        if (isset($mercadoPago->cause) && is_array($mercadoPago->cause)) {
					            foreach ($mercadoPago->cause as $cause) {
					                if (isset($cause->description)) {
					                    $errorMsg .= " - " . $cause->description;
					                }
					            }
					        }
					        
					        echo '<script>
					            fncSweetAlert("error", "Error de Mercado Pago", "' . addslashes($errorMsg) . '");
					        </script>';
					    }
					}
				}

            }

		}

	}
	/*=============================================
	Editar una órden
	=============================================*/	

	public function editOrder(){

		if(isset($_POST["process_order"])){

			echo '<script>

				fncMatPreloader("on");
				fncSweetAlert("loading", "procesando...", "");

			</script>';

			$url = "orders?id=".base64_decode($_POST["idOrder"])."&nameId=id_order&token=".$_SESSION["admin"]->token_admin."&table=admins&suffix=admin";
			$method = "PUT";
			$fields = "process_order=".$_POST["process_order"]."&track_order=".$_POST["track_order"]."&start_date_order=".$_POST["start_date_order"]."&medium_date_order=".$_POST["medium_date_order"]."&end_date_order=".$_POST["end_date_order"];

			$updateOrder = CurlController::request($url, $method, $fields);

            if($updateOrder->status == 200){

            	echo '<script>

						fncMatPreloader("off");
						fncFormatInputs();

						fncSweetAlert("success","Sus datos han sido actualizados con éxito","/admin/pedidos");
		
					</script>';	

			}else{

				if($updateOrder->status == 303){	

					echo '<script>

						fncFormatInputs();
						fncMatPreloader("off");
						fncSweetAlert("error","Token expirado, vuelva a iniciar sesión","/salir");

					</script>';		

				}else{

					echo '<script>

						fncFormatInputs();
						fncMatPreloader("off");
						fncToastr("error","Ocurrió un error mientras se guardaban los datos, intente de nuevo");

					</script>';	

				}

			}



		}

	}
}
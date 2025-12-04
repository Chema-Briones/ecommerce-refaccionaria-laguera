 <div class="container-fluid bg-dark small footerBlock">

  <div class="container py-5 text-light">
    
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3">

      <div class="col row">
        
       <div class="col-12 col-sm-4 col-md-3 col-lg-4">
       
        <h4 class="lead">

          <a href="#" class="text-uppercase">Nissan</a>

        </h4>

          <hr class="border-white">

          <ul>

            <li>
              <a href="#">Nissan Tsuru</a>
            </li>
            <li>
              <a href="#">Nissan D21</a>
            </li>
            <li>
              <a href="#">Nissan Urvan 2.4</a>
            </li>
            <li>
              <a href="#">Nissan Urvan 2.5</a>
            </li>
          </ul>


       </div> 

       <div class="col-12 col-sm-4 col-md-3 col-lg-4">
       
        <h4 class="lead">

          <a href="#" class="text-uppercase">Toyota</a>

        </h4>

          <hr class="border-white">

          <ul>

            <li>
              <a href="#">Toyota Pickup 4*2</a>
            </li>
            <li>
              <a href="#">Toyota Pickup 4*4</a>
            </li>
            <li>
              <a href="#">Toyota Hiace</a>
            </li>
            <li>
              <a href="#">Toyota Avanza</a>
            </li>
          </ul>


       </div> 

       <div class="col-12 col-sm-4 col-md-3 col-lg-4">
       
        <h4 class="lead">

          <a href="#" class="text-uppercase">Chevrolet</a>

        </h4>

          <hr class="border-white">

          <ul>

            <li>
              <a href="#">Chevrolet Chevy</a>
            </li>
            <li>
              <a href="#">Chevrolet Tornado</a>
            </li>
            <li>
              <a href="#">Chevrolet Corza</a>
            </li>
          </ul>


       </div> 

       <div class="col-12 col-sm-4 col-md-3 col-lg-4">
       
        <h4 class="lead">

          <a href="#" class="text-uppercase">Volkwagen</a>

        </h4>

          <hr class="border-white">

          <ul>

            <li>
              <a href="#">Jetta 3</a>
            </li>
            <li>
              <a href="#">Jetta 4</a>
            </li>
            <li>
              <a href="#">Golf 3</a>
            </li>
            <li>
              <a href="#">Golf 4</a>
            </li>
          </ul>


       </div> 


    </div>



    <div class="col my-3 my-lg-0 px-lg-5 text-light">
      
      <h1 class="lead small"> Dudas e inquietudes, contactenos en:</h1>

      <br>

      <h1 class="lead small"> 

          <i class="fas fa-phone pe-2"></i> (+52) 963-156-45-33

          <br><br>

          <i class="fa fa-envelope pe-2"></i> gordillodolores84@gmail.com 

          <br><br>

           <i class="fa fa-map-marker pe-2"></i> Segunda Calle Nte. Pte. 238, San Pedro, 30140. 

            <br><br>

            Frontera Comalapa, Chis., México.
      </h1>

      <iframe class="mt-3" src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d400.4240608127408!2d-92.14338322235182!3d15.662723807177755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses-419!2smx!4v1757258807070!5m2!1ses-419!2smx" width="100%" height="200" frameborder="0" style="border:0" allowfullscreen=""></iframe>

    </div>

    <div class="col small my-3 my-lg-0">
      
        <h4>RESUELVA SU INQUIETUD</h4>

        <form role="form" method="post">

          <input type="text" id="nombreContactenos" name="nombreContactenos" class="form-control" placeholder="Escriba su nombre" required>

          <br>

          <input type="email" id="emailContactenos" name="emailContactenos" class=" form-control" placeholder="Escriba su correo electronico" required>

          <br>

            <textarea id="mensajeContactenos" name="mensajeContactenos" class="form-control" placeholder="Escriba su mensaje" rows="5" required></textarea>

            <br>

            <input type="submit" value="Enviar" class="btn btn-default float-end border-0 templateColor">

      </form>

    </div>


   </div>

  </div>

</div>


 <!-- Main Footer -->
  <footer class="main-footer topColor">


    <div class="container">
      <!-- To the right -->
      <div class="float-end">

        <div class="d-flex justify-content-center" style="line-height:0px;">
  
          <?php foreach ($socials as $key => $value): ?>

            <div class="p-2">
              
              <a href="<?php echo $value->url_social ?>" target="_blank">
                
                <i class="<?php echo $value->icon_social ?> <?php echo $value->color_social ?>"></i>
              
              </a>

            </div>
            
          <?php endforeach ?>


        </div>

        
      </div>
      <!-- Default to the left -->
      <small>&copy; <?php echo date("Y") ?> Todos los derechos resevados, Sitio elaborado por proyecto de recidencia profecional TCNM </small>
    </div>
  </footer>
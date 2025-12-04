<?php 

$select = "*";
$url = "slides?linkTo=status_slide&equalTo=1"; 
$method = "GET";
$fields = array();

$slides = CurlController::request($url, $method, $fields);

if($slides->status == 200){

  $slides = $slides->results;
 

}else{

  $slides = array();
}


?>

<?php if (!empty($slides)): ?>

<link rel="stylesheet" href="<?php echo $path ?>views/assets/css/slide/slide.css">

<div class="jd-slider">
  
  <div class="slide-inner">
    
    <ul class="slide-area">

      <?php foreach ($slides as $key => $value): ?>

      <li>
        
        <img src="<?php echo $path ?>views/assets/img/slide/<?php echo $value->id_slide ?>/<?php echo $value->background_slide ?>" class="img-fluid">

        <?php if ($value->direction_slide != null): ?>

          <div class="slideOpt <?php echo $value->direction_slide ?>">
            
            <img src="<?php echo $path ?>views/assets/img/slide/<?php echo $value->id_slide ?>/<?php echo $value->img_png_slide ?>" style="<?php echo $value->coord_img_slide ?>">

            <div class="slideText" style="<?php echo $value->coord_text_slide ?>">
                
                <?php 
                // 1. Decodificamos el JSON una sola vez
                $slideTexts = json_decode($value->text_slide);

                // 2. Verificamos que sea un array válido antes de usarlo
                if (is_array($slideTexts)) {

                    // 3. Muestra el Texto 1 (índice 0) SÓLO SI EXISTE
                    if (isset($slideTexts[0])) {
                        $color1 = $slideTexts[0]->color ?? '#000000'; 
                        $text1 = $slideTexts[0]->text ?? '';         

                        echo "<h1 class=\"text-uppercase\" style=\"color:{$color1}\">{$text1}</h1>";
                    }

                    // 4. Muestra el Texto 2 (índice 1) SÓLO SI EXISTE
                    if (isset($slideTexts[1])) {
                        $color2 = $slideTexts[1]->color ?? '#000000';
                        $text2 = $slideTexts[1]->text ?? '';

                        echo "<h2 class=\"text-uppercase\" style=\"color:{$color2}\">{$text2}</h2>";
                    }

                    // 5. Muestra el Texto 3 (índice 2) SÓLO SI EXISTE
                    if (isset($slideTexts[2])) {
                        $color3 = $slideTexts[2]->color ?? '#000000';
                        $text3 = $slideTexts[2]->text ?? '';

                        echo "<h3 class=\"text-uppercase\" style=\"color:{$color3}\">{$text3}</h3>";
                    }
                }
                ?>
                                              
                <a href="<?php echo $value->link_slide ?>">
                    
                    <button class="my-lg-3 btn text-uppercase templateColor border-0">

                        <?php echo $value->text_btn_slide ?>

                    </button>

                </a>

            </div>

            </div>

        <?php endif ?>

      </li>
        
      <?php endforeach ?>

    </ul>

  </div>

  <a class="prev d-none d-lg-block" href="#">
    <i class="fas fa-angle-left text-white px-3 py-5 rounded-right" style="background: rgba(0,0,0,.5);"></i>
  </a>
  <a class="next d-none d-lg-block" href="#">
      <i class="fas fa-angle-right text-white px-3 py-5 rounded-left" style="background: rgba(0,0,0,.5);"></i>
  </a>

  <div class="controller py-2">
    <div class="indicate-area"></div>
  </div>

</div>


<div class="d-flex justify-content-center">
    
    <a id="btnSlide" class="btn border-0 rounded-0 templateColor py-2" style="width:200px">
        
          <i class="fa fa-angle-up templateColor"></i>

    </a>

</div>

<script src="<?php echo $path ?>views/assets/js/slide/slide.js"></script>

<?php endif ?>
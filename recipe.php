<?php 
    session_start();
    if(!isset($_GET["meal"])){
        header("location:categories.php");
        exit;
    }
    $meal = $_GET["meal"];
    $apiurl = "https://www.themealdb.com/api/json/v1/1/lookup.php?i=$meal";
    $response = file_get_contents($apiurl);

    $data = json_decode($response ,true);
    $recipe = $data["meals"][0];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecipeHub - Discover Amazing Recipes</title>
    <link rel="stylesheet" href="styles/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
    </head>
<body>
    <?php include("inc/header.php") ?>
    <div class="container recipe py-3">
        <nav aria-label="breadcrumb my-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item "><a class="break" href="index.php">Home</a></li>
                <li class="breadcrumb-item "><a class="break" href="categories.php" >Categories</a></li>
                <li class="breadcrumb-item "><a class="break" href="categorie.php?cat=<?php echo urlencode($recipe["strCategory"]); ?>"><?php echo $recipe["strCategory"] ?></a></li>
                <li class="breadcrumb-item fw-bold"><?php echo $recipe["strMeal"]; ?></li>
            </ol>
        </nav>
        <div class="my-4 row mx-auto">
            <div class="col-md-6 col-12">
                <div class="img">
                    <img src="<?php echo $recipe["strMealThumb"]; ?>" alt="">
                </div>
                <div class="yout mt-3">
                    <div class="d-flex justify-content-between  align-items-center shadow-sm p-2 rounded">
                        <div class="d-flex gap-2">
                            <span class="play"><i class="fa-regular fa-play"></i></span>
                            <div>
                                <p class="fw-bold m-0 p-0 ">Video Tutorial</p>
                                <p class="fw-light m-0 p-0">Watch how to make this recipe</p>
                            </div>
                        </div>
                        <div class="link float-end">
                            <a class="btn border" target="_blank" href="<?php echo $recipe["strYoutube"]; ?>"><i class="fa-regular fa-arrow-up-right-from-square"></i></a>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="my-3">Instructions</h4>
                    <p><?php echo nl2br ($recipe["strInstructions"]) ; ?></p>


                </div>
            </div>
            <div class="col-md-6 col-12 p-3">
                <div>
                    <h2 class="fw-bold"><?php echo $recipe["strMeal"]; ?></h2>
                    <div>
                        <p class="badge text-bg-success "><?php echo $recipe["strMeal"]; ?></p>
                        <p class="badge text-bg-success "><?php echo $recipe["strCategory"]; ?></p>
                        <?php if(!empty($recipe["strTags"])){ ?>
                            <?php 
                                $tags = explode(",", $recipe["strTags"]); 
                                foreach($tags as $tag){
                            ?>
                                <p class="badge text-bg-success"><?php echo htmlspecialchars(trim($tag)); ?></p>
                            <?php  } ?>
                        <?php } ?>

                    </div>
                    
                </div>
                <hr>
                <div>
                    <h4 class="my-3">Ingredients</h4>
                    <div>
                        <?php for ($i = 1; $i <= 20; $i++) { 
                            $Ingredient = "strIngredient" . $i;
                            $Measure = "strMeasure" . $i ;
                            if (!empty($recipe[$Ingredient])){  ?>
                                <div class="ingredient shadow-sm p-2 rounded my-2">
                                    <img src="https://www.themealdb.com/images/ingredients/<?php echo $recipe[$Ingredient] ?>-small.png" alt="">
                                    <span class="fw-bold "> <?php echo $recipe[$Ingredient] ?></span>
                                    <div class="d-inline float-sm-end">
                                        <span class="text-success"><?php echo $recipe[$Measure] ?></span>
                                    </div>
                                </div>
                           <?php }?>
                        <?php } ?>
                        
                    </div>
                </div>
            </div>
        </div>
     </div>
            <?php include("inc/footer.php") ?>

</body>
</html>

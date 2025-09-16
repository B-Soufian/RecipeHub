<?php 
    if(!isset($_GET["ing"])){
        header("location:index.php");
        exit;
    }
    $ing = $_GET["ing"];
    $apiurl = "https://www.themealdb.com/api/json/v1/1/filter.php?i=$ing";
    $response = file_get_contents($apiurl);

    $data = json_decode($response ,true);
    $meals = $data["meals"];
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


    <div class="container py-3">

        <div class="my-3">
            <h2 class="fw-bold"><?php echo $ing; ?> Recipes</h2>
            

            <div>
                <div class="row">
                    <?php foreach($meals as $meal){ ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 ">
                        <div class="category-card">
                            <img src="<?php echo $meal["strMealThumb"]; ?>/medium" alt="<?php echo $cat; ?>" >
                            <h5 class="mt-2">
                                <?php if(strlen($meal["strMeal"]) > 21 ){
                                    echo substr($meal["strMeal"], 0, 21) . "..."; }
                                    else{
                                        echo $meal["strMeal"];
                                    }
                                ?>
                            </h5>
                            <a href="recipe.php?meal=<?php echo $meal["idMeal"]; ?>" class="btn btn-outline-primary">View Recipes</a>
                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>
        </div>
     </div>
             <?php include("inc/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
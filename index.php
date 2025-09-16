<?php 
    $cacheTime = 3600;
    $cacheFileCat = "cache/categories.json";
    $cacheFileArea = "cache/areas.json";

    // categorie
    $apiUrlcat = "https://www.themealdb.com/api/json/v1/1/categories.php";
    if (file_exists($cacheFileCat) && (time() - filemtime($cacheFileCat)) < $cacheTime) {
        $responsecat = file_get_contents($cacheFileCat);
    } else {
        $responsecat = file_get_contents($apiUrlcat);
        file_put_contents($cacheFileCat, $responsecat);
    }
    $datacat = json_decode($responsecat, true);
    $categories = $datacat['categories'];

    // area
    $apiUrlarea = "https://www.themealdb.com/api/json/v1/1/list.php?a=list";
    if (file_exists($cacheFileArea) && (time() - filemtime($cacheFileArea)) < $cacheTime) {
        $responsearea = file_get_contents($cacheFileArea);
    } else {
        $responsearea = file_get_contents($apiUrlarea);
        file_put_contents($cacheFileArea, $responsearea);
    }
    $dataarea = json_decode($responsearea, true);
    $areas = $dataarea['meals'];  


    $apiurl = "https://www.themealdb.com/api/json/v1/1/random.php"; 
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

    <div class="hero-section text-center mt-5 py-5">
        <div class="container py-4 ">
            <div class="col-lg-9 mx-auto">
                <h1 class="display-3 fw-bold pop">Discover Amazing Recipes</h1>
                <p class=" fw-light col-lg-10 mx-auto pop">Explore thousands of delicious recipes from around the world. Find your next favorite meal today.</p>
                <div class="row justify-content-center mt-4">
                    <div class="col-lg-9">
                        <div class="input-group my-4 up-down">
                            <input type="text" class="form-control py-2 " placeholder="Search for any recipe...">
                            <button class="btn btn-warning" type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center align-items-center gap-2">
                    <div>
                        <a href="ingredient.php?ing=Chicken" class="sec up-down">Chicken</a>
                        <a href="ingredient.php?ing=Beef" class="sec up-down">Beef</a>
                        <a href="ingredient.php?ing=Pork" class="sec up-down">Pork</a>
                        <a href="ingredient.php?ing=Egg" class="sec up-down">Egg</a>
                        <a href="ingredient.php?ing=Rice" class="sec up-down">Rice</a>
                        <a href="ingredient.php?ing=Cheese" class="sec up-down">Cheese</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <div class="container my-5 py-5">
        <h2 class="mb-5" >Random Recipe</h2>
        <div class="card dish-card scroll">
            <div class="row g-0">
                <div class="col-md-6">
                    <img src="<?php echo $recipe["strMealThumb"] ?>" class="img-fluid rounded-start" alt="Mountain View">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <div>
                            <span class="badge bg-warning text-dark"><?php echo $recipe["strCategory"] ?></span>
                            <span class="badge bg-light text-dark border"><?php echo $recipe["strArea"] ?></span>
                        </div>
                        <h3 class="card-title mt-2"><?php echo $recipe["strMeal"] ?></h3>
                        <p class="card-text"><?php echo substr($recipe['strInstructions'], 0, 100) ?>...</p>
                        <a href="recipe.php?meal=<?php echo $recipe["idMeal"]; ?>" class="btn btn-primary">View Recipe <i class="fa-regular fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-3 my-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2>Browse Categories</h2>
            <a href="categories.php" class="btn btn-outline-primary">View All Categories<i class="fa-regular fa-arrow-right ms-2"></i></i></a>
        </div>
        <div class="row">
            <?php for($i = 0 ; $i < 4 ; $i++){
                $cat = $categories[$i];
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4 ">
                    <div class="category-card scroll">
                        <a href="categorie.php?cat=<?php echo urlencode($cat["strCategory"]); ?>"><img src="<?php echo $cat["strCategoryThumb"];?>" alt="<?php echo $cat["strCategory"]; ?>" ></a>
                        <h5 class="mt-2"><?php echo $cat["strCategory"]; ?></h5>
                        <p><?php echo substr($cat["strCategoryDescription"] ,0 , 50) ?>...</p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

     <div class="cuisines">
         <div class="container mt-5 p-5 ">
             <div class="d-flex justify-content-between align-items-center mb-4">
                 <h2>Popular Cuisines</h2>
                 <a href="areas.php" class="btn btn-outline-primary">View All Areas <i class="fa-regular fa-arrow-right ms-"></i></a>
             </div>
             <div class="p-4 rounded-3 ">
                 <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <?php for($i = 0 ; $i < 7 ; $i++){
                        $area = $areas[$i];
                    ?>
                    <a  href="area.php?ar=<?php echo urlencode ($area["strArea"]) ?>" class="btn cuisine-btn scroll"><?php echo $area["strArea"] ?></a>
                    <?php } ?>
                 </div>
             </div>
         </div>
    </div>
    <?php include("inc/footer.php") ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
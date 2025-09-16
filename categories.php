<?php
$apiUrl = "https://www.themealdb.com/api/json/v1/1/categories.php";
$cacheFile = "cache/categories.json";
$cacheTime = 3600; 

if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
    $response = file_get_contents($cacheFile);
} else {
    $response = file_get_contents($apiUrl);
    file_put_contents($cacheFile, $response);
}

$data = json_decode($response, true);
$categories = $data['categories'];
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
            <h2 class="fw-bold">Browse All Categories</h2>
            <p class="fw-light ">Explore our collection of recipe categories to find exactly what you're craving.</p>
            <div class="input-group mb-3 w-50">
                <button class="btn btn-primary" type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
                <input type="text" class="form-control py-2 w" placeholder="Search categorie">
            </div> 
        </div>
        <div class="py-2">
            <div class="row">
                <?php foreach($categories as $cat){?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4 ">
                    <div class="category-card scroll">
                        <a href="categorie.php?cat=<?php echo urlencode($cat["strCategory"]); ?>"><img src="<?php echo $cat["strCategoryThumb"];?>" alt="<?php echo $cat["strCategory"]; ?>" ></a>
                        <h5 class="mt-2"><?php echo $cat["strCategory"]; ?></h5>
                        <p><?php echo substr($cat['strCategoryDescription'], 0, 100) ?>....</p>
                    </div>
                </div>
                <?php }?>

            </div>
        </div>
    </div>
        <?php include("inc/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

   
</body>
</html>